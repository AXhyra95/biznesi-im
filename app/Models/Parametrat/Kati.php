<?php

namespace App\Models\Parametrat;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Hoteli\Dhoma;

class Kati extends Model
{

    use HasFactory;

    public $fillable = [ 'id_admin', 'id_dyqani', 'kati', 'pershkrimi', 'hapur', 'delete', 'created_at', 'updated_at']; 

    protected $table = 'katet';

    // Lidhja me tabelen dhomat, ne te cilen merren te gjitha dhomat qe ka ky kat.
    public function dhomatEKatit(){
        return $this->hasMany(Dhoma::class, 'id_kati')->where('delete', '=', false);
    }

}
