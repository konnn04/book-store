<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Otp;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CustomerAuthController extends Controller
{
    /**
     * Show customer login form
     */
    public function showLoginForm()
    {
        return view('auth.customer-login');
    }

    /**
     * Handle customer login (send OTP)
     */
    public function login(Request $request)
    {
        $request->validate(['phone' => 'required|string']);

        $user = User::where('phone', $request->phone)->first();
        
        // If user doesn't exist or is not a customer, return error
        if (!$user) {
            return back()->withErrors(['phone' => 'Phone number not registered. Please register first.']);
        }

        if (!$user->isCustomer()) {
            return back()->withErrors(['phone' => 'This phone number is not registered as a customer.']);
        }

        // Generate OTP
        $otp = 123456;
        
        // Store OTP in database
        Otp::updateOrCreate(
            ['phone' => $request->phone],
            [
                'code' => $otp,
                'is_used' => false,
                'created_at' => now(),
            ]
        );

        // Store phone in session for OTP verification
        session(['otp_phone' => $request->phone]);

        return redirect()->route('customer.verify-otp')->with('success', 'OTP has been sent to your phone.');
    }

    /**
     * Show customer register form
     */
    public function showRegisterForm()
    {
        return view('auth.customer-register');
    }

    /**
     * Handle customer registration
     */
    public function register(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'phone' => 'required|string|unique:users',
        ]);

        // Get Customer role
        $customerRole = Role::where('name', 'Customer')->first();
        
        if (!$customerRole) {
            return back()->withErrors(['error' => 'Customer role not found.']);
        }

        // Create user
        $user = User::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'phone' => $request->phone,
            'email' => $request->phone . '@temp.com', // Temporary email
            'role_id' => $customerRole->id,
        ]);

        // Generate OTP
        $otp = 123456;
        
        // Store OTP in database
        Otp::updateOrCreate(
            ['phone' => $request->phone],
            [
                'code' => $otp,
                'is_used' => false,
                'created_at' => now(),
            ]
        );

        // TODO: Send SMS OTP here
        Log::info("OTP for {$request->phone}: {$otp}");

        // Store phone in session for OTP verification
        session(['otp_phone' => $request->phone]);

        return redirect()->route('customer.verify-otp')->with('success', 'OTP has been sent to your phone.');
    }

    /**
     * Show OTP verification form
     */
    public function showVerifyOtpForm()
    {
        if (!session('otp_phone')) {
            return redirect()->route('customer.login');
        }

        return view('auth.verify-otp');
    }

    /**
     * Verify OTP and login user
     */
    public function verifyOtp(Request $request)
    {
        $request->validate(['otp' => 'required|string']);
        
        $phone = session('otp_phone');

        if (!$phone) {
            return redirect()->route('customer.login')->withErrors(['error' => 'Session expired.']);
        }

        // Find OTP
        $otpRecord = Otp::where('phone', $phone)
            ->where('code', $request->otp)
            ->where('is_used', false)
            ->first();

        if (!$otpRecord) {
            return back()->withErrors(['otp' => 'Invalid OTP code.']);
        }

        // Check if OTP is expired
        if ($otpRecord->isExpired()) {
            return back()->withErrors(['otp' => 'OTP has expired. Please request a new one.']);
        }

        // Mark OTP as used
        $otpRecord->markAsUsed();

        // Login user
        $user = User::where('phone', $phone)->first();
        Auth::login($user);

        // Clear session
        session()->forget('otp_phone');

        return redirect('/')->with('success', 'Login successful!');
    }
}
