<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Libro extends Model
{
    protected $table = 'Libros';
    protected $fillable = ['titulo', 'anio_publicacion', 'id_categoria'];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'id_categoria');
    }

    public function autores()
    {
        return $this->belongsToMany(Autor::class, 'Libro_Autor', 'id_libro', 'id_autor');
    }

    public function detallesPrestamo()
    {
        return $this->hasMany(DetallePrestamo::class, 'id_libro');
    }
}
