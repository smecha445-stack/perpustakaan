<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Buku - Perpustakaan</title>
    <link rel="stylesheet" href="assets/styale.css">

    <!-- CSS KHUSUS HALAMAN INI -->
    <style>
        /* 🔥 HANYA MENGECILKAN BACKGROUND PUTIH */
        .content {
            max-width: 520px;   /* UBAH ANGKA INI SAJA */
        }
    </style>
</head>

<body>

<div class="content">
    <h1>Edit Buku</h1>

    <form action="index.php?page=buku&action=update" method="POST">
        <input type="hidden" name="id" value="<?php echo $row['id_buku']; ?>">

        <input type="text" name="judul" value="<?php echo $row['judul']; ?>" required>
        <input type="text" name="penulis" value="<?php echo $row['penulis']; ?>" required>
        <input type="text" name="penerbit" value="<?php echo $row['penerbit']; ?>" required>
        <input type="number" name="tahun" value="<?php echo $row['tahun_terbit']; ?>" required>

        <button type="submit">Simpan Perubahan</button>
        <a href="index.php?page=buku">Batal</a>
    </form>
</div>

</body>
</html>
