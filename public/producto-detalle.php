<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>tienda tec - detalle producto</title>
        <link rel="stylesheet" href="assets/css/estilos.css">
    </head>
    <body> 
        <header>
            <h1>bienvenido a tienda tec</h1>
             <nav aria-label="principal">
                <a href="index.php">Inicio</a> 
                <a href="index.php" aria-current="page">Catalogo</a> 
                <a href="index.php">Contacto</a> 
            </nav>
        </header>
        <main>
            <nav class="migas" aria-label="ruta de navegación">
                <ol> 
                    <li><a href="index.php">Inicio</a></li>
                    <li><a href="productos.php">Catalogo</a></li>
                    <li aria-current="page">Teclado mecánico</li>
                </ol>
            </nav>
            <article>
                    <h3>Teclado mecánico</h3>
                    <p>Categoria: perifericos</p>
                    <p>Precio: $899.00</p>
                    <a href="producto-detalle.php?id=2">Ver detalles</a>
            </article>
        </main>

        <footer>
            <p>&copy; 2026 tienda tec. Todos los derechos reservados.</p>
        </footer>
    </body>
</html>
