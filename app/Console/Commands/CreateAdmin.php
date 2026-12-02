<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

use function Laravel\Prompts\password;

/** Bootstrap the first administrator from the server console. 2FA enrolment is forced at first sign-in. */
class CreateAdmin extends Command
{
    protected $signature = 'hri:create-admin {email} {name} {--role=super-admin}';

    protected $description = 'Create an administrator account';

    public function handle(AuditLogger $audit): int
    {
        $pw = password('Password (min '.config('hri.security.password_min_length').' chars, mixed case, digits, symbols)');
        if ($pw === '') {
            $this->error('No password was received. Run this command in an interactive terminal.');

            return self::FAILURE;
        }
        $v = Validator::make(['email' => $this->argument('email'), 'password' => $pw], [
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => [Password::min(config('hri.security.password_min_length'))->letters()->mixedCase()->numbers()->symbols()],
        ]);
        if ($v->fails()) {
            foreach ($v->errors()->all() as $e) {
                $this->error($e);
            }

            return self::FAILURE;
        }
        $u = User::create(['name' => $this->argument('name'), 'email' => strtolower($this->argument('email')), 'password' => $pw]);
        $u->forceFill(['password_changed_at' => now()])->save();
        $u->assignRole($this->option('role'));
        $audit->log('users.created_cli', $u, null, ['role' => $this->option('role')]);
        $this->info("Created {$u->email}. They must enrol an authenticator app at first sign-in.");

        return self::SUCCESS;
    }
}
