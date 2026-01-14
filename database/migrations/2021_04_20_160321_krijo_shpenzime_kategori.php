<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class KrijoShpenzimeKategori extends Migration
{
    // Krijon tabelen e kategorive te shpenzimeve
    public function up()
    {
        Schema::create('shpenzime_kategori', function (Blueprint $table) {
            $table->id();
            $table->integer('id_admin');
            $table->string('kategoria');
            $table->string('pershkrimi')->nullable();
            $table->boolean('delete')->default(false);
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP on update CURRENT_TIMESTAMP'));

        });
    }

    // Fshin tabelen e kategorive te shpenzimeve
    public function down()
    {
    Schema::dropIfExists('shpenzime_kategori');
    }
}
