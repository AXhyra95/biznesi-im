<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ArtikujHyrjeDalje extends Migration
{
    public function up()
    {
        Schema::create('artikuj_hyrje_dalje', function (Blueprint $table) {
            $table->id();
            $table->integer('id_admin');
            $table->integer('id_punonjesi')->nullable();
            $table->foreignId('id_dyqani');
            $table->foreignId('id_artikull');
            $table->foreignId('id_tipi');
            $table->double('sasia', 12, 2);
            $table->boolean('transferim')->default(false);
            $table->string('pershkrimi')->nullable();
            $table->boolean('delete')->default(false);
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP on update CURRENT_TIMESTAMP'));

            // Referencat
            $table->foreign('id_dyqani')->references('id')->on('dyqanet')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('id_tipi')->references('id')->on('tipi_hyrje_dalje')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('id_artikull')->references('id')->on('artikujt')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('artikuj_hyrje_dalje');
    }
}
