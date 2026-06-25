<?php
include 'koneksi.php';
if(!isset($_SESSION['user'])) header("Location: login.php");

$me = $_SESSION['user'];

$user = $conn->query("SELECT * FROM users WHERE username='$me'")->fetch_assoc();

if(isset($_POST['save'])){

$display = $_POST['display_name'];

/* UPDATE DISPLAY NAME */
$conn->query("UPDATE users SET display_name='$display' WHERE username='$me'");

/* UPLOAD FOTO */
if(isset($_FILES['photo']) && $_FILES['photo']['name']!=""){

$ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
$newname = time()."_".$me.".".$ext;

move_uploaded_file($_FILES['photo']['tmp_name'], "uploads/".$newname);

$conn->query("UPDATE users SET photo='$newname' WHERE username='$me'");
}

header("Location: settings.php");
exit;
}

$user = $conn->query("SELECT * FROM users WHERE username='$me'")->fetch_assoc();
?>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
body{
background:#f4f6fb;
font-family:'Poppins',sans-serif;
}

.settings-container{
max-width:460px;
margin:70px auto;
background:#ffffff;
padding:35px;
border-radius:18px;
box-shadow:0 20px 40px rgba(0,0,0,0.06);
}

.settings-title{
font-size:20px;
font-weight:600;
margin-bottom:25px;
display:flex;
align-items:center;
gap:8px;
color:#333;
}

.profile-preview{
width:120px;
height:120px;
border-radius:50%;
object-fit:cover;
border:4px solid #e8ecff;
box-shadow:0 8px 20px rgba(0,0,0,0.08);
margin-bottom:20px;
}

.form-group{
margin-bottom:20px;
}

.form-group label{
display:block;
margin-bottom:8px;
font-size:13px;
font-weight:500;
color:#555;
}

.form-group input[type="text"],
.form-group input[type="file"]{
width:100%;
padding:12px 14px;
border-radius:12px;
border:1px solid #e1e4ed;
font-size:14px;
transition:.2s;
}

.form-group input:focus{
border-color:#667eea;
outline:none;
box-shadow:0 0 0 3px rgba(102,126,234,0.1);
}

.save-btn{
background:linear-gradient(135deg,#667eea,#764ba2);
color:white;
border:none;
padding:12px;
width:100%;
border-radius:14px;
font-weight:500;
font-size:14px;
cursor:pointer;
transition:.2s;
}

.save-btn:hover{
opacity:.9;
transform:translateY(-2px);
}

.back-btn{
display:inline-block;
margin-top:18px;
padding:6px 14px;
border-radius:10px;
background:#f0f2f8;
text-decoration:none;
color:#555;
font-size:12px;
font-weight:500;
transition:.2s;
}

.back-btn:hover{
background:#e4e8f5;
}
</style>

<div class="settings-container">

<div class="settings-title">
⚙ Profile Settings
</div>

<form method="post" enctype="multipart/form-data">

<div style="text-align:center;">
<img 
src="<?= $user['photo'] ? 'uploads/'.$user['photo'] : 'https://ui-avatars.com/api/?name='.$me ?>" 
class="profile-preview">
</div>

<div class="form-group">
<label>Display Name</label>
<input type="text" name="display_name" value="<?= $user['display_name'] ?? '' ?>">
</div>

<div class="form-group">
<label>Profile Photo</label>
<input type="file" name="photo">
</div>

<button class="save-btn" name="save">Save Profile</button>

<div style="text-align:center;">
<a href="dashboard.php" class="back-btn">
← Back to Chat
</a>
</div>

</form>
</div>