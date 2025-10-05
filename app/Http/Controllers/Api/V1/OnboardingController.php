<?php

namespace App\Http\Controllers\API\V1;

use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\API\V1\Onboarding\StartRequest;
use App\Http\Requests\API\V1\Onboarding\UploadProofRequest;
use App\Models\Operator;
use App\Models\OnboardingSubmission;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class OnboardingController extends Controller
{
    /**
     * Start onboarding process
     */
    public function start(StartRequest $request): JsonResponse
    {
        try {
            // Get circle
            $circle = \DB::table('circles')
                ->where('name', $request->circle)
                ->first();

            if (!$circle) {
                return ResponseHelper::error('Invalid circle', 400);
            }

            // Create operator with pending status
            $operator = Operator::create([
                'circle_id' => $circle->id,
                'name' => $request->name,
                'phone' => $request->phone,
                'email' => $request->email,
                'pin_hash' => Hash::make('0000'), // Default PIN, must be changed
                'status_key' => 'pending',
                'premium' => false,
                'verified_key' => 'pending',
            ]);

            // Assign OUTER_OPERATOR role
            $operator->assignRole('OUTER_OPERATOR');

            return ResponseHelper::success([
                'operator' => [
                    'id' => $operator->id,
                    'name' => $operator->name,
                    'phone' => $operator->phone,
                    'circle' => $circle->name,
                    'status' => $operator->status_key,
                ],
                'next_step' => 'upload_proofs',
            ], 'Onboarding started successfully');

        } catch (\Exception $e) {
            return ResponseHelper::error('Failed to start onboarding: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Upload proof documents
     */
    public function uploadProofs(UploadProofRequest $request): JsonResponse
    {
        try {
            // Find operator by phone (from previous step)
            $operator = Operator::where('phone', $request->phone)
                ->where('status_key', 'pending')
                ->first();

            if (!$operator) {
                return ResponseHelper::error('Onboarding session not found', 404);
            }

            // Upload files
            $selfiePath = $this->uploadFile($request->file('selfie'), 'onboarding/selfies');
            $simProofPath = $this->uploadFile($request->file('sim_proof'), 'onboarding/sim_proofs');
            $contractPath = $this->uploadFile($request->file('data_contract'), 'onboarding/contracts');

            // Create onboarding submission
            $submission = OnboardingSubmission::create([
                'operator_id' => $operator->id,
                'selfie_path' => $selfiePath,
                'sim_proof_path' => $simProofPath,
                'data_contract_path' => $contractPath,
                'status_key' => 'pending',
            ]);

            return ResponseHelper::success([
                'submission' => [
                    'id' => $submission->id,
                    'status' => $submission->status_key,
                    'submitted_at' => $submission->created_at->toISOString(),
                ],
                'next_step' => 'wait_for_approval',
                'message' => 'Documents uploaded successfully. Please wait for admin approval.',
            ], 'Proof documents uploaded successfully');

        } catch (\Exception $e) {
            return ResponseHelper::error('Failed to upload documents: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Check onboarding status
     */
    public function status(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'phone' => 'required|string',
            ]);

            $operator = Operator::where('phone', $request->phone)
                ->with(['onboardingSubmission'])
                ->first();

            if (!$operator) {
                return ResponseHelper::error('Operator not found', 404);
            }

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

            if ($operator->onboardingSubmission) {
                $status['submission'] = [
                    'id' => $operator->onboardingSubmission->id,
                    'status' => $operator->onboardingSubmission->status_key,
                    'submitted_at' => $operator->onboardingSubmission->created_at->toISOString(),
                    'review_notes' => $operator->onboardingSubmission->review_notes,
                ];

                if ($operator->onboardingSubmission->status_key === 'pending') {
                    $status['next_step'] = 'wait_for_approval';
                } elseif ($operator->onboardingSubmission->status_key === 'rejected') {
                    $status['next_step'] = 'resubmit_documents';
                }
            } else {
                $status['next_step'] = 'upload_proofs';
            }

            return ResponseHelper::success($status, 'Onboarding status retrieved successfully');

        } catch (\Exception $e) {
            return ResponseHelper::error('Failed to retrieve status: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Upload file and return path
     */
    private function uploadFile($file, string $directory): string
    {
        $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs($directory, $filename, 'public');

        return $path;
    }
}
