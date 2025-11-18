<div class="d-flex justify-content-between align-items-center mb-3 pt-4">
  <h3>Data Pembimbing</h3>
  <a href="?page=addpembimbing" class="btn btn-primary">+ Tambah Pembimbing</a>
</div>

<table class="table table-bordered table-striped">
  <thead class="table-dark">
    <tr>
      <th>No</th>
      <th>Nama Pembimbing</th>
      <th>Bidang Keahlian</th>
      <th>No HP</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody>
    <?php
    $stmt = $pdo->query("SELECT * FROM pembimbing ORDER BY id_pembimbing DESC");
    $no = 1;

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)):
    ?>
      <tr>
        <td><?= $no++ ?></td>
        <td><?= htmlspecialchars($row['nama_pembimbing']) ?></td>
        <td><?= htmlspecialchars($row['bidang_keahlian']) ?></td>
        <td><?= htmlspecialchars($row['no_hp']) ?></td>

        <td>
          <a href="?page=editpembimbing&id_pembimbing=<?= $row['id_pembimbing'] ?>"
            class="btn btn-warning btn-sm">
            Edit
          </a>

          <a href="?page=deletepembimbing&id_pembimbing=<?= $row['id_pembimbing'] ?>"
            onclick="return confirm('Hapus data pembimbing ini?')"
            class="btn btn-danger btn-sm">
            Hapus
          </a>
        </td>
      </tr>
    <?php endwhile; ?>
  </tbody>
</table>