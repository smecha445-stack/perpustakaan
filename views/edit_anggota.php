<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Anggota - Perpustakaan</title>
    <link rel="stylesheet" href="assets/styale.css">
</head>
<body>
    <div class="content">
        <h1>Edit Anggota</h1>
        <form action="index.php?page=anggota&action=update" method="POST">
            <input type="hidden" name="id" value="<?php echo $row['id_anggota']; ?>">
            <input type="text" name="nama" value="<?php echo $row['nama']; ?>" required><br>
            <textarea name="alamat" required><?php echo $row['alamat']; ?></textarea><br>
            <input type="text" name="telepon" value="<?php echo $row['telepon']; ?>" required><br>
            <button type="submit">Simpan Perubahan</button>
            <a href="index.php?page=anggota">Batal</a>
        </form>
    </div>
</body>
</html>
