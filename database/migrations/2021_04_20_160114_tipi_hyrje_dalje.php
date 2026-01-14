<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class TipiHyrjeDalje extends Migration
{
    // Krijon tabelen e tipit te hyrje daljeve
    public function up()
    {
        Schema::create('tipi_hyrje_dalje', function (Blueprint $table) {
            $table->id();
            $table->string('tipi');
            $table->boolean('delete')->default(false);
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP on update CURRENT_TIMESTAMP'));

        });
    }

    // Fshin tabelen e tipit te hyrje daljeve
    public function down()
    {
        Schema::dropIfExists('tipi_hyrje_dalje');
    }
}
