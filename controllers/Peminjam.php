<?php
require_once 'models/peminjamanmodel.php';

class Peminjam {
    private $model;

    public function __construct() {
        $this->model = new peminjamanmodel();
    }

    public function index() {
        $search = isset($_GET['search']) ? $_GET['search'] : null;
        
        if ($_SESSION['user']['level'] == 'admin') {
            $data = $this->model->getAll($search);
        } else {
            // Jika siswa, hanya lihat peminjaman miliknya
            require_once 'models/Usermodel.php';
            $userModel = new Usermodel();
            $anggota = $userModel->getAnggotaByUser($_SESSION['user']['id_user']);
            $data = $this->model->getByAnggota($anggota['id_anggota']);
        }
        require_once 'views/peminjaman.php';
    }

    public function kembalikan() {
        $id = $_GET['id'];
        $this->model->kembalikan($id);
        header("Location: index.php?page=peminjam");
    }

    public function delete() {
        if ($_SESSION['user']['level'] == 'admin') {
            $id = $_GET['id'];
            $this->model->delete($id);
        }
        header("Location: index.php?page=peminjam");
    }

    public function add() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id_anggota = $_POST['id_anggota'];
            $id_buku = $_POST['id_buku'];
            $tgl_pinjam = $_POST['tgl_pinjam'];
            $this->model->add($id_anggota, $id_buku, $tgl_pinjam);
            header("Location: index.php?page=peminjam");
        }
    }
}
?>
