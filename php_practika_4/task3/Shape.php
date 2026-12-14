<?php
declare(strict_types=1);

abstract class Shape
{
    // Абстрактные методы: только заголовки без реализации.
    // Каждый наследник сам решает, как считать площадь, периметр и своё название.
    abstract public function area(): float;
    abstract public function perimeter(): float;
    abstract public function getName(): string;

    // Обычный метод: общий для всех фигур
    public function describe(): string
    {
        $area = round($this->area(), 2);
        $perim = round($this->perimeter(), 2);
        return "{$this->getName()}: площадь = {$area}, периметр = {$perim}";
    }
}
