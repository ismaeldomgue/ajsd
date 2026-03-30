<?php

use App\Models\Compte;
use App\Models\Operation;
use App\Models\Pret;
use App\Models\Seance;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('histories', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Seance::class);
            $table->foreignIdFor(Compte::class);
            $table->foreignIdFor(Operation::class);
            $table->foreignIdFor(Pret::class)->nullable();
            $table->string('lib')->nullable();
            $table->integer('montant');
            $table->string('pie')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('histories');
    }
};
