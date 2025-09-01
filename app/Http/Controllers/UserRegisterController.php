<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Laravel\Socialite\Facades\Socialite;

class UserRegisterController extends Controller
{
    // Handle manual form registration
    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);

        return redirect()->route('home')->with('success', 'Account created successfully!');
    }

    // Redirect to Google login page
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    // Handle Google callback
    public function handleGoogleCallback()
{
    try {
        $googleUser = Socialite::driver('google')->stateless()->user();

        // Check if user exists by email
        $user = User::where('email', $googleUser->getEmail())->first();

        if (!$user) {
            // Agar user nahi mila to create kar do
            $user = User::create([
                'name'     => $googleUser->getName(),
                'email'    => $googleUser->getEmail(),
                'password' => Hash::make(uniqid()), // random password
            ]);
        } else {
            // Optional: agar name empty hai to update
            if (!$user->name) {
                $user->update(['name' => $googleUser->getName()]);
            }
        }

        // Login kara do
        Auth::login($user);

        return redirect()->route('home')->with('success', 'Logged in with Google!');

    } catch (\Exception $e) {
        return redirect()->route('register')->with('error', 'Something went wrong, please try again.');
    }
}

}
