<?php

class User
{
    public string $login;
    public string $password;
    public string $email;

    public function __construct(string $login, string $password, string $email)
    {
        $this->login = $login;
        $this->password = $password;
        $this->email = $email;
    }

    public function showInfo(): void
    {
        $masked = str_repeat('*', strlen($this->password));
        echo "Логин: {$this->login}<br>";
        echo "Пароль: {$masked}<br>";
        echo "Email: {$this->email}<br><br>";
    }

    public function __destruct()
    {
        echo "Пользователь {$this->login} удалён из системы<br>";
    }
}

$user1 = new User("robert_k", "qwerty123", "robert@mail.ru");
$user2 = new User("alex_dev", "pass9999", "alex@yandex.ru");

$user1->showInfo();
$user2->showInfo();

unset($user1);
echo "Конец основного кода скрипта<br>";
