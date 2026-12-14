<?php
declare(strict_types=1);

class Triangle extends Shape
{
    public function __construct(
        private float $a,
        private float $b,
        private float $c
    ) {}

    public function getName(): string
    {
        return 'Треугольник';
    }

    public function perimeter(): float
    {
        return $this->a + $this->b + $this->c;
    }

    // Площадь по формуле Герона
    public function area(): float
    {
        $p = $this->perimeter() / 2; // Полупериметр
        return sqrt($p * ($p - $this->a) * ($p - $this->b) * ($p - $this->c));
    }
}
