<?php

namespace App\Models;
use App\Models\Fonctionnaire;
use App\Models\Destination;
use App\Models\Typemission;



use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrdreMission extends Model
{
    use HasFactory;
    protected $table = 'ordremissions';


    protected $fillable = [
        'num_ordre',
        'id_fonctionnaire',
        'id_typemission',
        'id_destination',
        'date_aller',
        'date_retour'
    ];

    public function fonctionnaire()
    {
        return $this->belongsTo(Fonctionnaire::class, 'id_fonctionnaire');
    }

    public function destination()
    {
        return $this->belongsTo(Destination::class, 'id_destination');
    }

    public function typemission()
    {
        return $this->belongsTo(Typemission::class, 'id_typemission');
    }
}
