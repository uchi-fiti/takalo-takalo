<?php 
namespace app\controllers;
use flight\Engine;
use Flight;
use app\repositories\ObjectRepository;
use app\repositories\UserRepository;
class UserController {
    public static function showDashboard($id) {
        $PDO = Flight::db();
        $user_repo = new UserRepository($PDO);
        $object_repo = new ObjectRepository($PDO);

        $user = $user_repo->findById($id);
        $objects = $object_repo->findAllByOwner($id);
        Flight::render("account", [
            'user' => $user,
            'objects' => $objects
        ]);
    }
}

?>