<?php

interface Loggable
{
    public function log(string $message): void;
    public function getLogs(): array;
}

interface Storable
{
    public function save(): bool;
    public function load(int $id): mixed;
}

class Article implements Loggable, Storable
{
    public string $title;
    public string $text;
    private array $logs = [];

    public function __construct(string $title, string $text)
    {
        $this->title = $title;
        $this->text = $text;
        $this->log("Создана статья: {$title}");
    }

    public function log(string $message): void
    {
        $this->logs[] = date('H:i:s') . ' - ' . $message;
    }

    public function getLogs(): array
    {
        return $this->logs;
    }

    public function save(): bool
    {
        $this->log("Статья сохранена");
        return true;
    }

    public function load(int $id): mixed
    {
        $this->log("Загружена статья ID: {$id}");
        return [
            'id' => $id,
            'title' => $this->title,
            'text' => $this->text
        ];
    }
}

function process(Storable $item): void
{
    if ($item->save()) {
        echo "Объект успешно обработан и сохранён.<br>";
    }
}

$article = new Article("Основы ООП в PHP", "Текст статьи про интерфейсы...");
process($article);
$data = $article->load(15);

echo "<pre>";
print_r($data);
print_r($article->getLogs());
echo "</pre>";
