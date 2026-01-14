<?php

namespace App\Models\Furnitori;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Magazina\FurnitorKlientDyqane;
use App\Models\Parametrat\Qyteti;

class Furnitori extends Model
{
    use HasFactory;

    public $fillable = [ 'id_admin', 'id_qyteti', 'email', 'statusi', 'emer', 'mbiemer', 'kompania', 'adresa', 'telefon', 'nipti', 'foto', 'delete', 'created_at', 'updated_at']; 

    protected $table = 'furnitoret';

    // Lidhja me tabelen klientdyqan, ne te cilen merren te gjitha lidhjet me dyqanet qe ka ky furnitor.
    public function dyqaneFurnitor(){
        return $this->hasMany(FurnitorKlientDyqane::class, 'id_furnitori');
    }

    // Lidhja me tabelen e qyteteve, e cila merr qytetin per secilin rekord.
    public function qyteti(){
        return $this->belongsTo(Qyteti::class, 'id_qyteti');
    }

}
