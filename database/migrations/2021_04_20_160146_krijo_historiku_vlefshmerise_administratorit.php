<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class krijoHistorikuVlefshmeriseAdministratorit extends Migration
{
    // Krijon tabelen e historikut te vlefshmerise se administratorit.
    public function up()
    {
        Schema::create('historiku_vlefshmerise_admin', function (Blueprint $table) {
            $table->id();
            $table->integer('id_admin');
            $table->string('vlefshmeria');
            $table->string('shenime')->nullable();
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP on update CURRENT_TIMESTAMP'));
        });
    }
 
     // Fshin tabelen e historikut te vlefshmerise se administratorit.
     public function down()
     {
        Schema::dropIfExists('historiku_vlefshmerise_admin');
     }
}
