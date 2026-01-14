<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class KrijoShtet extends Migration
{
    // Krijon tabelen e shteteve
    public function up()
    {
        Schema::create('para_shtetet', function (Blueprint $table) {
            $table->id();
            $table->integer('id_admin');
            $table->string('shteti');
            $table->string('kodi');
            $table->boolean('delete')->default(false);
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP on update CURRENT_TIMESTAMP'));
        });
    }

    // Fshin tabelen e shteteve
    public function down()
    {
        Schema::dropIfExists('para_shtetet');
    }
}
