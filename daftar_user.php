<?php 
session_start(); 
include 'index.php';

if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit;
}

$sql = "SELECT * FROM user";
$query = $pdo->query($sql);
$rows = $query->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
<title>Daftar User</title>
</head>
<body>
<h2>Daftar User</h2>

<table border="1" cellpadding="8" cellspacing="0">
<tr>
<th>ID</th>
<th>Nama</th>
<th>Email</th>
<th>Biografi</th>
</tr>

<?php foreach ($rows as $row): ?>
<tr>
<td><?= $row['ID_USER']; ?></td>
<td><?= $row['NAME']; ?></td>
<td><?= $row['EMAIL']; ?></td>
<td><?= $row['BIO']; ?></td>
</tr>
<?php endforeach; ?>
</table>

<br>
<a href="Profil.php">Kembali ke Profil</a>
</body>
</html>
