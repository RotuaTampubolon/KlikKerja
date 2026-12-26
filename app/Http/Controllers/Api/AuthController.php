<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    private const MASA_BERLAKU_HARI = 30;

    // Syaratnya sama dengan login web: kata sandi benar, email terverifikasi, akun tidak diblokir.
    public function login(LoginRequest $request): JsonResponse
    {
        $credentials = $request->only('email', 'password');

        abort_unless(Auth::guard('web')->validate($credentials), 401, 'Email atau kata sandi salah.');

        $user = User::where('email', $credentials['email'])->firstOrFail();

        abort_if($user->email_verified_at === null, 403, 'Email belum diverifikasi.');

        $restriction = $user->currentRestriction();
        abort_if($restriction !== null, 403, (string) $restriction?->blockedMessage());

        $token = $user->createToken('api', ['*'], now()->addDays(self::MASA_BERLAKU_HARI));

        return response()->json(['data' => [
            'token' => $token->plainTextToken,
            'token_type' => 'Bearer',
            'expires_at' => $token->accessToken->expires_at->toIso8601String(),
            'user' => new UserResource($user),
        ]]);
    }

    public function me(Request $request): UserResource
    {
        return new UserResource($request->user());
    }

    // Hanya token yang sedang dipakai yang dihapus; perangkat lain tetap masuk.
    public function logout(Request $request): Response
    {
        $request->user()->currentAccessToken()->delete();

        return response()->noContent();
    }
}
