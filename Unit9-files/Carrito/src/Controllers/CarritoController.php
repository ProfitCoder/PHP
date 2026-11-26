<?php

declare(strict_types=1);

namespace Controllers;

use Core\Pages;
use Core\Session;

final class CarritoController
{
    public function mostrar(): void
    {
        (new Pages())->render('carrito/formulario');
    }

    public function add(): void
    {
        $producto = trim($_POST['product'] ?? '');
        $cantidad = (int) ($_POST['unit'] ?? 0);

        if ($producto === '' || $cantidad < 1 || $cantidad > 10)
        {
            redirect('carrito');
        }

        $cesta = Session::get('productosEnCesta', []);

        if (isset($cesta[$producto]))
        {
            $cesta[$producto] += $cantidad;
        }
        else
        {
            $cesta[$producto] = $cantidad;
        }

        Session::set('productosEnCesta', $cesta);

        redirect('carrito');
    }

    public function comprar(): void
    {
        $cesta = Session::get('productosEnCesta', []);

        (new Pages())->render('carrito/pedidos', [
            'cesta' => $cesta
        ]);
    }
}