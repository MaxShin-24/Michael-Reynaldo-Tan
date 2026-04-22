<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
$stmt = $pdo->prepare("SELECT * FROM USER WHERE ID_USER = ?");
$stmt->execute([$_SESSION['user_id']]);
$currentUser = $stmt->fetch(); 
$stmtAll = $pdo->query("SELECT ID_USER, NAME, EMAIL FROM USER");
$allUsers = $stmtAll->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Profil User</title>
</head>
<body>
    <h1>Selamat Datang, <?= htmlspecialchars($currentUser['NAME']) ?>!</h1>
    
    <fieldset>
        <legend>Profil Saya</legend>
        <p><strong>Nama:</strong> <?= htmlspecialchars($currentUser['NAME']) ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($currentUser['EMAIL']) ?></p>
        <p><strong>Bio:</strong> <?= htmlspecialchars($currentUser['BIO']) ?></p>
        <a href="edit_profil.php">Edit Profil</a> | <a href="daftar_user.php">Daftar User</a> | <a href="logout.php">Logout</a>    
    </fieldset>
   
</body>
</html>