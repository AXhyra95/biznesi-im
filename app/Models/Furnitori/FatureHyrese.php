<?php

namespace App\Models\Furnitori;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Furnitori\ArtikujFatureHyrese;

class FatureHyrese extends Model
{

    use HasFactory;

    public $fillable = [ 'id_admin', 'id_funitori', 'id_punonjesi', 'id_dyqani', 'id_gjendje', 'id_monedhe', 'numer_fature', 'nentotal', 'zbritja_ekstra', 'total', 'transporti', 'data_fatures', 'shenime', 'delete', 'created_at']; 

    protected $table = 'faturat_hyrese';

    // Lidhja me tabelen faturat_hyrese_artikuj, ne te cilen merren te gjitha artikujt qe ka kjo fature.
    public function artikujtEFatures(){
        return $this->hasMany(ArtikujFatureHyrese::class, 'id_fature');
    }

}
