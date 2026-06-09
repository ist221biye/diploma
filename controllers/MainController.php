<?php

namespace controllers;

use core\Controller;
use models\Product;
use models\Category;
use models\UserAction;
use models\User;

class MainController extends Controller
{
    public function indexAction() {
        $productModel = new Product();

        $brands      = $productModel->getUniqueBrands();
        $categories  = Category::getAll();
        $searchName  = trim($_GET['name']  ?? '');
        $searchBrand = trim($_GET['brand'] ?? '');
        $searchCat   = intval($_GET['category'] ?? 0);

        // Limit search string length to prevent abuse
        $searchName  = mb_substr($searchName,  0, 100);
        $searchBrand = mb_substr($searchBrand, 0, 100);

        $products = $productModel->searchProducts($searchName, $searchBrand, $searchCat ?: null);

        // Log search action
        if ($searchName !== '' || $searchBrand !== '' || $searchCat > 0) {
            UserAction::log('search', null, $searchName ?: $searchBrand);
        }

        // Recommendations for logged-in users
        $recentlyViewed = [];
        $recommended    = [];
        if (User::IsUserAuthenticated()) {
            UserAction::syncUserProfileFromSources((int)$_SESSION['user']['id']);
            $recentIds = UserAction::getRecentlyViewed(6);
            if (!empty($recentIds)) {
                $recentlyViewed = $productModel->getByIds($recentIds);
            }
            // getRecommendedForUser returns full product rows, use directly
            $recommended = UserAction::getRecommendedForUser(6);
        }

        return $this->render('views/main/index.php', [
            'products'        => $products,
            'brands'          => $brands,
            'categories'      => $categories,
            'recentlyViewed'  => $recentlyViewed,
            'recommended'     => $recommended,
        ]);
    }

    public function errorAction($statusCode)
    {
        http_response_code($statusCode);
        return $this->render('views/main/error.php', ['statusCode' => $statusCode]);
    }
}
?>
