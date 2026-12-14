<?php
declare(strict_types=1);

// Интерфейс — это строгий контракт (список методов без кода).
// Любой класс, который подпишется на этот интерфейс (implements), обязан реализовать все 3 метода.
interface PaymentInterface
{
    public function pay(float $amount): bool;
    public function refund(float $amount): bool;
    public function getMethodName(): string;
}

class CreditCard implements PaymentInterface
{
    public function __construct(private float $limit) {}

    // Платёж проходит, если сумма не превышает кредитный лимит
    public function pay(float $amount): bool
    {
        if ($amount <= $this->limit) {
            $this->limit -= $amount;
            return true;
        }
        return false;
    }

    public function refund(float $amount): bool
    {
        $this->limit += $amount;
        return true;
    }

    public function getMethodName(): string
    {
        return 'Банковская карта';
    }
}

class PayPal implements PaymentInterface
{
    public function __construct(private float $balance) {}

    // Платёж проходит, если хватает денег на балансе
    public function pay(float $amount): bool
    {
        if ($amount <= $this->balance) {
            $this->balance -= $amount;
            return true;
        }
        return false;
    }

    public function refund(float $amount): bool
    {
        $this->balance += $amount;
        return true;
    }

    public function getMethodName(): string
    {
        return 'PayPal';
    }
}

class Cash implements PaymentInterface
{
    // Наличными оплата и возврат всегда проходят успешно
    public function pay(float $amount): bool
    {
        return true;
    }

    public function refund(float $amount): bool
    {
        return true;
    }

    public function getMethodName(): string
    {
        return 'Наличные';
    }
}

// Указываем интерфейс PaymentInterface как тип параметра.
// Функция сможет принять ЛЮБОЙ способ оплаты, который реализует этот интерфейс.
function checkout(PaymentInterface $method, float $amount): void
{
    $status = $method->pay($amount) ? 'Успешно' : 'Отказ (недостаточно средств/лимита)';
    echo "[{$method->getMethodName()}] Оплата {$amount} руб. -> {$status}" . PHP_EOL;
}

// --- Демонстрация успешной и неуспешной оплаты ---
$card = new CreditCard(5000);
checkout($card, 3000); // Успешно (остаток лимита 2000)
checkout($card, 4000); // Отказ

$paypal = new PayPal(1500);
checkout($paypal, 1000); // Успешно (остаток 500)
checkout($paypal, 1000); // Отказ

$cash = new Cash();
checkout($cash, 10000); // Успешно
// Для наличных имитируем отказ только при некорректной сумме, если нужно, но по заданию Cash всегда true:
checkout($cash, 250);   // Успешно
