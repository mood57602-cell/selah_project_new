<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class CheckAdminLogin extends Command
{
    protected $signature = 'debug:check-login {--email=} {--phone=} {--password=}';

    protected $description = 'Check admin/support login credentials (debug)';

    public function handle()
    {
        $email = $this->option('email');
        $phone = $this->option('phone');
        $password = $this->option('password');

        if (! $email && ! $phone) {
            $this->error('Provide --email or --phone');
            return 1;
        }

        $user = null;
        if ($email) {
            $user = User::where('email', $email)->first();
        } else {
            $user = User::where('phone', $phone)->first();
        }

        if (! $user) {
            $this->error('User not found');
            return 1;
        }

        $this->info('User found: id='.$user->id.' role='.$user->role.' is_active='.(int)$user->is_active);

        if (! $password) {
            $this->info('No password provided; stopping here.');
            return 0;
        }

        if (Hash::check($password, $user->password)) {
            $this->info('Password: OK');
        } else {
            $this->error('Password: INVALID');
        }

        return 0;
    }
}
