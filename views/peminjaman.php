<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Peminjaman - Perpustakaan</title>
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
        <h1>Data Peminjaman</h1>
        
        <?php if ($_SESSION['user']['level'] == 'admin'): ?>
        <form action="index.php" method="GET">
            <input type="hidden" name="page" value="peminjam">
            <input type="text" name="search" placeholder="Cari nama anggota atau buku...">
            <button type="submit">Cari</button>
        </form>
        <?php endif; ?>

        <table border="1">
            <tr>
                <th>ID</th>
                <th>Nama Anggota</th>
                <th>Judul Buku</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
            <?php while($row = mysqli_fetch_assoc($data)): ?>
            <tr>
                <td><?php echo $row['id_peminjaman']; ?></td>
                <td><?php echo $row['nama']; ?></td>
                <td><?php echo $row['judul']; ?></td>
                <td><?php echo $row['tanggal_pinjam']; ?></td>
                <td><?php echo $row['tanggal_kembali']; ?></td>
                <td><?php echo $row['status']; ?></td>
                <td>
                    <?php if ($row['status'] == 'pinjam'): ?>
                        <a href="index.php?page=peminjam&action=kembalikan&id=<?php echo $row['id_peminjaman']; ?>" onclick="return confirm('Kembalikan buku ini?')">Kembalikan</a>
                    <?php endif; ?>
                    <?php if ($_SESSION['user']['level'] == 'admin'): ?>
                        | <a href="index.php?page=peminjam&action=delete&id=<?php echo $row['id_peminjaman']; ?>" onclick="return confirm('Hapus data ini?')">Hapus</a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>
</html>
