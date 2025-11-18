<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Navbar Ekskul</title>

  <!-- BOOTSTRAP CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- ICONS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

  <style>
    .nav-link {
      font-weight: 500;
      transition: 0.25s;
    }

    .nav-link:hover {
      color: #0d6efd !important;
      transform: translateY(-2px);
    }

    .navbar-brand {
      font-size: 1.3rem;
      letter-spacing: .5px;
    }
  </style>

</head>

<body>

  <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm py-3">
    <div class="container">

      <a class="navbar-brand fw-bold" href="index.php">
        <i class="bi bi-collection"></i> Manajemen Ekskul
      </a>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto gap-2">

          <li class="nav-item">
            <a class="nav-link" href="?page=eskul">
              <i class="bi bi-journal-text"></i> Data Ekskul
            </a>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="?page=pembimbing">
              <i class="bi bi-person-badge"></i> Data Pembimbing
            </a>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="?page=anggota">
              <i class="bi bi-people"></i> Data Anggota
            </a>
          </li>

        </ul>
      </div>

    </div>
  </nav>


  <!-- BOOTSTRAP JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>