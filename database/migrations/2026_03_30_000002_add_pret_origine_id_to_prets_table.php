<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('prets', function (Blueprint $table) {
            $table->foreignId('pret_origine_id')
                ->nullable()
                ->after('compte_id')
                ->constrained('prets')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('prets', function (Blueprint $table) {
            $table->dropForeignIdFor('pret_origine_id');
            $table->dropColumn('pret_origine_id');
        });
    }
};