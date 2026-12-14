<?php
declare(strict_types=1);

class Manager extends Employee
{
    // Премия менеджера = 20% от оклада (но не меньше MIN_BONUS)
    public function calculateBonus(): float
    {
        $bonus = $this->salary * 0.20;
        return max($bonus, self::MIN_BONUS);
    }
}
