<?php
namespace controllers;

use core\Controller;
use models\User;
use models\UserAction;
use models\Product;

class RecommendationController extends Controller
{
    public function indexAction()
    {
        if (!User::IsUserAuthenticated()) {
            header('Location: /user/login');
            exit();
        }

        $userId = (int)$_SESSION['user']['id'];
        UserAction::syncUserProfileFromSources($userId);

        $recommendations = UserAction::getWeightedRecommendations(12);
        $interests       = UserAction::getUserInterests($userId);
        $summary         = UserAction::getUserSummary($userId);
        $recentIds       = UserAction::getRecentlyViewed(6);
        $recentlyViewed  = !empty($recentIds) ? Product::getByIds($recentIds) : [];

        return $this->render('views/recommendation/index.php', [
            'recommendations' => $recommendations,
            'interests'       => $interests,
            'summary'         => $summary,
            'recentlyViewed'  => $recentlyViewed,
        ]);
    }
}
