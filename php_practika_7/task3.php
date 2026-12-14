<?php

class Config
{
    private static array $settings = [];

    public static function set(string $key, mixed $value): void
    {
        self::$settings[$key] = $value;
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return self::$settings[$key] ?? $default;
    }

    public static function all(): array
    {
        return self::$settings;
    }

    public static function remove(string $key): void
    {
        unset(self::$settings[$key]);
    }
}

Config::set('app_name', 'ShopEngine');
Config::set('debug', true);
Config::set('db_host', '127.0.0.1');
Config::set('items_per_page', 20);

echo "Хост БД: " . Config::get('db_host') . "<br>";
echo "Таймаут (по умолчанию): " . Config::get('timeout', 30) . "<br>";

Config::remove('debug');

echo "<pre>";
print_r(Config::all());
echo "</pre>";
