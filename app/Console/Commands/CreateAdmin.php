<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

#[Signature('admin:create {email?}')]
#[Description('Create or promote an administrator account')]
class CreateAdmin extends Command
{
    public function handle(): int
    {
        $email = (string) ($this->argument('email') ?: $this->ask('Administrator email'));
        $validator = Validator::make(['email' => $email], ['email' => ['required', 'email', 'max:254']]);

        if ($validator->fails()) {
            $this->components->error($validator->errors()->first('email'));

            return self::FAILURE;
        }

        $user = User::query()->where('email', $email)->first();

        if ($user?->is_admin) {
            $this->components->info('This account is already an administrator.');

            return self::SUCCESS;
        }

        if ($user !== null && ! $this->confirm('Promote the existing account to administrator?', false)) {
            $this->components->warn('No changes were made.');

            return self::SUCCESS;
        }

        $name = $user?->name ?? (string) $this->ask('Administrator name');
        $nameValidator = Validator::make(['name' => $name], ['name' => ['required', 'string', 'max:255']]);

        if ($nameValidator->fails()) {
            $this->components->error($nameValidator->errors()->first('name'));

            return self::FAILURE;
        }

        $password = (string) $this->secret('Password (at least 12 characters)');
        $confirmation = (string) $this->secret('Confirm password');
        $passwordValidator = Validator::make(
            ['password' => $password, 'password_confirmation' => $confirmation],
            ['password' => ['required', 'string', 'min:12', 'confirmed']],
        );

        if ($passwordValidator->fails()) {
            $this->components->error($passwordValidator->errors()->first('password'));

            return self::FAILURE;
        }

        $user ??= new User;
        $user->name = $name;
        $user->email = $email;
        $user->password = $password;
        $user->is_admin = true;
        $user->save();

        $this->components->info('Administrator account saved.');

        return self::SUCCESS;
    }
}
