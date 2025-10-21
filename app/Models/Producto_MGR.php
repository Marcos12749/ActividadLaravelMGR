<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto_MGR extends Model
{
    use HasFactory;

    protected $table = 'productos_mgr';

    protected $fillable = [
        'nombre',
        'descripcion',
        'precio',
        'stock',
    ];

    protected $casts = [
        'precio' => 'decimal:2',
        'stock' => 'integer',
    ];

    public function scopeDisponibles($query)
    {
        return $query->where('stock', '>', 0);
    }

    public function estaDisponible(): bool
    {
        return $this->stock > 0;
    }

    public function getPrecioFormateado(): string
    {
        return number_format($this->precio, 2, ',', '.') . ' €';
    }
}
