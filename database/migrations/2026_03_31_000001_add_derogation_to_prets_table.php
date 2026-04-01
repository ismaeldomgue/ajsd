<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('prets', function (Blueprint $table) {
            $table->boolean('derogation')->default(false)->after('statut');
            $table->text('motif_derogation')->nullable()->after('derogation');
        });
    }

    public function down(): void
    {
        Schema::table('prets', function (Blueprint $table) {
            $table->dropColumn(['derogation', 'motif_derogation']);
        });
    }
};