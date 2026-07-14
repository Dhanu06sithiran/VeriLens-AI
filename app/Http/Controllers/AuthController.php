<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use App\Models\User;
use App\Mail\OtpVerificationMail;
use Carbon\Carbon;

class AuthController extends Controller
{
    // -------------------------------------------------------------------------
    // Login
    // -------------------------------------------------------------------------

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Check if the user exists and is unverified before attempting login
        $user = User::where('email', $credentials['email'])->first();

        if ($user && $user->verification_status !== 'verified') {
            return back()->withErrors([
                'email' => 'Your email address has not been verified. Please check your inbox for the OTP or register again.',
            ])->onlyInput('email');
        }

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            // Redirect all users to the home page after login
            return redirect('/');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    // -------------------------------------------------------------------------
    // Register — Step 1: Validate → Generate OTP → Email → Redirect
    // -------------------------------------------------------------------------

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'                  => ['required', 'string', 'max:255'],
            'username'              => ['required', 'string', 'max:50', 'alpha_dash', 'unique:users,username'],
            'email'                 => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone'                 => ['required', 'string', 'max:20'],
            'password'              => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        // Generate a 6-digit OTP
        $otp    = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $expiry = Carbon::now()->addMinutes(5);

        // Store registration data and OTP (hashed) in session — user is NOT saved yet
        $request->session()->put('pending_registration', [
            'name'     => $request->name,
            'username' => $request->username,
            'email'    => $request->email,
            'phone'    => $request->phone,
            'password' => Hash::make($request->password),
            'otp_hash' => Hash::make($otp),
            'otp_expires_at' => $expiry->toDateTimeString(),
            'otp_attempts'   => 0,
        ]);

        // Send OTP email
        try {
            Mail::to($request->email)->send(new OtpVerificationMail($otp, $request->name));
        } catch (\Exception $e) {
            // Log the error but don't expose details to the user
            \Log::error('OTP mail send failed: ' . $e->getMessage());
        }

        return redirect()->route('verify.email')
            ->with('status', 'Verification email sent successfully! Please check your inbox.');
    }

    // -------------------------------------------------------------------------
    // Email Verification — Step 2: Show OTP page
    // -------------------------------------------------------------------------

    public function showVerifyEmail(Request $request)
    {
        // If there is no pending registration in session, redirect to register
        if (!$request->session()->has('pending_registration')) {
            return redirect()->route('register')
                ->withErrors(['email' => 'No pending registration found. Please register first.']);
        }

        return view('auth.verify-email');
    }

    // -------------------------------------------------------------------------
    // OTP Verification — AJAX endpoint
    // -------------------------------------------------------------------------

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => ['required', 'digits:6'],
        ]);

        $pending = $request->session()->get('pending_registration');

        if (!$pending) {
            return response()->json([
                'success' => false,
                'message' => 'Session expired. Please register again.',
                'redirect' => route('register'),
            ], 422);
        }

        // Check attempt limit (max 5)
        if (($pending['otp_attempts'] ?? 0) >= 5) {
            $request->session()->forget('pending_registration');
            return response()->json([
                'success' => false,
                'message' => 'Too many failed attempts. Please register again.',
                'redirect' => route('register'),
            ], 429);
        }

        // Check OTP expiry
        if (Carbon::now()->isAfter(Carbon::parse($pending['otp_expires_at']))) {
            return response()->json([
                'success' => false,
                'message' => 'OTP has expired. Please request a new OTP.',
                'expired' => true,
            ], 422);
        }

        // Verify OTP against hash
        if (!Hash::check($request->otp, $pending['otp_hash'])) {
            // Increment attempts
            $pending['otp_attempts'] = ($pending['otp_attempts'] ?? 0) + 1;
            $request->session()->put('pending_registration', $pending);

            $remaining = 5 - $pending['otp_attempts'];
            return response()->json([
                'success' => false,
                'message' => "Invalid OTP. Please try again. ({$remaining} attempt(s) remaining)",
            ], 422);
        }

        // OTP is correct — create and activate the user
        $user = User::create([
            'name'                => $pending['name'],
            'username'            => $pending['username'],
            'email'               => $pending['email'],
            'phone'               => $pending['phone'],
            'password'            => $pending['password'],
            'role'                => 'user',
            'email_verified_at'   => Carbon::now(),
            'verification_status' => 'verified',
        ]);

        // Clear session
        $request->session()->forget('pending_registration');
        $request->session()->forget('otp_last_sent_at');

        return response()->json([
            'success'  => true,
            'message'  => 'Email verified successfully! Your account is now active.',
            'redirect' => route('email.verified'),
        ]);
    }

    // -------------------------------------------------------------------------
    // Resend OTP — AJAX endpoint (60-second cooldown)
    // -------------------------------------------------------------------------

    public function resendOtp(Request $request)
    {
        $pending = $request->session()->get('pending_registration');

        if (!$pending) {
            return response()->json([
                'success' => false,
                'message' => 'Session expired. Please register again.',
                'redirect' => route('register'),
            ], 422);
        }

        // Enforce 60-second cooldown
        $lastSent = $request->session()->get('otp_last_sent_at');
        if ($lastSent && Carbon::now()->diffInSeconds(Carbon::parse($lastSent)) < 60) {
            $wait = 60 - Carbon::now()->diffInSeconds(Carbon::parse($lastSent));
            return response()->json([
                'success' => false,
                'message' => "Please wait {$wait} more second(s) before requesting a new OTP.",
            ], 429);
        }

        // Generate a fresh OTP
        $otp    = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $expiry = Carbon::now()->addMinutes(5);

        // Reset attempts and update OTP in session
        $pending['otp_hash']      = Hash::make($otp);
        $pending['otp_expires_at'] = $expiry->toDateTimeString();
        $pending['otp_attempts']   = 0;
        $request->session()->put('pending_registration', $pending);
        $request->session()->put('otp_last_sent_at', Carbon::now()->toDateTimeString());

        // Send new OTP email
        try {
            Mail::to($pending['email'])->send(new OtpVerificationMail($otp, $pending['name']));
        } catch (\Exception $e) {
            \Log::error('OTP resend failed: ' . $e->getMessage());
        }

        return response()->json([
            'success' => true,
            'message' => 'A new OTP has been sent to your email address.',
        ]);
    }

    // -------------------------------------------------------------------------
    // Logout
    // -------------------------------------------------------------------------

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
