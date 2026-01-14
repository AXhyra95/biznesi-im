<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class KrijoKonfigurimet extends Migration
{
    // Krijon tabelen e konfigurimeve
    public function up()
    {
        Schema::create('para_konfigurimet', function (Blueprint $table) {
            $table->id();
            $table->integer('id_admin');
            $table->string('tipi');
            $table->string('vlera');
            $table->boolean('delete')->default(false);
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP on update CURRENT_TIMESTAMP'));
        });
    }

    // Fshin tabelen e konfigurimeve
    public function down()
    {
        Schema::dropIfExists('para_konfigurimet');
    }
}
