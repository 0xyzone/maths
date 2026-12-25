<?php

namespace App\Http\Controllers;

use App\Models\School;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class UnifiedLoginController extends Controller
{
    public function show(): View|RedirectResponse
    {
        $webUser = Auth::guard('web')->user();
        if ($webUser instanceof User && $webUser->hasAnyRole(['super_admin', 'admin', 'security'])) {
            return redirect($webUser->hasAnyRole(['super_admin', 'admin']) ? '/portal' : '/portal/ticket-scanner');
        }

        if (Auth::guard('school')->check()) {
            return redirect('/school');
        }

        return view('auth.login');
    }

    public function authenticate(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');

        // 1. Check Admin / Portal users (web guard) first
        $user = User::query()->where('email', $credentials['email'])->first();
        if ($user instanceof User && Hash::check($credentials['password'], (string) $user->password)) {
            if (! $user->hasAnyRole(['super_admin', 'admin', 'security'])) {
                throw ValidationException::withMessages([
                    'email' => 'Your account does not have portal access.',
                ]);
            }

            Auth::guard('school')->logout();
            Auth::guard('web')->login($user, $remember);
            $request->session()->regenerate();

            $target = $user->hasAnyRole(['super_admin', 'admin']) ? '/portal' : '/portal/ticket-scanner';

            return redirect()->intended($target);
        }

        // 2. Check School accounts (school guard)
        $school = School::query()->where('email', $credentials['email'])->first();
        if ($school instanceof School && filled($school->password) && Hash::check($credentials['password'], (string) $school->password)) {
            if ($school->status === School::STATUS_PENDING_VERIFICATION) {
                throw ValidationException::withMessages([
                    'email' => 'Please verify your school email address before signing in.',
                ]);
            }

            if ($school->status === School::STATUS_PENDING_APPROVAL) {
                throw ValidationException::withMessages([
                    'email' => 'Your school registration is pending administrator approval.',
                ]);
            }

            if ($school->status === School::STATUS_REJECTED) {
                throw ValidationException::withMessages([
                    'email' => 'Your school registration was rejected. Please contact the administrator.',
                ]);
            }

            if (! $school->is_active) {
                throw ValidationException::withMessages([
                    'email' => 'School portal login is currently inactive for this account.',
                ]);
            }

            Auth::guard('web')->logout();
            Auth::guard('school')->login($school, $remember);
            $request->session()->regenerate();

            return redirect()->intended('/school');
        }

        throw ValidationException::withMessages([
            'email' => __('auth.failed'),
        ]);
    }
}
