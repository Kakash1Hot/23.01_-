<?php
declare(strict_types=1);

namespace App;

abstract class Product
{
    public const TAX = 0.2; // Налоговая ставка 20%
    private static int $count = 0;

    // Продвижение свойств конструктора + readonly для названия
    public function __construct(
        public readonly string $title,
        protected float $price
    ) {
        self::$count++;
    }

    public static function getCount(): int
    {
        return self::$count;
    }

    // Абстрактный метод: каждый вид товара считает итоговую цену по своей формуле
    abstract public function getFinalPrice(): float;

    // Общий метод для вывода карточки товара
    public function getInfo(): string
    {
        $final = round($this->getFinalPrice(), 2);
        return "{$this->title} | Базовая цена: {$this->price} руб. | Итоговая цена (с НДС): {$final} руб.";
    }
}
