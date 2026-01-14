<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class KrijoDhomat extends Migration
{
    // Krijon tabelen e artikujve.
    public function up()
    {
        Schema::create('dhomat', function (Blueprint $table) {
            $table->id();
            $table->integer('id_admin');
            $table->foreignId('id_kati');
            $table->foreignId('id_gjendje');
            $table->foreignId('id_kategorie');
            $table->foreignId('id_monedha');
            $table->foreignId('id_tvsh');
            $table->string('dhoma');
            $table->string('ngjyra');
            $table->double('cmimi', 12, 2);
            $table->string('pershkrimi')->nullable();
            $table->boolean('delete')->default(false);
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP on update CURRENT_TIMESTAMP'));

            // Referencat.
            $table->foreign('id_tvsh')->references('id')->on('para_tvsh')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('id_monedha')->references('id')->on('para_monedhat')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('id_kati')->references('id')->on('katet')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('id_gjendje')->references('id')->on('gjendja_dhomes')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('id_kategorie')->references('id')->on('kategori_dhomash')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    // Fshin tabelen e dhomave.
    public function down()
    {
        Schema::dropIfExists('dhomat');
    }
}
