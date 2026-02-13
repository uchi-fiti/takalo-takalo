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
class BackOfficeController {

  public static function renderAdminLog() {
    Flight::render('backoffice/adminlog', [] );
  }
    public static function verifyIfAdminLogin(){
        $req = Flight::request();
        $email = $req->data->mail;
        $password = $req->data->pwd;

        $adminservice = new AdminService(new AdminRepository(Flight::db()));

        $isAdmin = $adminservice->unhashedIsAdmin($email, $password);

        if($isAdmin){
            $catrepo = new CatgoryRepository(Flight::db());
            $cat = $catrepo->findAll();
            Flight::render('backoffice/categories' ,["categories" => $cat]);
        }else{
            Flight::redirect('/backoffice', []);
        }
    }
    public static function deleteCategory() {
        $req = Flight::request();
        $id = (int)($req->data->id ?? 0);
        if ($id <= 0) {
            Flight::json(['ok' => false, 'message' => 'Invalid id']);
            return;
        }

        $repo = new CatgoryRepository(Flight::db());
        if ($repo->hasObjects($id)) {
            Flight::json(['ok' => false, 'message' => 'Cannot delete: category is used by objects']);
            return;
        }
        $deleted = $repo->deleteFromCategorieId($id);
        if ($deleted > 0) {
            Flight::json(['ok' => true]);
        } else {
            Flight::json(['ok' => false, 'message' => 'Delete failed']);
        }
    }

    public static function renderAddCategory() {
        Flight::render('backoffice/add_category', ['errors' => [], 'values' => []]);
    }

    public static function postAddCategory() {
        $req = Flight::request();
        $nom = trim((string)($req->data->nom ?? ''));
        $description = trim((string)($req->data->description ?? ''));

        $errors = [];
        $values = ['nom' => $nom, 'description' => $description];

        if ($nom === '') {
            $errors[] = 'Le nom est obligatoire.';
        }

        // handle file upload (optional)
        $photoPath = '';
        if (!empty($_FILES['photo']) && is_array($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/../../public/uploads/categories';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
            $tmp = $_FILES['photo']['tmp_name'];
            $orig = basename($_FILES['photo']['name']);
            $ext = pathinfo($orig, PATHINFO_EXTENSION);
            $fname = time() . '_' . bin2hex(random_bytes(6));
            if ($ext) $fname .= '.' . $ext;
            $dest = $uploadDir . '/' . $fname;
            if (move_uploaded_file($tmp, $dest)) {
                // store web path relative to public
                $photoPath = '/uploads/categories/' . $fname;
            }
        }

        if (!empty($errors)) {
            Flight::render('backoffice/add_category', ['errors' => $errors, 'values' => $values]);
            return;
        }

        $repo = new CatgoryRepository(Flight::db());
        $cat = new Categorie('', $nom, $description, $photoPath);
        $id = $repo->insert($cat);
        if ($id === false) {
            $errors[] = 'Erreur lors de l\'insertion.';
            Flight::render('backoffice/add_category', ['errors' => $errors, 'values' => $values]);
            return;
        }

        // redirect back to categories listing
        $catList = $repo->findAll();
        Flight::render('backoffice/categories', ['categories' => $catList]);
    }

    public static function renderEditCategory() {
        $req = Flight::request();
        $id = (int)($req->query->id ?? $req->data->id ?? 0);
        if ($id <= 0) {
            $repo = new CatgoryRepository(Flight::db());
            Flight::render('backoffice/categories', ['categories' => $repo->findAll()]);
            return;
        }

        $repo = new CatgoryRepository(Flight::db());
        $cat = $repo->findById($id);
        if (!$cat) {
            Flight::render('backoffice/categories', ['categories' => $repo->findAll()]);
            return;
        }

        Flight::render('backoffice/edit_category', ['errors' => [], 'values' => $cat->toArray()]);
    }

    public static function postEditCategory() {
        $req = Flight::request();
        $id = (int)($req->data->id ?? 0);
        $nom = trim((string)($req->data->nom ?? ''));
        $description = trim((string)($req->data->description ?? ''));

        $errors = [];
        $values = ['id' => $id, 'nom' => $nom, 'description' => $description];

        if ($id <= 0) {
            $errors[] = 'Identifiant invalide.';
        }
        if ($nom === '') {
            $errors[] = 'Le nom est obligatoire.';
        }

        $repo = new CatgoryRepository(Flight::db());
        $existing = $repo->findById($id);
        if (!$existing) {
            $errors[] = 'Catégorie introuvable.';
        }

        // handle optional new photo upload
        $photoPath = $existing->photoPath ?? '';
        if (!empty($_FILES['photo']) && is_array($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/../../public/uploads/categories';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
            $tmp = $_FILES['photo']['tmp_name'];
            $orig = basename($_FILES['photo']['name']);
            $ext = pathinfo($orig, PATHINFO_EXTENSION);
            $fname = time() . '_' . bin2hex(random_bytes(6));
            if ($ext) $fname .= '.' . $ext;
            $dest = $uploadDir . '/' . $fname;
            if (move_uploaded_file($tmp, $dest)) {
                $photoPath = '/uploads/categories/' . $fname;
            }
        }

        if (!empty($errors)) {
            Flight::render('backoffice/edit_category', ['errors' => $errors, 'values' => $values]);
            return;
        }

        $cat = new Categorie($id, $nom, $description, $photoPath);
        $updated = $repo->update($cat);
        if ($updated === 0) {
            // still render list, but inform user
            $catList = $repo->findAll();
            Flight::render('backoffice/categories', ['categories' => $catList]);
            return;
        }

        $catList = $repo->findAll();
        Flight::render('backoffice/categories', ['categories' => $catList]);
    }

    public static function renderStatistics() {
        $repo = new StatisticsRepository(Flight::db());
        $service = new StatisticsService($repo);

        $data = [
            'users' => $service->getRegisteredUsersCount(),
            'exchanges' => $service->getSuccessfulExchangesCount(),
            'objects' => $service->getRegisteredObjectsCount(),
        ];

        Flight::render('backoffice/statistics', ['data' => $data]);
    }

}
