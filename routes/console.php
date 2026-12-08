<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Validator;

Artisan::command('rifa:admin', function (): int {
    $validator = Validator::make([
        'name' => $this->ask('Nombre'),
        'email' => $this->ask('Correo electrónico'),
        'password' => $this->secret('Contraseña (mínimo 8 caracteres)'),
    ], [
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'email', 'max:255', 'unique:users,email'],
        'password' => ['required', 'string', 'min:8', 'max:72'],
    ]);

    if ($validator->fails()) {
        foreach ($validator->errors()->all() as $error) {
            $this->error($error);
        }

        return 1;
    }

    User::create($validator->validated());
    $this->info('Cuenta de administración creada.');

    return 0;
})->purpose('Crea una cuenta de administración para la rifa');
