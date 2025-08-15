<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    use HasFactory;

    /**
     * Los atributos que se pueden asignar masivamente.
     */
    protected $fillable = [
        'nombre',
        'codigo',
        'existencia',
        'id_bodega',
        'descripcion',
        'estado',
    ];

    /**
     * Define la relación con Bodega.
     */
    public function bodega()
    {
        return $this->belongsTo(Bodega::class, 'id_bodega');
    }
}