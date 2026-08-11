<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function login(LoginRequest $request): JsonResponse|RedirectResponse
    {
        $user = User::where('email', $request->validated('email'))->first();

        if (! $user || ! Hash::check($request->validated('password'), $user->password)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Identifiants invalides.',
                ], Response::HTTP_UNAUTHORIZED);
            }

            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Identifiants invalides.']);
        }

        if ($request->expectsJson()) {
            $token = $user->createToken('auth_token')->plainTextToken;

            return (new UserResource($user))
                ->additional(['token' => $token])
                ->response()
                ->setStatusCode(Response::HTTP_OK);
        }

        Auth::login($user, $request->boolean('remember'));

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function register(RegisterRequest $request): JsonResponse|RedirectResponse
    {
        $user = User::create($request->validated());

        if ($request->expectsJson()) {
            $token = $user->createToken('auth_token')->plainTextToken;

            return (new UserResource($user))
                ->additional(['token' => $token])
                ->response()
                ->setStatusCode(Response::HTTP_CREATED);
        }

        Auth::login($user);

        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    public function logout(Request $request): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson()) {
            $request->user()->currentAccessToken()->delete();

            return response()->json(null, Response::HTTP_NO_CONTENT);
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
