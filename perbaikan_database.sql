

-- Jalankan satu kali jika memakai database dari ZIP versi sebelumnya.
-- Mengatur ulang password admin awal menjadi: password
UPDATE admins
SET password = '$2y$12$IIsbJmPYtM8BqvdjXTIH6.C7AoXl4UQBPZDJKTBCnraiBkI7njKaW'
WHERE username = 'admin';

-- Generator membaca kuota dari tabel shifts dan aturan dari tabel aturan.
-- Tidak ada kuota shift yang dipaksa menjadi angka tertentu di sini.
