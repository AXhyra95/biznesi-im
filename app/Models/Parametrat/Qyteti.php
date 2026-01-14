<?php

namespace App\Models\Parametrat;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Qyteti extends Model
{
    use HasFactory;
 
    public $fillable = [ 'id_admin', 'id_shteti', 'qyteti', 'delete', 'created_at', 'updated_at'];
    protected $table = 'para_qytetet';
}
