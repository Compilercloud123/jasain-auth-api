<?php

namespace App\Http\Controllers;

use App\Models\User;
use Firebase\JWT\JWT;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['error' => 'Invalid credentials'], 401);
        }

        if ($user->status !== 'active') {
            return response()->json(['error' => 'Account inactive'], 403);
        }

        $privateKey = getenv('JWT_PRIVATE_KEY');
        $now = time();

        $payload = [
            'sub' => (string) $user->id,
            'tid' => $user->tenant_id,
            'role' => $user->role,
            'perms' => $user->getPermissionNames(),
            'pv' => $user->permission_version,
            'iss' => getenv('JWT_ISSUER') ?: 'https://tpgpla2i53.execute-api.ap-southeast-3.amazonaws.com',
            'aud' => 'jasain-app',
            'iat' => $now,
            'exp' => $now + 900,
        ];

        $token = JWT::encode($payload, $privateKey, 'RS256');

        return response()->json([
            'access_token' => $token,
            'token_type' => 'Bearer',
            'expires_in' => 900,
        ]);
    }

    public function jwks()
    {
        $publicKeyPem = getenv('JWT_PUBLIC_KEY');

        $keyDetails = openssl_pkey_get_details(openssl_pkey_get_public($publicKeyPem));

        $jwk = [
            'kty' => 'RSA',
            'use' => 'sig',
            'alg' => 'RS256',
            'kid' => 'jasain-auth-key-1',
            'n' => $this->base64UrlEncode($keyDetails['rsa']['n']),
            'e' => $this->base64UrlEncode($keyDetails['rsa']['e']),
        ];

        return response()->json(['keys' => [$jwk]]);
    }

    private function base64UrlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }
}