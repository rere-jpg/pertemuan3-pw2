<?php
require_once __DIR__ . '/../core/Database.php';

class Jurusan
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->conn;
    }

    public function getAll()
    {
        $sql = "SELECT * FROM jurusan";
        $result = $this->db->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
