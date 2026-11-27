<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ejemplar extends Model
{
    use HasFactory;

    protected $table = 'ejemplares';
    
    protected $fillable = [
        'codigo',
        'localizacion',
        'libro_id',
        ];

    public function usuarios(){
        return $this->belongsToMany(Usuario::class);
    }

    public function libro(){
        return $this->belongsTo(Libro::class);
    }

}
