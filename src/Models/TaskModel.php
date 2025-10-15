<?php

namespace App\Models;

use App\Config\DB;
use PDO;

class TaskModel {
    private PDO $db;

    public function __construct() {
        $this->db = DB::connect();
    }

    public function create(int $userId, string $title, string $description): bool {
        $stmt = $this->db->prepare("INSERT INTO tasks (user_id, title, description, status_id) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$userId, $title, $description, 1]); // 1 = ToDo
    }
   
    public function getAll(?int $userId = null): array {
        $sql = "SELECT t.*, s.name AS status_name FROM tasks t 
                JOIN statuses s ON t.status_id = s.id";
        $params = [];

        if ($userId !== null) {
            $sql .= " WHERE t.user_id = ?";
            $params[] = $userId;
        }

        $sql .= " ORDER BY t.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    

    public function getById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM tasks WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }


    public function updateById($taskId, $title, $description, $statusId) {
        $stmt = $this->db->prepare('
            UPDATE tasks SET title = :title, description = :description, status_id = :status_id
            WHERE id = :id
        ');
        return $stmt->execute([
            'id' => $taskId,
            'title' => $title,
            'description' => $description,
            'status_id' => $statusId
        ]);
    }
    

    public function deleteById($taskId) {
        $stmt = $this->db->prepare('DELETE FROM tasks WHERE id = :id');
        return $stmt->execute(['id' => $taskId]);
    }

    public function getFiltered($userId = null, $statusId = null) {
        $sql = 'SELECT t.*, s.name AS status_name FROM tasks t
                LEFT JOIN statuses s ON t.status_id = s.id
                WHERE 1=1';
        $params = [];
    
        if ($userId !== null) {
            $sql .= ' AND t.user_id = :user_id';
            $params['user_id'] = $userId;
        }
    
        if ($statusId !== null) {
            $sql .= ' AND t.status_id = :status_id';
            $params['status_id'] = $statusId;
        }
    
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
    
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    

}
