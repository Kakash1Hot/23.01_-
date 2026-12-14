<?php
declare(strict_types=1);

class Developer extends Employee
{
    private int $experienceYears;

    public function __construct(string $name, float $salary, int $experienceYears)
    {
        parent::__construct($name, $salary);
        $this->experienceYears = $experienceYears;
    }

    // Премия разработчика = 15% от оклада + 1000 руб. за каждый год стажа.
    // Если получилось меньше MIN_BONUS (500 руб.), возвращаем MIN_BONUS.
    public function calculateBonus(): float
    {
        $bonus = ($this->salary * 0.15) + ($this->experienceYears * 1000);
        if ($bonus < self::MIN_BONUS) {
            return self::MIN_BONUS;
        }
        return $bonus;
    }
}
