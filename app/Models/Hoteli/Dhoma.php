<?php

namespace App\Models\Hoteli;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Parametrat\KategoriDhome;
use App\Models\Parametrat\Monedha;
use App\Models\Parametrat\Tvsh;

class Dhoma extends Model
{
    use HasFactory;
 
    public $fillable = [ 'id_admin', 'id_kati', 'id_gjendje', 'id_kategorie', 'id_monedha', 'dhoma', 'cmimi', 'ngjyra', 'pershkrimi', 'delete', 'created_at', 'updated_at']; 
    protected $table = 'dhomat';

    // Lidhja me tabelen e kategorise se dhomave.
    public function kategoria(){
        return $this->belongsTo(KategoriDhome::class, 'id_kategorie');
    }

    // Lidhja me tabelen e monedhave.
    public function monedha(){
        return $this->belongsTo(Monedha::class, 'id_monedha');
    }

    // Lidhja me tabelen e tvsh-ve.
    public function tvsh(){
        return $this->belongsTo(Tvsh::class, 'id_tvsh');
    }

}
