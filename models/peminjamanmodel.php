<?php
class peminjamanmodel {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->conn;
    }

    public function getAll($search = null) {
        $query = "SELECT peminjaman.*, anggota.nama, buku.judul 
                  FROM peminjaman 
                  JOIN anggota ON peminjaman.id_anggota = anggota.id_anggota 
                  JOIN buku ON peminjaman.id_buku = buku.id_buku";
        if ($search) {
            $query .= " WHERE anggota.nama LIKE '%$search%' OR buku.judul LIKE '%$search%'";
        }
        return mysqli_query($this->db, $query);
    }

    public function getByAnggota($id_anggota) {
        $query = "SELECT peminjaman.*, anggota.nama, buku.judul 
                  FROM peminjaman 
                  JOIN anggota ON peminjaman.id_anggota = anggota.id_anggota 
                  JOIN buku ON peminjaman.id_buku = buku.id_buku
                  WHERE peminjaman.id_anggota = '$id_anggota'";
        return mysqli_query($this->db, $query);
    }

    public function add($id_anggota, $id_buku, $tgl_pinjam) {
        $tgl_kembali = date('Y-m-d', strtotime($tgl_pinjam . ' + 7 days'));
        $query = "INSERT INTO peminjaman (id_anggota, id_buku, tanggal_pinjam, tanggal_kembali, status) 
                  VALUES ('$id_anggota', '$id_buku', '$tgl_pinjam', '$tgl_kembali', 'pinjam')";
        return mysqli_query($this->db, $query);
    }

    public function kembalikan($id) {
        $query = "UPDATE peminjaman SET status='kembali' WHERE id_peminjaman='$id'";
        return mysqli_query($this->db, $query);
    }

    public function delete($id) {
        $query = "DELETE FROM peminjaman WHERE id_peminjaman = '$id'";
        return mysqli_query($this->db, $query);
    }
}
?>
