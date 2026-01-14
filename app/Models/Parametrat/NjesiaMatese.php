<?php

namespace App\Models\Parametrat;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NjesiaMatese extends Model
{
    use HasFactory;
 
    public $fillable = [ 'id_admin', 'njesia', 'simboli', 'kodi', 'delete', 'created_at', 'updated_at']; 

    protected $table = 'artikuj_njesi_matese';
    
}
