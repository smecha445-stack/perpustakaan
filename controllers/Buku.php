<?php
require_once 'models/Bukumodel.php';

class Buku {
    private $model;

    public function __construct() {
        $this->model = new Bukumodel();
    }

    public function index() {
        $search = isset($_GET['search']) ? $_GET['search'] : null;
        $data = $this->model->getAll($search);
        require_once 'views/buku.php';
    }

    public function add() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $judul = $_POST['judul'];
            $penulis = $_POST['penulis'];
            $penerbit = $_POST['penerbit'];
            $tahun = $_POST['tahun'];
            $this->model->add($judul, $penulis, $penerbit, $tahun);
            header("Location: index.php?page=buku");
        }
    }

    public function update() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['id'];
            $judul = $_POST['judul'];
            $penulis = $_POST['penulis'];
            $penerbit = $_POST['penerbit'];
            $tahun = $_POST['tahun'];
            $this->model->update($id, $judul, $penulis, $penerbit, $tahun);
            header("Location: index.php?page=buku");
        } else {
            $id = $_GET['id'];
            $row = $this->model->getById($id);
            require_once 'views/edit_buku.php';
        }
    }

    public function delete() {
        if ($_SESSION['user']['level'] == 'admin') {
            $id = $_GET['id'];
            $this->model->delete($id);
        }
        header("Location: index.php?page=buku");
    }
}
?>
