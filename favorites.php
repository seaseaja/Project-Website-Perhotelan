<?php
require_once 'Auth.php';
require_once 'Favorite_model.php';
require_once 'Favorite_view.php';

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
?>