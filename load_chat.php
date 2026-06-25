<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['user'])) exit;

$me = $_SESSION['user'];
$to = $_GET['to'];

/* ================= AUTO READ ================= */
/* setiap buka chat -> pesan dari dia jadi read */
$conn->query("UPDATE messages 
SET is_read=1 
WHERE sender='$to' AND receiver='$me'");

/* ================= AMBIL CHAT ================= */
$q=$conn->query("SELECT * FROM messages 
WHERE (sender='$me' AND receiver='$to') 
OR (sender='$to' AND receiver='$me')
ORDER BY id ASC");

while($d=$q->fetch_assoc()){

$isMe = $d['sender'] == $me;

$dec = openssl_decrypt(
$d['ciphertext'],
"AES-256-CBC",
$d['aes_key'],
0,
"1234567890123456"
);
?>

<div style="text-align:<?=$isMe?'right':'left'?>;margin:12px;">

<div style="
display:inline-block;
background:<?=$isMe?'#dcf8c6':'#fff'?>;
padding:10px 14px;
border-radius:12px;
max-width:300px;
box-shadow:0 2px 4px rgba(0,0,0,0.1);
">

<?=$dec?><br>

<?php
/* ================= FILE SUPPORT ================= */
if(!empty($d['file_cipher'])){
$bin=openssl_decrypt($d['file_cipher'],"AES-256-CBC",$d['aes_key'],0,"1234567890123456");
$base=base64_encode($bin);

if(strpos($d['file_type'],'image')!==false){
echo "<br><img src='data:".$d['file_type'].";base64,".$base."' style='max-width:200px;border-radius:8px'>";
}

if(strpos($d['file_type'],'video')!==false){
echo "<br><video controls style='max-width:220px'>
<source src='data:".$d['file_type'].";base64,".$base."'>
</video>";
}
}
?>

<!-- ================= WAKTU + CENTANG ================= -->
<span style="font-size:11px;color:gray;">
<?= date("H:i",strtotime($d['created_at'])) ?>

<?php
if($isMe){

    if($d['is_read']==1){
        echo "<span style='color:#34b7f1;font-size:12px;'> ✔✔</span>";
    }
    elseif($d['is_delivered']==1){
        echo "<span style='color:gray;font-size:12px;'> ✔✔</span>";
    }
    else{
        echo "<span style='color:gray;font-size:12px;'> ✔</span>";
    }

}
?>
</span>

<br>

<!-- ================= AES DETAIL BUTTON ================= -->
<button onclick="toggle('c<?=$d['id']?>')" 
style="
background:#3fa37f;
color:white;
border:none;
padding:3px 7px;
font-size:10px;
border-radius:6px;
cursor:pointer;
margin-top:5px;
">
🔐 detail
</button>

<!-- ================= AES DETAIL PANEL ================= -->
<div id="c<?=$d['id']?>" style="display:none;
background:#0b1220;
color:#00ff88;
padding:10px;
margin-top:6px;
border-radius:8px;
font-size:11px;
font-family:monospace;">

<div id="step<?=$d['id']?>">🔄 Starting encryption process...</div>

<div style="margin-top:6px;">
<b>🧾 Plaintext:</b><br><?=$d['plaintext']?><br><br>
<b>🔑 AES Key:</b><br><?=$d['aes_key']?><br><br>
<b>🔒 Ciphertext:</b><br><?=$d['ciphertext']?><br><br>
<b>🔓 Decrypted:</b><br><?=$dec?>
</div>

<script>
setTimeout(()=>{
document.getElementById("step<?=$d['id']?>").innerHTML="🔑 Generating AES-256 key...";
},400);

setTimeout(()=>{
document.getElementById("step<?=$d['id']?>").innerHTML="🧾 Converting plaintext...";
},900);

setTimeout(()=>{
document.getElementById("step<?=$d['id']?>").innerHTML="🔒 Encrypting message...";
},1400);

setTimeout(()=>{
document.getElementById("step<?=$d['id']?>").innerHTML="📦 Ciphertext generated";
},1900);

setTimeout(()=>{
document.getElementById("step<?=$d['id']?>").innerHTML="🔓 Decrypting back...";
},2400);

setTimeout(()=>{
document.getElementById("step<?=$d['id']?>").innerHTML="✅ Message secured & restored";
},3000);
</script>

</div>

</div>
</div>

<?php } ?>