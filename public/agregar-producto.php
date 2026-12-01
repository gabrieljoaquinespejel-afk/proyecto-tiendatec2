<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>tienda tec - Agregar Producto</title>
        <link rel="stylesheet" href="assets/css/estilos.css">
    </head>
    <body> 
        <header>
            <h1>bienvenido a tienda tec</h1>
            <nav>
                <a href="index.php">Inicio</a> 
                <a href="index.php">Catalogo</a> 
                <a href="index.php">Contacto</a> 
            </nav> 
        </header>
        <main>
            <section>
                <h2>Agregar Nuevo Producto</h2>
                <form action="#" method="post">
                    <div class="campo">
                        <label for="nombre">Nombre del Producto:</label>
                        <input type="text" name="nombre" id="nombre" required>
                    </div>
                    <br>
                    <div class="campo">
                        <label for="categoria">Categoría:</label>
                        <input type="text" name="categoria" id="categoria" required>
                    </div>
                    <br>
                    <div class="campo">
                        <label for="precio">Precio:</label>
                        <input type="number" name="precio" id="precio" step="0.01" min="0">
                    </div>
                    <br>
                    <div class="campo">
                        <label for="stock">Stock:</label>
                        <input type="number" name="stock" id="stock" min="0" max="999" required aria-describedby="ayuda-stock">
                        <p class="ayuda-stock" id="ayuda-stock">Piezas disponibles, entre 0 y 999</p>
                        <p class="error-campo" id="error-stock">Ingrese un valor entre 0 y 999</p>
                    </div>

                    <button type="submit" class="boton-agregar">Agregar Producto</button> 
                </form>
            </section>
        </main>

        <footer>
            <p>&copy; 2026 tienda tec. Todos los derechos reservados.</p>
        </footer>
    </body>
</html>
