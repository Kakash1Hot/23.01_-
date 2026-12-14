<?php
declare(strict_types=1);

namespace Shop\Helpers;

class PriceFormatter
{
    // Статический метод вызывается без создания объекта: PriceFormatter::format(1250)
    public static function format(float $price): string
    {
        // number_format(число, знаков_после_запятой, разделитель_дробной_части, разделитель_тысяч)
        return number_format($price, 2, ',', ' ') . ' ₽';
    }
}
