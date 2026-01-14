<?php

namespace App\Models\Parametrat;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tvsh extends Model
{
    use HasFactory;
 
    public $fillable = [ 'id_admin', 'vlera', 'kodi', 'perjashtimitvsh', 'delete', 'created_at', 'updated_at']; 

    protected $table = 'para_tvsh';
    
}
