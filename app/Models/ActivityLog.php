<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    use HasFactory;

    // Campos que permitimos llenar (Mass Assignment)
    protected $fillable = [
        'accion',
        'modelo',
        'modelo_id',
        'descripcion',
        'user_id'
    ];

    // Relación con el usuario: Un log pertenece a un usuario
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
