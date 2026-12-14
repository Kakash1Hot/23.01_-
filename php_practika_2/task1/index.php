<?php
declare(strict_types=1); // Включаем строгую проверку типов (число вместо строки PHP не пропустит)

// Класс Book — это чертёж для каждой отдельной книги
class Book
{
    public string $title;  // Название
    public string $author; // Автор
    public int $year;      // Год издания
    public int $pages;     // Количество страниц

    // Конструктор вызывается сам, когда мы пишем new Book(...)
    // Он записывает переданные данные внутрь свойств текущего объекта ($this)
    public function __construct(string $title, string $author, int $year, int $pages)
    {
        $this->title = $title;
        $this->author = $author;
        $this->year = $year;
        $this->pages = $pages;
    }

    // Возвращает красивую строку с описанием книги
    public function getInfo(): string
    {
        return "«{$this->title}» — {$this->author}, {$this->year}, {$this->pages} стр.";
    }

    // Считает возраст книги: текущий год (date('Y')) минус год издания
    // (int) нужно, потому что date('Y') возвращает строку, а нам нужно целое число
    public function getAge(): int
    {
        return (int)date('Y') - $this->year;
    }
}

// Класс Library — хранилище для объектов Book
class Library
{
    // Приватный массив, чтобы никто снаружи не испортил список книг напрямую
    private array $books = [];

    // Принимает только объект класса Book и кладёт его в конец массива
    public function addBook(Book $book): void
    {
        $this->books[] = $book;
    }

    // Ищет все книги указанного автора
    public function findByAuthor(string $author): array
    {
        $found = [];
        foreach ($this->books as $book) {
            if ($book->author === $author) {
                $found[] = $book;
            }
        }
        return $found;
    }

    // Возвращает общее количество книг в библиотеке
    public function count(): int
    {
        return count($this->books);
    }

    // Выводит на экран информацию обо всех книгах
    public function printAll(): void
    {
        foreach ($this->books as $book) {
            echo $book->getInfo() . " (возраст: " . $book->getAge() . " лет)" . PHP_EOL;
        }
    }

    // Дополнительно (на отлично): поиск самой старой книги
    // ?Book означает, что метод вернёт либо объект Book, либо null (если книг нет)
    public function getOldest(): ?Book
    {
        if (empty($this->books)) {
            return null;
        }

        $oldest = $this->books[0]; // Предполагаем, что первая книга — самая старая
        foreach ($this->books as $book) {
            if ($book->year < $oldest->year) {
                $oldest = $book; // Нашли книгу старше — запоминаем её
            }
        }
        return $oldest;
    }
}

// --- Демонстрация работы ---
$library = new Library();

// Создаём 5 книг
$b1 = new Book('Мастер и Маргарита', 'М. Булгаков', 1967, 480);
$b2 = new Book('Собачье сердце', 'М. Булгаков', 1925, 160);
$b3 = new Book('Преступление и наказание', 'Ф. Достоевский', 1866, 672);
$b4 = new Book('1984', 'Дж. Оруэлл', 1949, 320);
$b5 = new Book('Гарри Поттер и философский камень', 'Дж. Роулинг', 1997, 432);

// Добавляем книги в библиотеку
$library->addBook($b1);
$library->addBook($b2);
$library->addBook($b3);
$library->addBook($b4);
$library->addBook($b5);

echo "=== Все книги в библиотеке ({$library->count()} шт.) ===" . PHP_EOL;
$library->printAll();

echo PHP_EOL . "=== Поиск книг М. Булгакова ===" . PHP_EOL;
foreach ($library->findByAuthor('М. Булгаков') as $book) {
    echo $book->getInfo() . PHP_EOL;
}

$oldest = $library->getOldest();
if ($oldest) {
    echo PHP_EOL . "Самая старая книга: " . $oldest->getInfo() . PHP_EOL;
}

// --- Пункт 7: Разница между присваиванием и клонированием ---
echo PHP_EOL . "=== Сравнение = и clone ===" . PHP_EOL;
$b2_link = $b1;        // Просто копируем ссылку на ТОТ ЖЕ САМЫЙ объект в памяти
$b3_copy = clone $b1;  // Создаём реальную независимую копию объекта

// Меняем название у исходного объекта $b1
$b1->title = 'Мастер и Маргарита (Новое издание)';

// $b1 и $b2_link покажут новое название (потому что это один объект), а $b3_copy оставит старое
echo "b1: " . $b1->title . PHP_EOL;
echo "b2 (присваивание =): " . $b2_link->title . PHP_EOL;
echo "b3 (clone): " . $b3_copy->title . PHP_EOL;
