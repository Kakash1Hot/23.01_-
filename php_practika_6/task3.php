<?php

class Employee
{
    protected string $name;
    protected float $salary;

    public function __construct(string $name, float $salary)
    {
        $this->name = $name;
        $this->salary = $salary;
    }

    public function getInfo(): string
    {
        return "Сотрудник: {$this->name}, зарплата: {$this->salary} руб.";
    }
}

class Manager extends Employee
{
    private string $department;

    public function __construct(string $name, float $salary, string $department)
    {
        parent::__construct($name, $salary);
        $this->department = $department;
    }

    public function getInfo(): string
    {
        return parent::getInfo() . ", отдел: {$this->department}";
    }

    public function __destruct()
    {
        echo "Менеджер {$this->name} освобождён от должности<br>";
    }
}

$staff = [
    new Employee("Дмитрий Соколов", 55000),
    new Manager("Елена Морозова", 95000, "Отдел разработки"),
    new Employee("Антон Волков", 62000)
];

foreach ($staff as $person) {
    echo $person->getInfo() . "<br>";
}
echo "<hr>";
