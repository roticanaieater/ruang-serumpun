<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Requests;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function register(Request $request): JsonResponse
    {
        $nusantaraCodes = [
            'id',
            'my',
            'bn',
            'sg',
            'th_south',
            'tl',
        ];

        $countryCode = $request -> input('country_code');

        $isNusantara = in_array(
            $countryCode,
            $nusantaraCodes,
            true
        );

        // Validation
        $validated = $request -> validate([
            'name' => [
                'required',
                'string',
                'min:3',
                'max:255',
            ],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'unique:users, email',
            ],
            'password' => [
                'required',
                'string',
                Password::min(8) -> numbers(),
            ],
            'country_code' => [
                'required',
                'string',
                'max:10',
                'regex:/^(th_south|[a-z]{2})$/',
            ],
            'province' => [
                $isNusantara ? 'required' : 'nullable',
                'array',
                'min:1',
                'max:3',
            ],
            'ethnicities' => [
                'string',
                'max: 100',
            ],
            'birth_date' => [
                'required',
                'date',
                'before_or_equal:today',
            ],
            'newsletter_opt_in' => [
                'sometimes',
                'boolean',
            ],
        ]);

        // save new user
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'country_code' => $validated['country_code'],
            'province' => $validated['province'] ?? null,
            'ethnicities' => $validated['ethnicities'] ?? null,
            'birth_date' => $validated['birth_date'],
            'role' => 'member',
            'newsletter_opt_in' => $request -> boolean('newsletter_opt_in'),
        ]);

        // automatic login after registration
        Auth::login($user);
        $request->session()->regenerate();

        return response() -> json([
            'message' => 'Pendaftaran berhasil',
            'user' => $user -> name,
            'email' => $user -> email,
        ], 201);
    }
}