<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function __construct(private readonly AuditLogger $audit) {}

    public function index(): Response
    {
        return Inertia::render('Admin/Users/Index', [
            'users' => User::with('roles:id,name')->orderBy('name')->get()->map(fn (User $u) => [
                'id' => $u->id, 'name' => $u->name, 'email' => $u->email, 'roles' => $u->roles->pluck('name'),
                'active' => $u->is_active, 'twoFactor' => $u->hasTwoFactorEnabled(), 'locked' => $u->isLocked(),
                'lastLogin' => $u->last_login_at?->toIso8601String(), 'lastIp' => $u->last_login_ip,
            ]),
            'roles' => Role::orderBy('name')->pluck('name'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'roles' => ['array'], 'roles.*' => ['exists:roles,name'],
        ]);
        // A random password is set; the user must reset it via the e-mailed link and then enrol 2FA.
        $user = User::create(['name' => $data['name'], 'email' => strtolower($data['email']), 'password' => Str::password(32)]);
        $user->syncRoles($data['roles'] ?? []);
        \Illuminate\Support\Facades\Password::broker()->sendResetLink(['email' => $user->email]);
        $this->audit->log('users.created', $user, null, ['email' => $user->email, 'roles' => $data['roles'] ?? []]);

        return back()->with('success', 'Account created. An e-mail has been sent to set a password.');
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'roles' => ['array'], 'roles.*' => ['exists:roles,name'],
            'active' => ['boolean'],
        ]);
        abort_if($user->is($request->user()) && ! in_array('super-admin', $data['roles'] ?? [], true) && $user->hasRole('super-admin'), 422, 'You cannot remove your own super-admin role.');
        $old = ['roles' => $user->getRoleNames()->all(), 'active' => $user->is_active];
        $user->syncRoles($data['roles'] ?? []);
        $user->forceFill(['is_active' => $data['active'] ?? true])->save();
        if (! $user->is_active) {
            DB::table('sessions')->where('user_id', $user->id)->delete();
        }
        $this->audit->log('users.updated', $user, $old, ['roles' => $data['roles'] ?? [], 'active' => $user->is_active]);

        return back()->with('success', 'User updated.');
    }

    public function unlock(User $user): RedirectResponse
    {
        $user->forceFill(['locked_until' => null, 'failed_logins' => 0])->save();
        $this->audit->log('users.unlocked', $user);

        return back()->with('success', 'Account unlocked.');
    }

    /** Forces re-enrolment (lost phone). Ends all of the user's sessions. */
    public function resetTwoFactor(Request $request, User $user): RedirectResponse
    {
        $request->validate(['reason' => ['required', 'string', 'min:10', 'max:500']]);
        $user->forceFill(['two_factor_secret' => null, 'two_factor_confirmed_at' => null, 'two_factor_recovery_codes' => null])->save();
        DB::table('sessions')->where('user_id', $user->id)->delete();
        $this->audit->log('users.2fa_reset', $user, null, ['reason' => $request->input('reason')]);

        return back()->with('success', 'Two-factor authentication reset. The user must enrol again at next sign-in.');
    }
}
