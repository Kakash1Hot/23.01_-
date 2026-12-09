<?php
declare(strict_types=1);

interface ValidatorInterface {
    public function validate(mixed $value): bool;
    public function getErrorMessage(): string;
}

interface NamedInterface {
    public function getName(): string;
}

class MinLengthValidator implements ValidatorInterface, NamedInterface {
    private string $error = '';

    public function __construct(private int $minLength) {}

    public function validate(mixed $value): bool {
        if (!is_string($value) || mb_strlen($value) < $this->minLength) {
            $this->error = "длина должна быть не меньше {$this->minLength} симв.";
            return false;
        }
        $this->error = '';
        return true;
    }

    public function getErrorMessage(): string {
        return $this->error;
    }

    public function getName(): string {
        return "Минимальная длина ({$this->minLength})";
    }
}

class RangeValidator implements ValidatorInterface, NamedInterface {
    private string $error = '';

    public function __construct(
        private int|float $min,
        private int|float $max
    ) {}

    public function validate(mixed $value): bool {
        if ((!is_int($value) && !is_float($value)) || $value < $this->min || $value > $this->max) {
            $this->error = "значение должно быть в диапазоне [{$this->min}, {$this->max}]";
            return false;
        }
        $this->error = '';
        return true;
    }

    public function getErrorMessage(): string {
        return $this->error;
    }

    public function getName(): string {
        return "Диапазон [{$this->min}-{$this->max}]";
    }
}

class EmailValidator implements ValidatorInterface, NamedInterface {
    private string $error = '';

    public function validate(mixed $value): bool {
        if (!is_string($value) || filter_var($value, FILTER_VALIDATE_EMAIL) === false) {
            $this->error = 'некорректный формат email';
            return false;
        }
        $this->error = '';
        return true;
    }

    public function getErrorMessage(): string {
        return $this->error;
    }

    public function getName(): string {
        return 'Проверка Email';
    }
}

function runValidation(array $validators, mixed $value): bool {
    $allPassed = true;

    foreach ($validators as $validator) {
        $name = $validator->getName();
        if ($validator->validate($value)) {
            echo "  [OK] $name
";
        } else {
            $allPassed = false;
            echo "  [FAIL] $name: " . $validator->getErrorMessage() . "
";
        }
    }

    return $allPassed;
}

echo "Проверка логина 'alex_99':
";
runValidation([new MinLengthValidator(5)], 'alex_99');

echo "
Проверка логина 'bob':
";
runValidation([new MinLengthValidator(5)], 'bob');

echo "
Проверка возраста 25:
";
runValidation([new RangeValidator(18, 99)], 25);

echo "
Проверка возраста 15:
";
runValidation([new RangeValidator(18, 99)], 15);

echo "
Проверка почты 'user@domain.ru':
";
runValidation([new EmailValidator()], 'user@domain.ru');

echo "
Проверка почты 'wrong-email@':
";
runValidation([new EmailValidator()], 'wrong-email@');
