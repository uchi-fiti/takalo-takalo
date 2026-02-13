<?php
namespace app\repositories;

use PDO;

class StatisticsRepository {
	private PDO $pdo;

	public function __construct(PDO $pdo) {
		$this->pdo = $pdo;
	}

	public function getRegisteredUsersCount(): int {
		$st = $this->pdo->query('SELECT COUNT(*) FROM users');
		return (int)$st->fetchColumn();
	}

	public function getSuccessfulExchangesCount(): int {
		$st = $this->pdo->prepare("SELECT COUNT(*) FROM exchanges WHERE status = ?");
		$st->execute(['accepted']);
		return (int)$st->fetchColumn();
	}

	public function getRegisteredObjectsCount(): int {
		$st = $this->pdo->query('SELECT COUNT(*) FROM objects');
		return (int)$st->fetchColumn();
	}
}
