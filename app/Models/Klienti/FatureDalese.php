<?php

namespace App\Models\Klienti;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Klienti\ArtikujFatureDalese;
use App\Models\Klienti\RezervimFatureDhome;
use App\Models\Magazina\Dyqani;
use App\Models\Parametrat\TipPagese;
use App\Models\Parametrat\Monedha;
use App\Models\Klienti\Klienti;

class FatureDalese extends Model
{

    use HasFactory;

    public $fillable = [ 'id_admin', 'id_klienti', 'id_punonjesi', 'id_dyqani', 'id_gjendje', 'id_monedhe', 'id_rezervimi', 'id_tip_pagese', 'eshte_fiskale', 'status_mesazh', 'status_fiskal', 'link_qrcode_fiskal', 'eic', 'fic', 'iic', 'numer_fiskal', 'njesia_biznesit', 'kodi_operatorit', 'numer_fature', 'nentotal', 'zbritja_ekstra', 'total', 'transporti', 'data_fatures', 'shenime', 'delete', 'created_at']; 

    protected $table = 'faturat_dalese';

    // Lidhja me tabelen faturat_dalese_artikuj, ne te cilen merren te gjitha artikujt qe ka kjo fature.
    public function artikujtEFatures(){
        return $this->hasMany(ArtikujFatureDalese::class, 'id_fature');
    }

    // Lidhja me tabelen faturat_dalese_artikuj, ne te cilen merren te gjitha artikujt qe ka kjo fature.
    public function rezervimFatureDhome(){
        return $this->hasMany(RezervimFatureDhome::class, 'id_fature');
    }

    // Lidhja me tabelen e dyqaneve, e cila merr dyqanin per secilin rekord.
    public function dyqani(){
        return $this->belongsTo(Dyqani::class, 'id_dyqani');
    }

    // Lidhja me tabelen e menyrave te pageses, e cila merr menyren e pageses per secilin rekord.
    public function menyraPageses(){
        return $this->belongsTo(TipPagese::class, 'id_tip_pagese');
    }

    // Lidhja me tabelen e monedhave, e cila merr monedhen per secilin rekord.
    public function monedha(){
        return $this->belongsTo(Monedha::class, 'id_monedhe');
    }

    // Lidhja me tabelen e klienteve, e cila merr klientin per secilin rekord.
    public function klienti(){
        return $this->belongsTo(Klienti::class, 'id_klienti');
    }

}
