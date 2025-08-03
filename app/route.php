<?php

require_once 'controllers/TaskController.php';
require_once 'database.php';

class Route{
    private $pdo;
    public function __construct(){
        $this->pdo = (new Database())->getConnection();
    }

    public function route($uri, $method){
        $uri = trim($uri, '/');
        $parts = explode('/', $uri);

        if($parts[0] == 'public'){
            array_shift($parts);
        }

        $resource = $parts[0] ?? null;
        $id = $parts[1] ?? null;

        if($resource == 'tasks'){
            $controller = new TaskController($this->pdo);
            if($method == 'GET'){
                if($id !== null && is_numeric($id)){
                    $controller->show($id);
                } else{
                    $controller->index();
                }
            } elseif($method == 'POST'){
                $controller->create();
            } elseif($method == 'PUT'){
                if($id !== null && is_numeric($id)){
                    $controller->update($id);
                 }else{
                    http_response_code(400); //bad request
                 }

            } else{
                http_response_code(405); //method not allowed
            }
        } else{
            http_response_code(404); //route not found
            echo  json_encode(['error'=>'Endpoint not found']);
        }
    }
}
?>
