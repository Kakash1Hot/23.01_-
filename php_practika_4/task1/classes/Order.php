<?php
declare(strict_types=1);

class Order
{
    private User $user;
    private array $products; // Массив объектов Product

    public function __construct(User $user, array $products)
    {
        $this->user = $user;
        $this->products = $products;
    }

    // Считает общую стоимость всех товаров в заказе
    public function getTotal(): float
    {
        $sum = 0.0;
        foreach ($this->products as $product) {
            $sum += $product->price;
        }
        return $sum;
    }

    public function getUser(): User
    {
        return $this->user;
    }
}
