<?php

namespace App\Http\Controllers\API\V1;

use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Models\Operator;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(
        private AuthService $authService
    ) {}

    /**
     * Authenticate operator with phone + PIN
     */
    public function login(Request $request): JsonResponse
    {
        // Check rate limiting
        $rateLimitCheck = $this->authService->checkRateLimit($request->ip());
        if (!$rateLimitCheck['allowed']) {
            return ResponseHelper::error($rateLimitCheck['message'], 429);
        }

        $request->validate([
            'phone' => 'required|string',
            'pin' => 'required|string|min:4|max:10',
        ]);

        // Validate credentials
        $operator = $this->authService->validateCredentials($request->phone, $request->pin);

        if (!$operator) {
            $this->authService->recordFailedAttempt($request->ip());
            return ResponseHelper::error('Invalid phone number or PIN.', 401);
        }

        // Issue token
        $token = $this->authService->issueToken($operator);
        $this->authService->clearRateLimit($request->ip());

        return ResponseHelper::success([
            'operator' => $this->authService->getOperatorProfile($operator),
            'token' => $token,
            'token_type' => 'Bearer',
        ], 'Login successful');
    }

    /**
     * Get current authenticated operator
     */
    public function me(Request $request): JsonResponse
    {
        $operator = $request->user();

        return ResponseHelper::success([
            'operator' => $this->authService->getOperatorProfile($operator),
        ], 'Operator details retrieved');
    }

    /**
     * Logout current operator
     */
    public function logout(Request $request): JsonResponse
    {
        $this->authService->revokeCurrentToken($request->user());

        return ResponseHelper::success(null, 'Logout successful');
    }

    /**
     * Logout from all devices
     */
    public function logoutAll(Request $request): JsonResponse
    {
        $this->authService->revokeAllTokens($request->user());

        return ResponseHelper::success(null, 'Logged out from all devices');
    }

    /**
     * Change PIN
     */
    public function changePin(Request $request): JsonResponse
    {
        $request->validate([
            'current_pin' => 'required|string',
            'new_pin' => 'required|string|min:4|max:10|confirmed',
        ]);

        $operator = $request->user();

        // Verify current PIN
        if (!$this->authService->validatePinChange($operator, $request->current_pin)) {
            return ResponseHelper::error('Current PIN is incorrect.', 401);
        }

        // Update PIN
        $this->authService->updatePin($operator, $request->new_pin);

        return ResponseHelper::success(null, 'PIN changed successfully');
    }

    /**
     * Refresh token
     */
    public function refresh(Request $request): JsonResponse
    {
        $operator = $request->user();

        // Delete current token
        $this->authService->revokeCurrentToken($operator);

        // Create new token
        $token = $this->authService->issueToken($operator);

        return ResponseHelper::success([
            'token' => $token,
            'token_type' => 'Bearer',
        ], 'Token refreshed successfully');
    }
}
