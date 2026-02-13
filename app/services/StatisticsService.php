<?php
namespace app\services;

use PDO;

class StatisticsService {
	private $stat_repo;

	public function __construct($stat_repo) {
		$this->stat_repo = $stat_repo;
	}

	public function getRegisteredUsersCount(): int {
		return $this->stat_repo->getRegisteredUsersCount();
	}

	public function getSuccessfulExchangesCount(): int {
		return $this->stat_repo->getSuccessfulExchangesCount();
	}

	public function getRegisteredObjectsCount(): int {
		return $this->stat_repo->getRegisteredObjectsCount();
	}
}
