<?php

namespace App\Controllers;

use App\Models\TaskModel;

class TaskController {
    private TaskModel $taskModel;

    public function __construct() {
        $this->taskModel = new TaskModel();
    }

    public function create() {
        $data = json_decode(file_get_contents("php://input"), true);
        $userId = $data['user_id'] ?? null;
        $title = $data['title'] ?? '';
        $description = $data['description'] ?? '';

        if (!$userId || !$title) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing required fields']);
            return;
        }

        $this->taskModel->create($userId, $title, $description);
        echo json_encode(['success' => true]);
    }

   
    public function list() {
        session_start();
        header('Content-Type: application/json');
    
        $user = $_SESSION['user'] ?? null;
    
        if (!$user) {
            http_response_code(401);
            echo json_encode(['error' => 'Пользователь не авторизован']);
            return;
        }
    
        $statusId = $_GET['status_id'] ?? null;

        $userId = ($user['role'] === 'admin') ? null : $user['id'];

        $tasks = $this->taskModel->getAll($userId ? (int)$userId : null);
    
        if (!is_array($tasks)) {
            echo json_encode(['error' => 'Задачи не найдены']);
            return;
        }
    
        echo json_encode($tasks);
    }


    public function getOne(int $taskId) {
        session_start();
        header('Content-Type: application/json');
    
        $user = $_SESSION['user'] ?? null;
    
        if (!$user) {
            http_response_code(401);
            echo json_encode(['error' => 'Пользователь не авторизован']);
            return;
        }
 
        $task = $this->taskModel->getById($taskId);
    
        if (!$task) {
            http_response_code(404);
            echo json_encode(['error' => 'Задача не найдена']);
            return;
        }
    
        if ($user['role'] !== 'admin' && $task['user_id'] !== $user['id']) {
            http_response_code(403);
            echo json_encode(['error' => 'Нет доступа к задаче']);
            return;
        }
    
        echo json_encode($task);
    }
      

    public function update($taskId) {
        $input = json_decode(file_get_contents('php://input'), true);

        $title = $input['title'] ?? '';
        $description = $input['description'] ?? '';
        $statusId = $input['status_id'] ?? 1;
    
        $result = $this->taskModel->updateById($taskId, $title, $description, $statusId);
    
        echo json_encode(['success' => $result]);

    }

    public function delete($taskId) {
        $result = $this->taskModel->deleteById($taskId);
    
        header('Content-Type: application/json');
        echo json_encode(['success' => $result]);
    }
    
}
