<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Data Buku - Perpustakaan</title>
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
        <h1><?php echo $_SESSION['user']['level'] == 'admin' ? 'Kelola Buku' : 'Daftar Buku'; ?></h1>
        
        <form action="index.php" method="GET">
            <input type="hidden" name="page" value="buku">
            <input type="text" name="search" placeholder="Cari judul atau penulis...">
            <button type="submit">Cari</button>
        </form>

        <?php if ($_SESSION['user']['level'] == 'admin'): ?>
        <h3>Tambah Buku</h3>
        <form action="index.php?page=buku&action=add" method="POST">
            <input type="text" name="judul" placeholder="Judul" required>
            <input type="text" name="penulis" placeholder="Penulis" required>
            <input type="text" name="penerbit" placeholder="Penerbit" required>
            <input type="number" name="tahun" placeholder="Tahun" required>
            <button type="submit">Tambah</button>
        </form>
        <?php endif; ?>

        <table border="1">
            <tr>
                <th>ID</th>
                <th>Judul</th>
                <th>Penulis</th>
                <th>Penerbit</th>
                <th>Tahun</th>
                <th>Aksi</th>
            </tr>
            <?php while($row = mysqli_fetch_assoc($data)): ?>
            <tr>
                <td><?php echo $row['id_buku']; ?></td>
                <td><?php echo $row['judul']; ?></td>
                <td><?php echo $row['penulis']; ?></td>
                <td><?php echo $row['penerbit']; ?></td>
                <td><?php echo $row['tahun_terbit']; ?></td>
                <td>
                    <?php if ($_SESSION['user']['level'] == 'admin'): ?>
                        <a href="index.php?page=buku&action=update&id=<?php echo $row['id_buku']; ?>">Edit</a> | 
                        <a href="index.php?page=buku&action=delete&id=<?php echo $row['id_buku']; ?>" onclick="return confirm('Hapus buku ini?')">Hapus</a>
                    <?php else: ?>
                        <form action="index.php?page=peminjam&action=add" method="POST" style="display:inline;">
                            <input type="hidden" name="id_buku" value="<?php echo $row['id_buku']; ?>">
                            <?php 
                                // Ambil id_anggota untuk siswa yang sedang login
                                require_once 'models/Usermodel.php';
                                $u = new Usermodel();
                                $ang = $u->getAnggotaByUser($_SESSION['user']['id_user']);
                            ?>
                            <input type="hidden" name="id_anggota" value="<?php echo $ang['id_anggota']; ?>">
                            <input type="hidden" name="tgl_pinjam" value="<?php echo date('Y-m-d'); ?>">
                            <button type="submit" onclick="return confirm('Pinjam buku ini?')">Pinjam</button>
                        </form>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>
</html>
