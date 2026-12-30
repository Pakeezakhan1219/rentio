<?php

use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('rentio:make-landlord {email}', function () {
    $user = User::where('email', $this->argument('email'))->first();

    if (!$user) {
        $this->error('No account found for that email address.');

        return 1;
    }

    if (!in_array($user->role, ['tenant', 'landlord'], true)) {
        $this->error('This account already has a different role.');

        return 1;
    }

    $user->forceFill(['role' => 'landlord'])->save();
    $this->info('Landlord access enabled.');

    return 0;
})->purpose('Grant landlord access to an existing account');
