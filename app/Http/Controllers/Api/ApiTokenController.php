<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ApiToken;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class ApiTokenController extends Controller
{
    /**
     * Display a listing of user's API tokens.
     */
    public function index(): JsonResponse
    {
        $tokens = Auth::user()->apiTokens()
            ->orderBy('AangemaaktDatum', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $tokens,
            'message' => 'API tokens retrieved successfully'
        ]);
    }

    /**
     * Create a new API token.
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:120',
            'expires_at' => 'nullable|date|after:now',
            'password' => 'required|string'
        ]);

        // Verify current password
        if (!Hash::check($request->password, Auth::user()->password)) {
            throw ValidationException::withMessages([
                'password' => ['The provided password is incorrect.'],
            ]);
        }

        $result = ApiToken::createForUser(
            Auth::user(),
            $request->name,
            $request->expires_at
        );

        return response()->json([
            'success' => true,
            'data' => [
                'token' => $result['token'],
                'api_token' => $result['apiToken']
            ],
            'message' => 'API token created successfully. Please save the token as it will not be shown again.'
        ], 201);
    }

    /**
     * Display the specified API token.
     */
    public function show(ApiToken $apiToken): JsonResponse
    {
        // Authorize user can only view their own API tokens
        if ($apiToken->UserId !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access to this API token'
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data' => $apiToken,
            'message' => 'API token retrieved successfully'
        ]);
    }

    /**
     * Update the specified API token.
     */
    public function update(Request $request, ApiToken $apiToken): JsonResponse
    {
        // Authorize user can only update their own API tokens
        if ($apiToken->UserId !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access to this API token'
            ], 403);
        }

        $request->validate([
            'name' => 'sometimes|required|string|max:120',
            'expires_at' => 'nullable|date|after:now',
        ]);

        $updateData = [];
        if ($request->has('name')) {
            $updateData['Naam'] = $request->name;
        }
        if ($request->has('expires_at')) {
            $updateData['Verloopt_Op'] = $request->expires_at ? now()->parse($request->expires_at) : null;
        }

        $apiToken->update($updateData);

        return response()->json([
            'success' => true,
            'data' => $apiToken,
            'message' => 'API token updated successfully'
        ]);
    }

    /**
     * Revoke the specified API token.
     */
    public function destroy(ApiToken $apiToken): JsonResponse
    {
        // Authorize user can only revoke their own API tokens
        if ($apiToken->UserId !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access to this API token'
            ], 403);
        }

        $apiToken->revoke();

        return response()->json([
            'success' => true,
            'message' => 'API token revoked successfully'
        ]);
    }

    /**
     * Authenticate using API token.
     */
    public function authenticate(Request $request): JsonResponse
    {
        $request->validate([
            'token' => 'required|string'
        ]);

        $user = ApiToken::findUserByToken($request->token);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or expired token'
            ], 401);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'user' => $user,
                'authenticated' => true
            ],
            'message' => 'Authentication successful'
        ]);
    }
}