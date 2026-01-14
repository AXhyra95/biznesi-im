<?php

namespace App\Models\Kalendari;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Klienti\Klienti;
use App\Models\Furnitori\Furnitori;

class Eventi extends Model
{
    use HasFactory;
 
    public $fillable = [ 'id_admin', 'id_dyqani', 'id_klienti', 'id_furnitor', 'titulli', 'ngjyra', 'data_fillimit', 'data_mbarimit', 'pershkrimi', 'delete', 'created_at', 'updated_at']; 
    protected $table = 'evente_kalendari';

    // Lidhja me tabelen e klientit.
    public function klienti(){
        return $this->belongsTo(Klienti::class, 'id_klienti');
    }

    // Lidhja me tabelen e furnitorit.
    public function furnitori(){
        return $this->belongsTo(Furnitori::class, 'id_furnitor');
    }

}
