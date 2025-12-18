<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AuthTestController extends Controller
{
    public function index()
    {
        return view('auth.index');
    }

    public function callback(Request $request)
    {
        $code = $request->query('code');

        $response = Http::asForm()->post(env('KEYCLOAK_BASE_URL') . '/realms/' . env('KEYCLOAK_REALM') . '/protocol/openid-connect/token', [
            'grant_type' => 'authorization_code',
            'client_id' => env('KEYCLOAK_CLIENT_ID'),
            'client_secret' => env('KEYCLOAK_CLIENT_SECRET'),
            'code' => $code,
            'redirect_uri' => env('KEYCLOAK_REDIRECT_URI'),
        ]);

        return view('auth.index', [
            'token' => $response->json(),
            'flow' => 'authorization_code',
        ]);

        // Для Implicit Flow токен знаходиться в фрагменті URL після #
        $accessToken = null;
        
        // Перевіряємо наявність токену у фрагменті URL
        if ($request->has('access_token')) {
            $accessToken = $request->query('access_token');
        }

        // Якщо токен знайдено, то передаємо його на фронт
        if ($accessToken) {
            return view('auth.index', [
                'token' => [
                    'access_token' => $accessToken,
                    'token_type' => 'bearer',
                ],
                'flow' => 'implicit',
            ]);
        }

        // Якщо токен не знайдений, показуємо помилку
        return response()->json(['error' => 'No access token found in the URL.'], 400);
    }

    public function getToken(Request $request)
    {
        $flow = $request->input('flow');
        $url = env('KEYCLOAK_BASE_URL') . '/realms/' . env('KEYCLOAK_REALM') . '/protocol/openid-connect/token';

        switch ($flow) {
            case 'password':
                $response = Http::asForm()->post($url, [
                    'grant_type' => 'password',
                    'client_id' => env('KEYCLOAK_CLIENT_ID'),
                    'client_secret' => env('KEYCLOAK_CLIENT_SECRET'),
                    'username' => 'monster',
                    'password' => '123',
                ]);
                break;

            case 'client_credentials':
                $response = Http::asForm()->post($url, [
                    'grant_type' => 'client_credentials',
                    'client_id' => env('KEYCLOAK_CLIENT_ID'),
                    'client_secret' => env('KEYCLOAK_CLIENT_SECRET'),
                ]);
                break;

            default:
                return response()->json(['error' => 'Unknown flow'], 400);
        }

        return response()->json([
            'token' => $response->json(),
            'flow' => $flow,
        ]);
    }
}