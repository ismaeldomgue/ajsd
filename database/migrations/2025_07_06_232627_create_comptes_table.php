<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('comptes', function (Blueprint $table) {
            $table->id();
            $table->string('ncp')->unique();
            $table->string('lib')->nullable();
            $table->boolean('statut')->default(true);
            $table->integer('coti')->default(0); // cotisé
            $table->integer('pret')->default(0); // pret
            $table->integer('int')->default(0); // Intéret
            $table->integer('sde')->default(0); // solde
            $table->foreignId('user_id');
            $table->foreignId('type_id');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('comptes');
    }
};
