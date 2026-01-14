<?php

namespace App\Models\Rezervimi;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Hoteli\Dhoma;

class RezervimeDhoma extends Model
{
    use HasFactory;
 
    public $fillable = [ 'id_admin', 'id_hoteli', 'id_punonjesi', 'id_rezervimi', 'id_dhoma', 'id_vakti', 'id_statusi', 'checkin', 'checkout', 'netet', 'ekstra_te_rritur', 'ekstra_te_rinje', 'ekstra_femije', 'ekstra_foshnja', 'cmimi_dhomes', 'vlera_zbritjes', 'vlera_pa_tvsh', 'vlera_me_tvsh', 'emri_klientit_dhome', 'mbiemri_klientit_dhome', 'nr_personal_klient_dhome', 'telefon_klient_dhome', 'email_klient_dhome', 'data_lindjes_klient_dhome', 'updated_at', 'created_at']; 
    protected $table = 'rezervime_dhoma';

    // Lidhja me tabelen e dhomave, e cila merr dhomen per secilin rekord.
    public function dhoma(){
        return $this->belongsTo(Dhoma::class, 'id_dhoma');
    }

}
