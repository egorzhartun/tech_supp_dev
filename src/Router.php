<?php

namespace App;

class Router {
    public static function route(string $uri) {
        switch ($uri) {

            case '/':
                (new Controllers\PageController())->index();
                break;

            case '/login':
                (new Controllers\PageController())->login();
                break;
            
            case '/register':
                (new Controllers\PageController())->register();
                break;
                
            
            case '/dashboard':
                (new Controllers\PageController())->dashboard();
                break;
            
            //POST
            case '/auth/login':
                (new Controllers\AuthController())->loginForm();
                break;

            case '/logout':
                (new Controllers\AuthController())->logout();
                break;

            //API
            case '/api/register':
                (new Controllers\AuthController())->register();
                break;
    
            case '/api/login':
                (new Controllers\AuthController())->login();
                break;
    
            case (preg_match('#^/api/tasks(?:/(\d+))?$#', $uri, $matches) ? true : false):
                $taskId = isset($matches[1]) ? (int)$matches[1] : null;
                $controller = new Controllers\TaskController();
            
                switch ($_SERVER['REQUEST_METHOD']) {
                    case 'GET':
                        if ($taskId) {
                            $controller->getOne($taskId);
                        } else {
                            $controller->list();
                        }
                        break;
            
                    case 'POST':
                        $controller->create(); 
                        break;
            
                    case 'DELETE':
                        if ($taskId) {
                            $controller->delete($taskId); 
                        } else {
                            http_response_code(400);
                            echo json_encode(['error' => 'Task ID required for DELETE']);
                        }
                        break;
            
                    case 'PUT':
                        if ($taskId) {
                            $controller->update($taskId); // обновление задачи
                        } else {
                            http_response_code(400);
                            echo json_encode(['error' => 'Task ID required for PUT']);
                        }
                        break;
            
                    default:
                        http_response_code(405);
                        echo json_encode(['error' => 'Method Not Allowed']);
                }
                break;    
                
                case '/api/tasks/respond':
                    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                        (new Controllers\TaskAdminController())->respondToTask();
                    } else {
                        http_response_code(405);
                        echo json_encode(['error' => 'Method Not Allowed']);
                    }
                break;

            /*
            case '/api/tasks/comments':
                if ($_SERVER['REQUEST_METHOD'] === 'GET') {
                    (new Controllers\TaskAdminController())->getComments();
                } elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    (new Controllers\TaskAdminController())->addComment();
                }
                break;
            
            case '/api/tasks/tags':
                if ($_SERVER['REQUEST_METHOD'] === 'GET') {
                    (new Controllers\TaskAdminController())->getTags();
                } elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    (new Controllers\TaskAdminController())->assignTags();
                }
                break;
            
            default:
                http_response_code(404);
                echo json_encode(['error' => 'Not Found']);
            */
        }
    }
    
}
