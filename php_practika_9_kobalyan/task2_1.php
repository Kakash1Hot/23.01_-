<?php
declare(strict_types=1);

interface NotificationInterface {
    public const MAX_LENGTH = 250;

    public function send(string $recipient, string $message): bool;
    public function getChannelName(): string;
}

class EmailNotification implements NotificationInterface {
    public function send(string $recipient, string $message): bool {
        if (!str_contains($recipient, '@')) {
            return false;
        }
        if (mb_strlen($message) > self::MAX_LENGTH) {
            return false;
        }
        return true;
    }

    public function getChannelName(): string {
        return 'Email';
    }
}

class SmsNotification implements NotificationInterface {
    public function send(string $recipient, string $message): bool {
        if (!str_starts_with($recipient, '+')) {
            return false;
        }
        if (mb_strlen($message) > 70) {
            return false;
        }
        return true;
    }

    public function getChannelName(): string {
        return 'SMS';
    }
}

class PushNotification implements NotificationInterface {
    public function send(string $recipient, string $message): bool {
        $text = mb_substr($message, 0, self::MAX_LENGTH);
        return true;
    }

    public function getChannelName(): string {
        return 'Push';
    }
}

class NotificationService {
    public function sendAll(array $channels, string $recipient, string $message): void {
        foreach ($channels as $channel) {
            $name = $channel->getChannelName();
            $ok = $channel->send($recipient, $message);

            if ($ok) {
                echo "[$name]: успешно
";
            } else {
                $reason = $this->detectError($channel, $recipient, $message);
                echo "[$name]: ошибка ($reason)
";
            }
        }
    }

    private function detectError(NotificationInterface $channel, string $recipient, string $message): string {
        $len = mb_strlen($message);

        if ($channel instanceof EmailNotification) {
            if (!str_contains($recipient, '@')) {
                return 'некорректный email (нет @)';
            }
            if ($len > NotificationInterface::MAX_LENGTH) {
                return 'превышена максимальная длина 250 символов';
            }
        }

        if ($channel instanceof SmsNotification) {
            if (!str_starts_with($recipient, '+')) {
                return 'номер должен начинаться с +';
            }
            if ($len > 70) {
                return 'сообщение длиннее 70 символов';
            }
        }

        return 'неизвестная ошибка';
    }
}

$service = new NotificationService();
$channels = [
    new EmailNotification(),
    new SmsNotification(),
    new PushNotification(),
];

echo "--- Короткое сообщение ---
";
$service->sendAll($channels, 'test@example.com', 'Привет! Проверка связи.');

echo "
--- Слишком длинное сообщение ---
";
$longText = str_repeat('Длинный текст сообщения для проверки лимитов. ', 7);
$service->sendAll($channels, '+79991234567', $longText);
