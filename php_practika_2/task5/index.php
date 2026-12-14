<?php
declare(strict_types=1);

class Employee
{
    public string $name;             // Видно отовсюду
    protected float $baseSalary;     // Видно внутри Employee и в классах-наследниках (Manager, Developer)
    private string $passport;        // Видно ТОЛЬКО внутри самого класса Employee
    private array $salaryHistory = [];

    public function __construct(string $name, float $baseSalary, string $passport)
    {
        $this->name = $name;
        $this->baseSalary = $baseSalary;
        $this->passport = $passport;
        $this->salaryHistory[] = "Начальный оклад: $baseSalary";
    }

    // Итоговая зарплата (у базового сотрудника равна просто окладу)
    public function getSalary(): float
    {
        return $this->baseSalary;
    }

    // Повышение оклада на указанный процент (от 1% до 50%)
    public function raiseSalary(float $percent): void
    {
        $this->validatePercent($percent); // Вызываем приватный метод проверки
        $old = $this->baseSalary;
        $this->baseSalary += $this->baseSalary * ($percent / 100);
        $this->salaryHistory[] = "Повышение на {$percent}%: {$old} -> {$this->baseSalary}";
    }

    // Возвращает замаскированный паспорт: звёздочки + последние 4 символа
    // Ключевое слово final запрещает наследникам менять этот метод!
    final public function getMaskedPassport(): string
    {
        $last4 = substr($this->passport, -4);
        return "**** **" . $last4;
    }

    public function getSalaryHistory(): array
    {
        return $this->salaryHistory;
    }

    // Расчёт налога 13% (protected — доступен наследникам для расчёта чистой зарплаты)
    protected function calculateTax(float $amount): float
    {
        return round($amount * 0.13, 2);
    }

    // Удобный публичный метод для вывода зарплаты после вычета налога
    public function getNetSalary(): float
    {
        $gross = $this->getSalary();
        return $gross - $this->calculateTax($gross);
    }

    // Приватная проверка процента: скрыта от внешнего кода и даже от наследников
    private function validatePercent(float $p): void
    {
        if ($p < 1 || $p > 50) {
            throw new InvalidArgumentException("Процент повышения должен быть от 1 до 50");
        }
    }
}

class Manager extends Employee
{
    private int $teamSize;

    public function __construct(string $name, float $baseSalary, string $passport, int $teamSize)
    {
        parent::__construct($name, $baseSalary, $passport); // Вызываем конструктор родителя
        $this->teamSize = $teamSize;
    }

    // Переопределяем расчёт зарплаты: оклад + 5000 за каждого подчинённого
    public function getSalary(): float
    {
        // Можем обращаться к $this->baseSalary, потому что оно protected
        return $this->baseSalary + ($this->teamSize * 5000);
    }

    // Метод для проверки экспериментов из таблицы (пункт 7)
    public function testAccess(): void
    {
        echo "Manager читает baseSalary: " . $this->baseSalary . PHP_EOL;
        // echo $this->passport; // ОШИБКА: Undefined property / Cannot access private property Employee::$passport
    }
}

class Developer extends Employee
{
    private string $level; // junior, middle, senior

    public function __construct(string $name, float $baseSalary, string $passport, string $level)
    {
        parent::__construct($name, $baseSalary, $passport);
        $this->level = strtolower($level);
    }

    public function getSalary(): float
    {
        // Подбираем коэффициент в зависимости от уровня разработчика
        $coef = match ($this->level) {
            'junior' => 1.0,
            'middle' => 1.5,
            'senior' => 2.0,
            default => 1.0,
        };
        return $this->baseSalary * $coef;
    }

    // Пункт 6: Попытка переопределить final-метод getMaskedPassport()
    // Если раскомментировать код ниже, PHP выдаст ошибку при запуске:
    // Fatal error: Cannot override final method Employee::getMaskedPassport()
    /*
    public function getMaskedPassport(): string
    {
        return "1234";
    }
    */

    public function testAccess(): void
    {
        // $this->validatePercent(10); // ОШИБКА: Call to private method Employee::validatePercent() from scope Developer
    }
}

// --- Создаём массив разных сотрудников ---
$emp = new Employee('Ольга', 40000, '7514 123456');
$mgr = new Manager('Дмитрий', 60000, '7518 654321', 4);
$dev = new Developer('Роберт', 80000, '7520 987654', 'middle');

$dev->raiseSalary(10); // Повышаем оклад разработчику на 10%

$staff = [$emp, $mgr, $dev];

echo "=== Ведомость сотрудников ===" . PHP_EOL;
foreach ($staff as $person) {
    $type = $person::class; // Получаем имя класса объекта (Employee, Manager или Developer)
    echo "{$person->name} ($type) | Паспорт: {$person->getMaskedPassport()} | ";
    echo "До налога: {$person->getSalary()} ₽ | После налога: {$person->getNetSalary()} ₽" . PHP_EOL;
}

echo PHP_EOL . "=== Пункт 7: Проверка доступа ===" . PHP_EOL;
echo "Чтение \$name снаружи: " . $emp->name . PHP_EOL;
// echo $emp->baseSalary;      // Ошибка: Cannot access protected property Employee::$baseSalary
$mgr->testAccess();
// $emp->calculateTax(10000);  // Ошибка: Call to protected method Employee::calculateTax() from global scope
$dev->testAccess();

/*
 * ТАБЛИЦА ЭКСПЕРИМЕНТОВ ДЛЯ ОТЧЁТА (Пункт 7):
 * 1. Чтение $name снаружи             -> Работает (выводит имя, так как public)
 * 2. Чтение $baseSalary снаружи       -> Fatal error: Cannot access protected property Employee::$baseSalary
 * 3. Чтение $baseSalary в Manager     -> Работает (protected доступен наследникам)
 * 4. Чтение $passport в Manager       -> Warning: Undefined property Manager::$passport (private родителя не наследуется)
 * 5. Вызов calculateTax() снаружи     -> Fatal error: Call to protected method Employee::calculateTax() from global scope
 * 6. Вызов validatePercent() в Dev    -> Fatal error: Call to private method Employee::validatePercent() from scope Developer
 *
 * ОТВЕТ НА ДОПОЛНИТЕЛЬНОЕ ЗАДАНИЕ (на отлично):
 * Почему оклад сделан protected, а не public, и чем рискует программа, если сделать все свойства public?
 * 1) Protected позволяет дочерним классам (Manager и Developer) использовать $this->baseSalary в своих формулах расчёта зарплаты,
 *    но закрывает прямой доступ к переменной из внешнего кода.
 * 2) Если сделать все свойства public, любой внешний код сможет в обход проверок написать $emp->baseSalary = -500000
 *    или $emp->passport = '123', сломав бизнес-логику, валидацию процентов и историю изменений зарплаты.
 */
