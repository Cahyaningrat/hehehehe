<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\SocialAuthService;
use Illuminate\Http\Request;

class OAuthController extends Controller
{
    protected $socialAuthService;

    public function __construct(SocialAuthService $socialAuthService)
    {
        $this->socialAuthService = $socialAuthService;
    }

    public function redirect($provider)
    {
        $url = $this->socialAuthService->getRedirectUrl($provider);

        return response()->json([
            'success' => true,
            'redirect_url' => $url
        ]);
    }

    public function callback(Request $request, $provider)
    {
        $request->validate(['code' => 'required']);

        $user = $this->socialAuthService->handleCallback($provider, $request->code);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Authentication failed'
            ], 401);
        }

        $token = $user->createToken($request->userAgent())->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login successful',
            'user' => $user,
            'token' => $token
        ]);
    }

    public function connect(Request $request, $provider)
    {
        $request->validate(['code' => 'required']);

        $account = $this->socialAuthService->connectAccount(
            $request->user(),
            $provider,
            $request->code
        );

        return response()->json([
            'success' => true,
            'message' => 'Account connected successfully',
            'account' => $account
        ]);
    }

    public function disconnect(Request $request, $provider)
    {
        $this->socialAuthService->disconnectAccount($request->user(), $provider);

        return response()->json([
            'success' => true,
            'message' => 'Account disconnected successfully'
        ]);
    }

    public function accounts(Request $request)
    {
        $accounts = $this->socialAuthService->getConnectedAccounts($request->user());

        return response()->json([
            'success' => true,
            'accounts' => $accounts
        ]);
    }
}