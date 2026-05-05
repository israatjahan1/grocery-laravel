<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\PasswordResetOtp;
use App\Mail\OtpMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return $this->redirectByRole(Auth::user());
        }

        return back()->withErrors([
            'email' => 'Invalid email or password.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed'
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'user'
        ]);

        Auth::login($user);
        return redirect()->route('dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }

    // ==================== FORGOT PASSWORD (OTP via SMTP) ====================

    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    public function sendOtp(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|exists:users,email'
        ], [
            'email.exists' => 'No account found with this email address.'
        ]);

        $otp = (string) random_int(100000, 999999);

        DB::table('password_reset_otps')->insert([
            'email' => $validated['email'],
            'otp' => $otp,
            'expires_at' => Carbon::now()->addMinutes(10),
            'used' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $user = User::where('email', $validated['email'])->first();

        try {
            Mail::to($validated['email'])->send(new OtpMail($otp, $user->name ?? 'User'));
        } catch (\Throwable $e) {
            return back()->withErrors(['email' => 'Could not send OTP email. Please verify SMTP settings. (' . $e->getMessage() . ')'])->withInput();
        }

        return redirect()->route('password.verify-otp')->with([
            'success' => 'OTP sent to your email. Check inbox/spam.',
            'reset_email' => $validated['email'],
        ])->withCookie(cookie('reset_email', $validated['email'], 15));
    }

    public function showVerifyOtp(Request $request)
    {
        $email = session('reset_email') ?? $request->cookie('reset_email');
        if (!$email) {
            return redirect()->route('password.forgot');
        }
        return view('auth.verify-otp', ['email' => $email]);
    }

    public function verifyOtp(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'otp' => 'required|digits:6',
        ]);

        $record = DB::table('password_reset_otps')
            ->where('email', $validated['email'])
            ->where('otp', $validated['otp'])
            ->where('used', false)
            ->where('expires_at', '>', Carbon::now())
            ->orderByDesc('id')
            ->first();

        if (!$record) {
            return back()->withErrors(['otp' => 'Invalid or expired OTP.'])->withInput();
        }

        return redirect()->route('password.reset-form')->with([
            'reset_email' => $validated['email'],
            'reset_otp' => $validated['otp'],
        ])->withCookie(cookie('reset_email', $validated['email'], 15))
          ->withCookie(cookie('reset_otp', $validated['otp'], 15));
    }

    public function showResetForm(Request $request)
    {
        $email = session('reset_email') ?? $request->cookie('reset_email');
        $otp = session('reset_otp') ?? $request->cookie('reset_otp');
        if (!$email || !$otp) {
            return redirect()->route('password.forgot');
        }
        return view('auth.reset-password', ['email' => $email, 'otp' => $otp]);
    }

    public function resetPassword(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'otp' => 'required|digits:6',
            'password' => 'required|min:6|confirmed',
        ]);

        $record = DB::table('password_reset_otps')
            ->where('email', $validated['email'])
            ->where('otp', $validated['otp'])
            ->where('used', false)
            ->where('expires_at', '>', Carbon::now())
            ->orderByDesc('id')
            ->first();

        if (!$record) {
            return redirect()->route('password.forgot')
                ->withErrors(['otp' => 'OTP expired. Please request a new one.']);
        }

        $user = User::where('email', $validated['email'])->first();
        $user->password = Hash::make($validated['password']);
        $user->save();

        DB::table('password_reset_otps')->where('id', $record->id)->update(['used' => true, 'updated_at' => now()]);

        return redirect()->route('login')
            ->with('success', 'Password reset successfully. Please login with your new password.')
            ->withoutCookie('reset_email')
            ->withoutCookie('reset_otp');
    }

    // ==================== CHANGE PASSWORD (Authenticated) ====================

    public function showChangePassword()
    {
        return view('auth.change-password');
    }

    public function changePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $user->password = Hash::make($validated['new_password']);
        $user->save();

        return back()->with('success', 'Password changed successfully.');
    }

    // ==================== HELPERS ====================

    private function redirectByRole(User $user)
    {
        if ($user->role === 'super_admin' || $user->role === 'shop_admin') {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->intended(route('dashboard'));
    }
}
