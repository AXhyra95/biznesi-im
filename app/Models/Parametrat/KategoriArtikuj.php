<?php

namespace App\Models\Parametrat;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KategoriArtikuj extends Model
{
    use HasFactory;
 
    public $fillable = [ 'id_admin', 'kategoria', 'pershkrimi', 'delete', 'created_at', 'updated_at']; 
    protected $table = 'artikujt_kategori';
    
}
