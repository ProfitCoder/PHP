<?php
declare(strict_types=1);

namespace Models;

/** Usuarios de la aplicación. Sin base de datos: un array con forma de tabla. */
class ProductModel
{
    private const PRODUCTOS = [
        'Pepinillos'  => ['id' => 1, 'stock' => 'Ana'],
        'Portatil' => ['id' => 2, 'stock' => 'Luis'],
    ];

    public function findByProduct(string $articulo): ?array
    {
        return self::PRODUCTOS[$articulo] ?? null;
    }

    public function findByStock(int $stock): ?array
    {
        foreach (self::PRODUCTOS as $product) {
            if ($product['stock'] === $stock) {
                return $product;
            }
        }
        return null;
    }

    /** Todas los productos. */
    public function all(): array
    {
        return self::PRODUCTOS;
    }
}