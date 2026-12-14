<?php
declare(strict_types=1);

// ВАРИАНТ 1: Наш собственный автозагрузчик (пункты 3-5)
require __DIR__ . '/autoload.php';

// ВАРИАНТ 2: Когда переведёшь на Composer (пункт 6), закомментируй строку выше и раскомментируй строку ниже:
// require __DIR__ . '/vendor/autoload.php';

use Shop\Models\Customer;
use Shop\Models\Product;
use Shop\Services\Cart;
use Shop\Helpers\PriceFormatter;

// Создаём покупателя (в этот момент сработает автозагрузчик для Customer)
$customer = new Customer('Алексей', 'alex@mail.ru');

// Создаём корзину (сработает автозагрузчик для Cart)
$cart = new Cart($customer);

// Добавляем три товара (сработает автозагрузчик для Product — только один раз при первом new Product)
$cart->add(new Product('Клавиатура механическая', 4500), 1);
$cart->add(new Product('Мышь беспроводная', 1800), 2);
$cart->add(new Product('Коврик для мыши', 650.5), 1);

// Выводим итог (сработает автозагрузчик для PriceFormatter)
echo "Покупатель: " . $cart->getCustomer()->name . PHP_EOL;
echo "Итоговая сумма: " . PriceFormatter::format($cart->getTotal()) . PHP_EOL;

/*
 * ОТВЕТ ПО ПУНКТУ 7 (Проверка ошибки):
 * Если раскомментировать строку ниже (обращение к несуществующему классу Shop\Models\Order):
 * $order = new \Shop\Models\Order();
 *
 * PHP выдаст фатальную ошибку:
 * Fatal error: Uncaught Error: Class "Shop\Models\Order" not found in ...
 *
 * ОТВЕТ ПО ДОП. ЗАДАНИЮ (на отлично):
 * 1) Почему с Composer новый класс Shop\Models\Order не нужно регистрировать отдельно?
 *    Потому что в composer.json указано правило PSR-4: весь префикс "Shop\\" привязан к папке "src/".
 *    Composer автоматически ищет любой класс из пространства Shop\ по пути к файлу.
 * 2) Почему при изменении префикса в composer.json нужен повторный composer dump-autoload?
 *    Потому что Composer кэширует карту соответствия префиксов и папок в служебных файлах внутри папки vendor/composer/.
 *    Пока не выполнишь dump-autoload, PHP продолжает читать старую карту.
 */
