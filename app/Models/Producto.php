<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    use HasFactory;

    protected $table = 'productos';

    protected $fillable = ['nombre', 'precio', 'stock', 'descripcion', 'categoria_id', 'imagen'];

    
    public function categoria() {
        return $this->belongsTo(Categoria::class);
    }

   
    public function scopeSearch($query, $term) {
        return $query->where('nombre', 'LIKE', '%' . $term . '%')
                     ->orWhere('descripcion', 'LIKE', '%' . $term . '%');
    }
}