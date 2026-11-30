<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function index()
    {
        return view('glam', ['loggedIn' => (bool) session('glam_open')]);
    }

    public function login(Request $request): JsonResponse
    {
        $password = (string) $request->input('password', '');

        $expected = (string) config('glam.password');

        if ($expected === '') {
            return response()->json(['message' => 'GLAM_PASSWORD belum diatur di server'], 503);
        }

        if (! hash_equals($expected, $password)) {
            return response()->json(['message' => 'Password salah'], 422);
        }

        $request->session()->regenerate();
        $request->session()->put('glam_open', true);

        return response()->json(['ok' => true]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->session()->forget('glam_open');
        $request->session()->regenerate();

        return response()->json(['ok' => true]);
    }
}
