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
        Schema::create('caisse_sorties', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('ref')->unique();
            $table->string('nature');
            $table->string('fournisseur');
            $table->decimal('montant', 15, 2);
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
        Schema::dropIfExists('caisse_sorties');
    }
};
