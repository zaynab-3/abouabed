<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;

Artisan::command('menu:admin {email} {role=owner}', function () {
    $email = $this->argument('email');
    $role = $this->argument('role');
    $password = $this->secret('New password (12+ characters)');
    validator(compact('email', 'role', 'password'), ['email' => 'required|email|unique:users', 'role' => 'in:owner,ops_admin,content_admin', 'password' => 'required|min:12|max:72'])->validate();
    (new User)->forceFill(compact('email', 'role', 'password') + ['name' => $email, 'email_verified_at' => now()])->save();
    $this->info('Account created');
});
