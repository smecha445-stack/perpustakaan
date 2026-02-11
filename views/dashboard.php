<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Perpustakaan</title>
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
        <h1>Selamat Datang, <?php echo $_SESSION['user']['nama_lengkap']; ?>!</h1>
        <p>Anda login sebagai: <strong><?php echo ucfirst($_SESSION['user']['level']); ?></strong></p>
        <p>Gunakan menu di atas untuk mulai mengelola perpustakaan.</p>
    </div>
</body>
</html>
