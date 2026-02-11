<?php
class Bukumodel {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->conn;
    }

    public function getAll($search = null) {
        $query = "SELECT * FROM buku";
        if ($search) {
            $query .= " WHERE judul LIKE '%$search%' OR penulis LIKE '%$search%'";
        }
        return mysqli_query($this->db, $query);
    }

    public function add($judul, $penulis, $penerbit, $tahun) {
        $query = "INSERT INTO buku (judul, penulis, penerbit, tahun_terbit) VALUES ('$judul', '$penulis', '$penerbit', '$tahun')";
        return mysqli_query($this->db, $query);
    }

    public function getById($id) {
        $query = "SELECT * FROM buku WHERE id_buku = '$id'";
        $result = mysqli_query($this->db, $query);
        return mysqli_fetch_assoc($result);
    }

    public function update($id, $judul, $penulis, $penerbit, $tahun) {
        $query = "UPDATE buku SET judul='$judul', penulis='$penulis', penerbit='$penerbit', tahun_terbit='$tahun' WHERE id_buku='$id'";
        return mysqli_query($this->db, $query);
    }

    public function delete($id) {
        $query = "DELETE FROM buku WHERE id_buku = '$id'";
        return mysqli_query($this->db, $query);
    }
}
?>
