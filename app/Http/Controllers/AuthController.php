<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    protected function targetRedirect(Request $request, string $fallback = '/')
    {
        $redirect = $request->input('redirect', $fallback);

        if (is_string($redirect) && str_starts_with($redirect, '/')) {
            return $redirect;
        }

        return $fallback;
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
        ]);

        $user = User::create([ 'name' => $data['name'], 'email' => $data['email'], 'password' => Hash::make($data['password']) ]);
        Auth::login($user);
        $redirect = $this->targetRedirect($request, '/');
        if ($user->is_admin) {
            return redirect()->intended('/admin');
        }
        return redirect()->intended($redirect);
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate(['email'=>'required|email','password'=>'required']);
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $user = Auth::user();
            $redirect = $this->targetRedirect($request, '/');
            if ($user && $user->is_admin) {
                return redirect()->intended('/admin');
            }
            return redirect()->intended($redirect);
        }
        return back()->withErrors(['email'=>'Login gagal']);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
