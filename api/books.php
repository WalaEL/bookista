<?php
require_once '../config.php';
$action = $_GET['action'] ?? 'all';

if ($action === 'all') {
    $stmt = $pdo->query("SELECT * FROM books ORDER BY title");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    exit;
}
if ($action === 'search') {
    $q = "%" . ($_GET['q'] ?? '') . "%";
    $stmt = $pdo->prepare(
        "SELECT * FROM books WHERE title LIKE ? OR author LIKE ? OR category LIKE ?"
    );
    $stmt->execute([$q, $q, $q]);
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    exit;
}
if ($action === 'category') {
    $cat = $_GET['cat'] ?? '';
    $stmt = $pdo->prepare("SELECT * FROM books WHERE category = ?");
    $stmt->execute([$cat]);
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    exit;
}
?>