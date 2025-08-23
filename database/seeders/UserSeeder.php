<?php

namespace Database\Seeders;

use App\Models\User;
use Database\Factories\UserFactory;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    protected $users = [
      ['ABANE JOHN', 'M'],
      ['TSOBGNY ARTHUR GALLO', 'M'],
      ['TETIO PATRICE', 'M'],
      ['ISMAEL DOMGUE', 'M'],
      ['DOMTCHUENG COLLINCE', 'M'],
      ['META BIBICHE', 'F'],
      ['YAUDIEP MARIE-CLAIRE', 'F'],
      ['NSIGUE ROSE', 'F'],
      ['KAINNENG TIBO', 'M'],
      ['DEMGNE MICHELINE', 'F'],
      ['TCHEBENGUE HUGO', 'M'],
      ['WABEU INESSE', 'F'],
      ['PENEBIEN YOLANDE', 'F'],
      ['FOTSO GUEROUAN', 'M'],
      ['KADJEU DORETTE', 'F'],
      ['TIAM PARFAIT', 'M'],
      ['ROGER NGUIWFACK', 'M'],
      ['YOUMBI MAXIME', 'M'],
      ['MEFFO CHRISTELLE', 'F'],
      ['TAGNE LAVOISIER', 'M'],
      ['MAKOUGOUM CAROLE', 'F'],
      ['CHEDJOU ELIE', 'M'],
      ['DJITACK VALERE', 'M'],
      ['MAYO CHANTALE', 'F'],
      ['YEFFET ACHILLE', 'M'],
      ['AJSD', 'M'],
    ];
    public function run(): void
    {
        foreach ($this->users as $user) {
           $user =  User::factory()->create([
                'name' => $user[0],
                'sexe' => $user[1],
            ]);
        }
    }
}
