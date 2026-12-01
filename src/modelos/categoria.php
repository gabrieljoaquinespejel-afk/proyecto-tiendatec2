<?php
declare(strict_types=1);

class categoria {
    private string $nombre;

    public function __construct(string $n) {
        $this->nombre = $n;
    }

    public function getNombre(): string {
        return $this->nombre;
    }
}


?>