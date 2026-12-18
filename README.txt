SHIFTWASH - SISTEM PENJADWALAN SHIFT (2 ROLE)

INSTALASI
1. Ekstrak folder shift_cuci_kendaraan_terpisah ke htdocs (XAMPP) atau www (Laragon).
2. Jalankan Apache dan MySQL.
3. Import database.sql melalui phpMyAdmin untuk instalasi baru.
4. Jika memakai database versi sebelumnya, jalankan perbaikan_database.sql satu kali melalui phpMyAdmin. Pastikan kolom username dan password petugas sudah tersedia (jalankan upgrade_role.sql hanya jika kolom tersebut belum ada), lalu jalankan upgrade_tukar_shift.sql satu kali untuk menambahkan pencatatan petugas asal pada riwayat tukar shift.
5. Sesuaikan koneksi database di config/koneksi.php.
6. Buka http://localhost/shift_cuci_kendaraan_terpisah/

AKUN ADMIN AWAL
Username: admin
Password: password

ROLE ADMIN
Mengelola data petugas, jenis shift, aturan kerja, membuat/mengedit jadwal, memproses persetujuan tukar shift, dan melihat laporan.

ROLE PETUGAS
Daftar melalui link pendaftaran pada halaman login atau dibuatkan akun oleh admin melalui menu Tambah Petugas. Petugas hanya dapat melihat jadwal miliknya dan mengajukan/melihat pengajuan tukar shift.

ATURAN GENERATOR
1. Generator membaca seluruh shift aktif/tersimpan dan kuota masing-masing dari menu Jenis Shift. Jumlah kebutuhan harian adalah total kuota semua shift; tidak ada angka kuota yang di-hardcode.
2. Minimal jumlah petugas dihitung otomatis dari total kebutuhan shift, maksimal hari kerja berturut-turut, dan target libur mingguan pada menu Aturan Kerja.
3. Setiap petugas mendapat minimal jumlah hari libur yang diatur admin pada setiap blok 7 hari penuh dari tanggal awal generate. Aturan sistem menetapkan minimal 1 hari libur per minggu.
4. Petugas yang mencapai batas maksimal hari kerja berturut-turut wajib dijadwalkan libur.
5. Pembagian shift mengutamakan rotasi (menghindari shift yang sama seperti hari sebelumnya) dan pemerataan total tugas serta jumlah tiap shift.
6. Generator tidak menimpa jadwal yang sudah ada. Hapus/periksa jadwal lama terlebih dahulu sebelum generate ulang.
7. Jika jumlah petugas atau kombinasi aturan tidak memungkinkan, generator membatalkan seluruh proses dan menampilkan alasan; tidak menyimpan jadwal setengah jadi.

TUKAR SHIFT
1. Petugas memilih jadwal kerjanya, lalu sistem menampilkan petugas aktif yang tidak sedang memiliki shift kerja pada tanggal tersebut.
2. Identitas petugas asal disimpan terpisah sehingga riwayat pengajuan tetap tampil pada akun petugas asal setelah disetujui.
3. Admin dapat menyetujui atau menolak pengajuan. Saat disetujui, sistem menghapus baris libur milik pengganti (jika ada), memindahkan shift kerja, lalu memberikan status Libur kepada petugas asal dalam satu transaksi database.
4. Jika proses gagal, transaksi dibatalkan sehingga data jadwal tidak berubah sebagian.

CATATAN DATABASE
Database baru sudah berisi tabel dan kolom yang dibutuhkan. Jangan jalankan upgrade_role.sql jika kolom username/password petugas sudah ada karena ALTER TABLE akan gagal akibat kolom duplikat.
