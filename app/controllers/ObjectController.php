<?php 
namespace app\controllers;
use flight\Engine;
use Flight;
use app\repositories\ObjectRepository;
class ObjectController {
    public static function proposeExchange($id_object) {
        session_start();
        $id_user = $_SESSION['user'];
        $pdo = Flight::db();
        $repo = new ObjectRepository($pdo);
        $objects = $repo->findAllByOwner($id_user);
        Flight::render('proposeExchange', [
            'objects' => $objects,
            'id_object' => $id_object
        ]);
    }
    public static function exchange($id_object_to, $id_object_from) {
        $pdo = Flight::db();
        $repo = new ObjectRepository($pdo);
        $object_to = $repo->findById($id_object_to);
        $object_from = $repo->findById($id_object_from);
        Flight::render('confirmExchange', [
            'object_to' => $object_to,
            'object_from' => $object_from
        ]);
    }
}
?>