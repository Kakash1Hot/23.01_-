<?php

class Cart
{
    private array $items = [];

    public function __construct(array $items = [])
    {
        foreach ($items as $name => $price) {
            $this->addItem($name, $price);
        }
    }

    public function addItem(string $name, float $price): void
    {
        if ($price < 0) {
            throw new InvalidArgumentException("Цена товара не может быть отрицательной");
        }
        $this->items[$name] = $price;
    }

    public function removeItem(string $name): void
    {
        if (isset($this->items[$name])) {
            unset($this->items[$name]);
        }
    }

    public function getTotal(): float
    {
        return array_sum($this->items);
    }

    public function __destruct()
    {
        $count = count($this->items);
        $total = $this->getTotal();
        echo "Корзина закрыта. Товаров: {$count}, сумма: {$total} руб.<br>";
    }
}

$cart = new Cart([
    'Футболка' => 1500,
    'Кроссовки' => 6400
]);

$cart->addItem('Носки', 350);
$cart->removeItem('Футболка');

echo "Текущая сумма корзины: " . $cart->getTotal() . " руб.<br>";
