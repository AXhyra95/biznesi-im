<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class KrijoQytet extends Migration
{
    // Krijon tabelen e qyteteve
    public function up()
    {
        Schema::create('para_qytetet', function (Blueprint $table) {
            $table->id();
            $table->integer('id_admin');
            $table->foreignId('id_shteti');
            $table->string('qyteti');
            $table->boolean('delete')->default(false);
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP on update CURRENT_TIMESTAMP'));

            // Referencat
            $table->foreign('id_shteti')->references('id')->on('para_shtetet')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    // Fshin tabelen e qyteteve
    public function down()
    {
        Schema::dropIfExists('para_qytetet');
    }
}
