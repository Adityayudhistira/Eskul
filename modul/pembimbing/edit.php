<?php
if (!isset($_GET['id_pembimbing'])) {
  header("Location: ?page=pembimbing");
  exit;
}

$id = $_GET['id_pembimbing'];

$stmt = $pdo->prepare("SELECT * FROM pembimbing WHERE id_pembimbing = ?");
$stmt->execute([$id]);
$data = $stmt->fetch();

if (!$data) {
  echo "<div class='alert alert-danger'>Data pembimbing tidak ditemukan!</div>";
  exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $stmt = $pdo->prepare("UPDATE pembimbing SET nama_pembimbing=?, bidang_keahlian=?, no_hp=? WHERE id_pembimbing=?");
  $stmt->execute([
    $_POST['nama_pembimbing'],
    $_POST['bidang_keahlian'],
    $_POST['no_hp'],
    $id
  ]);

  header("Location: ?page=pembimbing&msg=updated");
  exit;
}
?>

<h4>Edit Data Pembimbing</h4>

<form method="POST">

  <div class="mb-3">
    <label>Nama Pembimbing</label>
    <input type="text" name="nama_pembimbing" value="<?= htmlspecialchars($data['nama_pembimbing']) ?>" class="form-control" required>
  </div>

  <div class="mb-3">
    <label>Bidang Keahlian</label>
    <input type="text" name="bidang_keahlian" value="<?= htmlspecialchars($data['bidang_keahlian']) ?>" class="form-control" required>
  </div>

  <div class="mb-3">
    <label>No HP</label>
    <input type="text" name="no_hp" value="<?= htmlspecialchars($data['no_hp']) ?>" class="form-control" required>
  </div>

  <button type="submit" class="btn btn-warning">Update</button>
  <a href="?page=pembimbing" class="btn btn-secondary">Kembali</a>

</form>