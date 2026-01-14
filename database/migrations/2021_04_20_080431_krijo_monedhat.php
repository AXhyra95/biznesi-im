<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class KrijoMonedhat extends Migration
{
    // Krijon tabelen e monedhave.
    public function up()
    {
        Schema::create('para_monedhat', function (Blueprint $table) {
            $table->id();
            $table->integer('id_admin');
            $table->string('monedha');
            $table->string('kodi');
            $table->string('simboli')->nullable();
            $table->float('kursi_kembimit');
            $table->boolean('delete')->default(false);
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP on update CURRENT_TIMESTAMP'));
        });
    }

    // Fshin tabelen e monedhave.
    public function down()
    {
        Schema::dropIfExists('para_monedhat');
    }
}
