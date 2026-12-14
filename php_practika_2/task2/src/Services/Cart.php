<?php
declare(strict_types=1);

namespace Shop\Services;

use Shop\Models\Customer;
use Shop\Models\Product;

class Cart
{
    // Массив позиций в корзине
    private array $items = [];

    // При создании корзины сразу привязываем её к конкретному покупателю
    public function __construct(private Customer $customer) {}

    // Добавляем товар и его количество в корзину
    public function add(Product $p, int $qty): void
    {
        $this->items[] = ['product' => $p, 'qty' => $qty];
    }

    // Считаем общую стоимость всех товаров в корзине
    public function getTotal(): float
    {
        $total = 0.0;
        foreach ($this->items as $item) {
            $total += $item['product']->price * $item['qty'];
        }
        return $total;
    }

    public function getCustomer(): Customer
    {
        return $this->customer;
    }
}
