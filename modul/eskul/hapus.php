<?php
if (!isset($_GET['id_eskul'])) {
    header("Location: ?page=eskul");
    exit;
}

$id = $_GET['id_eskul'];

$stmt = $pdo->prepare("DELETE FROM eskul WHERE id_eskul = ?");
$stmt->execute([$id]);

header("Location: ?page=eskul&msg=deleted");
exit;
