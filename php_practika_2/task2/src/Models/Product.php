<?php
declare(strict_types=1);

// Пространство имён (namespace) — как виртуальная папка, чтобы классы не путались
namespace Shop\Models;

class Product
{
    // Продвижение свойств прямо в конструкторе (удобный синтаксис PHP 8)
    public function __construct(
        public string $name,
        public float $price
    ) {}
}
