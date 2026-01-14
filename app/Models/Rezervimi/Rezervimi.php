<?php

namespace App\Models\Rezervimi;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Rezervimi\RezervimeDhoma;

class Rezervimi extends Model
{

    use HasFactory;

    public $fillable = [ 'id_admin', 'id_punonjesi', 'id_hoteli', 'id_burimi', 'id_monedha', 'numri_rezervimit', 'gjuha_klientit', 'ora_mberritjes', 'ora_nisjes', 'kursi_kembimit_rezervimit', 'shenime', 'totali_zbritjes', 'totali_pa_tvsh', 'totali_tvsh', 'totali_me_tvsh', 'updated_at', 'created_at']; 

    protected $table = 'rezervimet';

    // Lidhja me tabelen rezervime_dhoma, ne te cilen merren te gjitha dhomt qe ka ky rezervim.
    public function dhomatERezervimit(){
        return $this->hasMany(RezervimeDhoma::class, 'id_rezervimi');
    }

}
