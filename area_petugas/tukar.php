<?php
require '../config/koneksi.php';wajib_petugas();$judul_halaman='Pengajuan Tukar Shift';$id=(int)$_SESSION['user_id'];
$q=$pdo->prepare("SELECT t.*,j.tanggal,s.nama_shift,p.nama AS pengganti FROM tukar_shift t JOIN jadwal j ON j.id=t.jadwal_id LEFT JOIN shifts s ON s.id=j.shift_id JOIN petugas p ON p.id=t.petugas_pengganti_id WHERE t.petugas_asal_id=? ORDER BY t.id DESC");$q->execute([$id]);$rows=$q->fetchAll();
$q=$pdo->prepare("SELECT j.id,j.tanggal,s.nama_shift FROM jadwal j LEFT JOIN shifts s ON s.id=j.shift_id WHERE j.petugas_id=? AND j.status='Terjadwal' AND j.tanggal>=CURDATE() ORDER BY j.tanggal");$q->execute([$id]);$jadwal=$q->fetchAll();include '../includes/layout_top.php';?>
<div class="card"><div class="card-header"><h3 class="card-title">Buat Pengajuan</h3></div><div class="card-body"><form method="post" action="tukar_simpan.php"><?=csrf()?>
<div class="mb-3"><label class="form-label">Jadwal saya</label><select name="jadwal_id" id="jadwal_id" class="form-select" required><option value="">Pilih jadwal</option><?php foreach($jadwal as $j):?><option value="<?=$j['id']?>"><?=e($j['tanggal'].' - '.($j['nama_shift']??'Shift'))?></option><?php endforeach;?></select></div>
<div class="mb-3"><label class="form-label">Petugas pengganti yang sedang kosong/libur</label><select name="petugas_pengganti_id" id="petugas_pengganti_id" class="form-select" required disabled><option value="">Pilih jadwal terlebih dahulu</option></select><small class="text-muted">Sistem otomatis mencari petugas aktif yang belum memiliki jadwal pada tanggal pilihanmu.</small></div>
<div class="mb-3"><label class="form-label">Alasan</label><textarea name="alasan" class="form-control" required></textarea></div><button class="btn btn-primary">Kirim Pengajuan</button></form></div></div>
<div class="card"><div class="card-header"><h3 class="card-title">Riwayat Pengajuan Saya</h3></div><div class="card-body table-responsive"><table class="table table-bordered"><tr><th>Tanggal</th><th>Shift</th><th>Petugas Pengganti</th><th>Alasan</th><th>Status</th></tr><?php foreach($rows as $r):?><tr><td><?=e($r['tanggal'])?></td><td><?=e($r['nama_shift']??'-')?></td><td><?=e($r['pengganti'])?></td><td><?=e($r['alasan'])?></td><td><?=e($r['status'])?></td></tr><?php endforeach;?></table></div></div>
<script>
document.getElementById('jadwal_id').addEventListener('change', async function(){
 const target=document.getElementById('petugas_pengganti_id'); target.innerHTML='<option value="">Memeriksa jadwal petugas...</option>'; target.disabled=true;
 if(!this.value){target.innerHTML='<option value="">Pilih jadwal terlebih dahulu</option>';return;}
 try { const res=await fetch('calon_tukar.php?jadwal_id='+encodeURIComponent(this.value)); const data=await res.json(); target.innerHTML='';
 if(!data.length){target.innerHTML='<option value="">Tidak ada petugas yang sedang kosong</option>';return;}
 target.add(new Option('Pilih petugas pengganti','')); data.forEach(p=>target.add(new Option(p.nama+' (Jadwal kosong)',p.id))); target.disabled=false;
 } catch(e){target.innerHTML='<option value="">Gagal memuat daftar petugas</option>';}
});
</script><?php include '../includes/footer.php';?>
