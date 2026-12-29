<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

#[Signature('fipme:admin {email? : Adresse e-mail du compte}')]
#[Description('Crée un compte administrateur, ou change son mot de passe s’il existe déjà')]
class SaveAdministrator extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $email = Str::lower(trim((string) ($this->argument('email') ?? $this->ask('Adresse e-mail'))));
        $user = User::query()->firstWhere('email', $email);

        if ($user && ! $this->confirm('Le compte de '.$user->name.' existe déjà. Changer son mot de passe ?')) {
            return self::SUCCESS;
        }

        $data = [
            'email' => $email,
            'name' => $user->name ?? $this->ask('Nom complet'),
            'password' => $this->secret('Mot de passe (12 caractères au moins)'),
            'password_confirmation' => $this->secret('Le même mot de passe, pour vérifier'),
        ];

        $validator = Validator::make($data, [
            'email' => ['required', 'email', 'max:160'],
            'name' => ['required', 'string', 'max:120'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ], [
            'email.*' => 'Cette adresse e-mail n’est pas valide.',
            'name.*' => 'Indiquez un nom de 120 caractères au plus.',
            'password.confirmed' => 'Les deux mots de passe sont différents.',
            'password.max' => 'Le mot de passe ne peut pas dépasser :max caractères.',
            'password.*' => 'Le mot de passe doit compter au moins 12 caractères.',
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        User::query()->updateOrCreate(['email' => $email], $validator->safe()->only(['name', 'password']));

        $this->info('Le compte est prêt. Connexion : '.route('login'));

        return self::SUCCESS;
    }
}
