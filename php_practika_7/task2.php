<?php

class MathHelper
{
    public static float $pi = 3.14159;

    public static function add(float $a, float $b): float
    {
        return $a + $b;
    }

    public static function subtract(float $a, float $b): float
    {
        return $a - $b;
    }

    public static function multiply(float $a, float $b): float
    {
        return $a * $b;
    }

    public static function divide(float $a, float $b): float
    {
        if ($b == 0.0) {
            throw new DivisionByZeroError("Деление на ноль запрещено");
        }
        return $a / $b;
    }

    public static function circleArea(float $r): float
    {
        return self::$pi * $r * $r;
    }
}

echo "10 + 5 = " . MathHelper::add(10, 5) . "<br>";
echo "10 - 5 = " . MathHelper::subtract(10, 5) . "<br>";
echo "10 * 5 = " . MathHelper::multiply(10, 5) . "<br>";
echo "10 / 4 = " . MathHelper::divide(10, 4) . "<br>";
echo "Площадь круга (r=3): " . MathHelper::circleArea(3) . "<br>";
