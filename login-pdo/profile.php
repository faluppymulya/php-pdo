<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html>

<head>
    <title>Profile</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <h2>Profil User</h2>
        <p><b>Nama:</b> <?= $user['name']; ?></p>
        <p><b>Email:</b> <?= $user['email']; ?></p>
        <p><b>Bio:</b> <?= $user['bio']; ?></p>

        <a href="edit_profile.php">Edit Profil</a> |
        <a href="daftar_user.php">Daftar User</a> |
        <a href="logout.php">Logout</a>
    </div>
</body>

</html>