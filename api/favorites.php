<?php
require_once '../config.php';
$data   = json_decode(file_get_contents("php://input"), true) ?? [];
$action = $_GET['action'] ?? $data['action'] ?? '';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["error" => "Connectez-vous d'abord"]);
    exit;
}
$user_id = $_SESSION['user_id'];

if ($action === 'get') {
    $stmt = $pdo->prepare(
        "SELECT b.* FROM books b
         JOIN favorites f ON b.id = f.book_id
         WHERE f.user_id = ?"
    );
    $stmt->execute([$user_id]);
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    exit;
}
if ($action === 'add') {
    $book_id = $data['book_id'] ?? 0;
    $check = $pdo->prepare(
        "SELECT id FROM favorites WHERE user_id=? AND book_id=?"
    );
    $check->execute([$user_id, $book_id]);
    if ($check->fetch()) {
        echo json_encode(["error" => "Deja dans vos favoris"]);
        exit;
    }
    $stmt = $pdo->prepare(
        "INSERT INTO favorites (user_id, book_id) VALUES (?, ?)"
    );
    $stmt->execute([$user_id, $book_id]);
    echo json_encode(["success" => "Ajoute aux favoris !"]);
    exit;
}
if ($action === 'remove') {
    $book_id = $data['book_id'] ?? 0;
    $stmt = $pdo->prepare(
        "DELETE FROM favorites WHERE user_id=? AND book_id=?"
    );
    $stmt->execute([$user_id, $book_id]);
    echo json_encode(["success" => "Retire des favoris"]);
    exit;
}
echo json_encode(["error" => "Action inconnue"]);
?>