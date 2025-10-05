<?php

namespace App\Services;

use App\Jobs\VerifyOnboardingJob;
use App\Models\Operator;
use App\Models\OnboardingSubmission;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class OnboardingService
{
    /**
     * Start onboarding process for OUTER operator
     */
    public function startOnboarding(array $data): Operator
    {
        // Get OUTER circle
        $circle = \DB::table('circles')
            ->where('name', 'OUTER')
            ->first();

        if (!$circle) {
            throw new \Exception('OUTER circle not found');
        }

        // Create operator with pending status
        $operator = Operator::create([
            'circle_id' => $circle->id,
            'name' => $data['name'],
            'phone' => $data['phone'],
            'email' => $data['email'] ?? null,
            'pin_hash' => Hash::make('0000'), // Default PIN, must be changed
            'status_key' => 'pending',
            'premium' => false,
            'verified_key' => 'pending',
        ]);

        // Assign OUTER_OPERATOR role
        $operator->assignRole('OUTER_OPERATOR');

        return $operator;
    }

    /**
     * Upload proof documents
     */
    public function uploadProofs(Operator $operator, array $files): OnboardingSubmission
    {
        // Upload files and get paths
        $selfiePath = $this->uploadFile($files['selfie'], 'onboarding/selfies');
        $simProofPath = $this->uploadFile($files['sim_proof'], 'onboarding/sim_proofs');
        $contractPath = $this->uploadFile($files['data_contract'], 'onboarding/contracts');

        // Create onboarding submission
        $submission = OnboardingSubmission::create([
            'operator_id' => $operator->id,
            'selfie_path' => $selfiePath,
            'sim_proof_path' => $simProofPath,
            'data_contract_path' => $contractPath,
            'status_key' => 'pending',
        ]);

        // Dispatch verification job
        VerifyOnboardingJob::dispatch($submission);

        return $submission;
    }

    /**
     * Get onboarding status
     */
    public function getOnboardingStatus(Operator $operator): array
    {
        $submission = $operator->onboardingSubmission;

        $status = [
            'operator' => [
                'id' => $operator->id,
                'name' => $operator->name,
                'phone' => $operator->phone,
                'status' => $operator->status_key,
                'verified' => $operator->verified_key,
            ],
            'submission' => null,
            'next_step' => 'complete',
        ];

        if ($submission) {
            $status['submission'] = [
                'id' => $submission->id,
                'status' => $submission->status_key,
                'submitted_at' => $submission->created_at->toISOString(),
                'review_notes' => $submission->review_notes,
                'verification_score' => $submission->verification_score,
            ];

            if ($submission->status_key === 'pending') {
                $status['next_step'] = 'wait_for_approval';
            } elseif ($submission->status_key === 'rejected') {
                $status['next_step'] = 'resubmit_documents';
            }
        } else {
            $status['next_step'] = 'upload_proofs';
        }

        return $status;
    }

    /**
     * Approve onboarding submission
     */
    public function approveSubmission(OnboardingSubmission $submission, string $reviewNotes = null): OnboardingSubmission
    {
        $submission->update([
            'status_key' => 'approved',
            'review_notes' => $reviewNotes,
        ]);

        // Update operator status
        $submission->operator->update([
            'status_key' => 'active',
            'verified_key' => 'approved',
        ]);

        return $submission->fresh();
    }

    /**
     * Reject onboarding submission
     */
    public function rejectSubmission(OnboardingSubmission $submission, string $reviewNotes): OnboardingSubmission
    {
        $submission->update([
            'status_key' => 'rejected',
            'review_notes' => $reviewNotes,
        ]);

        // Update operator status
        $submission->operator->update([
            'status_key' => 'pending',
            'verified_key' => 'rejected',
        ]);

        return $submission->fresh();
    }

    /**
     * Get pending submissions for admin review
     */
    public function getPendingSubmissions(): \Illuminate\Database\Eloquent\Collection
    {
        return OnboardingSubmission::with(['operator'])
            ->where('status_key', 'pending')
            ->orderBy('created_at', 'asc')
            ->get();
    }

    /**
     * Update verification score from job
     */
    public function updateVerificationScore(OnboardingSubmission $submission, array $score): void
    {
        $submission->update([
            'verification_score' => $score,
        ]);
    }

    /**
     * Upload file and return path
     */
    private function uploadFile(UploadedFile $file, string $directory): string
    {
        $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs($directory, $filename, 'public');

        return $path;
    }

    /**
     * Delete submission files
     */
    public function deleteSubmissionFiles(OnboardingSubmission $submission): void
    {
        if ($submission->selfie_path && Storage::disk('public')->exists($submission->selfie_path)) {
            Storage::disk('public')->delete($submission->selfie_path);
        }

        if ($submission->sim_proof_path && Storage::disk('public')->exists($submission->sim_proof_path)) {
            Storage::disk('public')->delete($submission->sim_proof_path);
        }

        if ($submission->data_contract_path && Storage::disk('public')->exists($submission->data_contract_path)) {
            Storage::disk('public')->delete($submission->data_contract_path);
        }
    }

    /**
     * Get file URL for submission
     */
    public function getFileUrl(string $path): string
    {
        return Storage::disk('public')->url($path);
    }
}
