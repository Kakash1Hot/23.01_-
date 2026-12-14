<?php
declare(strict_types=1);

// Трейт (trait) — это готовый блок кода (свойства и методы), который можно "вставить" в любой класс.
trait LoggerTrait
{
    private array $logs = [];

    public function log(string $message): void
    {
        $time = date('Y-m-d H:i:s');
        $this->logs[] = "[$time] $message";
    }

    public function getLogs(): array
    {
        return $this->logs;
    }

    public function clearLogs(): void
    {
        $this->logs = [];
    }
}

// Сервис пользователей
class UserService
{
    use LoggerTrait; // Подключаем трейт внутрь класса

    public function register(string $username): void
    {
        // Имитация регистрации
        $this->log("Зарегистрирован новый пользователь: $username");
    }
}

// Сервис заказов (никак не связан с UserService)
class OrderService
{
    use LoggerTrait; // Подключаем тот же самый трейт

    public function createOrder(int $orderId, float $total): void
    {
        // Имитация создания заказа
        $this->log("Создан заказ №{$orderId} на сумму {$total} руб.");
    }
}

// --- Демонстрация ---
$userService = new UserService();
$orderService = new OrderService();

$userService->register('ivan_99');
$userService->register('anna_k');

$orderService->createOrder(101, 4500);
$orderService->createOrder(102, 1290);

echo "Логи UserService до очистки:" . PHP_EOL;
print_r($userService->getLogs());

echo "Логи OrderService до очистки:" . PHP_EOL;
print_r($orderService->getLogs());

// Очищаем журнал ТОЛЬКО у UserService
$userService->clearLogs();

echo PHP_EOL . "После очистки UserService:" . PHP_EOL;
echo "Записей в UserService: " . count($userService->getLogs()) . PHP_EOL;
echo "Записей в OrderService (остались нетронутыми): " . count($orderService->getLogs()) . PHP_EOL;

/*
 * ОТВЕТ НА ВОПРОС В ЗАДАНИИ:
 * Почему трейт здесь удобнее наследования?
 * 1) UserService и OrderService — это логически разные сущности (сервис пользователей не "является"
 *    сервисом заказов и не должен наследовать от общего базового класса только ради записи логов).
 * 2) В PHP одиночное наследование (класс может иметь только одного родителя через extends).
 *    Если бы мы использовали наследование ради логирования, классы не смогли бы унаследоваться
 *    от других нужных им родительских классов. Трейтов же можно подключить сколько угодно.
 */
