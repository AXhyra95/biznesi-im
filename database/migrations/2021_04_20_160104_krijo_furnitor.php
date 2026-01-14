<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class KrijoFurnitor extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('furnitoret', function (Blueprint $table) {
            $table->id();
            $table->integer('id_admin');
            $table->foreignId('id_qyteti')->nullable();
            $table->string('email')->nullable();
            $table->boolean('statusi')->default(true);
            $table->string('emer');
            $table->string('mbiemer');
            $table->string('kompania')->nullable();
            $table->string('adresa')->nullable();
            $table->string('telefon')->nullable();
            $table->string('nipti')->nullable();
            $table->string('foto')->nullable();
            $table->boolean('delete')->default(false);
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP on update CURRENT_TIMESTAMP'));


            // Referenca
            $table->foreign('id_qyteti')->references('id')->on('para_qytetet')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('klientet');
    }
}
