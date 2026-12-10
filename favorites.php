<?php
require_once __DIR__ . '/classes/Auth.php';
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/favorite_model.php';
require_once __DIR__ . '/favorite_view.php';

class FavoriteController {
    public function showFavorites() {
        $auth = new Auth();
        $auth->checkLogin();
        $userId = $auth->getUserId();

        $model = new FavoriteModel();
        $favoriteRooms = $model->getFavoriteRooms($userId);

        $view = new FavoriteView();
        $view->render($favoriteRooms);
    }
}

(new FavoriteController())->showFavorites();
