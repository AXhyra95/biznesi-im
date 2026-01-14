<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class KrijoRezervimet extends Migration
{
    // Krijon tabelen e rezervimeve.
    public function up()
    {
        Schema::create('rezervimet', function (Blueprint $table) {
            $table->id();
            $table->integer('id_admin');
            $table->foreignId('id_punonjesi');
            $table->foreignId('id_hoteli');
            $table->foreignId('id_burimi')->nullable();
            $table->foreignId('id_klienti')->nullable();
            $table->foreignId('id_monedha');
            $table->string('numri_rezervimit');
            $table->string('uuid');
            $table->string('gjuha_klientit')->nullable();
            $table->string('ora_mberritjes')->nullable();
            $table->string('ora_nisjes')->nullable();
            $table->string('shenime')->nullable();
            $table->double('kursi_kembimit_rezervimit', 12, 2);
            $table->double('totali_zbritjes', 12, 2);
            $table->double('totali_pa_tvsh', 12, 2);
            $table->double('totali_tvsh', 12, 2);
            $table->double('totali_me_tvsh', 12, 2);
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP on update CURRENT_TIMESTAMP'));

            // Referenca.
            $table->foreign('id_punonjesi')->references('id')->on('users')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('id_klienti')->references('id')->on('klientet')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('id_hoteli')->references('id')->on('dyqanet')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('id_burimi')->references('id')->on('burime_rezervimi')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('id_monedha')->references('id')->on('para_monedhat')->onUpdate('cascade')->onDelete('cascade');
        });
    }
 
    // Fshin tabelen e kateve.
    public function down()
    {
        Schema::dropIfExists('rezervimet');
    }
}
