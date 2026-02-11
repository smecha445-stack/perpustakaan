<?php
require_once 'models/Usermodel.php';

class Auth {
    private $model;

    public function __construct() {
        $this->model = new Usermodel();
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = $_POST['username'];
            $password = $_POST['password'];
            $user = $this->model->login($username, $password);

            if ($user) {
                $_SESSION['user'] = $user;
                header("Location: index.php?page=dashboard");
            } else {
                $error = "Username atau Password salah!";
                require_once 'views/login.php';
            }
        } else {
            require_once 'views/login.php';
        }
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = $_POST['username'];
            $password = $_POST['password'];
            $nama = $_POST['nama'];
            $alamat = $_POST['alamat'];
            $telepon = $_POST['telepon'];

            if ($this->model->register($username, $password, $nama, $alamat, $telepon)) {
                header("Location: index.php?page=auth&action=login&msg=success");
            } else {
                $error = "Registrasi gagal! Username mungkin sudah ada.";
                require_once 'views/register.php';
            }
        } else {
            require_once 'views/register.php';
        }
    }

    public function logout() {
        session_destroy();
        header("Location: index.php?page=auth&action=login");
    }
}
?>
