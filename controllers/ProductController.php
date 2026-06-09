<?php

namespace controllers;

use core\Controller;
use models\Product;
use models\Category;
use core\Core;
use models\User;
use models\UserAction;
use models\Review;
use models\Wishlist;

class ProductController extends Controller
{
    public function indexAction()
    {
        $products   = Product::getAll();
        $categories = Category::getAll();
        return $this->render('views/product/list.php', [
            'products'   => $products,
            'categories' => $categories,
        ]);
    }
    public function AddAction()
    {
        $user = User::GetCurrentUser();
        $categories = Category::getAll();

        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $name        = trim($_POST['name'] ?? '');
            $brand       = trim($_POST['brand'] ?? '');
            $price       = $_POST['price'] ?? '';
            $description = trim($_POST['description'] ?? '');
            $features    = trim($_POST['features'] ?? '');
            $categoryId  = intval($_POST['category_id'] ?? 0) ?: null;
            $stock       = max(0, intval($_POST['stock'] ?? 0));

            $errors = $this->validateProductInput($_POST);
            if (!empty($errors)) {
                return $this->render('views/product/add.php', ['errors' => $errors, 'categories' => $categories]);
            }

            $upload = $this->processImageUpload($_FILES['image'] ?? ['error' => UPLOAD_ERR_NO_FILE]);
            if ($upload['error']) {
                return $this->render('views/product/add.php', ['errors' => [$upload['error']], 'categories' => $categories]);
            }
            if ($upload['path'] === null) {
                return $this->render('views/product/add.php', ['errors' => ['An image is required.'], 'categories' => $categories]);
            }

            Product::AddProduct($name, $brand, (float)$price, $description, $features, $upload['path'], $categoryId, $stock);
            return $this->render();
        } else {
            return $this->render('views/product/add.php', ['categories' => $categories]);
        }
    }



    public function detailsAction()
    {
        if (isset($_GET['id'])) {
            $productId    = intval($_GET['id']);
            $productModel = new Product();
            $product      = $productModel->getById($productId);

            if ($product) {
                $p = $product[0];

                // Log view
                UserAction::log('view', $productId);

                // Reviews
                $reviews       = Review::getByProduct($productId);
                $avgRating     = Review::getAverageRating($productId);

                // Bought together (returns full product rows)
                $boughtTogether = UserAction::getBoughtTogether($productId, 4);

                // Similar products (returns full product rows)
                $similar = UserAction::getSimilar($productId, (int)($p['category_id'] ?? 0), 4);

                // Wishlist
                $inWishlist = false;
                if (User::IsUserAuthenticated()) {
                    $inWishlist = Wishlist::isInWishlist((int)$_SESSION['user']['id'], $productId);
                }

                return $this->render('views/product/details.php', [
                    'product'        => $p,
                    'reviews'        => $reviews,
                    'avgRating'      => $avgRating,
                    'boughtTogether' => $boughtTogether,
                    'similar'        => $similar,
                    'inWishlist'     => $inWishlist,
                ]);
            } else {
                header('Location: /main/index');
                exit();
            }
        } else {
            header('Location: /main/index');
            exit();
        }
    }
}
?>
