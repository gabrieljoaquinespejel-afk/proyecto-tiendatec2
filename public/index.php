<?php
require_once __DIR__ . '/../src/repositorios/RepositorioProductos.php';
require_once __DIR__ . '/../src/vistas/funciones.php';

$repo = new RepositorioProductos(__DIR__ . '/../datos/datos.json');
$todos = $repo->obtenerTodos();
$destacados = array_slice($todos, 0, 3);
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>tienda tec</title>
        <link rel="stylesheet" href="assets/css/estilos.css">
    </head>
    <body> 
        <header>
            <h1>bienvenido a tienda tec</h1>
            <nav aria-label="principal">
                <a href="index.php" aria-current="page">Inicio</a> 
                <a href="productos.php">Catalogo</a> 
                <a href="contacto.php">Contacto</a> 
            </nav> 
        </header>
        <main>
            <section>
                <h2>Catalogo de productos</h2>
                <p>Encuentra los mejores productos en tienda tec.</p>
            </section>

            <section>
                <h2>Productos destacados</h2>
                <div class="tarjetas-productos">
                    <?php foreach ($destacados as $producto): ?>
                        <?= tarjetaProducto($producto) ?>
                    <?php endforeach; ?>
                </div>
            </section>
        </main>

        <footer>
            <p>&copy; 2026 tienda tec. Todos los derechos reservados.</p>
        </footer>
    </body>
</html>