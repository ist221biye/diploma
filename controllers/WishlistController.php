<?php
namespace controllers;

use core\Controller;
use models\Wishlist;
use models\User;
use models\UserAction;

class WishlistController extends Controller
{
    public function indexAction()
    {
        if (!User::IsUserAuthenticated()) {
            header('Location: /user/login');
            exit();
        }
        $userId = (int)$_SESSION['user']['id'];
        $items = Wishlist::getByUser($userId);
        return $this->render('views/wishlist/index.php', ['items' => $items]);
    }

    public function addAction(): void
    {
        if (!User::IsUserAuthenticated()) {
            header('Location: /user/login');
            exit();
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $productId = intval($_POST['product_id'] ?? 0);
            $userId = (int)$_SESSION['user']['id'];
            if ($productId > 0) {
                Wishlist::add($userId, $productId);
                UserAction::log('wishlist', $productId);
            }
        }
        $ref = $this->safeReferer('/main/index');
        header('Location: ' . $ref);
        exit();
    }

    private function safeReferer(string $default): string
    {
        $ref = $_SERVER['HTTP_REFERER'] ?? $default;
        $host = parse_url($ref, PHP_URL_HOST);
        $serverHost = $_SERVER['HTTP_HOST'] ?? 'localhost';
        if ($host !== null && $host !== $serverHost) {
            return $default;
        }
        return $ref;
    }

    public function removeAction(): void
    {
        if (!User::IsUserAuthenticated()) {
            header('Location: /user/login');
            exit();
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $productId = intval($_POST['product_id'] ?? 0);
            $userId = (int)$_SESSION['user']['id'];
            Wishlist::remove($userId, $productId);
        }
        $ref = $this->safeReferer('/wishlist/index');
        header('Location: ' . $ref);
        exit();
    }
}
