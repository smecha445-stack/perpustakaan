<?php
class Anggatamodel {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->conn;
    }

    public function getAll($search = null) {
        $query = "SELECT * FROM anggota";
        if ($search) {
            $query .= " WHERE nama LIKE '%$search%' OR alamat LIKE '%$search%'";
        }
        return mysqli_query($this->db, $query);
    }

    public function add($nama, $alamat, $telepon, $id_user = 'NULL') {
        $query = "INSERT INTO anggota (id_user, nama, alamat, telepon) VALUES ($id_user, '$nama', '$alamat', '$telepon')";
        return mysqli_query($this->db, $query);
    }

    public function getById($id) {
        $query = "SELECT * FROM anggota WHERE id_anggota = '$id'";
        $result = mysqli_query($this->db, $query);
        return mysqli_fetch_assoc($result);
    }

    public function update($id, $nama, $alamat, $telepon) {
        $query = "UPDATE anggota SET nama='$nama', alamat='$alamat', telepon='$telepon' WHERE id_anggota='$id'";
        return mysqli_query($this->db, $query);
    }

    public function delete($id) {
        // Ambil id_user dulu untuk hapus di table users juga jika ada
        $anggota = $this->getById($id);
        $id_user = $anggota['id_user'];
        
        $query = "DELETE FROM anggota WHERE id_anggota = '$id'";
        $res = mysqli_query($this->db, $query);
        
        if ($res && $id_user) {
            mysqli_query($this->db, "DELETE FROM users WHERE id_user = '$id_user'");
        }
        return $res;
    }
}
?>
