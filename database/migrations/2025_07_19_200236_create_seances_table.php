<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('seances', function (Blueprint $table) {
            $table->id();
            $table->string('lieu');
            $table->string('ordre');
            $table->date('date_seance'); // Champ date ajouté
            $table->boolean('statut')->default(false);
            $table->foreignIdFor(User::class)->nullable(); // Membre accueillant
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seances');
    }
};
