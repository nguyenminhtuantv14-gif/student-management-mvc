<?php
// app/models/MajorModel.php
require_once __DIR__ . '/../../config/DataBase.php';

class MajorModel {
    public $major_code;
    public $major_name;
    private $db;

    public function __construct(DataBase $db, $major_code = null, $major_name = null) {
        $this->db = $db;
        $this->major_code = $major_code;
        $this->major_name = $major_name;
    }

    public function all() {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("SELECT * FROM majors ORDER BY major_name ASC");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findById($code) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("SELECT * FROM majors WHERE major_code = :code");
        $stmt->execute(['code' => $code]);
        $row = $stmt->fetch();
        if ($row) {
            return new MajorModel($this->db, $row['major_code'], $row['major_name']);
        }
        return null;
    }

    public function save($isUpdate = false) {
        $pdo = $this->db->getConnection();
        if ($isUpdate) {
            $stmt = $pdo->prepare("UPDATE majors SET major_name = :major_name WHERE major_code = :major_code");
        } else {
            $stmt = $pdo->prepare("INSERT INTO majors (major_code, major_name) VALUES (:major_code, :major_name)");
        }
        return $stmt->execute([
            'major_code' => $this->major_code,
            'major_name' => $this->major_name
        ]);
    }

    public function delete() {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("DELETE FROM majors WHERE major_code = :major_code");
        return $stmt->execute(['major_code' => $this->major_code]);
    }
}
