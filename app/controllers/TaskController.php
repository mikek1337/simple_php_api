<?php
require_once __DIR__.'/../models/TaskModel.php';

class TaskController{

    private $taskModel;
    public function __construct($pdo){
        $this->taskModel = new TaskModel($pdo);
    }
    public function index(){
        $tasks = $this->taskModel->getTasks();
        echo json_encode($tasks);
    }
    public function show($id){
        $task = $this->taskModel->getTask($id);
        if($task){
            echo json_encode($task);
        } else{
            http_response_code(404);
            echo json_encode(['error'=>'task not found']);
        }
    }
    public function create(){
        $data = json_decode(file_get_contents('php://input'), true); //get data from user
        $title = $data['title'];
        $description = $data['description'];
        if(!isset($title)){
            http_response_code(400); //bad resquest
            echo json_encode(['error'=>'title required']);
            return;
        }
        if(!isset($description)){
            http_response_code(400); //bad resquest
            echo json_encode(['error'=>'description required']);
            return;
        }
        try{
            $lastId = $this->taskModel->createTask($title, $description);
            http_response_code(201);
            echo json_encode($this->taskModel->getTask($lastId));
        }catch(PDOException $e){
            http_response_code(500); 
            echo json_encode(['error'=>'Failed to create task '.$e->getMessage()]);

        }

    }

    public function update($id){
        $data = json_decode(file_get_contents('php://input'), true);
        $task = $this->taskModel->getTask($id);
        try{
            if(!$task){
                http_response_code(404); //task not found
                echo json_encode(['error'=>'Task not found']);
                return;
        }
            $title = $data["title"] ?? $task['title'];
            $description = $data["description"] ?? $task['description'];
            $status = $data["status"] ?? $task['status'];
            $created_at = $task['created_at'];
            $affectedRow = $this->taskModel->updateTask($id, $title, $description, $status, $created_at);
            if($affectedRow > 0){
                $this->show($id);
            }else{
                http_response_code(404);
                echo json_encode(['error'=>'No change made']);
            }

        }catch(PDOException $e){
            http_response_code(500);
            echo json_encode(['error'=>'Failed to update task '. $e->getMessage()]);
        }
    }
}

?>
