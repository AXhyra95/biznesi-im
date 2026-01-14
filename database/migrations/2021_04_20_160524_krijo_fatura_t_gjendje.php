<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class KrijoFaturaTGjendje extends Migration
{
    // Krijon tabelen e gjendjes se faturave
    public function up()
    {
        Schema::create('faturat_gjendje', function (Blueprint $table) {
            $table->id();
            $table->string('gjendje');
            $table->boolean('delete')->default(false);
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP on update CURRENT_TIMESTAMP'));

        });
    }

    // Fshin tabelen e gjendjes se faturave
    public function down()
    {
    Schema::dropIfExists('faturat_gjendje');
    }
}
