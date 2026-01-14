<?php

namespace App\Models\Magazina;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Magazina\ArtikujDyqane;

class Dyqani extends Model
{
    use HasFactory;
 
    public $fillable = [ 'id_admin', 'dyqani', 'njesia_biznesit', 'id_qytetit', 'adresa', 'telefon', 'pershkrimi']; 

    protected $table = 'dyqanet';
    
    // Lidhja me artikujt e fatures.
    public function fatureArtikuj(){
        return $this->hasMany(ArtikujDyqane::class, 'id_dyqani');
    }

    
}
