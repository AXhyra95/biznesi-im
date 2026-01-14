<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class KrijoKategoriDhomash extends Migration
{
    // Krijon tabelen e kategoris se dhomave.
    public function up()
    {
        Schema::create('kategori_dhomash', function (Blueprint $table) {
            $table->id();
            $table->integer('id_admin');
            $table->string('kategoria');
            $table->foreignId('id_monedha');
            $table->double('ekstra_te_rritur', 12, 2);
            $table->double('ekstra_femije', 12, 2);
            $table->double('ekstra_foshnja', 12, 2);
            $table->double('ekstra_te_rinje', 12, 2);
            $table->string('pershkrimi')->nullable();
            $table->boolean('delete')->default(false);
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP on update CURRENT_TIMESTAMP'));

            // Referencat.
            $table->foreign('id_monedha')->references('id')->on('para_monedhat')->onUpdate('cascade')->onDelete('cascade');
        });
    }
 
     // Fshin tabelen e kategoris se dhomave.
     public function down()
     {
        Schema::dropIfExists('kategori_dhomash');
     }
}
