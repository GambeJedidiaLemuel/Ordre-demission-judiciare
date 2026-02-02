<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Fonctionnaire extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['nom','prenom','numsomme','grade'];

    
}
