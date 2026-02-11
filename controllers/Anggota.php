<?php
require_once 'models/Anggatamodel.php';

class Anggota {
    private $model;

    public function __construct() {
        $this->model = new Anggatamodel();
    }

    public function index() {
        if ($_SESSION['user']['level'] != 'admin') {
            header("Location: index.php?page=dashboard");
            exit();
        }
        $search = isset($_GET['search']) ? $_GET['search'] : null;
        $data = $this->model->getAll($search);
        require_once 'views/Anggota.php';
    }

    public function add() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $nama = $_POST['nama'];
            $alamat = $_POST['alamat'];
            $telepon = $_POST['telepon'];
            $this->model->add($nama, $alamat, $telepon);
            header("Location: index.php?page=anggota");
        }
    }

    public function update() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['id'];
            $nama = $_POST['nama'];
            $alamat = $_POST['alamat'];
            $telepon = $_POST['telepon'];
            $this->model->update($id, $nama, $alamat, $telepon);
            header("Location: index.php?page=anggota");
        } else {
            $id = $_GET['id'];
            $row = $this->model->getById($id);
            require_once 'views/edit_anggota.php';
        }
    }

    public function delete() {
        $id = $_GET['id'];
        $this->model->delete($id);
        header("Location: index.php?page=anggota");
    }
}
?>
