<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;
use Inertia\Inertia;
use Inertia\Response;

class AccountController extends Controller
{
    public function show(Request $request): Response
    {
        $u = $request->user();

        return Inertia::render('Admin/Account', [
            'recoveryRemaining' => count($u->two_factor_recovery_codes ?? []),
            'passwordChanged' => $u->password_changed_at?->toIso8601String(),
            'networks' => $u->trustedNetworks()->active()->get(['cidr', 'label']),
        ]);
    }

    public function updatePassword(Request $request, AuditLogger $audit): RedirectResponse
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', 'different:current_password', Password::min(config('hri.security.password_min_length'))->letters()->mixedCase()->numbers()->symbols()->uncompromised()],
        ]);
        $u = $request->user();
        $u->forceFill(['password' => $request->input('password'), 'password_changed_at' => now()])->save();
        // End every other session for this account.
        DB::table('sessions')->where('user_id', $u->id)->where('id', '!=', $request->session()->getId())->delete();
        $request->session()->regenerate();
        $audit->log('auth.password_changed', $u);

        return back()->with('success', 'Password changed. Your other sessions have been signed out.');
    }
}
