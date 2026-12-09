<?php
declare(strict_types=1);

trait HtmlRenderTrait {
    public function render(array $data): string {
        $result = '';
        foreach ($data as $item) {
            $result .= "<p>$item</p>
";
        }
        return $result;
    }

    public function getFormat(): string {
        return 'HTML';
    }
}

trait PlainRenderTrait {
    public function render(array $data): string {
        return implode(PHP_EOL, $data);
    }

    public function getFormat(): string {
        return 'Plain text';
    }
}

trait IdentifiableTrait {
    abstract public function getId(): int;

    public function getLabel(): string {
        return 'Объект #' . $this->getId();
    }
}

class Document {
    use HtmlRenderTrait, PlainRenderTrait, IdentifiableTrait {
        HtmlRenderTrait::render insteadof PlainRenderTrait;
        PlainRenderTrait::render as renderPlain;

        HtmlRenderTrait::getFormat insteadof PlainRenderTrait;
        PlainRenderTrait::getFormat as getPlainFormat;

        IdentifiableTrait::getLabel as private;
    }

    public function __construct(private int $id) {}

    public function getId(): int {
        return $this->id;
    }

    public function printLabel(): void {
        echo $this->getLabel() . PHP_EOL;
    }
}

// 1. Почему без insteadof код не скомпилируется:
// Оба трейта (HtmlRenderTrait и PlainRenderTrait) содержат методы с одинаковыми именами
// render() и getFormat(). При подключении обоих трейтов PHP не может сам решить, какую
// реализацию взять, и выбрасывает Fatal error из-за коллизии имён методов.
// Оператор insteadof явно указывает, какой метод оставить основным.

// 2. Почему трейт может объявлять абстрактный метод, хотя сам не является классом:
// Трейт не существует сам по себе — при компиляции его код буквально копируется внутрь
// целевого класса. Абстрактный метод в трейте работает как требование (контракт) к классу,
// который этот трейт подключает: трейт заранее гарантирует себе, что у итогового класса
// точно будет нужный метод для получения данных, и спокойно вызывает $this->getId().

$doc = new Document(42);
$lines = ['Первый абзац', 'Второй абзац'];

$doc->printLabel();
echo 'Основной формат: ' . $doc->getFormat() . PHP_EOL;
echo $doc->render($lines);

echo 'Альтернативный формат: ' . $doc->getPlainFormat() . PHP_EOL;
echo $doc->renderPlain($lines) . PHP_EOL;
