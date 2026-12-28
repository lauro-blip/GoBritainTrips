<?php

namespace App\Console\Commands;

use App\Models\AdminUser;
use App\Support\AdminRoles;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

/** Creates (or updates, matched by email) an admin account: php artisan admin:create someone@example.com --name="Name" --username="user" --role=admin */
class AdminCreate extends Command
{
    protected $signature = 'admin:create {email} {--name=} {--username=} {--role=admin : admin, editor, sales or viewer} {--password= : leave out to be asked (not stored in shell history)}';

    protected $description = 'Create or update an admin user (email, optional username, role, password)';

    public function handle(): int
    {
        $email = (string) $this->argument('email');
        $role = (string) $this->option('role');
        $username = $this->option('username') ?: null;

        if (! in_array($role, AdminRoles::keys(), true)) {
            $this->error('Role must be one of: '.implode(', ', AdminRoles::keys()));

            return self::FAILURE;
        }

        $existing = AdminUser::whereRaw('lower(email) = ?', [mb_strtolower($email)])->first();
        if ($username) {
            $taken = AdminUser::whereRaw('lower(username) = ?', [mb_strtolower($username)])->when($existing, fn ($q) => $q->where('id', '!=', $existing->id))->exists();
            if ($taken) {
                $this->error("The username \"$username\" is already taken.");

                return self::FAILURE;
            }
        }

        $password = $this->option('password') ?: ($existing ? null : $this->secret('Password (min 10 characters)'));
        if ($password !== null) {
            $v = Validator::make(['p' => $password], ['p' => [Password::min(10)]]);
            if ($v->fails()) {
                $this->error($v->errors()->first());

                return self::FAILURE;
            }
        } elseif (! $existing) {
            $this->error('A password is required for a new user.');

            return self::FAILURE;
        }

        $data = array_filter(['name' => $this->option('name') ?: ($existing?->name ?? 'Admin'), 'username' => $username, 'role' => $role, 'password' => $password], fn ($v) => $v !== null);

        if ($existing) {
            $existing->update($data);
            $this->info("Updated {$existing->email} (role: $role).");
        } else {
            AdminUser::create(['email' => $email] + $data);
            $this->info("Created $email (role: $role).");
        }

        return self::SUCCESS;
    }
}
