<?php

namespace app\repositories;

use PDO;
class AdminRepository {
  private $pdo;
  public function __construct(PDO $pdo) { $this->pdo = $pdo; }

  public function unhashedIsAdmin($email, $password){
    $st = $this->pdo->prepare("SELECT * FROM admins WHERE email=? LIMIT 1");
    $st->execute([(string)$email]);

    $admin = $st->fetch();

    return (bool) ($admin && password_verify($password, $admin['password_hash']));
  }
}
?>