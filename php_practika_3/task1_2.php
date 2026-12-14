<?php
declare(strict_types=1);

// abstract class — класс-заготовка. Он задаёт общие правила для всех сотрудников.
abstract class Employee
{
    protected string $name;
    protected float $baseSalary;

    public function __construct(string $name, float $baseSalary)
    {
        $this->name = $name;
        $this->baseSalary = $baseSalary;
    }

    // Абстрактный метод: пишем только название и параметры, без фигурных скобок и кода.
    // Каждый наследник ОБЯЗАН написать свою реализацию этого метода.
    abstract public function calculateSalary(): float;

    // Обычный метод: работает одинаково для всех наследников
    public function getName(): string
    {
        return $this->name;
    }
}

class Manager extends Employee
{
    // Зарплата менеджера = базовый оклад + 20% премия
    public function calculateSalary(): float
    {
        return $this->baseSalary * 1.20;
    }
}

class Developer extends Employee
{
    private int $overtimeHours = 0;

    // Отдельный метод для установки часов переработки
    public function setOvertimeHours(int $hours): void
    {
        $this->overtimeHours = $hours;
    }

    // Зарплата разработчика = базовый оклад + 500 руб. за каждый час переработки
    public function calculateSalary(): float
    {
        return $this->baseSalary + ($this->overtimeHours * 500);
    }
}

class Intern extends Employee
{
    // Зарплата стажёра = 50% от базового оклада
    public function calculateSalary(): float
    {
        return $this->baseSalary * 0.50;
    }
}

// Функция принимает массив объектов Employee (и всех его наследников)
function printPayroll(array $employees): void
{
    $totalPayroll = 0.0;

    echo "Имя		| Зарплата" . PHP_EOL;
    echo str_repeat('-', 30) . PHP_EOL;

    foreach ($employees as $emp) {
        $salary = $emp->calculateSalary();
        $totalPayroll += $salary;
        echo "{$emp->getName()}		| {$salary} руб." . PHP_EOL;
    }

    echo str_repeat('-', 30) . PHP_EOL;
    echo "Общий фонд оплаты труда: {$totalPayroll} руб." . PHP_EOL;
}

// --- Демонстрация ---
$manager = new Manager('Алексей', 60000);

$dev = new Developer('Роберт', 80000);
$dev->setOvertimeHours(10); // 10 часов переработки (+5000 руб.)

$intern = new Intern('Мария', 40000);

printPayroll([$manager, $dev, $intern]);

/*
 * ОТВЕТ НА ВОПРОС В ЗАДАНИИ:
 * Почему нельзя создать объект класса Employee напрямую (через new Employee(...))?
 * Потому что класс Employee объявлен как абстрактный (abstract). Это неполный шаблон:
 * в нём есть абстрактный метод calculateSalary(), у которого вообще нет тела (кода расчёта).
 * PHP не знает, как считать зарплату абстрактному сотруднику, поэтому запрещает создавать
 * его экземпляры напрямую — создавать можно только объекты конкретных наследников.
 */
