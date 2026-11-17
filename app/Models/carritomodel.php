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
}
