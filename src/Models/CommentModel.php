<?php

namespace App\Models;

use App\Config\DB;
use PDO;

class CommentModel {
    private PDO $db;

    public function __construct() {
        $this->db = DB::connect();
    }

    public function add(int $taskId, int $adminId, string $message): bool {
        $stmt = $this->db->prepare("INSERT INTO comments (task_id, admin_id, message) VALUES (?, ?, ?)");
        return $stmt->execute([$taskId, $adminId, $message]);
    }

    public function getByTask(int $taskId): array {
        $stmt = $this->db->prepare("SELECT c.*, u.username AS admin_name 
                                    FROM comments c 
                                    JOIN users u ON c.admin_id = u.id 
                                    WHERE c.task_id = ? 
                                    ORDER BY c.created_at ASC");
        $stmt->execute([$taskId]);
        return $stmt->fetchAll();
    }
}
