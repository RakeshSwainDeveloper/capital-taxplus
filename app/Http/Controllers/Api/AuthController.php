<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendLoginOtpMail;
use App\Services\MSG91Service;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                // Must start with a capital letter, contain at least one number, and one special character
                'regex:/^(?=[A-Z])(?=.*\d)(?=.*[!@#$%^&*()_+\-=\[\]{};:\'"\\|,.<>\/?]).{8,}$/'
            ],
        ], [
            'email.unique' => 'This email address is already registered.',
            'password.regex' => 'Password must start with a capital letter, contain at least one number and one special character.',
            'password.confirmed' => 'Passwords do not match.',
            'email.email' => 'Please enter a valid email address.',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        // Create the user
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Redirect to login page with a success flash message
        return redirect()
            ->route('login')
            ->with('success', 'Registration successful! Please log in.');
    }

    public function sendOtp(Request $request)
    {
        $loginType = $request->input('login_type', 'email'); // default to email if not provided

        if ($loginType === 'email') {
            $validator = Validator::make($request->all(), [
                'email' => 'required|string|email|max:255',
            ], [
                'email.required' => 'Please enter your email address.',
                'email.email' => 'Please enter a valid email address.',
            ]);

            if ($validator->fails()) {
                return back()->withErrors($validator)->withInput()->with('login_type_flash', 'email');
            }

            $user = User::where('email', $request->email)->first();

            if (!$user) {
                // Auto-register via email
                $user = User::create([
                    'name' => 'User',
                    'email' => $request->email,
                    'password' => Hash::make(str()->random(16)),
                ]);
            }

            $identifier = $request->email;
        } else {
            $validator = Validator::make($request->all(), [
                'mobile' => 'required|string|digits:10',
            ], [
                'mobile.required' => 'Please enter your WhatsApp number.',
                'mobile.digits' => 'Please enter a valid 10-digit mobile number.',
            ]);

            if ($validator->fails()) {
                return back()->withErrors($validator)->withInput()->with('login_type_flash', 'mobile');
            }

            // Look up by email column since we store mobile there for mobile registrations to satisfy NOT NULL constraints
            $user = User::where('email', $request->mobile)->first();

            if (!$user) {
                // Auto-register via mobile (store mobile in both email and mobile to satisfy DB constraints)
                $user = User::create([
                    'name' => 'User',
                    'email' => $request->mobile,
                    'mobile' => $request->mobile,
                    'password' => Hash::make(str()->random(16)),
                ]);
            }

            $identifier = $request->mobile;
        }

        // Generate 6-digit OTP
        $otp = rand(100000, 999999);

        // Store OTP in session with 5-minute expiry
        $request->session()->put('otp', $otp);
        $request->session()->put('otp_identifier', $identifier);
        $request->session()->put('auth_login_type', $loginType);
        $request->session()->put('otp_expires_at', now()->addMinutes(5));

        // Actually send the OTP via the appropriate channel
        if ($loginType === 'email') {
            try {
                Mail::to($identifier)->send(new SendLoginOtpMail($otp));
            } catch (\Exception $e) {
                \Log::error('Failed to send OTP email: ' . $e->getMessage());
                return back()->withErrors(['email' => 'Failed to send OTP email. Please try again.'])->withInput()->with('login_type_flash', 'email');
            }
        } elseif ($loginType === 'mobile') {
            try {
                MSG91Service::sendWhatsAppOtp($identifier, (string) $otp);
            } catch (\Exception $e) {
                \Log::error('Failed to send WhatsApp OTP: ' . $e->getMessage());
                return back()->withErrors(['mobile' => 'Failed to send WhatsApp OTP. Please try again.'])->withInput()->with('login_type_flash', 'mobile');
            }
        }

        return redirect()->route('login')
            ->with('otp_sent', true)
            ->with('login_type_flash', $loginType)
            ->with($loginType . '_flash', $identifier);
    }

    public function verifyOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'otp' => 'required|string|digits:6',
        ], [
            'otp.required' => 'Please enter the OTP.',
            'otp.digits' => 'OTP must be 6 digits.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $sessionOtp = $request->session()->get('otp');
        $sessionIdentifier = $request->session()->get('otp_identifier');
        $loginType = $request->session()->get('auth_login_type');
        $expiresAt = $request->session()->get('otp_expires_at');

        // Check if OTP session exists
        if (!$sessionOtp || !$sessionIdentifier || !$expiresAt || !$loginType) {
            return redirect()->route('login')->withErrors([
                'otp' => 'Session expired. Please request a new OTP.',
            ]);
        }

        // Check if OTP has expired
        if (now()->greaterThan($expiresAt)) {
            $request->session()->forget(['otp', 'otp_identifier', 'auth_login_type', 'otp_expires_at']);
            return redirect()->route('login')->withErrors([
                'otp' => 'OTP has expired. Please request a new one.',
            ]);
        }

        // Verify OTP
        if ((string) $sessionOtp !== (string) $request->otp) {
            return back()->withErrors([
                'otp' => 'Invalid OTP. Please try again.',
            ])->with('otp_sent', true)
              ->with('login_type_flash', $loginType)
              ->with($loginType . '_flash', $sessionIdentifier);
        }

        // OTP matched — log in the user based on login type
        $user = User::where('email', $sessionIdentifier)->first();

        if (!$user) {
            return redirect()->route('login')->withErrors([
                $loginType => 'User not found.',
            ]);
        }

        Auth::login($user);
        $request->session()->regenerate();

        // Clear OTP data from session
        $request->session()->forget(['otp', 'otp_identifier', 'auth_login_type', 'otp_expires_at']);

        return redirect()->intended(route('user.home'));
    }

    public function logout(Request $request)
    {
        // Logout the user
        Auth::guard('web')->logout();

        // Invalidate the session
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Redirect to home page
        return redirect()->route('user.home');
    }

    //login page
    public function showLoginForm()
    {
        return view('user.login');
    }

    //registration page
    public function showRegisterForm()
    {
        return view('user.register');
    }
}
