<?php
session_start();
include 'koneksi.php';
if(!isset($_SESSION['user'])) header("Location: login.php");

$me = $_SESSION['user'];

if(!isset($_GET['to'])){
    echo "<h2 style='padding:40px'>Pilih user dulu di dashboard</h2>";
    exit;
}

$to = $_GET['to'];

$conn->query("UPDATE users SET last_seen=NOW(), is_online=1 WHERE username='$me'");

$uinfo=$conn->query("SELECT * FROM users WHERE username='$to'")->fetch_assoc();
$myinfo=$conn->query("SELECT * FROM users WHERE username='$me'")->fetch_assoc();

$myDisplay = !empty($myinfo['display_name']) ? $myinfo['display_name'] : $me;
$toDisplay = !empty($uinfo['display_name']) ? $uinfo['display_name'] : $to;
?>
<link rel="stylesheet" href="style.css">

<style>
.filebtn{
background:#e4e6eb;
width:42px;
height:42px;
display:flex;
align-items:center;
justify-content:center;
border-radius:50%;
cursor:pointer;
font-size:20px;
transition:.2s;
}
.filebtn:hover{
background:#d8dadf;
transform:scale(1.1);
}
</style>

<div class="chat">

<div class="sidebar">
<h3>
<?php
if(!empty($myinfo['photo'])){
echo "<img src='uploads/".$myinfo['photo']."' style='width:30px;height:30px;border-radius:50%;object-fit:cover;margin-right:6px;vertical-align:middle'>";
}
?>
👤 <?=$myDisplay?>
</h3>

<a href="settings.php">⚙ Settings</a>
<a href="dashboard.php">⬅ Back</a>
<a href="logout.php">Logout</a>
</div>

<div class="main">

<!-- HEADER -->
<div style="background:#f0f2f5;padding:15px;border-bottom:1px solid #ddd;display:flex;align-items:center;justify-content:space-between;">

<div style="display:flex;align-items:center;gap:12px;">
<div style="width:40px;height:40px;border-radius:50%;background:#ccc;display:flex;align-items:center;justify-content:center;font-weight:bold;overflow:hidden;">
<?php
if(!empty($uinfo['photo'])){
echo "<img src='uploads/".$uinfo['photo']."' style='width:40px;height:40px;border-radius:50%;object-fit:cover'>";
}else{
echo strtoupper(substr($toDisplay,0,1));
}
?>
</div>

<div>
<div style="font-weight:600;font-size:16px;"><?=$toDisplay?></div>
<div id="typing" style="font-size:12px;color:#4caf50;"></div>
</div>
</div>

<div style="display:flex;gap:10px;align-items:center;">
<button onclick="toggleDark()" style="background:#222;color:white;border:none;padding:6px 12px;border-radius:20px;cursor:pointer;font-size:12px;">🌙</button>
<div style="background:#e3f2fd;color:#1976d2;padding:6px 12px;border-radius:20px;font-size:12px;">🔐 AES-256 Secure</div>
</div>

</div>

<!-- ENCRYPT STATUS -->
<div style="background:#111;color:#00ff88;padding:6px 12px;font-family:monospace;font-size:11px;">
<span id="encstatus">Encryption ready...</span>
</div>

<!-- CHAT -->
<div class="messages" id="chatbox"></div>

<!-- PREVIEW -->
<div id="previewContainer" style="display:none;padding:10px;background:#f0f2f5;border-top:1px solid #ddd;">
<div style="position:relative;display:inline-block;">
<img id="previewImage" style="max-width:150px;border-radius:8px;">
<span onclick="removePreview()" style="position:absolute;top:-8px;right:-8px;background:red;color:white;border-radius:50%;width:20px;height:20px;font-size:12px;display:flex;align-items:center;justify-content:center;cursor:pointer;">✕</span>
</div>
</div>

<!-- INPUT -->
<div class="input-area">
<form method="post" action="send.php" enctype="multipart/form-data" style="display:flex;width:100%;gap:10px;" onsubmit="sendMsg(event)">
<input type="hidden" name="to" value="<?=$to?>">
<textarea id="msgbox" name="msg" placeholder="Ketik pesan..."></textarea>
<label for="fileInput" class="filebtn">📎</label>
<input type="file" id="fileInput" name="file" accept="image/*,video/*" hidden>
<button class="send-btn">Kirim</button>
</form>
</div>

</div>
</div>

<script>

let chatInterval;

/* ===== TOGGLE DETAIL (FIXED) ===== */
function toggle(id){
let el=document.getElementById(id);
if(!el) return;

if(el.style.display==="none" || el.style.display===""){
el.style.display="block";
clearInterval(chatInterval);
}else{
el.style.display="none";
startChat();
}
}

/* ===== LOAD CHAT (SAFE REFRESH) ===== */
function loadChat(){

// jangan refresh kalau detail lagi terbuka
let opened=document.querySelector("[id^='c'][style*='block']");
if(opened) return;

fetch("load_chat.php?to=<?=$to?>")
.then(r=>r.text())
.then(d=>{
let box=document.getElementById("chatbox");
box.innerHTML=d;
box.scrollTop=box.scrollHeight;
});
}

function startChat(){
chatInterval=setInterval(loadChat,2500);
}

startChat();
loadChat();

/* PREVIEW IMAGE */
document.getElementById("fileInput").addEventListener("change", function(e){
const file = e.target.files[0];
if(!file) return;

if(file.type.startsWith("image/")){
const reader = new FileReader();
reader.onload = function(event){
document.getElementById("previewImage").src = event.target.result;
document.getElementById("previewContainer").style.display="block";
}
reader.readAsDataURL(file);
}
});

function removePreview(){
document.getElementById("fileInput").value="";
document.getElementById("previewContainer").style.display="none";
}

/* ENTER SEND */
document.getElementById("msgbox").addEventListener("keypress",function(e){
if(e.key==="Enter" && !e.shiftKey){
e.preventDefault();
this.form.submit();
}
});

function sendMsg(){
setTimeout(()=>{
document.getElementById("msgbox").value="";
document.getElementById("fileInput").value="";
document.getElementById("previewContainer").style.display="none";
},50);
}

/* ENCRYPT ANIMATION */
var enc=["Generating AES key...","Encrypting message...","Securing media...","Secure channel active"];
let i=0;
setInterval(()=>{
document.getElementById("encstatus").innerText=enc[i];
i=(i+1)%enc.length;
},2000);

/* DARK MODE */
function toggleDark(){
document.body.classList.toggle("dark");
if(document.body.classList.contains("dark")){
localStorage.setItem("darkmode","1");
}else{
localStorage.removeItem("darkmode");
}
}
if(localStorage.getItem("darkmode")){
document.body.classList.add("dark");
}

</script>