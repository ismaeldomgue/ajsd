<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('prets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('seance_id')->constrained()->cascadeOnDelete();
            $table->foreignId('compte_id')->comment('Compte BS du membre')->constrained()->cascadeOnDelete();
            $table->decimal('montant', 12, 2);
            $table->decimal('interets', 12, 2)->default(0);
            $table->decimal('montant_du', 12, 2)->comment('montant + interets');
            $table->decimal('montant_rembourse', 12, 2)->default(0);
            $table->decimal('solde_restant', 12, 2)->comment('montant_du - montant_rembourse');
            $table->decimal('taux', 5, 2)->comment('taux appliqué au moment du prêt');
            $table->date('date_octroi');
            $table->date('date_echeance');
            $table->string('garanties')->nullable();
            $table->string('observations')->nullable();
            // statuts : en_cours | solde | renouvele | en_retard
            $table->enum('statut', ['en_cours', 'solde', 'renouvele', 'en_retard'])->default('en_cours');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prets');
    }
};
