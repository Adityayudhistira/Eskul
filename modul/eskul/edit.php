<?php
$id = $_GET['id_eskul'];

$stmt = $pdo->prepare("SELECT * FROM eskul WHERE id_eskul = ?");
$stmt->execute([$id]);
$data = $stmt->fetch();

// Ambil data pembimbing dan anggota
$pembimbing = $pdo->query("SELECT * FROM pembimbing")->fetchAll();
$anggota = $pdo->query("SELECT * FROM anggota")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $stmt = $pdo->prepare("UPDATE eskul SET nama_eskul=?, hari_eskul=?, jam_mulai=?, jam_selesai=?, id_pembimbing=?, id_anggota=? WHERE id_eskul=?");
  $stmt->execute([
    $_POST['nama_eskul'],
    $_POST['hari_eskul'],
    $_POST['jam_mulai'],
    $_POST['jam_selesai'],
    $_POST['id_pembimbing'],
    $_POST['id_anggota'],
    $id
  ]);
  header("Location: ?page=eskul");
  exit;
}
?>


<h4>Edit Ekskul</h4>
<form method="POST">
  <div class="mb-3">
    <label>Nama Ekskul</label>
    <input type="text" name="nama_eskul" value="<?= $data['nama_eskul'] ?>" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Hari Ekskul</label>
    <select name="hari_eskul" class="form-select" required>
      <?php
      $hari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
      foreach ($hari as $h) {
        $selected = ($h == $data['hari_eskul']) ? 'selected' : '';
        echo "<option $selected>$h</option>";
      }
      ?>
    </select>
  </div>
  <div class="row mb-3">
    <div class="col">
      <label>Jam Mulai</label>
      <input type="time" name="jam_mulai" value="<?= $data['jam_mulai'] ?>" class="form-control" required>
    </div>
    <div class="col">
      <label>Jam Selesai</label>
      <input type="time" name="jam_selesai" value="<?= $data['jam_selesai'] ?>" class="form-control" required>
    </div>
  </div>
  <div class="mb-3">
    <label>Pembimbing</label>
    <select name="id_pembimbing" class="form-select" required>
      <?php foreach ($pembimbing as $p): ?>
        <option value="<?= $p['id_pembimbing'] ?>" <?= ($data['id_pembimbing'] == $p['id_pembimbing']) ? 'selected' : '' ?>>
          <?= htmlspecialchars($p['nama_pembimbing']) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="mb-3">
    <label>Anggota</label>
    <select name="id_anggota" class="form-select" required>
      <?php foreach ($anggota as $a): ?>
        <option value="<?= $a['id_anggota'] ?>" <?= ($data['id_anggota'] == $a['id_anggota']) ? 'selected' : '' ?>>
          <?= htmlspecialchars($a['nama_anggota']) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>
  <button type="submit" class="btn btn-warning">Update</button>
  <a href="?page=eskul" class="btn btn-secondary">Kembali</a>
</form>