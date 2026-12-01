<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ProductoModel;
use App\Models\CarritoModel;

class Checkout extends BaseController
{
    // Mostrar formulario de envío
    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $productos = $this->obtenerProductosCarrito();

        if (empty($productos)) {
            return redirect()->to('/carrito');
        }

        $total = 0;

        foreach ($productos as $producto) {
            $total += $producto['precio'] * $producto['cantidad'];
        }

        return view('checkout/index', [
            'productos' => $productos,
            'total' => $total
        ]);
    }

    // Procesar datos y generar pago
    public function procesar()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $reglas = [
            'nombre' => 'required|min_length[2]',
            'apellido' => 'required|min_length[2]',
            'email' => 'required|valid_email',
            'telefono' => 'required',
            'calle' => 'required',
            'numero' => 'required',
            'ciudad' => 'required',
            'provincia' => 'required',
            'codigo_postal' => 'required'
        ];

        if (!$this->validate($reglas)) {
            return redirect()->back()
                ->withInput()
                ->with('errores', $this->validator->getErrors());
        }

        $productos = $this->obtenerProductosCarrito();

        if (empty($productos)) {
            return redirect()->to('/carrito');
        }

        $total = 0;

        foreach ($productos as $producto) {
            $total += $producto['precio'] * $producto['cantidad'];
        }

        $accessToken = env('MP_ACCESS_TOKEN');

        if (!$accessToken) {
            return 'Falta configurar MP_ACCESS_TOKEN en .env';
        }

        $db = db_connect();
        $db->transBegin();

        try {
            // Crear pedido
            $db->table('pedidos')->insert([
                'fecha' => date('Y-m-d'),
                'total' => $total,
                'id_usuario' => session()->get('id'),
                'nombre' => $this->request->getPost('nombre'),
                'apellido' => $this->request->getPost('apellido'),
                'email' => $this->request->getPost('email'),
                'telefono' => $this->request->getPost('telefono'),
                'calle' => $this->request->getPost('calle'),
                'numero' => $this->request->getPost('numero'),
                'piso_departamento' => $this->request->getPost('piso_departamento'),
                'ciudad' => $this->request->getPost('ciudad'),
                'provincia' => $this->request->getPost('provincia'),
                'codigo_postal' => $this->request->getPost('codigo_postal'),
                'estado_pago' => 'pendiente'
            ]);

            $idPedido = $db->insertID();

            // Guardar detalle de productos
            $itemsPago = [];

            foreach ($productos as $producto) {

                $subtotal = $producto['precio'] * $producto['cantidad'];

                $db->table('detalle_pedido')->insert([
                    'id_pedido' => $idPedido,
                    'id_productos' => $producto['id_productos'],
                    'nombre_producto' => $producto['nombre'],
                    'precio_unitario' => $producto['precio'],
                    'cantidad' => $producto['cantidad'],
                    'subtotal' => $subtotal
                ]);

                $itemsPago[] = [
                    'title' => $producto['nombre'],
                    'quantity' => (int) $producto['cantidad'],
                    'currency_id' => 'ARS',
                    'unit_price' => (float) $producto['precio']
                ];
            }

            if ($db->transStatus() === false) {
                throw new \Exception('No se pudo guardar el pedido.');
            }

            $db->transCommit();

            // Crear preferencia de Mercado Pago
            $datosPago = [
                'items' => $itemsPago,
                'external_reference' => (string) $idPedido
            ];

            $ch = curl_init(
                'https://api.mercadopago.com/checkout/preferences'
            );

            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $accessToken
            ]);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($datosPago));

            $respuesta = curl_exec($ch);
            $codigo = curl_getinfo($ch, CURLINFO_HTTP_CODE);

            curl_close($ch);

            $resultado = json_decode($respuesta, true);

            if ($codigo >= 200 && $codigo < 300) {

                $db->table('pedidos')
                    ->where('id_pedido', $idPedido)
                    ->update([
                        'mp_preference_id' => $resultado['id']
                    ]);

                $urlPago = $resultado['sandbox_init_point']
                    ?? $resultado['init_point']
                    ?? null;

                if ($urlPago) {
                    return redirect()->to($urlPago);
                }
            }

            log_message('error', 'Mercado Pago: ' . $respuesta);

            return 'No se pudo generar el pago. El pedido quedó pendiente.';

        } catch (\Throwable $e) {

            $db->transRollback();

            log_message('error', $e->getMessage());

            return 'Ocurrió un error al procesar tu pedido.';
        }
    }

    // Recuperar los productos del usuario conectado
    private function obtenerProductosCarrito()
    {
        $carritoModel = new CarritoModel();
        $productoModel = new ProductoModel();

        $items = $carritoModel
            ->where('id_usuario', session()->get('id'))
            ->findAll();

        $productos = [];

        foreach ($items as $item) {
            $producto = $productoModel->find($item['id_productos']);

            if ($producto) {
                $producto['cantidad'] = (int) $item['cantidad'];
                $productos[] = $producto;
            }
        }

        return $productos;
    }
}
