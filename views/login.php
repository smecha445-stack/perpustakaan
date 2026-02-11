<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Perpustakaan</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(
                rgba(0, 0, 0, 0.55),
                rgba(0, 0, 0, 0.55)
            ),
            url("https://images.unsplash.com/photo-1524995997946-a1c2e315a42f");
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-container {
            width: 360px;
            padding: 35px 30px; /* LEBIH LEGA */
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            box-shadow: 0 15px 30px rgba(0,0,0,0.4);
            color: #fff;
            text-align: center;
        }

        .login-container h2 {
            margin-bottom: 30px; /* TAMBAH JARAK */
            font-size: 24px;
            letter-spacing: 1px;
        }

        .login-container input {
            width: 100%;
            padding: 13px;
            margin-bottom: 18px; /* JARAK ANTAR INPUT */
            border: none;
            border-radius: 8px;
            outline: none;
            font-size: 14px;
        }

        .login-container button {
            width: 100%;
            padding: 13px;
            margin-top: 5px; /* JARAK DARI INPUT */
            border: none;
            border-radius: 8px;
            background: #4CAF50;
            color: #fff;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        .login-container button:hover {
            background: #43a047;
        }

        .login-container p {
            margin-top: 22px; /* JARAK KE BAWAH */
            font-size: 14px;
        }

        .login-container a {
            color: #ffd54f;
            text-decoration: none;
            font-weight: bold;
        }

        .login-container a:hover {
            text-decoration: underline;
        }

        .error {
            color: #ff5252;
            margin-bottom: 15px;
            font-size: 14px;
        }

        .success { 
            color: #a5ff9e;
            margin-bottom: 15px;
            font-size: 14px;
        }
    </style>
</head>
<body>

<div class="login-container">
    <h2>Login Perpustakaan</h2>

    <?php
    if (isset($error)) {
        echo "<div class='error'>$error</div>";
    }

    if (isset($_GET['msg']) && $_GET['msg'] == 'success') {
        echo "<div class='success'>Registrasi berhasil! Silakan login.</div>";
    }
    ?>

    <form action="index.php?page=auth&action=login" method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>

    <p>
        Belum jadi anggota?
        <a href="index.php?page=auth&action=register">Daftar di sini</a>
    </p>
</div>

</body>
</html>
