<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    protected $table = 'usuarios';
    protected $primaryKey = 'usuario_id'; // Cambia si tu tabla tiene otro nombre de clave primaria
    protected $fillable = [
        'nombre',
        'apellido',
        'email',
        'password',
        'tipo',
    ];
}