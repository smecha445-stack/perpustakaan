<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Data Anggota - Perpustakaan</title>
    <link rel="stylesheet" href="assets/styale.css">
</head>
<body>
    <nav>
        <ul>
            <li><a href="index.php?page=dashboard">Dashboard</a></li>
            <?php if ($_SESSION['user']['level'] == 'admin'): ?>
                <li><a href="index.php?page=anggota">Kelola Anggota</a></li>
                <li><a href="index.php?page=buku">Kelola Buku</a></li>
                <li><a href="index.php?page=peminjam">Transaksi Peminjaman</a></li>
            <?php else: ?>
                <li><a href="index.php?page=peminjam">Peminjaman Saya</a></li>
                <li><a href="index.php?page=buku">Daftar Buku</a></li>
            <?php endif; ?>
            <li><a href="index.php?page=auth&action=logout">Logout</a></li>
        </ul>
    </nav>
    <div class="content">
        <h1>Kelola Anggota</h1>
        
        <form action="index.php" method="GET">
            <input type="hidden" name="page" value="anggota">
            <input type="text" name="search" placeholder="Cari nama atau alamat...">
            <button type="submit">Cari</button>
        </form>

        <h3>Tambah Anggota</h3>
        <form action="index.php?page=anggota&action=add" method="POST">
            <input type="text" name="nama" placeholder="Nama" required>
            <input type="text" name="alamat" placeholder="Alamat" required>
            <input type="text" name="telepon" placeholder="Telepon" required>
            <button type="submit">Tambah</button>
        </form>

        <table border="1">
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>Telepon</th>
                <th>Aksi</th>
            </tr>
            <?php while($row = mysqli_fetch_assoc($data)): ?>
            <tr>
                <td><?php echo $row['id_anggota']; ?></td>
                <td><?php echo $row['nama']; ?></td>
                <td><?php echo $row['alamat']; ?></td>
                <td><?php echo $row['telepon']; ?></td>
                <td>
                    <a href="index.php?page=anggota&action=update&id=<?php echo $row['id_anggota']; ?>">Edit</a> | 
                    <a href="index.php?page=anggota&action=delete&id=<?php echo $row['id_anggota']; ?>" onclick="return confirm('Hapus anggota ini?')">Hapus</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>
</html>
