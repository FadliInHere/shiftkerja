
-- Jalankan file ini jika database ShiftWash versi sebelumnya sudah ada.
ALTER TABLE petugas
  ADD COLUMN username VARCHAR(50) NULL UNIQUE,
  ADD COLUMN password VARCHAR(255) NULL;
