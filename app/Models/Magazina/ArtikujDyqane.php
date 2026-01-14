<?php

namespace App\Models\Magazina;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Magazina\Dyqani;

class ArtikujDyqane extends Model
{
    use HasFactory;
 
    public $fillable = [ 'id_admin', 'id_dyqani', 'id_artikulli']; 
    protected $table = 'artikuj_dyqane';

    // Lidhja me tabelen e dyqanit, e cila merr dyqanin per secilin rekord.
    public function dyqani(){
        return $this->belongsTo(Dyqani::class, 'id_dyqani');
    }

}
