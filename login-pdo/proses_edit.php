<?php
session_start();
include 'koneksi.php';

$id = $_POST['id'];
$name = $_POST['name'];
$email = $_POST['email'];
$bio = $_POST['bio'];

$sql = "UPDATE users SET name='$name', email='$email', bio='$bio' WHERE id='$id'";
$db->exec($sql);

$_SESSION['user']['name'] = $name;
$_SESSION['user']['email'] = $email;
$_SESSION['user']['bio'] = $bio;

header("Location: profile.php");
?>