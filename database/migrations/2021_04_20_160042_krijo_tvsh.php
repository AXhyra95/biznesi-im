<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class KrijoTvsh extends Migration
{
    // Krijon tabelen e tvsh-ve.
    public function up()
    {
        Schema::create('para_tvsh', function (Blueprint $table) {
            $table->id();
            $table->integer('id_admin');
            $table->integer('vlera');
            $table->string('kodi');
            $table->string('perjashtimitvsh')->nullable();
            $table->boolean('delete')->default(false);
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP on update CURRENT_TIMESTAMP'));
        });
    }

    // Fshin tabelen e tvsh.
    public function down()
    {
        Schema::dropIfExists('para_tvsh');
    }
}
