<?php
declare(strict_types=1);

namespace App;

class Book extends Product
{
    // Конечная цена книги = базовая цена + налог TAX (20%)
    public function getFinalPrice(): float
    {
        return $this->price * (1 + self::TAX);
    }
}
