<?php

use Controllers\CarritoController;
use Core\Router;

Router::add('get', '/', function () {
    redirect('carrito');
});

Router::add('get', 'carrito', [CarritoController::class, 'mostrar']);
Router::add('post', 'carrito', [CarritoController::class, 'add']);
Router::add('get', 'pedidos', [CarritoController::class, 'comprar']);