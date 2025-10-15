<?php

namespace App\Models;

use App\Config\DB;
use PDO;

class TagModel {
    private PDO $db;

    public function __construct() {
        $this->db = DB::connect();
    }

    public function getAll(): array {
        $stmt = $this->db->query("SELECT * FROM tags ORDER BY name ASC");
        return $stmt->fetchAll();
    }

    public function create(string $name): bool {
        $stmt = $this->db->prepare("INSERT INTO tags (name) VALUES (?)");
        return $stmt->execute([$name]);
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM tags WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
