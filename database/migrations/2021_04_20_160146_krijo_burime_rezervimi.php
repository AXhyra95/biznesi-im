<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class KrijoBurimeRezervimi extends Migration
{
    // Krijon tabelen e burimit te rezervimit.
    public function up()
    {
        Schema::create('burime_rezervimi', function (Blueprint $table) {
            $table->id();
            $table->integer('id_admin');
            $table->string('burimi');
            $table->string('pershkrimi')->nullable();
            $table->boolean('delete')->default(false);
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP on update CURRENT_TIMESTAMP'));
        });
    }
 
     // Fshin tabelen e burimeve te rezervimit.
     public function down()
     {
        Schema::dropIfExists('burime_rezervimi');
     }
}
