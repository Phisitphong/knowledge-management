<?php
class Database
{
    private $servername = 'localhost';
    private $db_name = 'knowledge_management';
    private $username = 'root';
    private $password = '';

    public $conn;

    public function __construct()
    {
        $this->conn = NULL;
        try {
            $this->conn = new PDO(
                "mysql:host=$this->servername; dbname=$this->db_name",
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );
            // echo "Connection successfull";
        } catch (PDOException $e) {
            echo "Connection failed: " . $e->getMessage();
        }
    }
}
