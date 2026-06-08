<?php

namespace controllers;

use core\Core;
use models\Order;
use core\Controller;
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

            Order::AddOrder($productId,$userId,$quantity);
            Product::decreaseStock($productId, $quantity);
            UserAction::log('purchase', $productId);

            header('Location: /order/confirmation');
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
