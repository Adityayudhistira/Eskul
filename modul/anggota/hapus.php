<?php
if (!isset($_GET['id_anggota'])) {
    header("Location: ?page=anggota");
    exit;
}

$id = $_GET['id_anggota'];

$stmt = $pdo->prepare("DELETE FROM anggota WHERE id_anggota = ?");
$stmt->execute([$id]);

header("Location: ?page=anggota&msg=deleted");
exit;
