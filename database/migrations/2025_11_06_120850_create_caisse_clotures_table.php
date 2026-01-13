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
        Schema::create('caisse_clotures', function (Blueprint $table) {
            $table->id();
            $table->date('date_cloture');
            $table->decimal('total_entrees', 15, 2)->default(0);
            $table->decimal('total_sorties', 15, 2)->default(0);
            $table->decimal('solde', 15, 2)->default(0);
            $table->integer('nb_entrees')->default(0);
            $table->integer('nb_sorties')->default(0);
            $table->text('notes')->nullable();
            $table->string('created_by');
            $table->timestamps();

            $table->index('date_cloture');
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
        Schema::dropIfExists('caisse_clotures');
    }
};
