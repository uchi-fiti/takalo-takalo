<?php 
namespace app\controllers;
use flight\Engine;
use app\repositories\ObjectRepository;
use Flight;
class HomeController {
    public static function showHome($id) {
        if(!isset($_SESSION['id'])) {
            http_response_code(500);
        }
        $PDO = Flight::db();
        $repo = new ObjectRepository($PDO);
        $objects = $repo->findAllExceptOwners($id);
        Flight::render("home", ['objects' => $objects]);
    }

    public function renderExchanges(){
        Flight::render("echanges");
    }
}





?>