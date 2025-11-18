<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $nama_pembimbing = $_POST['nama_pembimbing'];
  $bidang_keahlian = $_POST['bidang_keahlian'];
  $no_hp = $_POST['no_hp'];

  $stmt = $pdo->prepare("INSERT INTO pembimbing (nama_pembimbing, bidang_keahlian, no_hp) VALUES (?, ?, ?)");
  $stmt->execute([$nama_pembimbing, $bidang_keahlian, $no_hp]);

  header("Location: ?page=pembimbing&msg=added");
  exit;
}
?>

<h4>Tambah Pembimbing</h4>

<form method="POST">

  <div class="mb-3">
    <label>Nama Pembimbing</label>
    <input type="text" name="nama_pembimbing" class="form-control" required>
  </div>

  <div class="mb-3">
    <label>Bidang Keahlian</label>
    <input type="text" name="bidang_keahlian" class="form-control" required>
  </div>

  <div class="mb-3">
    <label>No HP</label>
    <input type="text" name="no_hp" class="form-control" required>
  </div>

  <button type="submit" class="btn btn-success">Simpan</button>
  <a href="?page=pembimbing" class="btn btn-secondary">Kembali</a>

</form>