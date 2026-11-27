<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Libro extends Model
{
    use HasFactory;

    protected $fillable = [
        'codigo',
        'editorial',
        'autor',
        'titulo',

        'imagen_url',
        'imagen_public_id',
        ];

    public function ejemplares(){
    return $this->hasMany(Ejemplar::class);
    }
}
