<?php
require 'koneksi.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $bio = $_POST['bio'];

    $stmt = $pdo->prepare("INSERT INTO user (name, email, password, bio) VALUES (?, ?, ?, ?)");
    if ($stmt->execute([$name, $email, $password, $bio])) {
        header("Location: login.php");
    }
}
?>
<h2>Register</h2>
<form method="POST">
    <input type="text" name="name" placeholder="Nama" required><br>
    <input type="email" name="email" placeholder="Email" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <textarea name="bio" placeholder="Biografi"></textarea><br>
    <button type="submit">Daftar</button>
</form>
<a href="login.php">Sudah punya akun? Login</a>