<?php

namespace App\Jobs;

use App\Models\OnboardingSubmission;
use App\Services\OnboardingService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class VerifyOnboardingJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public OnboardingSubmission $submission
    ) {}

    /**
     * Execute the job.
     */
    public function handle(OnboardingService $onboardingService): void
    {
        try {
            Log::info('Starting onboarding verification', [
                'submission_id' => $this->submission->id,
                'operator_id' => $this->submission->operator_id,
            ]);

            // Get AI endpoint from config
            $aiEndpoint = config('services.ai_verification.endpoint');
            $aiApiKey = config('services.ai_verification.api_key');

            if (!$aiEndpoint || !$aiApiKey) {
                Log::warning('AI verification not configured, skipping verification');

                // Set default score if AI is not configured
                $this->onboardingService->updateVerificationScore($this->submission, [
                    'overall_score' => 0.5,
                    'tamper_likelihood' => 0.5,
                    'confidence' => 0.0,
                    'ai_available' => false,
                    'verification_date' => now()->toISOString(),
                ]);

                return;
            }

            // Prepare file URLs for AI verification
            $fileUrls = [
                'selfie' => $onboardingService->getFileUrl($this->submission->selfie_path),
                'sim_proof' => $onboardingService->getFileUrl($this->submission->sim_proof_path),
                'data_contract' => $onboardingService->getFileUrl($this->submission->data_contract_path),
            ];

            // Call AI verification service
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $aiApiKey,
                'Content-Type' => 'application/json',
            ])->timeout(30)->post($aiEndpoint, [
                'submission_id' => $this->submission->id,
                'files' => $fileUrls,
                'operator_info' => [
                    'name' => $this->submission->operator->name,
                    'phone' => $this->submission->operator->phone,
                ],
            ]);

            if ($response->successful()) {
                $aiResponse = $response->json();

                $verificationScore = [
                    'overall_score' => $aiResponse['overall_score'] ?? 0.5,
                    'tamper_likelihood' => $aiResponse['tamper_likelihood'] ?? 0.5,
                    'confidence' => $aiResponse['confidence'] ?? 0.0,
                    'ai_available' => true,
                    'verification_date' => now()->toISOString(),
                    'ai_response' => $aiResponse,
                ];

                $onboardingService->updateVerificationScore($this->submission, $verificationScore);

                Log::info('Onboarding verification completed', [
                    'submission_id' => $this->submission->id,
                    'overall_score' => $verificationScore['overall_score'],
                    'tamper_likelihood' => $verificationScore['tamper_likelihood'],
                ]);
            } else {
                Log::error('AI verification failed', [
                    'submission_id' => $this->submission->id,
                    'status_code' => $response->status(),
                    'response' => $response->body(),
                ]);

                // Set default score on AI failure
                $onboardingService->updateVerificationScore($this->submission, [
                    'overall_score' => 0.5,
                    'tamper_likelihood' => 0.5,
                    'confidence' => 0.0,
                    'ai_available' => false,
                    'verification_date' => now()->toISOString(),
                    'error' => 'AI service unavailable',
                ]);
            }

        } catch (\Exception $e) {
            Log::error('Onboarding verification job failed', [
                'submission_id' => $this->submission->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            // Set error score
            $onboardingService->updateVerificationScore($this->submission, [
                'overall_score' => 0.0,
                'tamper_likelihood' => 1.0,
                'confidence' => 0.0,
                'ai_available' => false,
                'verification_date' => now()->toISOString(),
                'error' => $e->getMessage(),
            ]);

            // Re-throw to mark job as failed
            throw $e;
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error('VerifyOnboardingJob failed permanently', [
            'submission_id' => $this->submission->id,
            'error' => $exception->getMessage(),
        ]);

        // Update submission with failure status
        $this->submission->update([
            'verification_score' => [
                'overall_score' => 0.0,
                'tamper_likelihood' => 1.0,
                'confidence' => 0.0,
                'ai_available' => false,
                'verification_date' => now()->toISOString(),
                'error' => 'Job failed: ' . $exception->getMessage(),
            ],
        ]);
    }
}
