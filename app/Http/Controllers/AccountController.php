<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class AccountController extends Controller
{
    public function login(LoginRequest $r)
    {
        $r->authenticate();
        $r->session()->regenerate();

        return redirect()->intended('/admin');
    }

    public function logout(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();

        return redirect('/login');
    }

    public function profile(Request $r)
    {
        $u = $r->user();
        $data = $r->validate(['name' => 'required|string|max:100', 'email' => 'required|email|max:200|unique:users,email,'.$u->id, 'current_password' => 'required|current_password', 'password' => 'nullable|string|confirmed|min:12|max:72']);
        unset($data['current_password']);
        $u->update(array_filter($data, fn ($v) => $v !== null));

        return back()->with('status', 'Profile saved');
    }

    public function forgot(Request $r)
    {
        $email = $r->validate(['email' => 'required|email']);
        if (config('mail.default') !== 'array') {
            Password::sendResetLink($email);
        }

        return back()->with('status', 'If email delivery is enabled and the account exists, check your inbox.');
    }

    public function reset(Request $r)
    {
        $data = $r->validate(['token' => 'required|string', 'email' => 'required|email', 'password' => 'required|string|confirmed|min:12|max:72']);
        $status = Password::reset($data, function ($user, $password) {
            $user->forceFill(['password' => $password, 'remember_token' => Str::random(60)])->save();
        });

        return $status === Password::PASSWORD_RESET ? redirect('/login')->with('status', __($status)) : back()->withErrors(['email' => __($status)]);
    }
}
