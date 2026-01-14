<?php

namespace App\Models\Parametrat;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Monedha extends Model
{
    use HasFactory;
 
    public $fillable = [ 'id_admin', 'monedha', 'kodi', 'simboli', 'kursi_kembimit', 'delete', 'created_at', 'updated_at']; 
    protected $table = 'para_monedhat';
    
}
