<?php
declare(strict_types=1);
require_once __DIR__ . '/../src/modelos/categoria.php';
$perifericos = new categoria("perifericos");
$audio = new categoria("audio");

echo "Categoria: " . $perifericos->getNombre() . "<br>";
echo "Categoria: " . $audio->getNombre() . '<br> ----------- <br>';

#$intento = new producto(1, 'mouse', new categoria("perifericos"), 499.00, 'texto', 25, 'img.png');
#echo $intento->getId();
$mouse = producto::desdeArreglo([
    'id' => 1,
    'nombre' => 'mouse',
    'categoria' => 'perifericos',
    'precio' => 499.00,
    'descripcion' => 'mouse inalambrico de alta precision',
    'stock' => 25,
    'imagen' => 'https://placehold.co/200x150?text=mouse'
]);

echo $mouse->getNombre(). '('.$mouse->getCategoria()->getNombre(). ')' . ' y cuesta ' . $mouse->getPrecioformateado() . '<br>';
echo $mouse->getDisponibilidad() ? 'existe stock' : 'no hay stock';
?>