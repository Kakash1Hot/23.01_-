<?php
declare(strict_types=1); // Строгая проверка типов

// Родительский класс (суперкласс)
class Vehicle
{
    // protected означает, что свойства видны внутри Vehicle и его наследников (Car, Airplane), но закрыты снаружи
    protected string $brand;
    protected int $maxSpeed;

    public function __construct(string $brand, int $maxSpeed)
    {
        $this->brand = $brand;
        $this->maxSpeed = $maxSpeed;
    }

    public function getInfo(): string
    {
        return "Марка: {$this->brand}, макс. скорость: {$this->maxSpeed} км/ч";
    }
}

// Дочерний класс Car наследует от Vehicle через ключевое слово extends
class Car extends Vehicle
{
    private string $fuelType; // Собственное свойство машины (тип топлива)

    public function __construct(string $brand, int $maxSpeed, string $fuelType)
    {
        // Вызываем конструктор родителя, чтобы не дублировать запись марки и скорости
        parent::__construct($brand, $maxSpeed);
        $this->fuelType = $fuelType;
    }

    // Переопределяем метод родителя, дополняя его типом топлива
    public function getInfo(): string
    {
        // parent::getInfo() берёт базовую строку от родителя, а мы приклеиваем к ней остаток
        return parent::getInfo() . ", тип топлива: {$this->fuelType}";
    }
}

// Второй дочерний класс Airplane
class Airplane extends Vehicle
{
    private float $wingspan; // Размах крыльев в метрах

    public function __construct(string $brand, int $maxSpeed, float $wingspan)
    {
        parent::__construct($brand, $maxSpeed);
        $this->wingspan = $wingspan;
    }

    public function getInfo(): string
    {
        return parent::getInfo() . ", размах крыльев: {$this->wingspan} м";
    }
}

// --- Демонстрация ---
$vehicles = [
    new Car('Toyota Camry', 210, 'Бензин'),
    new Airplane('Boeing 737', 850, 35.8),
];

foreach ($vehicles as $v) {
    echo $v->getInfo() . PHP_EOL;

    // Оператор instanceof проверяет, относится ли объект к иерархии Vehicle
    $isVehicle = ($v instanceof Vehicle) ? 'Да' : 'Нет';
    echo "Является экземпляром Vehicle? — $isVehicle" . PHP_EOL . PHP_EOL;
}
