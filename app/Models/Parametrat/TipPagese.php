<?php

namespace App\Models\Parametrat;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipPagese extends Model
{
    use HasFactory;
 
    public $fillable = [ 'id_admin', 'vlera', 'tipi_pageses', 'pershkrimi_pageses', 'delete', 'created_at', 'updated_at']; 
    protected $table = 'para_tip_pagese';
    
}
