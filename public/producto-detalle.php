<?php
require_once __DIR__ . '/../src/repositorios/RepositorioProductos.php';
require_once __DIR__ . '/../src/vistas/funciones.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$producto = null;

try {
    if ($id <= 0) {
        throw new RuntimeException("ID de producto no válido.");
    }
    $repo = new RepositorioProductos(__DIR__ . '/../datos/datos.json');
    $producto = $repo->buscarPorId($id);
} catch (Throwable $e) {
    http_response_code(404);
}
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>tienda tec - <?= $producto ? escapar($producto->getNombre()) : 'Producto no encontrado' ?></title>
        <link rel="stylesheet" href="assets/css/estilos.css">
    </head>
    <body> 
        <header>
            <h1>bienvenido a tienda tec</h1>
             <nav aria-label="principal">
                <a href="index.php">Inicio</a> 
                <a href="productos.php">Catalogo</a> 
                <a href="contacto.php">Contacto</a> 
            </nav>
        </header>
        <main>
            <nav class="migas" aria-label="ruta de navegación">
                <ol> 
                    <li><a href="index.php">Inicio</a></li>
                    <li><a href="productos.php">Catalogo</a></li>
                    <li aria-current="page"><?= $producto ? escapar($producto->getNombre()) : 'No encontrado' ?></li>
                </ol>
            </nav>

            <?php if ($producto === null): ?>
                <article>
                    <h2>Producto no encontrado (Error 404)</h2>
                    <p>El producto que buscas no existe o fue retirado del catálogo.</p>
                    <a class="enlace-detalle" href="productos.php">Volver al catálogo</a>
                </article>
            <?php else: ?>
                <article>
                    <img src="https://placehold.co/300x200" alt="Foto de <?= escapar($producto->getNombre()) ?>">
                    <h3><?= escapar($producto->getNombre()) ?></h3>
                    <p class="etiqueta-categoria">Categoria: <?= escapar($producto->getCategoria()->getNombre()) ?></p>
                    <p class="tarjeta-producto-precio">Precio: <?= escapar($producto->obtenerPrecioformateado()) ?></p>
                    <p class="texto-secundario">Descripción: <?= escapar($producto->getDescripcion()) ?></p>
                    <?php if (!$producto->estaDisponible()): ?>
                        <p><strong>Estado: Agotado</strong></p>
                    <?php else: ?>
                        <p>Existencias disponibles: <?= $producto->getStock() ?></p>
                    <?php endif; ?>
                    <a class="enlace-detalle" href="productos.php">Volver al catálogo</a>
                </article>
            <?php endif; ?>
        </main>

        <footer>
            <p>&copy; 2026 tienda tec. Todos los derechos reservados.</p>
        </footer>
    </body>
</html>