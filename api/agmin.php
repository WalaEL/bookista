<?php
require_once '../config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(["error" => "Acces refuse"]);
    exit;
}
$data   = json_decode(file_get_contents("php://input"), true) ?? [];
$action = $data['action'] ?? '';

if ($action === 'add') {
    $stmt = $pdo->prepare(
        "INSERT INTO books (title, author, category, description, price, image)
         VALUES (?, ?, ?, ?, ?, ?)"
    );
    $stmt->execute([
        $data['title']       ?? '',
        $data['author']      ?? '',
        $data['category']    ?? '',
        $data['description'] ?? '',
        $data['price']       ?? 0,
        $data['image']       ?? ''
    ]);
    echo json_encode(["success" => "Livre ajoute !"]);
    exit;
}
if ($action === 'update') {
    $stmt = $pdo->prepare(
        "UPDATE books SET title=?, author=?, category=?,
         description=?, price=?, image=? WHERE id=?"
    );
    $stmt->execute([
        $data['title'], $data['author'], $data['category'],
        $data['description'], $data['price'], $data['image'], $data['id']
    ]);
    echo json_encode(["success" => "Livre modifie !"]);
    exit;
}
if ($action === 'delete') {
    $stmt = $pdo->prepare("DELETE FROM books WHERE id=?");
    $stmt->execute([$data['id']]);
    echo json_encode(["success" => "Livre supprime !"]);
    exit;
}
echo json_encode(["error" => "Action inconnue"]);
?>