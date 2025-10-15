<?php

namespace App\Controllers;

use App\Models\StatusModel;

class StatusController {
    private StatusModel $statusModel;

    public function __construct() {
        $this->statusModel = new StatusModel();
    }

    public function list() {
        echo json_encode($this->statusModel->getAll());
    }

    public function create() {
        $data = json_decode(file_get_contents("php://input"), true);
        $name = $data['name'] ?? '';

        if (!$name) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing status name']);
            return;
        }

        $this->statusModel->create($name);
        echo json_encode(['success' => true]);
    }

    public function delete() {
        $data = json_decode(file_get_contents("php://input"), true);
        $id = $data['id'] ?? null;

        if (!$id) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing status ID']);
            return;
        }

        $this->statusModel->delete($id);
        echo json_encode(['success' => true]);
    }
}
