<div class="d-flex justify-content-between align-items-center mb-3 pt-4">
  <h3>Data Anggota</h3>
  <a href="?page=addanggota" class="btn btn-primary">+ Tambah Anggota</a>
</div>

<table class="table table-bordered table-striped">
  <thead class="table-dark">
    <tr>
      <th>No</th>
      <th>Nama Anggota</th>
      <th>Kelas</th>
      <th>Jurusan</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody>
    <?php
    $stmt = $pdo->query("SELECT * FROM anggota ORDER BY id_anggota DESC");
    $no = 1;

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)):
    ?>
      <tr>
        <td><?= $no++ ?></td>
        <td><?= htmlspecialchars($row['nama_anggota']) ?></td>
        <td><?= htmlspecialchars($row['kelas']) ?></td>
        <td><?= htmlspecialchars($row['jurusan']) ?></td>

        <td>
          <a href="?page=editanggota&id_anggota=<?= $row['id_anggota'] ?>"
            class="btn btn-warning btn-sm">
            Edit
          </a>

          <a href="?page=deleteanggota&id_anggota=<?= $row['id_anggota'] ?>"
            onclick="return confirm('Hapus data anggota ini?')"
            class="btn btn-danger btn-sm">
            Hapus
          </a>
        </td>
      </tr>
    <?php endwhile; ?>
  </tbody>
</table>