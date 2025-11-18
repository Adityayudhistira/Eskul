<div class="d-flex justify-content-between align-items-center mb-3 pt-4">
  <h3>Data Ekstrakurikuler</h3>
  <a href="?page=addeskul" class="btn btn-primary">+ Tambah Data</a>
</div>

<table class="table table-bordered table-striped">
  <thead class="table-dark">
    <tr>
      <th>No</th>
      <th>Nama Ekskul</th>
      <th>Hari</th>
      <th>Jam</th>
      <th>Pembimbing</th>
      <th>Anggota</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody>
    <?php
    $stmt = $pdo->query("
      SELECT e.id_eskul, e.nama_eskul, e.hari_eskul, e.jam_mulai, e.jam_selesai,
             p.nama_pembimbing, a.nama_anggota
      FROM eskul e
      LEFT JOIN pembimbing p ON e.id_pembimbing = p.id_pembimbing
      LEFT JOIN anggota a ON e.id_anggota = a.id_anggota
      ORDER BY e.id_eskul DESC
    ");
    $no = 1;
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)):
    ?>
      <tr>
        <td><?= $no++ ?></td>
        <td><?= htmlspecialchars($row['nama_eskul']) ?></td>
        <td><?= $row['hari_eskul'] ?></td>
        <td><?= $row['jam_mulai'] ?> - <?= $row['jam_selesai'] ?></td>
        <td><?= $row['nama_pembimbing'] ?></td>
        <td><?= $row['nama_anggota'] ?></td>
        <td>
          <a href="?page=editeskul&id_eskul=<?= $row['id_eskul'] ?>" class="btn btn-warning btn-sm">Edit</a>

          <a href="?page=deleteeskul&id_eskul=<?= $row['id_eskul'] ?>"
            onclick="return confirm('Hapus data ini?')"
            class="btn btn-danger btn-sm">
            Hapus
          </a>
        </td>
      </tr>
    <?php endwhile; ?>
  </tbody>
</table>