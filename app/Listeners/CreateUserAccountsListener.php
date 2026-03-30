<?php

namespace App\Listeners;

use App\Events\UserRegisteredEvent;
use App\Models\Compte;
use App\Models\Type;

class CreateUserAccountsListener
{
    public function __construct()
    {
    }

    public function handle(UserRegisteredEvent $event): void
    {
        $user = $event->user;
        // Créer les comptes associés à l'utilisateur
        foreach (Type::all() as $type) {
            Compte::create([
                'user_id' => $user->id,
                'type_id' => $type->id,
                'ncp' => $type->name . str_pad($user->id, 2, '0', STR_PAD_LEFT) . '-01',
                'statut' => 0,
                'coti' => 0,
                'sde' => 0,
                'lib' => 'Compte ' . $type->lib . ' - ' . $user->name,
            ]);
        }
    }
}
