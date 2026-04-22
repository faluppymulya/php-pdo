<?php
session_start();
include 'koneksi.php';

$id = $_SESSION['user']['id'];
$sql = "SELECT * FROM users WHERE id='$id'";
$query = $db->query($sql);
$user = $query->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Edit Profile</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <h2>Edit Profil</h2>
        <form action="proses_edit.php" method="POST">
            <input type="hidden" name="id" value="<?= $user['id']; ?>">
            <input type="text" name="name" value="<?= $user['name']; ?>" required>
            <input type="email" name="email" value="<?= $user['email']; ?>" required>
            <textarea name="bio"><?= $user['bio']; ?></textarea>
            <button type="submit">Update</button>
        </form>
    </div>
</body>

</html>