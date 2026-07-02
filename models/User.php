<?php
require_once __DIR__ . "/../config/Database.php";
class User
{
    private $conn;
    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->connect();
    }
    public function register($nama, $username, $password)
    {
        $password = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users(nama,username,password)
                VALUES('$nama','$username','$password')";
        return $this->conn->query($sql);
    }
    public function login($username)
    {
        $sql = "SELECT * FROM users
                WHERE username='$username'";
        return $this->conn->query($sql);
    }
}