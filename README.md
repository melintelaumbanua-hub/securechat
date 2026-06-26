# 🔐 SecureChat

A real-time encrypted chat application built with PHP and MySQL, featuring **AES-256-CBC encryption** on every message sent.



## ✨ Features

- 🔒 **End-to-end AES-256-CBC encryption** — every message is encrypted before being stored in the database
- 🎲 **Random IV per message** — each message uses a unique Initialization Vector, making ciphertext patterns undetectable
- 💬 **Real-time chat** — messages load automatically every 2.5 seconds without page refresh
- 📎 **File sharing** — send images and videos, encrypted with the same AES key
- ✔✔ **Read receipts** — single check (sent), double grey (delivered), double blue (read)
- 🌙 **Dark mode** — toggle with one click, preference saved in localStorage
- 🔐 **Encryption detail panel** — click "detail" on any message to see the full encryption process: plaintext → AES key → IV → ciphertext → decrypted
- 🛡️ **CSRF protection** — every form submission is protected with a random token
- ⚙️ **User settings** — display name and profile photo customization

---

## 🛠️ Tech Stack

| Layer | Technology |
|---|---|
| Backend | PHP 8.x |
| Database | MySQL (via MySQLi) |
| Encryption | OpenSSL — AES-256-CBC |
| Frontend | Vanilla JS, CSS3 |
| Server | Apache (XAMPP) |

---

## 📦 Installation

### Requirements
- XAMPP (Apache + MySQL)
- PHP 8.x with OpenSSL extension enabled

### Steps

**1. Clone the repository**
```bash
git clone https://github.com/melintelaumbanua-hub/securechat.git
cd securechat
```

**2. Move to htdocs**

Copy the `securechat` folder to:
```
C:\xampp\htdocs\securechat
```

**3. Start XAMPP**

Open XAMPP Control Panel → Start **Apache** and **MySQL**

**4. Create the database**

Go to `http://localhost/phpmyadmin` → create a new database named `securechat`

**5. Run the migration**

In phpMyAdmin → select `securechat` database → tab SQL → run:
```sql
-- Create messages table
CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sender VARCHAR(100),
    receiver VARCHAR(100),
    plaintext TEXT,
    aes_key VARCHAR(64),
    iv VARCHAR(64),
    ciphertext TEXT,
    file_cipher LONGTEXT,
    file_iv VARCHAR(64),
    file_type VARCHAR(50),
    is_read TINYINT DEFAULT 0,
    is_delivered TINYINT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) UNIQUE,
    password VARCHAR(255),
    display_name VARCHAR(100),
    photo VARCHAR(255),
    is_online TINYINT DEFAULT 0,
    last_seen DATETIME
);
```

**6. Open the app**
```
http://localhost/securechat/login.php
```

---

## 🔐 How Encryption Works

Every message goes through this process before being stored:

```
User types message
       ↓
Random AES-256 key generated   (32-char hex, unique per message)
       ↓
Random IV generated            (16-char, unique per message)
       ↓
openssl_encrypt(plaintext, AES-256-CBC, key, iv)
       ↓
Ciphertext stored in database  (key + IV stored alongside)
       ↓
On load: openssl_decrypt(ciphertext, key, iv) → original message
```

### Why random IV matters

A static IV means identical messages produce identical ciphertext — an attacker can detect patterns. With a **random IV per message**, even the same plaintext produces completely different ciphertext every time.

```
Message: "hi"  →  IV: a3f9...  →  Ciphertext: X7mQ...
Message: "hi"  →  IV: b81c...  →  Ciphertext: pR2k...  ← completely different
```

---

## 🛡️ Security Implementations

- ✅ Prepared statements (prevents SQL Injection)
- ✅ Random IV per message (prevents ciphertext pattern analysis)
- ✅ CSRF token on all forms
- ✅ `htmlspecialchars()` on all output (prevents XSS)
- ✅ File type whitelist + size limit on uploads

---

## 📁 Project Structure

```
securechat/
├── chat.php          # Main chat interface
├── load_chat.php     # Fetch & render messages (AJAX)
├── send.php          # Handle message sending + encryption
├── dashboard.php     # User list / home
├── login.php         # Login page
├── register.php      # Register page
├── logout.php        # Session destroy
├── koneksi.php       # Database connection
├── settings.php      # User profile settings
├── check_typing.php  # Typing indicator (AJAX)
├── typing.php        # Set typing status
├── stop_typing.php   # Clear typing status
├── style.css         # Global styles
├── login.css         # Login page styles
├── migration.sql     # Database schema & patches
└── wa.mp3            # Notification sound
```

---

## 👤 Author

**Melinia Fransiska Telaumbanua**
GitHub: [@melintelaumbanua-hub](https://github.com/melintelaumbanua-hub)
