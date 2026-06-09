<?php

namespace controllers;

use core\Controller;
use models\Order;
use models\Product;
use models\User;
use models\UserAction;

class OrderController extends Controller
{

    public function createAction() {
        if (!isset($_SESSION['user']) || !isset($_SESSION['user']['id'])) {
            header('Location: /user/login');
            exit();
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $productId = intval($_POST['product_id']);
            $quantity  = max(1, intval($_POST['quantity']));
            $userId    = intval($_SESSION['user']['id']);

            if (!Product::isInStock($productId, $quantity)) {
                $stock = Product::getStock($productId);
                $_SESSION['flash_error'] = $stock <= 0
                    ? 'Товар відсутній на складі.'
                    : "Доступно лише {$stock} шт.";
                header('Location: /product/details?id=' . $productId);
                exit();
            }

            if (!Product::decreaseStock($productId, $quantity)) {
                $_SESSION['flash_error'] = 'Товар закінчився на складі. Спробуйте пізніше.';
                header('Location: /product/details?id=' . $productId);
                exit();
            }

            Order::AddOrder($productId, $userId, $quantity);
            UserAction::log('purchase', $productId);

            header('Location: /order/confirmation');
            exit();
        }
    }

    public function confirmationAction() {
        return $this->render('views/order/confirmation.php');
    }

    public function historyAction(): string
    {
        if (!isset($_SESSION['user'])) {
            header('Location: /user/login');
            exit();
        }
        $userId = intval($_SESSION['user']['id']);
        $orders = Order::getByUserId($userId);
        return $this->render('views/order/history.php', ['orders' => $orders]);
    }
}
