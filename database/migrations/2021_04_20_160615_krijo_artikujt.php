<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class KrijoArtikujt extends Migration
{
    // Krijon tabelen e artikujve
    public function up()
    {
        Schema::create('artikujt', function (Blueprint $table) {
            $table->id();
            $table->integer('id_admin');
            $table->foreignId('id_kategorie')->nullable();
            $table->foreignId('id_njesi_matese_furnizim');
            $table->foreignId('id_njesi_matese_shitje');
            $table->foreignId('id_monedha');
            $table->foreignId('id_tvsh');
            $table->foreignId('id_tipi');
            $table->string('artikulli');
            $table->double('cmimi_ref_dalje', 12, 2);
            $table->double('cmimi_ref_hyrje', 12, 2);
            $table->integer('maredhenja');
            $table->string('barkodi')->nullable();
            $table->string('pershkrimi')->nullable();
            $table->boolean('delete')->default(false);
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP on update CURRENT_TIMESTAMP'));

            // Referencat
            $table->foreign('id_monedha')->references('id')->on('para_monedhat')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('id_tipi')->references('id')->on('tipi_artikullit')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('id_tvsh')->references('id')->on('para_tvsh')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('id_kategorie')->references('id')->on('artikujt_kategori')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('id_njesi_matese_furnizim')->references('id')->on('artikuj_njesi_matese')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('id_njesi_matese_shitje')->references('id')->on('artikuj_njesi_matese')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    // Fshin tabelen e artikujve
    public function down()
    {
        Schema::dropIfExists('artikujt');
    }
}
