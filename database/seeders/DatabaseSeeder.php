<?php

namespace Database\Seeders;

use App\Models\{Compte, Type, User};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            TypeSeeder::class, UserSeeder::class, OperationSeeder::class
        ]);

        // Creation des comptes
        foreach (User::all() as $user) {

            foreach (Type::all() as $type) {
                Compte::create([
                    'user_id' => $user->id,
                    'type_id' => $type->id,
                    'ncp' => $type->name . str_pad($user->id, 2, '0', STR_PAD_LEFT) . '-01',
                    'statut' => rand(0, 1),
                    'coti' => 0,
                    'sde' => 0,
                    'lib' => 'Compte ' . $type->lib . ' - ' . $user->name,
                ]);
            }

        }

        DB::table('configurations')->insert(['cle' => 'bs_taux_interet',        'valeur' => '10',    'lib' => 'Taux intérêt BS (%)']);
        DB::table('configurations')->insert(['cle' => 'bs_plafond_eligibilite', 'valeur' => '50000', 'lib' => 'Plafond d\'éligibilité BS (avoirs min. du membre en FCFA)']);
        // User::factory(10)->create();
        //User::factory()->create(['name' => 'Test User', 'email' => 'test@example.com']);
    }


}
