<?php

namespace app\repositories;

use PDO;
use Flight;
class UserRepository {
  private $pdo;
  public function __construct(PDO $pdo) { $this->pdo = $pdo; }

  public function emailExists($email) {
    $st = $this->pdo->prepare("SELECT 1 FROM users WHERE email=? LIMIT 1");
    $st->execute([(string)$email]);
    return (bool)$st->fetchColumn();
  }

  public function create($nom, $prenom, $email, $hash, $telephone) {
    $st = $this->pdo->prepare("
      INSERT INTO users(nom, prenom, email, password_hash, telephone)
      VALUES(?,?,?,?,?)
    ");
    $st->execute([(string)$nom, (string)$prenom, (string)$email, (string)$hash, (string)$telephone]);
    return $this->pdo->lastInsertId();
  }

  public function userExists($email, $password) {
    $user = Flight::db()->fetchRow(
    'SELECT id, password_hash FROM users WHERE email = :email LIMIT 1',
    [':email' => $email]);
    if($user && password_verify($password, $user['password_hash'])){
      return $user;
    } 
    return null;
  }
  public function findById($id) {
       return $this->pdo->fetchRow("SELECT * FROM USERS WHERE id = :id", [':id' => $id]);
  }
}
?>