<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class KrijoEventKalendar extends Migration
{
    // Krijon tabelen e eventeve.
    public function up()
    {
        Schema::create('evente_kalendari', function (Blueprint $table) {
            $table->id();
            $table->integer('id_admin');
            $table->foreignId('id_dyqani');
            $table->foreignId('id_klienti')->nullable();
            $table->foreignId('id_furnitor')->nullable();
            $table->string('titulli');
            $table->string('ngjyra');
            $table->string('data_fillimit');
            $table->string('data_mbarimit');
            $table->string('pershkrimi')->nullable();
            $table->boolean('delete')->default(false);
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP on update CURRENT_TIMESTAMP'));

            // Referenca.
            $table->foreign('id_dyqani')->references('id')->on('dyqanet')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('id_klienti')->references('id')->on('klientet')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('id_furnitor')->references('id')->on('furnitoret')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    // Fshin tabelen e eventeve te kalendarit.
    public function down()
    {
        Schema::dropIfExists('evente_kalendari');
    }
}
