<?php
declare(strict_types=1);

abstract class Product {
    public function __construct(
        protected string $title,
        protected float $price
    ) {}

    abstract public function getDeliveryCost(): float;
    abstract public function getCategory(): string;

    public function getTitle(): string {
        return $this->title;
    }

    public function getPrice(): float {
        return $this->price;
    }

    public function getTotalPrice(): float {
        return $this->price + $this->getDeliveryCost();
    }
}

class Book extends Product {
    public function getCategory(): string {
        return 'Книги';
    }

    public function getDeliveryCost(): float {
        return $this->price >= 1000 ? 0.0 : 300.0;
    }
}

class Appliance extends Product {
    public function getCategory(): string {
        return 'Бытовая техника';
    }

    public function getDeliveryCost(): float {
        $cost = $this->price * 0.05;
        return max($cost, 500.0);
    }
}

class DigitalProduct extends Product {
    public function getCategory(): string {
        return 'Цифровой товар';
    }

    public function getDeliveryCost(): float {
        return 0.0;
    }
}

function printCart(array $products): void {
    $totalSum = 0.0;

    foreach ($products as $item) {
        $total = $item->getTotalPrice();
        $totalSum += $total;

        echo sprintf(
            "%s [%s] — цена: %.2f руб., доставка: %.2f руб., итого: %.2f руб.
",
            $item->getTitle(),
            $item->getCategory(),
            $item->getPrice(),
            $item->getDeliveryCost(),
            $total
        );
    }

    echo sprintf("Общая сумма корзины: %.2f руб.
", $totalSum);
}

$cart = [
    new Book('Чистый код', 850),
    new Appliance('Кофемашина', 18000),
    new DigitalProduct('Подписка на IDE (1 год)', 4500),
];

printCart($cart);
