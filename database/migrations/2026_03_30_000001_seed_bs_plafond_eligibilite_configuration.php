<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        DB::table('configurations')->insertOrIgnore([
            'cle' => 'bs_plafond_eligibilite',
            'valeur' => '50000',
            'lib' => 'Plafond d\'éligibilité (avoirs min. du membre en FCFA)',
        ]);
    }

    public function down(): void
    {
        DB::table('configurations')->where('cle', 'bs_plafond_eligibilite')->delete();
    }
};
