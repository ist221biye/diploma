<?php
namespace controllers;

use core\Controller;
use models\Cart;
use models\Order;
use models\Product;
use models\User;
use models\UserAction;

class CartController extends Controller
{
    public function viewAction(): string
    {
        return $this->render('views/cart/view.php', [
            'cartItems' => Cart::getWithProducts(),
            'total'     => Cart::total(),
        ]);
    }

    public function addAction(): void
    {
        if (!isset($_SESSION['user'])) {
            header('Location: /user/login');
            exit();
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $productId = intval($_POST['product_id'] ?? 0);
            $qty       = max(1, intval($_POST['quantity'] ?? 1));

            if ($productId > 0) {
                $stock = Product::getStock($productId);
                if ($stock <= 0) {
                    $_SESSION['flash_error'] = 'Товар відсутній на складі.';
                } else {
                    $inCart = Cart::getQuantity($productId);
                    $totalQty = $inCart + $qty;
                    if ($totalQty > $stock) {
                        $allowed = max(0, $stock - $inCart);
                        if ($allowed <= 0) {
                            $_SESSION['flash_error'] = 'У кошику вже максимальна кількість цього товару.';
                        } else {
                            Cart::add($productId, $allowed);
                            $_SESSION['flash_error'] = "Доступно лише {$stock} шт. Додано {$allowed} шт.";
                        }
                    } else {
                        Cart::add($productId, $qty);
                        UserAction::log('add_to_cart', $productId);
                    }
                }
            }
        }
        header('Location: /cart/view');
        exit();
    }

    public function removeAction(): void
    {
        if (!isset($_SESSION['user'])) {
            header('Location: /user/login');
            exit();
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            Cart::remove(intval($_POST['product_id'] ?? 0));
        }
        header('Location: /cart/view');
        exit();
    }

    public function updateAction(): void
    {
        if (!isset($_SESSION['user'])) {
            header('Location: /user/login');
            exit();
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $productId = intval($_POST['product_id'] ?? 0);
            $qty       = intval($_POST['quantity'] ?? 1);

            if ($productId > 0) {
                $stock = Product::getStock($productId);
                if ($stock <= 0) {
                    Cart::remove($productId);
                    $_SESSION['flash_error'] = 'Товар більше не доступний і був видалений з кошика.';
                } elseif ($qty > $stock) {
                    Cart::update($productId, $stock);
                    $_SESSION['flash_error'] = "Доступно лише {$stock} шт. Кількість оновлено.";
                } else {
                    Cart::update($productId, $qty);
                }
            }
        }
        header('Location: /cart/view');
        exit();
    }

    public function checkoutAction(): string
    {
        if (!isset($_SESSION['user'])) {
            header('Location: /user/login');
            exit();
        }

        $cartItems = Cart::getWithProducts();
        if (empty($cartItems)) {
            header('Location: /cart/view');
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $userId = intval($_SESSION['user']['id']);

            foreach ($cartItems as $item) {
                $productId = intval($item['id']);
                $qty = intval($item['cart_qty']);
                if (!Product::isInStock($productId, $qty)) {
                    $stock = Product::getStock($productId);
                    $_SESSION['flash_error'] = $stock <= 0
                        ? "Товар «{$item['name']}» відсутній на складі."
                        : "Для товару «{$item['name']}» доступно лише {$stock} шт.";
                    header('Location: /cart/view');
                    exit();
                }
            }

            foreach ($cartItems as $item) {
                $productId = intval($item['id']);
                $qty = intval($item['cart_qty']);
                if (!Product::decreaseStock($productId, $qty)) {
                    $_SESSION['flash_error'] = "Не вдалося оформити замовлення: товар «{$item['name']}» закінчився на складі.";
                    header('Location: /cart/view');
                    exit();
                }
                Order::AddOrder($productId, $userId, $qty);
                UserAction::log('purchase', $productId);
            }

            $user = User::GetCurrentUser();
            if ($user && !empty($user['login'])) {
                $this->sendConfirmationEmail($user['login'], $cartItems, Cart::total());
            }

            Cart::clear();
            header('Location: /order/confirmation');
            exit();
        }

        return $this->render('views/cart/view.php', [
            'cartItems' => $cartItems,
            'total'     => Cart::total(),
            'checkout'  => true,
        ]);
    }

    private function sendConfirmationEmail(string $toEmail, array $items, float $total): void
    {
        $subject = 'Підтвердження замовлення — AutoParts';
        $lines   = ["Thank you for your order!\n\nItems ordered:"];
        foreach ($items as $item) {
            $name  = htmlspecialchars_decode($item['name'] ?? '', ENT_QUOTES);
            $lines[] = sprintf('  • %s × %d — %.2f UAH', $name, $item['cart_qty'], (float)$item['price']);
        }
        $lines[] = sprintf("\nOrder total: %.2f UAH", $total);
        $lines[] = "\nYou can view your order history at: /order/history";
        $lines[] = "\n— Команда AutoParts";

        $message = implode("\n", $lines);
        $from    = defined('MAIL_FROM') ? MAIL_FROM : 'noreply@autoparts.local';
        $headers = "From: {$from}\r\nContent-Type: text/plain; charset=UTF-8";

        @mail($toEmail, $subject, $message, $headers);
    }
}
