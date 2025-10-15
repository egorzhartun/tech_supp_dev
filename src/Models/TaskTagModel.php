<?php

namespace App\Models;

use App\Config\DB;
use PDO;

class TaskTagModel {
    private PDO $db;

    public function __construct() {
        $this->db = DB::connect();
    }

    public function assignTags(int $taskId, array $tagIds): void {
        $stmt = $this->db->prepare("DELETE FROM task_tags WHERE task_id = ?");
        $stmt->execute([$taskId]);

        $stmt = $this->db->prepare("INSERT INTO task_tags (task_id, tag_id) VALUES (?, ?)");
        foreach ($tagIds as $tagId) {
            $stmt->execute([$taskId, $tagId]);
        }
    }

    public function getTags(int $taskId): array {
        $stmt = $this->db->prepare("SELECT t.name FROM task_tags tt 
                                    JOIN tags t ON tt.tag_id = t.id 
                                    WHERE tt.task_id = ?");
        $stmt->execute([$taskId]);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
}
