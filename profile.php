<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Требуется авторизация']);
    exit;
}

$action = $_POST['action'] ?? '';

if ($action === 'get') {
    $stmt = $pdo->prepare("SELECT id, username, email, phone, created_at FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();
    echo json_encode(['success' => true, 'user' => $user]);
    exit;
}

if ($action === 'update') {
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    
    $stmt = $pdo->prepare("UPDATE users SET phone = ?, email = ? WHERE id = ?");
    $stmt->execute([$phone, $email, $_SESSION['user_id']]);
    echo json_encode(['success' => true, 'message' => 'Данные обновлены']);
    exit;
}

echo json_encode(['success' => false, 'message' => 'Неизвестное действие']);
exit;
?>