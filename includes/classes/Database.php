<?php
include_once __DIR__ . '/../../config/config.php';
class Database {
    private $host;
    private $db_name;
    private $username;
    private $password;
    public $conn;

    public function __construct() {
        // Safely load DB settings from config constants if they are defined
        $this->host     = defined('DB_HOST') ? constant('DB_HOST') : null;
        $this->db_name  = defined('DB_NAME') ? constant('DB_NAME') : null;
        $this->username = defined('DB_USER') ? constant('DB_USER') : null;
        $this->password = defined('DB_PASS') ? constant('DB_PASS') : null;
    }

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->conn->exec("set names utf8");
        } catch(PDOException $exception) {
            echo "Connection error: " . $exception->getMessage();
        }
        return $this->conn;
    }
}
?>