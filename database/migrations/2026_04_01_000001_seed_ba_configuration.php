<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        DB::table('configurations')->insertOrIgnore([
            ['cle' => 'ba_taux_interet', 'valeur' => '5', 'lib' => 'Taux d\'intérêt des prêts BA (%)'],
        ]);
    }

    public function down(): void
    {
        DB::table('configurations')->whereIn('cle', ['ba_taux_interet'])->delete();
    }
};
