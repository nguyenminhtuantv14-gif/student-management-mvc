<?php
// app/controllers/MajorController.php
require_once __DIR__ . '/../../config/DataBase.php';
require_once __DIR__ . '/../models/MajorModel.php';

class MajorController {
    private $db;
    private $majorModel;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?action=login");
            exit();
        }
        $this->db = new DataBase();
        $this->majorModel = new MajorModel($this->db);
    }

    public function index() {
        $majors = $this->majorModel->all();
        require_once __DIR__ . '/../views/majors/index.php';
    }

    public function create() {
        if ($_SESSION['user']['role'] !== 'admin') {
            die("<h3 style='color:red; text-align:center;'>Truy cập bị từ chối: Bạn không có quyền thực hiện chức năng này!</h3>");
        }
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $major_code = strtoupper(trim($_POST['major_code']));
            $major_name = trim($_POST['major_name']);

            if (strlen($major_code) > 5) {
                $error = "Mã chuyên ngành tối đa 5 ký tự!";
            } elseif ($this->majorModel->findById($major_code)) {
                $error = "Mã chuyên ngành này đã tồn tại!";
            } else {
                $newMajor = new MajorModel($this->db, $major_code, $major_name);
                if ($newMajor->save(false)) {
                    header("Location: index.php?action=majors");
                    exit();
                } else {
                    $error = "Thêm mới chuyên ngành thất bại!";
                }
            }
        }
        require_once __DIR__ . '/../views/majors/create.php';
    }

    public function edit($id) {
        if ($_SESSION['user']['role'] !== 'admin') {
            die("<h3 style='color:red; text-align:center;'>Truy cập bị từ chối: Bạn không có quyền thực hiện chức năng này!</h3>");
        }
        $major = $this->majorModel->findById($id);
        if (!$major) {
            header("Location: index.php?action=majors");
            exit();
        }
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $major->major_name = trim($_POST['major_name']);
            if ($major->save(true)) {
                header("Location: index.php?action=majors");
                exit();
            } else {
                $error = "Cập nhật chuyên ngành thất bại!";
            }
        }
        require_once __DIR__ . '/../views/majors/edit.php';
    }

    public function delete($id) {
        if ($_SESSION['user']['role'] !== 'admin') {
            die("<h3 style='color:red; text-align:center;'>Truy cập bị từ chối: Bạn không có quyền thực hiện chức năng này!</h3>");
        }
        $major = $this->majorModel->findById($id);
        if ($major) {
            $major->delete();
        }
        header("Location: index.php?action=majors");
        exit();
    }
}
