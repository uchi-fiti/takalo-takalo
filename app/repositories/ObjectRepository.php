<?php
namespace app\repositories;

use PDO;
use Flight;
class ObjectRepository {
    private $pdo;
    public function __construct(PDO $pdo) { $this->pdo = $pdo; }

    public function findAllByOwner($id) {
        $stmt = $this->pdo->prepare('
            SELECT o.*, c.nom AS category_name
            FROM objects o
            LEFT JOIN categories c ON c.id = o.category_id
            WHERE o.owner_id = :id
        ');
        $stmt->execute([':id' => $id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findAllExceptOwners($id) {
        $stmt = $this->pdo->prepare('
            SELECT o.*, c.nom AS category_name
            FROM objects o
            LEFT JOIN categories c ON c.id = o.category_id
            WHERE o.owner_id <> :id
        ');
        $stmt->execute([':id' => $id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function findById($id) {
       return $this->pdo->fetchRow("select o.*, c.nom as category_name from objects o join categories c on c.id = o.category_id where o.id = :id", [':id' => $id]);
    }
}
?>