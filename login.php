<?php
include 'koneksi.php';

if(isset($_POST['login'])){
$u=$_POST['user'];
$p=$_POST['pass'];

$q=$conn->query("SELECT * FROM users WHERE username='$u'");
$d=$q->fetch_assoc();

if($d && password_verify($p,$d['password'])){

/* SET SESSION */
$_SESSION['user']=$u;

/* SET ONLINE + LAST SEEN */
$conn->query("UPDATE users SET 
is_online=1,
last_seen=NOW(),
typing_to=''
WHERE username='$u'");

header("Location: dashboard.php");
exit;

}else{
echo "<script>alert('Login gagal');</script>";
}
}
?>
<link rel="stylesheet" href="login.css">

<div class="center">
<div class="card">
<h2>Login</h2>

<form method="post">
<input name="user" placeholder="Username" required>
<input type="password" name="pass" placeholder="Password" required>
<button name="login">Login</button>
</form>

<div style="margin-top:15px;font-size:15px;">
Belum punya akun? 
<a href="register.php" style="color:#667eea;font-weight:bold;text-decoration:none;">
Register di sini
</a>
</div>

</div>
</div>