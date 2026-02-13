<?php
namespace app\repositories;

use PDO;

class ExchangeRepository {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Get exchanges received by a user (where user_to = $userId)
     * Returns an array of associative rows.
     *
     * @param int $userId
     * @return array
     */
    public function getReceivedExchanges(int $userId): array {
        $st = $this->pdo->prepare("SELECT * FROM exchanges WHERE user_to = ? ORDER BY created_at DESC");
        $st->execute([(int)$userId]);
        return $st->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    /**
     * Get all exchanges related to a user (where user_to = $userId OR user_from = $userId)
     * Returns an array of associative rows.
     *
     * @param int $userId
     * @return array
     */
    public function getAllRelatedExchanges(int $userId): array {
        $st = $this->pdo->prepare("SELECT * FROM exchanges WHERE user_to = ? OR user_from = ? ORDER BY created_at DESC");
        $st->execute([(int)$userId, (int)$userId]);
        return $st->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }
}
