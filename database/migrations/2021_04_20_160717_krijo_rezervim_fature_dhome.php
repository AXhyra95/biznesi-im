<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class KrijoRezervimFatureDhome extends Migration
{
    // Krijon tabelen e rezervim fature dhome.
    public function up()
    {
        Schema::create('rezervim_fature_dhome', function (Blueprint $table) {
            $table->id();
            $table->integer('id_admin');
            $table->foreignId('id_dyqani');
            $table->foreignId('id_fature');
            $table->foreignId('id_rezervimi_porosi')->nullable();
            $table->foreignId('id_rezervimi_dhome')->nullable();
            $table->foreignId('id_monedha');
            $table->string('pershkrimi');
            $table->double('sasia', 12, 2);
            $table->double('cmimi', 12, 2);
            $table->double('zbritja', 12, 2);
            $table->double('totali', 12, 2);
            $table->double('total_patvsh', 12, 2);
            // Referencat
            $table->foreign('id_dyqani')->references('id')->on('dyqanet')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('id_fature')->references('id')->on('faturat_dalese')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('id_rezervimi_porosi')->references('id')->on('faturat_dalese_artikuj')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('id_rezervimi_dhome')->references('id')->on('rezervime_dhoma')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('id_monedha')->references('id')->on('para_monedhat')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    // Fshin tabelen e rezervim fature dhome.
    public function down()
    {
        Schema::dropIfExists('rezervim_fature_dhome');
    }
}
