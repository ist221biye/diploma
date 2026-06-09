<?php
namespace controllers;

use core\Controller;
use models\Review;
use models\User;
use models\UserAction;

class ReviewController extends Controller
{
    public function addAction(): void
    {
        if (!User::IsUserAuthenticated()) {
            header('Location: /user/login');
            exit();
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $productId = intval($_POST['product_id'] ?? 0);
            $rating    = intval($_POST['rating'] ?? 0);
            $comment   = trim($_POST['comment'] ?? '');
            $userId    = (int)$_SESSION['user']['id'];

            if ($productId > 0 && $rating >= 1 && $rating <= 5) {
                $comment = mb_substr($comment, 0, 1000);
                Review::create($productId, $userId, $rating, $comment);
                UserAction::log('review', $productId, null, ['rating' => $rating]);
            }
        }
        header('Location: /product/details?id=' . intval($_POST['product_id'] ?? 0));
        exit();
    }
}
