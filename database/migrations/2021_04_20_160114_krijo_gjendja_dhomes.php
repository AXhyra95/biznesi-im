<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class KrijoGjendjaDhomes extends Migration
{
    // Krijon tabelen e gjendjes se dhomave.
    public function up()
    {
        Schema::create('gjendja_dhomes', function (Blueprint $table) {
            $table->id();
            $table->string('gjendja');
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP on update CURRENT_TIMESTAMP'));
        });
    }

    // Fshin tabelen e gjendjes se dhomave.
    public function down()
    {
        Schema::dropIfExists('gjendja_dhomes');
    }
}
