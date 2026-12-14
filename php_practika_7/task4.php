<?php

class BaseModel
{
    protected static string $table = 'base';

    public static function getTable(): string
    {
        return static::$table;
    }

    public static function getTableSelf(): string
    {
        return self::$table;
    }
}

class User extends BaseModel
{
    protected static string $table = 'users';
}

class Order extends BaseModel
{
    protected static string $table = 'orders';
}

echo "Через static::: " . User::getTable() . " и " . Order::getTable() . "<br>";
echo "Через self::: " . User::getTableSelf() . " и " . Order::getTableSelf() . "<br>";
echo "Вывод: self:: всегда привязывается к классу, в котором метод был объявлен (BaseModel), а static:: ссылается на тот класс, который реально вызвали во время выполнения (User или Order).";
