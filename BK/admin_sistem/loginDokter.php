<?php
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM dokter WHERE nama = ?");
    $stmt->execute([$nama]);
    $dokter = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($dokter && password_verify($password, $dokter['password'])) {
        $_SESSION['loggedin'] = true;
        $_SESSION['nama'] = $nama;
        $_SESSION['nip'] = $dokter['nip'];
        session_regenerate_id(true);
        header('Location: dashbordDokter.php');
        exit;
    } else {
        $_SESSION['error'] = 'Nama atau password salah!';
        header('Location: loginDokter.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Dokter</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #71b7e6, #9b59b6);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .login-container {
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 400px;
            text-align: center;
            transition: transform 0.3s ease;
        }
        .login-container:hover {
            transform: translateY(-5px);
        }
        .login-container .icon {
            font-size: 3em;
            color: #007BFF;
            margin-bottom: 15px;
        }
        .login-container h2 {
            margin-bottom: 20px;
            color: #007BFF;
        }
        .login-container .error {
            color: red;
            margin-bottom: 15px;
            font-weight: bold;
        }
        .login-container input {
            width: 100%;
            padding: 12px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 1em;
        }
        .login-container button[type="submit"] {
            background-color: #007BFF;
            color: white;
            padding: 12px;
            border: none;
            width: 100%;
            border-radius: 6px;
            cursor: pointer;
            font-size: 1em;
            margin-top: 10px;
            transition: background-color 0.3s;
        }
        .login-container button[type="submit"]:hover {
            background-color: #0056b3;
        }
        .role-switch {
            margin-top: 20px;
            display: flex;
            gap: 10px;
            justify-content: center;
        }
        .role-switch a button {
            padding: 10px 15px;
            font-size: 0.9em;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            color: #fff;
            transition: background-color 0.3s;
        }
        .role-switch a:first-child button {
            background-color: #28a745;
        }
        .role-switch a:first-child button:hover {
            background-color: #218838;
        }
        .role-switch a:last-child button {
            background-color: #dc3545;
        }
        .role-switch a:last-child button:hover {
            background-color: #c82333;
        }
    </style>
</head>
<body>

<div class="login-container">
    <div class="icon">
        <i class="fas fa-user-shield"></i>
    </div>
    <h2>Login Dokter</h2>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="error"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="nama" placeholder="Nama" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>

    <div class="role-switch">
        <a href="loginAdmin.php">
            <button type="button"><i class="fas fa-user-md"></i> Admin</button>
        </a>
        <a href="../index.php">
            <button type="button"><i class="fas fa-home"></i> Home</button>
        </a>
    </div>
</div>

</body>
</html>
