<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    use HasFactory;

    // Esto es lo que falta: permite que Laravel guarde el nombre de golpe
    protected $fillable = ['nombre'];

    public function productos() {
        return $this->hasMany(Producto::class);
    }
}

