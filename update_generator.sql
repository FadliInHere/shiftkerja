-- Jalankan sekali pada database ShiftWash yang sudah digunakan.
-- Aturan sesuai permintaan: maksimal 6 hari kerja berturut-turut,
-- minimal 1 hari libur per minggu, dan kuota 3 petugas untuk setiap shift.
UPDATE aturan SET maksimal_berturut = 6, libur_mingguan = 1;
UPDATE shifts SET kuota = 3;
