<?php

namespace Database\Seeders;

use App\Models\{ Compte, Type, User };
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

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

            foreach(Type::all() as $type) {
                Compte::create([
                    'user_id' => $user->id,
                    'type_id' => $type->id,
                    'ncp' => $type->name . $user->id . '01',
                    'statut' => rand(0, 1),
                    'coti' => rand(-50000, 50000),
                    'pret' => rand(-50000, 50000),
                    'int' => rand(-5000, 5000),
                    'sde' => rand(-50000, 50000),
                    'lib' => 'Compte ' . $type->lib . ' - ' . $user->name,
                ]);
            }

        }
        // User::factory(10)->create();
        //User::factory()->create(['name' => 'Test User', 'email' => 'test@example.com']);
    }


}
