<?php

namespace App\Models;

use App\Config\DB;
use PDO;

class StatusModel {
    private PDO $db;

    public function __construct() {
        $this->db = DB::connect();
    }

    public function getAll(): array {
        $stmt = $this->db->query("SELECT * FROM statuses ORDER BY id ASC");
        return $stmt->fetchAll();
    }

    public function create(string $name): bool {
        $stmt = $this->db->prepare("INSERT INTO statuses (name) VALUES (?)");
        return $stmt->execute([$name]);
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM statuses WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
