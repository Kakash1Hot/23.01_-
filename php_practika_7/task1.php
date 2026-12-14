<?php

class Product
{
    public static int $total = 0;
    public string $title;

    public function __construct(string $title)
    {
        $this->title = $title;
        self::$total++;
    }

    public static function getTotal(): int
    {
        return self::$total;
    }
}

$p1 = new Product("Ноутбук");
$p2 = new Product("Мышь");
$p3 = new Product("Коврик");
$p4 = new Product("Наушники");
$p5 = new Product("Веб-камера");

echo "Всего товаров создано: " . Product::getTotal() . "<br>";

unset($p3);

echo "После удаления одного объекта: " . Product::getTotal() . "<br>";
echo "Пояснение: статическое свойство принадлежит самому классу, а не конкретному экземпляру, и в деструкторе мы его не уменьшали, поэтому счётчик не изменился.";
