<?php include 'lib/koneksi.php'; ?>
<?php include 'modul/header.php'; ?>

<?php
error_reporting(0);

$page = $_GET['page'];
switch ($page) {

  case 'eskul':
    include "modul/eskul/tampil.php";
    break;
  case 'addeskul':
    include "modul/eskul/tambah.php";
    break;
  case 'editeskul':
    include "modul/eskul/edit.php";
    break;
  case 'deleteeskul':
    include "modul/eskul/hapus.php";
    break;

  case 'anggota':
    include "modul/anggota/tampil.php";
    break;
  case 'addanggota':
    include "modul/anggota/tambah.php";
    break;
  case 'editanggota':
    include "modul/anggota/edit.php";
    break;
  case 'deleteanggota':
    include "modul/anggota/hapus.php";
    break;

  case 'pembimbing':
    include "modul/pembimbing/tampil.php";
    break;
  case 'addpembimbing':
    include "modul/pembimbing/tambah.php";
    break;
  case 'editpembimbing':
    include "modul/pembimbing/edit.php";
    break;
  case 'deletepembimbing':
    include "modul/pembimbing/hapus.php";
    break;
}

?>
<?php include 'modul/footer.php'; ?>
