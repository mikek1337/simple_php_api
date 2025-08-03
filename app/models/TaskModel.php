<?php

class TaskModel{
    private $db;
    public function  __construct($db){
        $this->db = $db;
    }

    public function createTask($title, $description){
        $status = 'pending';
        $stm = $this->db->prepare("INSERT INTO tasks (title, description, status) VALUES (?,?,?)");
        $stm->execute([$title, $description, $status]);
        return $this->db->lastInsertId();
    }

    public function getTasks(){
        $stm = $this->db->query("SELECT * FROM tasks");
        return $stm->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getTask($id){
        $stm = $this->db->prepare("SELECT * FROM tasks WHERE id = ?");
        $stm->execute([$id]);
        return $stm->fetch(PDO::FETCH_ASSOC);
    }

    public function updateTask($id, $title, $description, $status, $created_at){
        $stm = $this->db->prepare("UPDATE tasks SET title = ?, description = ?, status = ?, created_at = ? WHERE id = ?");
        $stm->execute([$title, $description, $status, $created_at, $id]);
        return $stm->rowCount();
    }
}

?>
