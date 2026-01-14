<?php

namespace App\Models\Magazina;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Magazina\ArtikujDyqane;
use App\Models\Parametrat\NjesiaMatese;
use App\Models\Parametrat\Tvsh;

class Artikulli extends Model
{
    use HasFactory;

    public $fillable = [ 'id_admin', 'id_kategorie', 'id_tvsh', 'id_njesi_matese_furnizim', 'id_njesi_matese_shitje', 'id_monedha', 'artikulli', 'cmimi_ref_dalje', 'cmimi_ref_hyrje', 'maredhenja', 'barkodi', 'pershkrimi', 'delete']; 
    
    protected $table = 'artikujt';

    // Lidhja me tabelen artikujdyqan, ne te cilen merren te gjitha lidhjet me dyqanet qe ka ky artikull.
    public function dyqaneArtikuj(){
        return $this->hasMany(ArtikujDyqane::class, 'id_artikulli');
    }

    // Lidhja me tabelen e njesive matese, e cila merr njesine per secilin rekord.
    public function njesiaMateseShitje(){
        return $this->belongsTo(NjesiaMatese::class, 'id_njesi_matese_shitje');
    }

    // Lidhja me tabelen e tvsh-se, e cila merr tvsh-ne per secilin rekord.
    public function tvsh(){
        return $this->belongsTo(Tvsh::class, 'id_tvsh');
    }

}
