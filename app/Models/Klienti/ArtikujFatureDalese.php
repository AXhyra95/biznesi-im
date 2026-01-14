<?php

namespace App\Models\Klienti;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Magazina\Artikulli;

class ArtikujFatureDalese extends Model
{
    use HasFactory;
 
    public $fillable = [ 'id_admin', 'id_dyqani', 'id_punonjesi', 'id_artikulli', 'id_fature', 'id_rezervimi_dhome', 'sasia', 'sasia_konvertuese', 'cmimi', 'zbritje', 'total_artikull', 'delete', 'created_at']; 
    protected $table = 'faturat_dalese_artikuj';

    // Lidhja me tabelen e artikujve, e cila merr artikullin per secilin rekord.
    public function artikulli(){
        return $this->belongsTo(Artikulli::class, 'id_artikulli');
    }

}
