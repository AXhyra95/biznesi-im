<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Traits\HasRoles;
use App\Models\Magazina\PunonjesDyqane;
use App\Models\Parametrat\Qyteti;

class User extends Authenticatable
{
    use HasFactory, Notifiable;
    use HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // Merr id e adminit. 
    public function merrAdminId() {
       return Auth::id();
    }

    // Lidhja me tabelen e qyteteve, e cila merr qytetin per secilin rekord.
    public function qyteti(){
        return $this->belongsTo(Qyteti::class, 'id_qyteti');
    }

    // Lidhja me tabelen punonjes dyqan, ne te cilen merren te gjitha lidhjet me dyqanet qe ka ky punonjes.
    public function dyqanePunonjes() {
        return $this->hasMany(PunonjesDyqane::class, 'id_punonjesi');
    }
}
