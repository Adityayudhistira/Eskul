<?php
if (!isset($_GET['id_pembimbing'])) {
    header("Location: ?page=pembimbing");
    exit;
}

$id = $_GET['id_pembimbing'];

$stmt = $pdo->prepare("DELETE FROM pembimbing WHERE id_pembimbing = ?");
$stmt->execute([$id]);

header("Location: ?page=pembimbing&msg=deleted");
exit;
