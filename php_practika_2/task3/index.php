<?php
declare(strict_types=1);

class Student
{
    // Константы класса (одинаковые для всех студентов, изменить нельзя)
    public const MIN_COURSE = 1;
    public const MAX_COURSE = 4;

    // Статические свойства принадлежат самому классу, а не отдельному студенту
    public static int $totalStudents = 0;
    public static string $university = 'Челябинский радиотехнический техникум';

    // Обычные свойства со значениями по умолчанию
    public ?string $email = null; // ?string означает: либо строка, либо null
    public array $grades = [];
    public bool $isActive = true;

    // Дополнительно (на отлично): массив для записи попыток создать несуществующее свойство
    private array $history = [];

    // Продвижение свойств конструктора: PHP сам создаёт свойства и записывает в них аргументы
    // readonly int $id — можно записать только ОДИН раз здесь в конструкторе, потом только чтение
    public function __construct(
        public readonly int $id,
        public string $lastName,
        public string $firstName,
        public int $course
    ) {
        // Проверяем, что курс попадает в диапазон от 1 до 4
        if ($course < self::MIN_COURSE || $course > self::MAX_COURSE) {
            throw new InvalidArgumentException("Курс должен быть от " . self::MIN_COURSE . " до " . self::MAX_COURSE);
        }

        // Увеличиваем общий счётчик студентов на 1
        self::$totalStudents++;
    }

    // Удобный метод для подсчёта среднего балла
    public function getAverageGrade(): float
    {
        if (empty($this->grades)) {
            return 0.0;
        }
        return round(array_sum($this->grades) / count($this->grades), 2);
    }

    // Дополнительно (на отлично): магический метод __set срабатывает,
    // когда пытаются записать значение в несуществующее свойство (например, $s1->age = 18)
    public function __set(string $name, mixed $value): void
    {
        $this->history[] = $name;
        echo "[Предупреждение] Попытка записать несуществующее свойство '$name'!" . PHP_EOL;
    }

    public function getHistory(): array
    {
        return $this->history;
    }
}

// --- Создаём 4 студентов ---
$s1 = new Student(101, 'Иванов', 'Иван', 2);
$s1->email = 'ivanov@mail.ru';
$s1->grades = [5, 4, 5, 5];

$s2 = new Student(102, 'Петрова', 'Анна', 3);
$s2->email = 'petrova@yandex.ru';
$s2->grades = [5, 5, 5];

$s3 = new Student(103, 'Сидоров', 'Максим', 1);
// У $s3 почту специально оставляем null
$s3->grades = [3, 4, 4];

$s4 = new Student(104, 'Смирнова', 'Елена', 4);
$s4->email = 'elena@gmail.com';
$s4->grades = [4, 5, 4, 5];

$students = [$s1, $s2, $s3, $s4];

echo "Учебное заведение: " . Student::$university . PHP_EOL;
echo "Всего студентов: " . Student::$totalStudents . PHP_EOL . PHP_EOL;

echo "Билет | ФИО | Курс | Почта | Средний балл" . PHP_EOL;
echo str_repeat('-', 55) . PHP_EOL;
foreach ($students as $st) {
    // Оператор ?? проверяет: если $st->email равно null, подставит строку 'не указана'
    $emailText = $st->email ?? 'не указана';
    echo "{$st->id} | {$st->lastName} {$st->firstName} | {$st->course} | {$emailText} | {$st->getAverageGrade()}" . PHP_EOL;
}

echo PHP_EOL . "=== Пункт 7: Эксперименты ===" . PHP_EOL;

// 1) Попытка изменить readonly-свойство $id после создания объекта:
// $s1->id = 999;
// Результат: Fatal error: Uncaught Error: Cannot modify readonly property Student::$id

// 2) Присваивание строки в int-свойство $course при strict_types=1:
// $s1->course = 'третий';
// Результат: Fatal error: Uncaught TypeError: Cannot assign string to property Student::$course of type int

// 3) Создание студента с курсом 7 (ловим исключение через try/catch, чтобы скрипт не упал):
try {
    $badStudent = new Student(105, 'Тестов', 'Тест', 7);
} catch (InvalidArgumentException $e) {
    echo "Эксперимент 3 (курс 7): Поймана ошибка -> " . $e->getMessage() . PHP_EOL;
}

// 4) Изменение статического свойства Student::$university:
Student::$university = 'ЮУрГУ';
// Статическое свойство одно на весь класс, поэтому изменение сразу видно везде:
echo "Эксперимент 4 (новый вуз): " . Student::$university . PHP_EOL;

// 5) Вывод var_dump() и get_object_vars() для одного объекта:
echo "Эксперимент 5 (get_object_vars для s1 — показывает только public-свойства):" . PHP_EOL;
print_r(get_object_vars($s1));
// var_dump($s1); // Покажет все свойства объекта, включая private $history

// Проверка доп. задания (__set):
$s1->nickname = 'Ваня';
print_r($s1->getHistory());
