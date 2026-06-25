<?php
include 'koneksi.php';

if(isset($_POST['daftar'])){
$u=$_POST['user'];
$p=password_hash($_POST['pass'], PASSWORD_DEFAULT);
$conn->query("INSERT INTO users(username,password) VALUES('$u','$p')");
header("Location: login.php");
}
?>

<link rel="stylesheet" href="login.css">
<div class="center">
<div class="card">
<h2>Register</h2>
<form method="post">
<input name="user" placeholder="Username">
<input type="password" name="pass" placeholder="Password">
<button name="daftar">Register</button>
</form>
<a href="login.php">Login</a>
</div>
</div>