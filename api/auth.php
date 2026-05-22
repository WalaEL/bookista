<?php
require_once '../config.php';
$data   = json_decode(file_get_contents("php://input"), true);
$action = $data['action'] ?? '';

if ($action === 'register') {
    $username = $data['username'] ?? '';
    $email    = $data['email']    ?? '';
    $password = password_hash($data['password'] ?? '', PASSWORD_DEFAULT);
    $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $check->execute([$email]);
    if ($check->fetch()) {
        echo json_encode(["error" => "Email deja utilise"]);
        exit;
    }
    $stmt = $pdo->prepare(
        "INSERT INTO users (username, email, password) VALUES (?, ?, ?)"
    );
    $stmt->execute([$username, $email, $password]);
    echo json_encode(["success" => "Compte cree ! Connectez-vous maintenant."]);
    exit;
}

if ($action === 'login') {
    $email    = $data['email']    ?? '';
    $password = $data['password'] ?? '';
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id']  = $user['id'];
        $_SESSION['role']     = $user['role'];
        $_SESSION['username'] = $user['username'];
        echo json_encode([
            "success"  => "Connecte !",
            "role"     => $user['role'],
            "username" => $user['username']
        ]);
    } else {
        echo json_encode(["error" => "Email ou mot de passe incorrect"]);
    }
    exit;
}

if ($action === 'logout') {
    session_destroy();
    echo json_encode(["success" => "Deconnecte"]);
    exit;
}

if ($action === 'check') {
    if (isset($_SESSION['user_id'])) {
        echo json_encode([
            "logged"   => true,
            "role"     => $_SESSION['role'],
            "username" => $_SESSION['username']
        ]);
    } else {
        echo json_encode(["logged" => false]);
    }
    exit;
}
echo json_encode(["error" => "Action inconnue"]);
?>