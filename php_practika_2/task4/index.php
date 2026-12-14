<?php
declare(strict_types=1);

class QueryBuilder
{
    private string $tableName;
    private array $columns = ['*'];
    private array $wheres = [];
    private ?string $order = null;
    private ?int $limitCount = null;

    // Конструктор делаем приватным, чтобы объект создавался красиво через QueryBuilder::table('users')
    private function __construct(string $tableName)
    {
        $this->tableName = $tableName;
    }

    // Статический метод-фабрика: создаёт и возвращает новый объект QueryBuilder
    public static function table(string $name): static
    {
        return new static($name);
    }

    // ...$columns (вариадический параметр) собирает все переданные аргументы в массив
    // Возвращаем $this (тип static), чтобы можно было писать цепочку ->select()->where()->limit()
    public function select(string ...$columns): static
    {
        if (!empty($columns)) {
            $this->columns = $columns;
        }
        return $this;
    }

    public function where(string $column, string $operator, string|int $value): static
    {
        $allowedOperators = ['=', '!=', '>', '<', '>=', '<=', 'LIKE'];
        if (!in_array($operator, $allowedOperators, true)) {
            throw new InvalidArgumentException("Недопустимый оператор: $operator");
        }

        // Оборачиваем значение в кавычки (если это строка) и сохраняем готовый кусок условия
        $quotedValue = $this->quote($value);
        $this->wheres[] = "$column $operator $quotedValue";
        return $this;
    }

    public function orderBy(string $column, string $direction = 'ASC'): static
    {
        $direction = strtoupper($direction); // Переводим в верхний регистр на случай, если передали 'desc'
        if ($direction !== 'ASC' && $direction !== 'DESC') {
            throw new InvalidArgumentException("Направление сортировки должно быть ASC или DESC");
        }

        $this->order = "$column $direction";
        return $this;
    }

    public function limit(int $count): static
    {
        if ($count <= 0) {
            throw new InvalidArgumentException("LIMIT должен быть больше 0");
        }

        $this->limitCount = $count;
        return $this;
    }

    // Приватный помощник: числа оставляет как есть, а строки берёт в одинарные кавычки
    private function quote(string|int $value): string
    {
        if (is_int($value)) {
            return (string)$value;
        }
        return "'" . $value . "'";
    }

    // Собирает все части в единую SQL-строку
    public function toSql(): string
    {
        $sql = "SELECT " . implode(', ', $this->columns) . " FROM " . $this->tableName;

        if (!empty($this->wheres)) {
            $sql .= " WHERE " . implode(' AND ', $this->wheres);
        }

        if ($this->order !== null) {
            $sql .= " ORDER BY " . $this->order;
        }

        if ($this->limitCount !== null) {
            $sql .= " LIMIT " . $this->limitCount;
        }

        return $sql;
    }

    // Магический метод: вызывается автоматически, когда объект передают в echo
    public function __toString(): string
    {
        return $this->toSql();
    }

    // Дополнительно (на отлично): перехватывает вызовы несуществующих методов вида ->whereCity('Москва')
    public function __call(string $name, array $arguments): static
    {
        // Если имя метода начинается на 'where' и длиннее 5 символов
        if (str_starts_with($name, 'where') && strlen($name) > 5) {
            // Отрезаем слово 'where' и делаем первую букву маленькой: 'whereCity' -> 'city'
            $column = lcfirst(substr($name, 5));
            $value = $arguments[0] ?? '';
            return $this->where($column, '=', $value);
        }

        throw new BadMethodCallException("Метод $name не существует");
    }
}

// --- Демонстрация 3 запросов ---
echo "Запрос 1:" . PHP_EOL;
echo QueryBuilder::table('users')
    ->select('id', 'name', 'email')
    ->where('age', '>=', 18)
    ->where('city', '=', 'Москва')
    ->orderBy('name')
    ->limit(10) . PHP_EOL . PHP_EOL;

echo "Запрос 2 (все поля, без условий):" . PHP_EOL;
echo QueryBuilder::table('products')
    ->orderBy('price', 'DESC')
    ->limit(5) . PHP_EOL . PHP_EOL;

echo "Запрос 3 (с динамическим методом whereCity из доп. задания):" . PHP_EOL;
echo QueryBuilder::table('orders')
    ->select('id', 'total')
    ->whereCity('Челябинск')
    ->where('total', '>', 1000) . PHP_EOL . PHP_EOL;

// --- Проверка перехвата ошибок ---
echo "Проверка исключений:" . PHP_EOL;
try {
    QueryBuilder::table('users')->where('age', '===', 20);
} catch (InvalidArgumentException $e) {
    echo "Ошибка оператора: " . $e->getMessage() . PHP_EOL;
}

try {
    QueryBuilder::table('users')->limit(-5);
} catch (InvalidArgumentException $e) {
    echo "Ошибка limit: " . $e->getMessage() . PHP_EOL;
}
