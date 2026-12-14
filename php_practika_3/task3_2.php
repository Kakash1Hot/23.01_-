<?php
declare(strict_types=1);

trait JsonExportTrait
{
    public function export(): string
    {
        // get_object_vars($this) собирает все публичные свойства текущего объекта в массив
        return json_encode(get_object_vars($this), JSON_UNESCAPED_UNICODE);
    }

    public function getFormat(): string
    {
        return 'JSON';
    }
}

trait XmlExportTrait
{
    public function export(): string
    {
        $xml = "<product>";
        foreach (get_object_vars($this) as $key => $val) {
            $xml .= "<$key>$val</$key>";
        }
        $xml .= "</product>";
        return $xml;
    }

    public function getFormat(): string
    {
        return 'XML';
    }
}

trait PriceTrait
{
    public function getPriceWithTax(float $tax): float
    {
        // Обращаемся к публичному свойству $this->price класса, в который внедрён трейт
        return $this->price * (1 + $tax / 100);
    }
}

class Product
{
    public string $name;
    public float $price;

    // Подключаем все три трейта и вручную разруливаем конфликт одинаковых методов
    use JsonExportTrait, XmlExportTrait, PriceTrait {
        // Говорим PHP: для export() берём версию из JsonExportTrait вместо XmlExportTrait
        JsonExportTrait::export insteadof XmlExportTrait;
        // А метод из XmlExportTrait сохраняем под новым именем (псевдонимом) exportToXml
        XmlExportTrait::export as exportToXml;

        // Точно так же разруливаем конфликт для getFormat()
        JsonExportTrait::getFormat insteadof XmlExportTrait;
        XmlExportTrait::getFormat as getXmlFormat;
    }

    public function __construct(string $name, float $price)
    {
        $this->name = $name;
        $this->price = $price;
    }

    // Дополнительное задание: собственный метод getFormat() прямо внутри класса Product
    public function getFormat(): string
    {
        return 'Product format';
    }
}

// --- Демонстрация ---
$product = new Product('Смартфон', 30000);

echo "JSON: " . $product->export() . PHP_EOL;
echo "XML:  " . $product->exportToXml() . PHP_EOL;
echo "XML формат (через псевдоним): " . $product->getXmlFormat() . PHP_EOL;
echo "Цена с налогом 20%: " . $product->getPriceWithTax(20) . " руб." . PHP_EOL;

// Вызов getFormat() после добавления его в сам класс Product
echo "Результат вызова \$product->getFormat(): " . $product->getFormat() . PHP_EOL;

/*
 * ОТВЕТ НА ВОПРОС В ЗАДАНИИ (Приоритет методов):
 * Какая реализация getFormat() будет вызвана и почему?
 * Будет вызван метод самого класса Product (выведет 'Product format').
 * В PHP действует чёткое правило приоритета методов при совпадении имён:
 * 1 место (самый высокий приоритет) — метод, объявленный в самом текущем классе (Product);
 * 2 место — метод из подключённого трейта (он перезаписывает метод родителя);
 * 3 место — метод, унаследованный от родительского класса (extends).
 */
