<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $nama_anggota = $_POST['nama_anggota'];
  $kelas = $_POST['kelas'];
  $jurusan = $_POST['jurusan'];

  $stmt = $pdo->prepare("INSERT INTO anggota (nama_anggota, kelas, jurusan) VALUES (?, ?, ?)");
  $stmt->execute([$nama_anggota, $kelas, $jurusan]);

  header("Location: ?page=anggota&msg=added");
  exit;
}
?>

<h4>Tambah Anggota</h4>

<form method="POST">
  <div class="mb-3">
    <label>Nama Anggota</label>
    <input type="text" name="nama_anggota" class="form-control" required>
  </div>

  <div class="mb-3">
    <label>Kelas</label>
    <input type="text" name="kelas" class="form-control" required>
  </div>

  <div class="mb-3">
    <label>Jurusan</label>
    <input type="text" name="jurusan" class="form-control" required>
  </div>

  <button type="submit" class="btn btn-success">Simpan</button>
  <a href="?page=anggota" class="btn btn-secondary">Kembali</a>
</form>