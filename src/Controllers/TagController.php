<?php

namespace App\Controllers;

use App\Models\TagModel;

class TagController {
    private TagModel $tagModel;

    public function __construct() {
        $this->tagModel = new TagModel();
    }

    public function list() {
        echo json_encode($this->tagModel->getAll());
    }

    public function create() {
        $data = json_decode(file_get_contents("php://input"), true);
        $name = $data['name'] ?? '';

        if (!$name) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing tag name']);
            return;
        }

        $this->tagModel->create($name);
        echo json_encode(['success' => true]);
    }

    public function delete() {
        $data = json_decode(file_get_contents("php://input"), true);
        $id = $data['id'] ?? null;

        if (!$id) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing tag ID']);
            return;
        }

        $this->tagModel->delete($id);
        echo json_encode(['success' => true]);
    }
}
