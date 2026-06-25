<?php
include 'koneksi.php';
if(!isset($_SESSION['user'])) header("Location: login.php");
$user=$_SESSION['user'];
?>

<link rel="stylesheet" href="style.css">

<div class="chat">

<div class="sidebar">
<h3><?=$user?></h3>
<a href="logout.php">Logout</a>
<hr>

<?php
$q=$conn->query("SELECT * FROM users WHERE username!='$user'");
while($d=$q->fetch_assoc()){
echo "<a href='chat.php?to=".$d['username']."'>".$d['username']."</a>";
}
?>
</div>

<div class="main">
<div style="margin:auto;font-size:20px;">Pilih user untuk chat</div>
</div>

</div>