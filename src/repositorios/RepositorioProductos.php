<?php
declare(strict_types=1);

require_once __DIR__ . '/../modelos/categoria.php';
require_once __DIR__ . '/../modelos/producto.php';

class RepositorioProductos
{
    private string $rutaArchivo;
    private ?array $datosCache = null;

    public function __construct(string $rutaArchivo)
    {
        $this->rutaArchivo = $rutaArchivo;
    }

    private function leerDatos(): array
    {
        if ($this->datosCache !== null) {
            return $this->datosCache;
        }

        if (!file_exists($this->rutaArchivo)) {
            throw new RuntimeException("No se encontró el archivo de datos: {$this->rutaArchivo}");
        }

        $contenido = file_get_contents($this->rutaArchivo);
        $datos = json_decode($contenido, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new RuntimeException("Error al decodificar JSON: " . json_last_error_msg());
        }

        $this->datosCache = $datos;
        return $datos;
    }

    public function obtenerCategorias(): array
    {
        $datos = $this->leerDatos();
        $categorias = [];

        foreach ($datos['categorias'] ?? [] as $item) {
            $nombre = is_array($item) ? ($item['nombre'] ?? '') : (string) $item;
            $categorias[] = new categoria($nombre);
        }

        return $categorias;
    }

    public function obtenerTodos(): array
    {
        $datos = $this->leerDatos();
        $productos = [];

        foreach ($datos['productos'] ?? [] as $item) {
            $productos[] = producto::desdeArreglo($item);
        }

        return $productos;
    }

    public function buscarPorId(int $id): producto
    {
        foreach ($this->obtenerTodos() as $producto) {
            if ($producto->getId() === $id) {
                return $producto;
            }
        }

        throw new RuntimeException("No se encontró ningún producto con el ID: {$id}");
    }
}