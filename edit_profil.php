<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['user_id'])) header("Location: login.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $bio = $_POST['bio'];
    
    $stmt = $pdo->prepare("UPDATE USER SET NAME = ?, bio = ? WHERE ID_USER = ?");
    $stmt->execute([$name, $bio, $_SESSION['user_id']]);
    header("Location: profil.php");
}

$stmt = $pdo->prepare("SELECT * FROM USER WHERE ID_USER = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();
?>
<h2>Edit Profil</h2>
<form method="POST">
    Nama: <input type="text" name="name" value="<?= $user['NAME'] ?>"><br>
    Bio: <textarea name="bio"><?= $user['BIO'] ?></textarea><br>
    <button type="submit">Simpan Perubahan</button>
</form>
<a href="profile.php">Kembali</a>