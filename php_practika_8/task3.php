<?php

trait Loggable
{
    private array $logs = [];

    public function log(string $message): void
    {
        $this->logs[] = '[' . date('Y-m-d H:i:s') . '] ' . $message;
    }

    public function printLogs(): void
    {
        foreach ($this->logs as $entry) {
            echo $entry . '<br>';
        }
    }
}

trait Timestampable
{
    private string $createdAt;

    public function setCreatedAt(): void
    {
        $this->createdAt = date('Y-m-d H:i:s');
    }

    public function getCreatedAt(): string
    {
        return $this->createdAt;
    }
}

class Order
{
    use Loggable, Timestampable;

    private string $item;

    public function __construct(string $item)
    {
        $this->item = $item;
        $this->setCreatedAt();
        $this->log("Создан заказ на товар: {$this->item}");
    }

    public function complete(): void
    {
        $this->log("Заказ '{$this->item}' выполнен");
    }
}

class User
{
    use Loggable;

    public string $username;

    public function __construct(string $username)
    {
        $this->username = $username;
        $this->log("Пользователь {$this->username} авторизовался");
    }
}

$order = new Order("Механическая клавиатура");
$order->complete();
echo "Время создания заказа: " . $order->getCreatedAt() . "<br>";
$order->printLogs();

echo "<hr>";

$user = new User("kobalyan_dev");
$user->log("Изменил настройки профиля");
$user->printLogs();
