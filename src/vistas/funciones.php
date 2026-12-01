<?php
declare(strict_types=1);

function escapar(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}

function tarjetaProducto(producto $producto): string
{
    $id = $producto->getId();
    $nombre = escapar($producto->getNombre());
    // Si en categoria.php el getter se llama distinto a getNombre(), ajústalo aquí:
    $categoria = escapar($producto->getCategoria()->getNombre());
    $precio = escapar($producto->obtenerPrecioformateado());
    $descripcion = escapar($producto->getDescripcion());

    $estadoHtml = !$producto->estaDisponible()
        ? '<p class="etiqueta-agotado"><strong>Agotado</strong></p>'
        : '<p class="etiqueta-stock">Disponibles: ' . $producto->getStock() . '</p>';

    return <<<HTML
    <article>
        <img src="https://placehold.co/200x150" alt="Foto de {$nombre}">
        <div class="tarjeta-productos-info"> 
            <h3>{$nombre}</h3>
            <p class="etiqueta-categoria">Categoria: {$categoria}</p>
            <p class="tarjeta-producto-precio">Precio: {$precio}</p>
            {$estadoHtml}
            <p class="texto-secundario">Descripción: {$descripcion}</p>
            <a class="enlace-detalle" href="producto-detalle.php?id={$id}">Ver detalles</a>
        </div>
    </article>
    HTML;
}