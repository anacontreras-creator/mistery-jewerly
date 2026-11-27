<?php

namespace App\Models;

use CodeIgniter\Model;

class CarritoModel extends Model
{
    protected $table = 'carrito';
    protected $primaryKey = 'id_carrito';

    protected $allowedFields = [
        'id_usuario',
        'id_productos',
        'cantidad',
        'fecha_agregado'
    ];

    protected $useTimestamps = false;

    // Calcular el total de los productos
    public function calcularTotal($productos)
    {
        $total = 0;

        foreach ($productos as $producto) {
            $total += $producto['precio'] * $producto['cantidad'];
        }

        return $total;
    }

    // Determinar si corresponde envío gratis
    public function tieneEnvioGratis($total)
    {
        return $total >= 100000;
    }
}
