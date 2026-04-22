<?php
include 'koneksi.php';

$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];
$bio = $_POST['bio'];

$sql = "INSERT INTO users (name,email,password,bio) VALUES ('$name','$email','$password','$bio')";
$db->exec($sql);

header("Location: login.php");
?>