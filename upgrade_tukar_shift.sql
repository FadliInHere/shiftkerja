-- Jalankan satu kali pada database lama sebelum menggunakan versi ini.
ALTER TABLE tukar_shift ADD COLUMN petugas_asal_id INT NULL AFTER jadwal_id;
UPDATE tukar_shift t
JOIN jadwal j ON j.id = t.jadwal_id
SET t.petugas_asal_id = j.petugas_id
WHERE t.petugas_asal_id IS NULL;
ALTER TABLE tukar_shift MODIFY petugas_asal_id INT NOT NULL;
ALTER TABLE tukar_shift
  ADD CONSTRAINT fk_tukar_shift_petugas_asal
  FOREIGN KEY (petugas_asal_id) REFERENCES petugas(id) ON DELETE CASCADE;
