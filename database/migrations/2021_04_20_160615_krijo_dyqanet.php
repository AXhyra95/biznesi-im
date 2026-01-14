<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class KrijoDyqanet extends Migration
{
    // Krijon tabelen e dyqaneve.
    public function up()
    {
        Schema::create('dyqanet', function (Blueprint $table) {
            $table->id();
            $table->integer('id_admin');
            $table->string('dyqani');
            $table->string('njesia_biznesit')->nullable();
            $table->foreignId('id_qytetit')->nullable();
            $table->string('adresa')->nullable();
            $table->string('telefon')->nullable();
            $table->string('pershkrimi')->nullable();
            $table->boolean('delete')->default(false);
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP on update CURRENT_TIMESTAMP'));

            // Referencat
            $table->foreign('id_qytetit')->references('id')->on('para_qytetet')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    // Fshin tabelen e artikujve
    public function down()
    {
        Schema::dropIfExists('dyqanet');
    }
}
