<?php

namespace app\controllers;

use flight\Engine;

use Flight;
use app\repositories\AdminRepository;
use app\repositories\CatgoryRepository;
use app\services\AdminService;
use app\services\Validator;
use app\repositories\StatisticsRepository;
use app\services\StatisticsService;
use app\models\Categorie;
class HomeController {

    public function renderExchanges(){
        Flight::render("echanges");
    }


}