<?php
declare(strict_types=1);

namespace App;

class Electronics extends Product
{
    private float $warrantyPercent;

    public function __construct(string $title, float $price, float $warrantyPercent)
    {
        parent::__construct($title, $price);
        $this->warrantyPercent = $warrantyPercent;
    }

    // Конечная цена электроники = базовая цена + налог TAX + наценка за гарантию в процентах
    public function getFinalPrice(): float
    {
        $withTax = $this->price * (1 + self::TAX);
        $warrantyFee = $this->price * ($this->warrantyPercent / 100);
        return $withTax + $warrantyFee;
    }
}
