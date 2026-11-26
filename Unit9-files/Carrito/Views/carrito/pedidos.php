<h1>El contenido de la cesta de la compra es:</h1>

<table>
    <thead>
        <tr>
            <th>Artículo</th>
            <th>Cantidad</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($cesta as $producto => $cantidad): ?>
            <tr>
                <td><?= e((string) $producto) ?></td>
                <td><?= e((string) $cantidad) ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<a href="<?= e(url('carrito')) ?>">Volver al carrito</a>