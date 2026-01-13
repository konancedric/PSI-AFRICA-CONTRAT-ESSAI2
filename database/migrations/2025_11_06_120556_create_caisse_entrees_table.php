<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('caisse_entrees', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('ref')->unique();
            $table->string('nom');
            $table->string('prenoms');
            $table->string('nature');
            $table->decimal('montant', 15, 2);
            $table->string('mode_paiement')->default('Espèces');
            $table->boolean('is_document')->default(false);
            $table->string('tiers_nom')->nullable();
            $table->decimal('montant_verse_tiers', 15, 2)->default(0);
            $table->decimal('marge', 15, 2)->default(0);
            $table->string('created_by');
            $table->timestamps();

            $table->index('date');
            $table->index('ref');
            $table->index('created_by');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('caisse_entrees');
    }
};
