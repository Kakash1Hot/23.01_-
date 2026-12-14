<?php

interface Shape
{
    public function area(): float;
    public function perimeter(): float;
}

class Rectangle implements Shape
{
    private float $width;
    private float $height;

    public function __construct(float $width, float $height)
    {
        $this->width = $width;
        $this->height = $height;
    }

    public function area(): float
    {
        return $this->width * $this->height;
    }

    public function perimeter(): float
    {
        return 2 * ($this->width + $this->height);
    }
}

class Circle implements Shape
{
    private float $radius;

    public function __construct(float $radius)
    {
        $this->radius = $radius;
    }

    public function area(): float
    {
        return pi() * $this->radius * $this->radius;
    }

    public function perimeter(): float
    {
        return 2 * pi() * $this->radius;
    }
}

$shapes = [
    new Rectangle(4, 5),
    new Circle(3),
    new Rectangle(10, 2.5),
    new Circle(6)
];

foreach ($shapes as $index => $shape) {
    $num = $index + 1;
    $area = round($shape->area(), 2);
    $perim = round($shape->perimeter(), 2);
    echo "Фигура #{$num} (" . get_class($shape) . "): площадь = {$area}, периметр = {$perim}<br>";
}
