<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class KrijoVakteRezervimi extends Migration
{
    // Krijon tabelen e vakteve te rezervimit.
    public function up()
    {
        Schema::create('vakte_rezervimi', function (Blueprint $table) {
            $table->id();
            $table->integer('id_admin');
            $table->string('vakti');
            $table->string('pershkrimi')->nullable();
            $table->boolean('delete')->default(false);
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP on update CURRENT_TIMESTAMP'));
        });
    }

    // Fshin tabelen e vakteve te rezervimit.
    public function down()
    {
        Schema::dropIfExists('vakte_rezervimi');
    }
}
