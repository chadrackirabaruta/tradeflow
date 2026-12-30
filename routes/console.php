<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

Artisan::command('tradeflow:create-admin', function () {
    $name = trim((string) $this->ask('Administrator name'));
    $email = trim((string) $this->ask('Administrator email'));
    $password = (string) $this->secret('Password (minimum 12 characters)');
    $confirmation = (string) $this->secret('Confirm password');
    $validator = \Illuminate\Support\Facades\Validator::make(
        ['name' => $name, 'email' => $email, 'password' => $password, 'password_confirmation' => $confirmation],
        ['name' => 'required|string|max:255', 'email' => 'required|email|max:255|unique:users,email',
         'password' => 'required|string|min:12|confirmed']
    );
    if ($validator->fails()) {
        foreach ($validator->errors()->all() as $error) {
            $this->error($error);
        }
        return 1;
    }
    $user = new \App\Models\User();
    $user->name = $name;
    $user->email = $email;
    $user->role = 'admin';
    $user->password = \Illuminate\Support\Facades\Hash::make($password);
    $user->email_verified_at = now();
    $user->save();
    $this->info('Administrator created.');
    return 0;
})->purpose('Create a local administrator without default credentials');
