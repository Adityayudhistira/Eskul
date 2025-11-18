<?php
if (!isset($_GET['id_anggota'])) {
  header("Location: ?page=anggota");
  exit;
}

$id = $_GET['id_anggota'];

$stmt = $pdo->prepare("SELECT * FROM anggota WHERE id_anggota = ?");
$stmt->execute([$id]);
$data = $stmt->fetch();

if (!$data) {
  echo "<div class='alert alert-danger'>Data anggota tidak ditemukan!</div>";
  exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $stmt = $pdo->prepare("UPDATE anggota SET nama_anggota=?, kelas=?, jurusan=? WHERE id_anggota=?");
  $stmt->execute([
    $_POST['nama_anggota'],
    $_POST['kelas'],
    $_POST['jurusan'],
    $id
  ]);

  header("Location: ?page=anggota&msg=updated");
  exit;
}
?>

<h4>Edit Data Anggota</h4>

<form method="POST">

  <div class="mb-3">
    <label>Nama Anggota</label>
    <input type="text" name="nama_anggota" value="<?= htmlspecialchars($data['nama_anggota']) ?>" class="form-control" required>
  </div>

  <div class="mb-3">
    <label>Kelas</label>
    <input type="text" name="kelas" value="<?= htmlspecialchars($data['kelas']) ?>" class="form-control" required>
  </div>

  <div class="mb-3">
    <label>Jurusan</label>
    <input type="text" name="jurusan" value="<?= htmlspecialchars($data['jurusan']) ?>" class="form-control" required>
  </div>

  <button type="submit" class="btn btn-warning">Update</button>
  <a href="?page=anggota" class="btn btn-secondary">Kembali</a>

</form>