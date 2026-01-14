<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class KrijoShpenzimetDitore extends Migration
{
    // Krijon tabelen e shpenzimeve ditore
    public function up()
    {
        Schema::create('shpenzimet_ditore', function (Blueprint $table) {
            $table->id();
            $table->integer('id_admin');
            $table->integer('id_punonjes');
            $table->foreignId('id_dyqani');
            $table->foreignId('id_kategorie');
            $table->foreignId('id_monedhe');
            $table->double('vlera', 12, 2);
            $table->string('shenime')->nullable();
            $table->boolean('delete')->default(false);
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP on update CURRENT_TIMESTAMP'));

            // Referencat
            $table->foreign('id_dyqani')->references('id')->on('dyqanet')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('id_kategorie')->references('id')->on('shpenzime_kategori')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('id_monedhe')->references('id')->on('para_monedhat')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    // Fshin tabelen e shpenzimeve ditore
    public function down()
    {
        Schema::dropIfExists('shpenzimet_ditore');
    }
}
