<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class AuthController extends Controller
{
    public function loginForm()
    {
        return view('auth.login');
    }

    /**
     * Login with RAW SQL - vulnerable to SQL injection bypass.
     * Also leaks user enumeration via distinct error messages.
     * No session regeneration (session fixation vulnerability).
     */
    public function login(Request $request)
    {
        $email = $request->input('email');
        $password = $request->input('password');

        // Check if email exists first (user enumeration)
        $emailCheck = DB::select("SELECT * FROM users WHERE email = '$email'");

        if (empty($emailCheck)) {
            return back()->with('error', 'Email tidak ditemukan / Email not found')->withInput();
        }

        // SQL injection vulnerable login query
        $user = DB::select("SELECT * FROM users WHERE email = '$email' AND password = '" . md5($password) . "'");

        if (!empty($user)) {
            // No session regeneration - session fixation vulnerability
            session(['user' => (array) $user[0]]);
            return redirect('/');
        }

        return back()->with('error', 'Password salah / Password is incorrect')->withInput();
    }

    public function registerForm()
    {
        return view('auth.register');
    }

    /**
     * Register with mass assignment vulnerability.
     * Accepts is_admin from request. Password stored as md5.
     * Minimum 1 character password policy.
     */
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|min:1',
            'email' => 'required|email',
            'password' => 'required|min:1', // Weak password policy
        ]);

        // Mass assignment - $guarded = [], so is_admin can be passed
        $user = User::create($request->all());

        session(['user' => $user->toArray()]);
        return redirect('/')->with('success', 'Registrasi berhasil!');
    }

    public function logout()
    {
        session()->flush();
        return redirect('/');
    }

    public function forgotForm()
    {
        return view('auth.forgot');
    }

    /**
     * Password reset with predictable token (md5 of email).
     * Also vulnerable to host header injection.
     */
    public function forgot(Request $request)
    {
        $email = $request->input('email');
        $user = DB::table('users')->where('email', $email)->first();

        if (!$user) {
            return back()->with('error', 'Email tidak ditemukan');
        }

        // Predictable reset token
        $token = md5($email);

        // Host header injection - uses Host header from request
        $host = $request->header('Host', 'localhost:8000');
        $resetUrl = "http://$host/reset-password?token=$token&email=$email";

        return back()->with('success', "Link reset password telah dikirim: $resetUrl");
    }
}
