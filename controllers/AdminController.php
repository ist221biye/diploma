<?php

namespace controllers;
use core\Controller;
use models\User;
use models\Order;
use models\Product;
use models\Category;
use models\ContactMessage;
use models\UserAction;
use models\Review;

class AdminController extends Controller
{
    public function dashboardAction() {
        if (!User::IsUserAdmin()) {
            header('Location: /main/index');
            exit();
        }

        $perPage = 10;

        $productPage  = max(1, intval($_GET['product_page'] ?? 1));
        $productTotal = Product::countAll();
        $productPages = (int)ceil($productTotal / $perPage);
        $products     = Product::getPage($productPage, $perPage);

        $orderPage  = max(1, intval($_GET['order_page'] ?? 1));
        $orderTotal = Order::countAll();
        $orderPages = (int)ceil($orderTotal / $perPage);
        $orders     = Order::getPage($orderPage, $perPage);

        $categories = Category::getAll();
        $messages   = ContactMessage::getAll();

        // Statistics for charts
        $dailySales    = UserAction::getDailySales(30);
        $activityStats = UserAction::getActivityStats(30);
        $topViewed     = UserAction::getTopViewed(10);
        $topRated      = Review::getTopRated(10);
        $recentSearches = UserAction::getRecentSearches(10);

        return $this->render('views/admin/dashboard.php', [
            'products'       => $products,
            'productPage'    => $productPage,
            'productPages'   => $productPages,
            'orders'         => $orders,
            'orderPage'      => $orderPage,
            'orderPages'     => $orderPages,
            'categories'     => $categories,
            'messages'       => $messages,
            'dailySales'     => $dailySales,
            'activityStats'  => $activityStats,
            'topViewed'      => $topViewed,
            'topRated'       => $topRated,
            'recentSearches' => $recentSearches,
        ]);
    }

    public function editProductAction()
    {
        if (!User::IsUserAdmin()) {
            header('Location: /main/index');
            exit();
        }

        $productModel = new Product();
        $categories   = Category::getAll();
        $id = isset($_GET['id']) ? intval($_GET['id']) : null;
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
                $product = $productModel->getById($id);
                return $this->render(null, ['product' => $product[0] ?? [], 'errors' => $errors, 'categories' => $categories]);
            }

            $upload = $this->processImageUpload($_FILES['image'] ?? ['error' => UPLOAD_ERR_NO_FILE]);
            if ($upload['error']) {
                $product = $productModel->getById($id);
                return $this->render(null, ['product' => $product[0] ?? [], 'errors' => [$upload['error']], 'categories' => $categories]);
            }
            // If no new image uploaded, keep the existing one
            if ($upload['path'] !== null) {
                $imagePath = $upload['path'];
            } else {
                $existing  = $productModel->getById($id);
                $imagePath = $existing[0]['image'] ?? '';
            }

            Product::update($id, $name, $brand, (float)$price, $description, $features, $imagePath, $categoryId, $stock);
            header('Location: /admin/dashboard');
            exit();
        } else {
            $id      = intval($_GET['id']);
            $product = $productModel->getById($id);
            return $this->render(null, ['product' => $product[0] ?? [], 'categories' => $categories]);
        }
    }

    public function editOrderAction() {
        if (!User::IsUserAdmin()) {
            header('Location: /main/index');
            exit();
        }

        $orderModel = new Order();
        $id = isset($_GET['id']) ? intval($_GET['id']) : null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $data = [
                'product_id' => intval($_POST['product_id'] ?? 0),
                'user_id'    => intval($_POST['user_id'] ?? 0),
                'order_date' => preg_replace('/[^0-9\-: ]/', '', $_POST['order_date'] ?? ''),
                'quantity'   => max(1, intval($_POST['quantity'] ?? 1)),
            ];
            $orderModel->update($id, $data);
            header('Location: /admin/dashboard');
            exit();
        } else {
            $id    = isset($_GET['id']) ? intval($_GET['id']) : null;
            $order = $orderModel->getById($id);
            return $this->render('views/admin/editOrder.php', ['order' => $order]);
        }
    }
    public function deleteProductAction() {
        if (!User::IsUserAdmin()) {
            header('Location: /main/index');
            exit();
        }

        $productModel = new Product();
        $id = intval($_GET['id'] ?? 0);
        $productModel->DeleteProduct($id);
        header('Location: /admin/dashboard');
        exit();
    }
    public function deleteOrderAction() {
        if (!User::IsUserAdmin()) {
            header('Location: /main/index');
            exit();
        }

        $orderModel = new Order();
        $id = intval($_GET['id'] ?? 0);
        $orderModel->DeleteOrder($id);
        header('Location: /admin/dashboard');
        exit();
    }

    /** AJAX/POST: update order status */
    public function updateOrderStatusAction(): void
    {
        if (!User::IsUserAdmin()) {
            header('Location: /main/index');
            exit();
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $orderId = intval($_POST['order_id'] ?? 0);
            $status  = $_POST['status'] ?? '';
            Order::updateStatus($orderId, $status);
        }
        header('Location: /admin/dashboard');
        exit();
    }

    /** Delete a contact message */
    public function deleteMessageAction(): void
    {
        if (!User::IsUserAdmin()) {
            header('Location: /main/index');
            exit();
        }
        $id = intval($_GET['id'] ?? 0);
        ContactMessage::delete($id);
        header('Location: /admin/dashboard');
        exit();
    }
}