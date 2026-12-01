<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Pago extends BaseController
{
    public function mysterybox()
    {
        $accessToken = env('MP_ACCESS_TOKEN');

        if (!$accessToken) {
            return 'Error: falta configurar el Access Token de Mercado Pago en el archivo .env';
        }

        $datos = [
            'items' => [
                [
                    'title' => 'Mystery Box - Mystery Jewelry',
                    'quantity' => 1,
                    'currency_id' => 'ARS',
                    'unit_price' => 68000
                ]
            ],
            'back_urls' => [
                'success' => site_url('pago/exito'),
                'pending' => site_url('pago/pendiente'),
                'failure' => site_url('pago/error')
            ]
        ];

        $ch = curl_init('https://api.mercadopago.com/checkout/preferences');

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $accessToken
        ]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($datos));

        $respuesta = curl_exec($ch);
        $codigo = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        curl_close($ch);

        if ($codigo >= 200 && $codigo < 300) {
            $resultado = json_decode($respuesta, true);

            $urlPago = $resultado['sandbox_init_point']
                ?? $resultado['init_point']
                ?? null;

            if ($urlPago) {
                return redirect()->to($urlPago);
            }
        }

        return 'No se pudo generar el pago. Revisá las credenciales de Mercado Pago.';
    }

    public function exito()
    {
        return '¡Gracias! Mercado Pago informó que el pago fue aprobado. Estamos verificando la operación.';
    }

    public function pendiente()
    {
        return 'Tu pago está pendiente.';
    }

    public function error()
    {
        return 'El pago no pudo realizarse.';
    }
}