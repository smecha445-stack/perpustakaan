<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Daftar Anggota - Perpustakaan</title>
    <link rel="stylesheet" href="assets/styale.css">
</head>
<body>
    <div class="login-container">
        <h2>Daftar Anggota Baru</h2>
        <?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>
        <form action="index.php?page=auth&action=register" method="POST">
            <input type="text" name="nama" placeholder="Nama Lengkap" required><br>
            <input type="text" name="username" placeholder="Username untuk Login" required><br>
            <input type="password" name="password" placeholder="Password" required><br>
            <textarea name="alamat" placeholder="Alamat" required></textarea><br>
            <input type="text" name="telepon" placeholder="Nomor Telepon" required><br>
            <button type="submit">Daftar</button>
        </form>
        <p>Sudah punya akun? <a href="index.php?page=auth&action=login">Login di sini</a></p>
    </div>
</body>
</html>
