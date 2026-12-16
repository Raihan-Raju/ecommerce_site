<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    // Customer Registration
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20|unique:users,phone',
            'email' => 'nullable|email|max:191|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'] ?? null,
            'password' => Hash::make($validated['password']),
            'role' => 'user',
            'status' => 'active',
            'must_change_password' => false,
        ]);

        AuditLogService::log(
            'user.registered',
            'user',
            $user->id,
            'New customer registered',
            null,
            [
                'name' => $user->name,
                'phone' => $user->phone,
                'email' => $user->email,
                'role' => $user->role,
            ]
        );

        Auth::login($user);

        $request->session()->regenerate();

        return redirect()->intended('/')
            ->with('success', 'Registration successful!');
    }

    // Mobile Number Login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'phone' => 'required|string|max:20',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials)) {

            $user = Auth::user();

            // Block inactive accounts
            if ($user->status !== 'active') {
                Auth::logout();

                return back()
                    ->withErrors([
                        'phone' => 'Your account is inactive. Please contact support.',
                    ])
                    ->onlyInput('phone');
            }

            $request->session()->regenerate();

            // Force temporary password users to change password
            if ($user->must_change_password) {
                return redirect()->route('password.change');
            }

            // Staff Dashboard Redirect
            if (in_array($user->role, [
                'super_admin',
                'manager',
                'salesperson',
            ])) {
                return redirect()->route('admin.dashboard')
                    ->with('success', 'Welcome back!');
            }

            // Customer Redirect
            return redirect()->intended('/')
                ->with('success', 'Logged in successfully!');
        }

        return back()
            ->withErrors([
                'phone' => 'Invalid mobile number or password.',
            ])
            ->onlyInput('phone');
    }

    // Show Forgot Password Form
    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    // Send Password Reset Link
    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:191|exists:users,email',
        ]);

        $status = Password::sendResetLink(
            $request->only('email')
        );

        if ($status === Password::RESET_LINK_SENT) {
            return back()->with('success', __($status));
        }

        return back()->withErrors([
            'email' => __($status),
        ]);
    }

    // Show Reset Password Form
    public function showResetPassword(Request $request, $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->email,
        ]);
    }

    // Reset Password
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email|max:191',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $status = Password::reset(
            $request->only(
                'email',
                'password',
                'password_confirmation',
                'token'
            ),
            function ($user, $password) 
            {
                $user->password = Hash::make($password);
                $user->setRememberToken(Str::random(60));
                $user->must_change_password = false;
                $user->save();

                AuditLogService::log(
                    'password.reset',
                    'user',
                    $user->id,
                    'Password reset using email recovery',
                    null,
                    [
                        'password_reset' => true,
                        'must_change_password' => false,
                    ]
                );
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')
                ->with('success', 'Password reset successfully. Please login with your new password.');
        }

        return back()->withErrors([
            'email' => __($status),
        ]);
    }


    // Show Forced Password Change Form
    public function showPasswordChange()
    {
        if (!Auth::user()->must_change_password) {
            return redirect()->route('admin.dashboard');
        }

        return view('auth.change-password');
    }

    // Update Temporary Password
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors([
                'current_password' => 'Current password is incorrect.',
            ]);
        }

        $user->password = $request->password;
        $user->must_change_password = false;
        $user->setRememberToken(Str::random(60));
        $user->save();

        AuditLogService::log(
            'password.changed',
            'user',
            $user->id,
            'Temporary password changed by user',
            null,
            [
                'password_changed' => true,
                'must_change_password' => false,
            ]
        );

        return redirect()->route('admin.dashboard')
            ->with('success', 'Password changed successfully.');
    }


    // Logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')
            ->with('success', 'Logged out successfully!');
    }
}
