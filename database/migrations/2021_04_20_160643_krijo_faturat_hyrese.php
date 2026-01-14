<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class KrijoFaturatHyrese extends Migration
{
    // Krijon tabelen e faturave hyrese
    public function up()
    {
        Schema::create('faturat_hyrese', function (Blueprint $table) {
            $table->id();
            $table->integer('id_admin');
            $table->foreignId('id_dyqani');
            $table->foreignId('id_funitori')->nullable();
            $table->foreignId('id_punonjesi')->nullable();
            $table->foreignId('id_gjendje');
            $table->foreignId('id_monedhe');
            $table->double('numer_fature', 12, 2);
            $table->double('nentotal', 12, 2);
            $table->double('nentotal_patvsh', 12, 2);
            $table->double('zbritja_ekstra', 12, 2);
            $table->date('data_fatures');
            $table->double('transporti', 12, 2);
            $table->double('total', 12, 2);
            $table->string('shenime')->nullable();
            $table->boolean('delete')->default(false);
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP on update CURRENT_TIMESTAMP'));

            // Referencat
            $table->foreign('id_funitori')->references('id')->on('furnitoret')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('id_punonjesi')->references('id')->on('users')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('id_dyqani')->references('id')->on('dyqanet')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('id_gjendje')->references('id')->on('faturat_gjendje')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('id_monedhe')->references('id')->on('para_monedhat')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    // Fshin tabelen e artikujve
    public function down()
    {
        Schema::dropIfExists('faturat_hyrese');
    }
}
