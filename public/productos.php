<?php
require_once __DIR__ . '/../src/repositorios/RepositorioProductos.php';
require_once __DIR__ . '/../src/vistas/funciones.php';

$repo = new RepositorioProductos(__DIR__ . '/../datos/datos.json');
$productos = $repo->obtenerTodos();
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>tienda tec - productos</title>
        <link rel="stylesheet" href="assets/css/estilos.css">
    </head>
    <body> 
        <header>
            <h1>bienvenido a tienda tec</h1>
            <nav aria-label="principal">
                <a href="index.php">Inicio</a> 
                <a href="productos.php" aria-current="page">Catalogo</a> 
                <a href="contacto.php">Contacto</a> 
            </nav> 
        </header>
        <main>
            <h2>Catalogo de productos</h2>
            <a href="agregar-producto.php" class="boton-agregar">Agregar producto +</a>
            <section class="tarjetas-productos">
                <?php foreach ($productos as $producto): ?>
                    <?= tarjetaProducto($producto) ?>
                <?php endforeach; ?>
            </section>
        </main>

        <footer>
            <p>&copy; 2026 tienda tec. Todos los derechos reservados.</p>
        </footer>
    </body>
</html>