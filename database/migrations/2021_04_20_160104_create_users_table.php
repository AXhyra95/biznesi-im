<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->integer('id_admin')->nullable();
            $table->foreignId('id_qyteti')->nullable();
            $table->string('username')->nullable();
            $table->string('email')->nullable();
            $table->boolean('statusi')->default(true);
            $table->date('vlefshmeria')->nullable();
            $table->string('emer');
            $table->string('mbiemer');
            $table->string('kompania')->nullable();
            $table->string('adresa')->nullable();
            $table->string('telefon')->nullable();
            $table->string('lagja')->nullable();
            $table->string('rruga')->nullable();
            $table->string('kodi_postar')->nullable();
            $table->string('nipti')->nullable();
            $table->string('fiskal_url')->nullable();
            $table->string('fiskal_token')->nullable();
            $table->string('foto')->nullable();
            $table->boolean('delete')->default(false);
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password')->nullable();
            $table->rememberToken();
            $table->timestamps();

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
        Schema::dropIfExists('users');
    }
}
