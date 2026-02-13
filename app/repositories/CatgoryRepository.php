<?php

namespace app\repositories;

use PDO;
use app\models\Categorie;

class CatgoryRepository {
	private $pdo;

	public function __construct(PDO $pdo) { $this->pdo = $pdo; }

	public function insert(Categorie $c) {
		$st = $this->pdo->prepare("INSERT INTO categories (nom, description, photo) VALUES (?, ?, ?)");
		$ok = $st->execute([(string)$c->nom, (string)$c->description, (string)$c->photoPath]);
		if (!$ok) return false;
		return $this->pdo->lastInsertId();
	}

	public function deleteFromCategorieId($id) {
		$st = $this->pdo->prepare("DELETE FROM categories WHERE id = ?");
		$st->execute([(int)$id]);
		return $st->rowCount();
	}


	public function hasObjects($categorieId) {
		$st = $this->pdo->prepare("SELECT COUNT(*) FROM objects WHERE category_id = ?");
		$st->execute([(int)$categorieId]);
		$cnt = (int)$st->fetchColumn();
		return $cnt > 0;
	}

	public function findAll() {
		$st = $this->pdo->query("SELECT id, nom, description, photo FROM categories ORDER BY nom");
		$rows = $st->fetchAll(PDO::FETCH_ASSOC);
		$out = [];
		foreach ($rows as $r) {
			$out[] = Categorie::fromArray($r);
		}
		return $out;
	}

	public function findById($id) {
		$st = $this->pdo->prepare("SELECT id, nom, description, photo FROM categories WHERE id = ? LIMIT 1");
		$st->execute([(int)$id]);
		$r = $st->fetch(PDO::FETCH_ASSOC);
		if (!$r) return null;
		return Categorie::fromArray($r);
	}

	public function update(Categorie $c) {
		$st = $this->pdo->prepare("UPDATE categories SET nom = ?, description = ?, photo = ? WHERE id = ?");
		$st->execute([(string)$c->nom, (string)$c->description, (string)$c->photoPath, (int)$c->id]);
		return $st->rowCount();
	}
}

