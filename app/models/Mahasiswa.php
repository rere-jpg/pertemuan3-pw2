<?php
require_once __DIR__ . '/../core/Database.php';

class Mahasiswa
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->conn;
    }

    public function getAllJoin($filter = null, $sort = null)
    {
        $sql = "SELECT m.nim, m.nama, j.nama_jurusan FROM mahasiswa m
                JOIN jurusan j ON m.jurusan = j.id";

        if ($filter) {
            $sql .= " WHERE j.id = ?";
        }

        if ($sort) {
            $sql .= " ORDER BY " . $sort;
        }

        $stmt = $this->db->prepare($sql);

        if ($filter) {
            $stmt->bind_param("i", $filter);
        }

        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
