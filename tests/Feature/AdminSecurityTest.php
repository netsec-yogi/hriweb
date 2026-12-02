<?php

namespace Tests\Feature;

use App\Models\LoginEvent;
use App\Models\TrustedNetwork;
use App\Models\User;
use App\Services\TwoFactorService;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Routing\Middleware\ThrottleRequests;
use PragmaRX\Google2FA\Google2FA;
use Tests\TestCase;

class AdminSecurityTest extends TestCase
{
    use RefreshDatabase;

    private string $p;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesAndPermissionsSeeder::class);
        config(['hri.enforce_ip_binding' => true, 'hri.admin_networks' => ['10.0.0.0/24']]);
        $this->p = '/'.config('hri.admin_prefix');
    }

    private function ip(string $ip): static
    {
        return $this->withServerVariables(['REMOTE_ADDR' => $ip]);
    }

    private function admin(bool $twoFactor = true): User
    {
        $u = User::create(['name' => 'Admin', 'email' => 'admin@hri.res.in', 'password' => 'Correct-Horse-9!battery']);
        $u->assignRole('super-admin');
        if ($twoFactor) {
            $u->forceFill(['two_factor_secret' => (new Google2FA)->generateSecretKey(32), 'two_factor_confirmed_at' => now()])->save();
        }

        return $u;
    }

    public function test_admin_portal_is_invisible_outside_approved_networks(): void
    {
        $this->ip('203.0.113.5')->get($this->p.'/login')->assertNotFound();
        $this->assertDatabaseHas('login_events', ['outcome' => 'ip_denied', 'ip_address' => '203.0.113.5']);
        $this->ip('10.0.0.7')->get($this->p.'/login')->assertOk();
    }

    public function test_spoofed_forwarded_for_header_is_ignored_without_trusted_proxy(): void
    {
        $this->ip('203.0.113.5')->withHeader('X-Forwarded-For', '10.0.0.7')->get($this->p.'/login')->assertNotFound();
    }

    public function test_database_network_and_per_user_binding(): void
    {
        TrustedNetwork::create(['cidr' => '198.51.100.0/24', 'label' => 'Guest house']);
        $this->ip('198.51.100.9')->get($this->p.'/login')->assertOk();

        $u = $this->admin();
        TrustedNetwork::create(['cidr' => '192.0.2.10', 'label' => 'Home', 'user_id' => $u->id]);
        // Personal range set: institution network no longer enough for this user.
        $this->ip('10.0.0.7')->post($this->p.'/login', ['email' => $u->email, 'password' => 'Correct-Horse-9!battery'])->assertNotFound();
        $this->ip('192.0.2.10')->post($this->p.'/login', ['email' => $u->email, 'password' => 'Correct-Horse-9!battery'])->assertRedirect($this->p.'/two-factor');
    }

    public function test_expired_networks_do_not_grant_access(): void
    {
        TrustedNetwork::create(['cidr' => '198.51.100.0/24', 'label' => 'Old', 'expires_at' => now()->subMinute()]);
        $this->ip('198.51.100.9')->get($this->p.'/login')->assertNotFound();
    }

    public function test_password_alone_never_grants_access(): void
    {
        $u = $this->admin();
        $this->ip('10.0.0.7')->post($this->p.'/login', ['email' => $u->email, 'password' => 'Correct-Horse-9!battery'])->assertRedirect($this->p.'/two-factor');
        $this->assertGuest();
        $this->ip('10.0.0.7')->get($this->p)->assertRedirect($this->p.'/login');
    }

    public function test_full_login_with_totp_and_replay_is_rejected(): void
    {
        $u = $this->admin();
        $code = (new Google2FA)->getCurrentOtp($u->two_factor_secret);
        $this->ip('10.0.0.7')->post($this->p.'/login', ['email' => $u->email, 'password' => 'Correct-Horse-9!battery']);
        $this->ip('10.0.0.7')->post($this->p.'/two-factor', ['code' => '000000'])->assertSessionHasErrors('code');
        $this->ip('10.0.0.7')->post($this->p.'/two-factor', ['code' => $code])->assertRedirect($this->p);
        $this->assertAuthenticatedAs($u);
        $this->ip('10.0.0.7')->get($this->p)->assertOk();

        // Same code cannot be used again (replay protection)
        $this->post($this->p.'/logout');
        $this->ip('10.0.0.7')->post($this->p.'/login', ['email' => $u->email, 'password' => 'Correct-Horse-9!battery']);
        $this->ip('10.0.0.7')->post($this->p.'/two-factor', ['code' => $code])->assertSessionHasErrors('code');
    }

    public function test_admin_without_2fa_is_forced_to_enrol(): void
    {
        $u = $this->admin(twoFactor: false);
        $this->ip('10.0.0.7')->post($this->p.'/login', ['email' => $u->email, 'password' => 'Correct-Horse-9!battery'])->assertRedirect($this->p.'/two-factor/setup');
        $this->ip('10.0.0.7')->get($this->p)->assertRedirect($this->p.'/two-factor/setup');
        $this->ip('10.0.0.7')->get($this->p.'/two-factor/setup')->assertOk();
        $secret = session('2fa.enrol_secret');
        $this->ip('10.0.0.7')->post($this->p.'/two-factor/setup', ['code' => (new Google2FA)->getCurrentOtp($secret)])->assertRedirect($this->p.'/two-factor/recovery-codes');
        $this->assertTrue($u->fresh()->hasTwoFactorEnabled());
        $this->assertCount(10, $u->fresh()->two_factor_recovery_codes);
    }

    public function test_recovery_code_is_single_use(): void
    {
        $u = $this->admin();
        $codes = app(TwoFactorService::class)->regenerateRecoveryCodes($u);
        $this->ip('10.0.0.7')->post($this->p.'/login', ['email' => $u->email, 'password' => 'Correct-Horse-9!battery']);
        $this->ip('10.0.0.7')->post($this->p.'/two-factor', ['recovery_code' => $codes[0]])->assertRedirect($this->p);
        $this->post($this->p.'/logout');
        $this->ip('10.0.0.7')->post($this->p.'/login', ['email' => $u->email, 'password' => 'Correct-Horse-9!battery']);
        $this->ip('10.0.0.7')->post($this->p.'/two-factor', ['recovery_code' => $codes[0]])->assertSessionHasErrors('code');
    }

    public function test_account_locks_after_repeated_failures(): void
    {
        $this->withoutMiddleware(ThrottleRequests::class);
        $u = $this->admin();
        foreach (range(1, 5) as $_) {
            $this->ip('10.0.0.7')->post($this->p.'/login', ['email' => $u->email, 'password' => 'wrong']);
        }
        $this->assertTrue($u->fresh()->isLocked());
        $this->ip('10.0.0.7')->post($this->p.'/login', ['email' => $u->email, 'password' => 'Correct-Horse-9!battery'])->assertSessionHasErrors('email');
        $this->assertSame(1, LoginEvent::where('outcome', 'locked')->count());
    }

    public function test_sensitive_actions_require_recent_reauthentication(): void
    {
        $u = $this->admin();
        $this->actingAs($u)->withSession(['auth.2fa_passed_for' => $u->id, 'auth.2fa_confirmed_at' => time() - 3600, 'admin.last_activity' => time()])
            ->ip('10.0.0.7')->post($this->p.'/security/networks', ['cidr' => '192.0.2.1', 'label' => 'x', 'justification' => 'long enough reason'])
            ->assertRedirect($this->p.'/confirm');
        $this->assertDatabaseCount('trusted_networks', 0);
    }

    public function test_overly_broad_cidr_is_rejected(): void
    {
        $u = $this->admin();
        $this->actingAs($u)->withSession(['auth.2fa_passed_for' => $u->id, 'auth.2fa_confirmed_at' => time(), 'admin.last_activity' => time()])
            ->ip('10.0.0.7')->post($this->p.'/security/networks', ['cidr' => '0.0.0.0/0', 'label' => 'all', 'justification' => 'please let everyone in'])
            ->assertSessionHasErrors('cidr');
        $this->ip('10.0.0.7')->post($this->p.'/security/networks', ['cidr' => '192.0.2.0/28', 'label' => 'VPN', 'justification' => 'Registrar VPN exit node'])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('audit_logs', ['event' => 'security.network_added']);
    }

    public function test_idle_session_expires(): void
    {
        $u = $this->admin();
        $this->actingAs($u)->withSession(['auth.2fa_passed_for' => $u->id, 'admin.last_activity' => time() - 7200])
            ->ip('10.0.0.7')->get($this->p)->assertRedirect($this->p.'/login');
        $this->assertGuest();
    }

    public function test_editor_cannot_reach_security_or_users(): void
    {
        $u = User::create(['name' => 'Ed', 'email' => 'ed@hri.res.in', 'password' => 'x']);
        $u->assignRole('editor');
        $u->forceFill(['two_factor_secret' => 'JBSWY3DPEHPK3PXP', 'two_factor_confirmed_at' => now()])->save();
        $s = ['auth.2fa_passed_for' => $u->id, 'auth.2fa_confirmed_at' => time(), 'admin.last_activity' => time()];
        $this->actingAs($u)->withSession($s)->ip('10.0.0.7')->get($this->p.'/security')->assertForbidden();
        $this->ip('10.0.0.7')->get($this->p.'/users')->assertForbidden();
        $this->ip('10.0.0.7')->get($this->p.'/content/people')->assertForbidden();
        $this->ip('10.0.0.7')->get($this->p.'/content/pages')->assertOk();
    }
}
