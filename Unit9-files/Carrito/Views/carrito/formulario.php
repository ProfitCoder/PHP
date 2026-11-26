<h1>Carrito de la Compra</h1>

<h2>Introduce los productos que deseas comprar</h2>

<form method="post" action="<?= e(url('carrito')) ?>">
    <p>
        <label>Dime el producto</label>
        <input type="text" name="product" required>
    </p>

    <p>
        <label>Cuántas unidades
            <select name="unit">
                <?php for ($i = 1; $i <= 10; $i++): ?>
                    <option value="<?= $i ?>"><?= $i ?></option>
                <?php endfor; ?>
            </select>
        </label>
    </p>
    <button type="submit">Añadir a la cesta</button>
</form>

<form method="get" action="<?= e(url('pedidos')) ?>">
    <button type="submit">Comprar</button>
</form>