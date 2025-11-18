<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nama_eskul = $_POST['nama_eskul'];
  $hari_eskul = $_POST['hari_eskul'];
  $jam_mulai = $_POST['jam_mulai'];
  $jam_selesai = $_POST['jam_selesai'];
  $id_pembimbing = $_POST['id_pembimbing'];
  $id_anggota = $_POST['id_anggota'];

  $stmt = $pdo->prepare("INSERT INTO eskul (nama_eskul, hari_eskul, jam_mulai, jam_selesai, id_pembimbing, id_anggota) VALUES (?, ?, ?, ?, ?, ?)");
  $stmt->execute([$nama_eskul, $hari_eskul, $jam_mulai, $jam_selesai, $id_pembimbing, $id_anggota]);

  header("Location: ?page=eskul");
  exit;
}

$pembimbing = $pdo->query("SELECT * FROM pembimbing")->fetchAll();
$anggota = $pdo->query("SELECT * FROM anggota")->fetchAll();
?>

<h4>Tambah Ekskul</h4>
<form method="POST">
  <div class="mb-3">
    <label>Nama Ekskul</label>
    <input type="text" name="nama_eskul" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Hari Ekskul</label>
    <select name="hari_eskul" class="form-select" required>
      <option value="">-- Pilih Hari --</option>
      <option>Senin</option>
      <option>Selasa</option>
      <option>Rabu</option>
      <option>Kamis</option>
      <option>Jumat</option>
      <option>Sabtu</option>
      <option>Minggu</option>
    </select>
  </div>
  <div class="row mb-3">
    <div class="col">
      <label>Jam Mulai</label>
      <input type="time" name="jam_mulai" class="form-control" required>
    </div>
    <div class="col">
      <label>Jam Selesai</label>
      <input type="time" name="jam_selesai" class="form-control" required>
    </div>
  </div>
  <div class="mb-3">
    <label>Pembimbing</label>
    <select name="id_pembimbing" class="form-select" required>
      <option value="">-- Pilih Pembimbing --</option>
      <?php foreach ($pembimbing as $p): ?>
        <option value="<?= $p['id_pembimbing'] ?>"><?= htmlspecialchars($p['nama_pembimbing']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="mb-3">
    <label>Anggota</label>
    <select name="id_anggota" class="form-select" required>
      <option value="">-- Pilih Anggota --</option>
      <?php foreach ($anggota as $a): ?>
        <option value="<?= $a['id_anggota'] ?>"><?= htmlspecialchars($a['nama_anggota']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <button type="submit" class="btn btn-success">Simpan</button>
  <a href="?page=eskul" class="btn btn-secondary">Kembali</a>
</form>