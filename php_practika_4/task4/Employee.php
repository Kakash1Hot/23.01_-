<?php
declare(strict_types=1);

abstract class Employee
{
    // Минимальный размер премии (константа класса)
    public const MIN_BONUS = 500.0;

    // Статический счётчик всех созданных сотрудников
    private static int $employeeCount = 0;

    protected string $name;
    protected float $salary;

    public function __construct(string $name, float $salary)
    {
        $this->name = $name;
        $this->salary = $salary;
        self::$employeeCount++; // Увеличиваем общий счётчик при создании любого наследника
    }

    // Каждый наследник считает премию по-своему
    abstract public function calculateBonus(): float;

    // Общий метод для вывода информации
    public function getInfo(): string
    {
        $bonus = $this->calculateBonus();
        return "{$this->name} | Оклад: {$this->salary} руб. | Премия: {$bonus} руб.";
    }

    // Вспомогательный метод для подсчёта полной выплаты (оклад + премия)
    public function getTotalPay(): float
    {
        return $this->salary + $this->calculateBonus();
    }

    // Статический метод возвращает общее число сотрудников
    public static function getEmployeeCount(): int
    {
        return self::$employeeCount;
    }
}
