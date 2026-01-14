<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class KrijoRezervimeDhoma extends Migration
{
    // Krijon tabelen e rezervime dhoma.
    public function up()
    {
        Schema::create('rezervime_dhoma', function (Blueprint $table) {
            $table->id();
            $table->integer('id_admin');
            $table->foreignId('id_punonjesi');
            $table->foreignId('id_hoteli');
            $table->foreignId('id_rezervimi');
            $table->foreignId('id_dhoma');
            $table->foreignId('id_vakti');
            $table->foreignId('id_statusi');
            $table->string('checkin');
            $table->string('checkout');
            $table->double('kursi_kembimit');
            $table->integer('ekstra_te_rritur');
            $table->integer('ekstra_te_rinje');
            $table->integer('ekstra_femije');
            $table->integer('ekstra_foshnja');
            $table->integer('netet');
            $table->double('vlera_zbritjes', 12, 2);
            $table->double('vlera_pa_tvsh', 12, 2);
            $table->double('vlera_me_tvsh', 12, 2);
            $table->string('emri_klientit_dhome');
            $table->string('mbiemri_klientit_dhome');
            $table->string('nr_personal_klient_dhome')->nullable();
            $table->string('telefon_klient_dhome')->nullable();
            $table->string('email_klient_dhome')->nullable();
            $table->string('data_lindjes_klient_dhome')->nullable();
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP on update CURRENT_TIMESTAMP'));

            // Referencat
            $table->foreign('id_punonjesi')->references('id')->on('users')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('id_hoteli')->references('id')->on('dyqanet')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('id_rezervimi')->references('id')->on('rezervimet')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('id_dhoma')->references('id')->on('dhomat')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('id_statusi')->references('id')->on('status_rezervimi')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('id_vakti')->references('id')->on('vakte_rezervimi')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    // Fshin tabelen e rezervime dhoma.
    public function down()
    {
        Schema::dropIfExists('rezervime_dhoma');
    }
}
