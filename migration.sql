-- ============================================
-- JALANKAN INI DI phpMyAdmin → database securechat
-- Tab SQL → paste → klik Go
-- ============================================

-- FIX #1: Tambah kolom IV untuk random IV per pesan
ALTER TABLE messages 
    ADD COLUMN IF NOT EXISTS iv VARCHAR(64) DEFAULT NULL AFTER aes_key,
    ADD COLUMN IF NOT EXISTS file_iv VARCHAR(64) DEFAULT NULL AFTER file_cipher;

-- Cek hasilnya:
DESCRIBE messages;
