<?php

class Database{
        private PDO $pdo;
        
        public function __construct(){
           $dbFile = getenv('DB_PATH') ?: __DIR__ . '/../data/database.sqlite';
            try{
                $this->pdo = new PDO("sqlite:$dbFile");
                $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            }catch(PDOException $e){
                die('Error: '.$e->getMessage());
            }
        }

        public function getConnection(){
            return $this->pdo;                                                  
        }
}

?>