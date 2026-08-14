<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . '/includes/db.php';
$conn = db_connect();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$lang = $_GET['lang'] ?? 'ms';
if (!in_array($lang, ['ms', 'zh', 'en'], true)) {
    $lang = 'ms';
}

if ($id > 0) {
    $stmt = $conn->prepare("DELETE FROM laporan_sekolah WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}

header("Location: admin_laporan.php?lang=" . urlencode($lang));
exit;
