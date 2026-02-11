<?php
class Usermodel {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->conn;
    }

    // LOGIN
   public function login($username, $password) {
    $query = "SELECT * FROM users WHERE username='$username'";
    $result = mysqli_query($this->db, $query);
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password'])) {
        return $user;
    }
    return false;
}


    // REGISTER
    public function register($username, $password, $nama, $alamat, $telepon) {

        // hash password
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        // level otomatis 'petugas' (default database)
        $queryUser = "INSERT INTO users (username, password, nama_lengkap) 
                      VALUES ('$username', '$passwordHash', '$nama')";

        if (mysqli_query($this->db, $queryUser)) {
            $id_user = mysqli_insert_id($this->db);

            $queryAnggota = "INSERT INTO anggota (id_user, nama, alamat, telepon) 
                             VALUES ('$id_user', '$nama', '$alamat', '$telepon')";

            return mysqli_query($this->db, $queryAnggota);
        }

        return false;
    }

    public function getAnggotaByUser($id_user) {
        $query = "SELECT * FROM anggota WHERE id_user = '$id_user'";
        $result = mysqli_query($this->db, $query);
        return mysqli_fetch_assoc($result);
    }
}
?>
