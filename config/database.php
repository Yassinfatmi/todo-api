<?php
    class Database{
        private $host='localhost';
        private $dbname='todos_db';
        private $username='yassine';
        private $password='yassine31';
        public  $conn;

        public function getConnection() {
            $this->conn =null;
            try{
                $this->conn = new PDO(
                    "mysql:host=".$this->host . ";dbname=".$this->dbname ,
                    $this->username,
                    $this->password
                );
                $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            }catch(PDOException $e){
                echo json_encode(["error" =>"Connection failed: ". $e->getMessage()]);
                exit;
            }
            return $this->conn;
        }
    }

?>