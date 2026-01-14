<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class KrijoFaturatDaleseArtikuj extends Migration
{
    // Krijon tabelen e faturave dalese artikuj
    public function up()
    {
        Schema::create('faturat_dalese_artikuj', function (Blueprint $table) {
            $table->id();
            $table->integer('id_admin');
            $table->integer('id_punonjesi')->nullable();
            $table->foreignId('id_dyqani');
            $table->foreignId('id_fature')->nullable();
            $table->foreignId('id_artikulli');
            $table->foreignId('id_rezervimi')->nullable();
            $table->foreignId('id_rezervimi_dhome')->nullable();
            $table->double('sasia', 12, 2);
            $table->double('sasia_konvertuese', 12, 2);
            $table->double('cmimi', 12, 2);
            $table->double('cmimi_patvsh', 12, 2);
            $table->double('zbritje', 12, 2);
            $table->double('total_artikull', 12, 2);
            $table->double('total_artikull_patvsh', 12, 2);
            $table->boolean('delete')->default(false);
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP on update CURRENT_TIMESTAMP'));

            // Referencat
            $table->foreign('id_dyqani')->references('id')->on('dyqanet')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('id_fature')->references('id')->on('faturat_dalese')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('id_artikulli')->references('id')->on('artikujt')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('id_rezervimi_dhome')->references('id')->on('rezervime_dhoma')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('id_rezervimi')->references('id')->on('rezervimet')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    // Fshin tabelen e faturave dalese artikuj
    public function down()
    {
        Schema::dropIfExists('faturat_dalese_artikuj');
    }
}
