<?php
declare(strict_types=1);

require_once __DIR__ . '/categoria.php';

class producto {
    private const CAMPOS_OBLIGATORIOS = [
        'id', 'nombre', 'categoria', 'precio', 'descripcion', 'stock', 'imagen'
    ];

    private int $id;
    private string $nombre;
    private categoria $categoria;
    private float $precio;
    private string $descripcion;
    private int $stock;
    private string $imagen;

    private function __construct(
        int $id,
        string $nombre,
        categoria $categoria,
        float $precio,
        string $descripcion,
        int $stock,
        string $imagen
    ) {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->categoria = $categoria;
        $this->precio = $precio;
        $this->descripcion = $descripcion;
        $this->stock = $stock;
        $this->imagen = $imagen;
    }

    private static function validarCampos(array $registro): void {
        foreach (self::CAMPOS_OBLIGATORIOS as $campo) {
            if (!array_key_exists($campo, $registro)) {
                throw new InvalidArgumentException("el producto no tiene  campo:".$campo);
            }
        }
    }

    public static function desdeArreglo(array $registro): Producto {
        self::validarCampos($registro);
        return new producto(
            (int) $registro['id'],
            (string) $registro['nombre'],
            new categoria((string) $registro['categoria']),
            (float) $registro['precio'],
            (string) $registro['descripcion'],
            (int) $registro['stock'],
            (string) $registro['imagen']
        ); 
    }

    public function getId(): int {
        return $this->id;
    }

    public function getNombre(): string {
        return $this->nombre;
    }

    public function getCategoria(): categoria {
        return $this->categoria;
    }

    public function getPrecio(): float {
        return $this->precio;
    }

    public function getDescripcion(): string {
        return $this->descripcion;
    }

    public function getStock(): int {
        return $this->stock;
    }

    public function getImagen(): string {
        return $this->imagen;
    }

    public function estaDisponible(): bool {
        return $this->stock > 0;
    }

    public function obtenerPrecioformateado(): string {
        return '$' . number_format($this->precio, 2);
    }


}



?>