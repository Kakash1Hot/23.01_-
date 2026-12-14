<?php

trait JsonExporter
{
    public function describe(): string
    {
        return json_encode(['report' => $this->title, 'rows' => $this->rows], JSON_UNESCAPED_UNICODE);
    }
}

trait XmlExporter
{
    public function describe(): string
    {
        return "<report><title>{$this->title}</title><rows>{$this->rows}</rows></report>";
    }
}

class Report
{
    use JsonExporter, XmlExporter {
        JsonExporter::describe insteadof XmlExporter;
        XmlExporter::describe as describeAsXml;
    }

    public string $title;
    public int $rows;

    public function __construct(string $title, int $rows)
    {
        $this->title = $title;
        $this->rows = $rows;
    }
}

$report = new Report("Продажи за ноябрь", 142);
echo "JSON: " . $report->describe() . "<br>";
echo "XML: " . htmlspecialchars($report->describeAsXml()) . "<br><hr>";

trait Loggable
{
    private array $logs = [];

    public function log(string $message): void
    {
        $this->logs[] = date('H:i:s') . ': ' . $message;
    }

    public function showLogs(): void
    {
        echo implode('<br>', $this->logs) . '<br>';
    }
}

trait CrudOperations
{
    use Loggable;

    public function create(): void
    {
        $this->log("Запись создана в БД");
    }

    public function delete(): void
    {
        $this->log("Запись удалена из БД");
    }
}

class Product
{
    use CrudOperations;

    public string $name;

    public function __construct(string $name)
    {
        $this->name = $name;
        $this->log("Инициализация товара: {$name}");
    }
}

$product = new Product("Монитор 27 дюймов");
$product->create();
$product->delete();
$product->showLogs();
