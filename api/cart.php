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
        "SELECT b.*, c.quantity FROM books b
         JOIN cart c ON b.id = c.book_id
         WHERE c.user_id = ?"
    );
    $stmt->execute([$user_id]);
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    exit;
}
if ($action === 'add') {
    $book_id = $data['book_id'] ?? 0;
    $check = $pdo->prepare(
        "SELECT id FROM cart WHERE user_id=? AND book_id=?"
    );
    $check->execute([$user_id, $book_id]);
    if ($check->fetch()) {
        $stmt = $pdo->prepare(
            "UPDATE cart SET quantity = quantity+1 WHERE user_id=? AND book_id=?"
        );
        $stmt->execute([$user_id, $book_id]);
    } else {
        $stmt = $pdo->prepare(
            "INSERT INTO cart (user_id, book_id) VALUES (?, ?)"
        );
        $stmt->execute([$user_id, $book_id]);
    }
    echo json_encode(["success" => "Ajoute au panier !"]);
    exit;
}
if ($action === 'remove') {
    $book_id = $data['book_id'] ?? 0;
    $stmt = $pdo->prepare(
        "DELETE FROM cart WHERE user_id=? AND book_id=?"
    );
    $stmt->execute([$user_id, $book_id]);
    echo json_encode(["success" => "Retire du panier"]);
    exit;
}
echo json_encode(["error" => "Action inconnue"]);
?>