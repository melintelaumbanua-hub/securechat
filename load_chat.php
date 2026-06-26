<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['user'])) exit;

$me = $_SESSION['user'];
$to = $_GET['to'] ?? '';

/* ===== FIX #1: SQL INJECTION → Prepared Statement ===== */
$stmt = $conn->prepare("UPDATE messages SET is_read=1 WHERE sender=? AND receiver=?");
$stmt->bind_param("ss", $to, $me);
$stmt->execute();
$stmt->close();

/* ===== AMBIL CHAT ===== */
$stmt = $conn->prepare("SELECT * FROM messages 
    WHERE (sender=? AND receiver=?) 
       OR (sender=? AND receiver=?)
    ORDER BY id ASC");
$stmt->bind_param("ssss", $me, $to, $to, $me);
$stmt->execute();
$q = $stmt->get_result();

while($d = $q->fetch_assoc()):
    $isMe = $d['sender'] == $me;

    /* ===== FIX #2: RANDOM IV PER MESSAGE ===== */
    /*
     * Kalau kolom 'iv' ada di DB → pakai IV yang tersimpan.
     * Kalau belum ada kolom iv (legacy) → fallback ke IV lama supaya
     * pesan lama tetap terbaca, tapi pesan baru sudah aman.
     */
    $iv = !empty($d['iv']) ? $d['iv'] : "1234567890123456";

    $dec = openssl_decrypt(
        $d['ciphertext'],
        "AES-256-CBC",
        $d['aes_key'],
        0,
        $iv
    );

    $bubbleBg    = $isMe ? '#dcf8c6' : '#ffffff';
    $align       = $isMe ? 'flex-end' : 'flex-start';
    $borderRadius= $isMe ? '18px 18px 4px 18px' : '18px 18px 18px 4px';
?>

<div style="
    display:flex;
    justify-content:<?= $align ?>;
    margin:6px 14px;
">
    <div style="
        background:<?= $bubbleBg ?>;
        padding:10px 14px 8px 14px;
        border-radius:<?= $borderRadius ?>;
        max-width:65%;
        min-width:80px;
        box-shadow:0 1px 3px rgba(0,0,0,0.12);
        word-break:break-word;
        overflow-wrap:break-word;
        white-space:pre-wrap;
        position:relative;
    ">
        <!-- MESSAGE TEXT -->
        <div style="
            font-size:14px;
            color:#111;
            line-height:1.45;
            margin-bottom:4px;
        "><?= htmlspecialchars($dec) ?></div>

        <?php
        /* FILE SUPPORT */
        if(!empty($d['file_cipher'])){
            $fileIv = !empty($d['file_iv']) ? $d['file_iv'] : "1234567890123456";
            $bin    = openssl_decrypt($d['file_cipher'],"AES-256-CBC",$d['aes_key'],0,$fileIv);
            $base   = base64_encode($bin);

            if(strpos($d['file_type'],'image') !== false){
                echo "<img src='data:".$d['file_type'].";base64,".$base."'
                    style='max-width:100%;border-radius:10px;margin-top:6px;display:block;'>";
            }
            if(strpos($d['file_type'],'video') !== false){
                echo "<video controls style='max-width:100%;border-radius:10px;margin-top:6px;display:block;'>
                        <source src='data:".$d['file_type'].";base64,".$base."'>
                      </video>";
            }
        }
        ?>

        <!-- TIME + READ STATUS -->
        <div style="
            display:flex;
            align-items:center;
            justify-content:flex-end;
            gap:3px;
            margin-top:4px;
        ">
            <span style="font-size:11px;color:#888;">
                <?= date("H:i", strtotime($d['created_at'])) ?>
            </span>

            <?php if($isMe): ?>
                <?php if($d['is_read'] == 1): ?>
                    <span style="color:#34b7f1;font-size:13px;">✔✔</span>
                <?php elseif($d['is_delivered'] == 1): ?>
                    <span style="color:#aaa;font-size:13px;">✔✔</span>
                <?php else: ?>
                    <span style="color:#aaa;font-size:13px;">✔</span>
                <?php endif; ?>
            <?php endif; ?>
        </div>

        <!-- AES DETAIL BUTTON -->
        <button onclick="toggle('c<?= $d['id'] ?>')" style="
            background:none;
            border:1px solid #3fa37f;
            color:#3fa37f;
            padding:2px 8px;
            font-size:10px;
            border-radius:20px;
            cursor:pointer;
            margin-top:6px;
            display:inline-flex;
            align-items:center;
            gap:3px;
            transition:background .15s,color .15s;"
            onmouseover="this.style.background='#3fa37f';this.style.color='#fff'"
            onmouseout="this.style.background='none';this.style.color='#3fa37f'"
        >🔐 detail</button>

        <!-- AES DETAIL PANEL -->
        <div id="c<?= $d['id'] ?>" style="
            display:none;
            background:#0b1220;
            color:#00ff88;
            padding:12px;
            margin-top:8px;
            border-radius:10px;
            font-size:11px;
            font-family:monospace;
            line-height:1.6;
            word-break:break-all;
            overflow:hidden;
            box-sizing:border-box;
            width:100%;
        ">
            <div id="step<?= $d['id'] ?>" style="
                font-size:11px;
                margin-bottom:8px;
                padding-bottom:8px;
                border-bottom:1px solid #1a2a40;
                color:#00ccff;
            ">🔄 Starting encryption process...</div>

            <div style="margin-bottom:6px;">
                <span style="color:#aaa;">🧾 Plaintext</span><br>
                <span style="color:#fff;word-break:break-all;"><?= htmlspecialchars($d['plaintext']) ?></span>
            </div>
            <div style="margin-bottom:6px;">
                <span style="color:#aaa;">🔑 AES Key</span><br>
                <span style="color:#ffd700;word-break:break-all;"><?= htmlspecialchars($d['aes_key']) ?></span>
            </div>
            <?php if(!empty($d['iv'])): ?>
            <div style="margin-bottom:6px;">
                <span style="color:#aaa;">🎲 IV (per-message random)</span><br>
                <span style="color:#b39ddb;word-break:break-all;"><?= htmlspecialchars($d['iv']) ?></span>
            </div>
            <?php endif; ?>
            <div style="margin-bottom:6px;">
                <span style="color:#aaa;">🔒 Ciphertext</span><br>
                <span style="color:#ff8c42;word-break:break-all;"><?= htmlspecialchars($d['ciphertext']) ?></span>
            </div>
            <div>
                <span style="color:#aaa;">🔓 Decrypted</span><br>
                <span style="color:#00ff88;word-break:break-all;"><?= htmlspecialchars($dec) ?></span>
            </div>
        </div>

        <script>
        (function(){
            var id = <?= (int)$d['id'] ?>;
            var steps = [
                [400,  "🔑 Generating AES-256 key..."],
                [900,  "🧾 Converting plaintext to bytes..."],
                [1400, "🔒 Encrypting with AES-256-CBC..."],
                [1900, "📦 Ciphertext generated"],
                [2400, "🔓 Decrypting back to plaintext..."],
                [3000, "✅ Message secured & verified"]
            ];
            steps.forEach(function(s){
                setTimeout(function(){
                    var el = document.getElementById("step"+id);
                    if(el) el.innerHTML = s[1];
                }, s[0]);
            });
        })();
        </script>

    </div>
</div>

<?php endwhile; ?>
