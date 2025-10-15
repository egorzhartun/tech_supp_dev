<?php

namespace App\Controllers;

use App\Models\CommentModel;
use App\Models\TaskTagModel;

class TaskAdminController {
    private CommentModel $commentModel;
    private TaskTagModel $tagModel;

    public function __construct() {
        $this->commentModel = new CommentModel();
        $this->tagModel = new TaskTagModel();
    }

    public function respondToTask() {
        $data = json_decode(file_get_contents("php://input"), true);
        $taskId = $data['task_id'] ?? null;
        $adminId = $data['admin_id'] ?? null;
        $message = $data['message'] ?? '';
        $tagIds = $data['tag_ids'] ?? [];

 
        if (!$taskId || !$adminId || !$message || !is_array($tagIds)) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing or invalid fields']);
            return;
        }

        $this->commentModel->add($taskId, $adminId, $message);

        $this->tagModel->assignTags($taskId, $tagIds);

        echo json_encode(['success' => true]);
    }

    public function addComment() {
        $data = json_decode(file_get_contents("php://input"), true);
        $taskId = $data['task_id'] ?? null;
        $adminId = $data['admin_id'] ?? null;
        $message = $data['message'] ?? '';

        if (!$taskId || !$adminId || !$message) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing fields']);
            return;
        }

        $this->commentModel->add($taskId, $adminId, $message);
        echo json_encode(['success' => true]);
    }

    public function assignTags() {
        $data = json_decode(file_get_contents("php://input"), true);
        $taskId = $data['task_id'] ?? null;
        $tagIds = $data['tag_ids'] ?? [];

        if (!$taskId || !is_array($tagIds)) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid input']);
            return;
        }

        $this->tagModel->assignTags($taskId, $tagIds);
        echo json_encode(['success' => true]);
    }

    public function getComments() {
        $taskId = $_GET['task_id'] ?? null;
        if (!$taskId) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing task_id']);
            return;
        }

        echo json_encode($this->commentModel->getByTask((int)$taskId));
    }

    public function getTags() {
        $taskId = $_GET['task_id'] ?? null;
        if (!$taskId) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing task_id']);
            return;
        }

        echo json_encode($this->tagModel->getTags((int)$taskId));
    }
}
