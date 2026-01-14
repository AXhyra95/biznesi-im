<?php

namespace App\Models\Klienti;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Rezervimi\RezervimeDhoma;
use App\Models\Klienti\ArtikujFatureDalese;

class RezervimFatureDhome extends Model
{
    use HasFactory;
 
    public $fillable = [ 'id_admin', 'id_dyqani', 'id_fature', 'id_rezervimi_dhome', 'id_rezervimi_porosi', 'id_monedha', 'pershkrimi', 'sasia', 'cmimi', 'zbritja', 'totali', 'total_patvsh']; 
    protected $table = 'rezervim_fature_dhome';

    // Lidhja me tabelen e rezervime_dhoma.
    public function rezervimeDhoma() {
        return $this->belongsTo(RezervimeDhoma::class, 'id_rezervimi_dhome');
    }

    // Lidhja me tabelen e faturat_dalese_artikuj.
    public function rezervimePorosi() {
        return $this->belongsTo(ArtikujFatureDalese::class, 'id_rezervimi_porosi');
    }

}
