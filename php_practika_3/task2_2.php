<?php
declare(strict_types=1);

interface ReportFormatterInterface
{
    public function format(array $data): string;
}

interface ReportHeaderInterface
{
    // Константа внутри интерфейса
    public const SEPARATOR = '==============================';

    public function getHeader(): string;
}

class HtmlFormatter implements ReportFormatterInterface
{
    public function format(array $data): string
    {
        $html = "<ul>" . PHP_EOL;
        foreach ($data as $item) {
            $html .= "  <li>{$item}</li>" . PHP_EOL;
        }
        $html .= "</ul>";
        return $html;
    }
}

class CsvFormatter implements ReportFormatterInterface
{
    public function format(array $data): string
    {
        // Склеиваем элементы массива в одну строку через точку с запятой
        return implode(';', $data);
    }
}

// Один класс может реализовывать СРАЗУ НЕСКОЛЬКО интерфейсов через запятую
class SalesReport implements ReportFormatterInterface, ReportHeaderInterface
{
    public function __construct(private array $sales) {}

    public function getHeader(): string
    {
        return 'Отчёт о продажах за текущий период';
    }

    // Если $data не передали снаружи, используем внутренний массив $this->sales
    public function format(array $data = []): string
    {
        $items = empty($data) ? $this->sales : $data;
        $lines = [];
        foreach ($items as $sale) {
            $lines[] = "Продукт: {$sale['product']} — сумма: {$sale['amount']} руб.";
        }
        return implode(PHP_EOL, $lines);
    }
}

// Функция ждёт любой объект, умеющий форматировать отчёт
function renderReport(ReportFormatterInterface $report, array $data = []): void
{
    echo $report->format($data) . PHP_EOL;
}

// --- Демонстрация ---
$htmlFormatter = new HtmlFormatter();
$csvFormatter = new CsvFormatter();
$sampleData = ['Яблоки', 'Бананы', 'Апельсины'];

echo "--- HTML ---" . PHP_EOL;
renderReport($htmlFormatter, $sampleData);

echo PHP_EOL . "--- CSV ---" . PHP_EOL;
renderReport($csvFormatter, $sampleData);

echo PHP_EOL . "--- SalesReport (работа через два интерфейса) ---" . PHP_EOL;
$salesReport = new SalesReport([
    ['product' => 'Ноутбук', 'amount' => 65000],
    ['product' => 'Монитор', 'amount' => 22000],
]);

// Обращаемся к методу и константе из ReportHeaderInterface
echo ReportHeaderInterface::SEPARATOR . PHP_EOL;
echo $salesReport->getHeader() . PHP_EOL;
echo ReportHeaderInterface::SEPARATOR . PHP_EOL;

// Передаём этот же объект в функцию, которая принимает ReportFormatterInterface
renderReport($salesReport);
