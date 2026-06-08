<?php
require_once 'config.php';

$action = $_POST['action'] ?? '';

if ($action === 'login') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role_id'] == 3 ? 'admin' : ($user['role_id'] == 2 ? 'moderator' : 'user');
        
        echo json_encode([
            'success' => true,
            'message' => 'Вход выполнен',
            'user' => [
                'username' => $user['username'],
                'role' => $_SESSION['role'],
                'id' => $user['id']
            ]
        ], JSON_UNESCAPED_UNICODE);
    } else {
        echo json_encode(['success' => false, 'message' => 'Неверный email или пароль'], JSON_UNESCAPED_UNICODE);
    }
    exit;
}

if ($action === 'register') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (strlen($password) < 6) {
        echo json_encode(['success' => false, 'message' => 'Пароль должен быть не менее 6 символов'], JSON_UNESCAPED_UNICODE);
        exit;
    }
    
    $hashed = password_hash($password, PASSWORD_DEFAULT);
    
    try {
        $stmt = $pdo->prepare("INSERT INTO users (username, email, phone, password, role_id) VALUES (?, ?, ?, ?, 1)");
        $stmt->execute([$username, $email, $phone, $hashed]);
        echo json_encode(['success' => true, 'message' => 'Регистрация успешна! Теперь войдите.'], JSON_UNESCAPED_UNICODE);
    } catch(PDOException $e) {
        if ($e->getCode() == 23000) {
            echo json_encode(['success' => false, 'message' => 'Пользователь с таким email или именем уже существует'], JSON_UNESCAPED_UNICODE);
        } else {
            echo json_encode(['success' => false, 'message' => 'Ошибка базы данных'], JSON_UNESCAPED_UNICODE);
        }
    }
    exit;
}

if ($action === 'logout') {
    $_SESSION = array();
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, '/');
    }
    session_destroy();
    echo json_encode(['success' => true, 'message' => 'Вы вышли', 'redirect' => 'index.html'], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($action === 'check') {
    if (isset($_SESSION['user_id'])) {
        echo json_encode([
            'success' => true,
            'user' => [
                'username' => $_SESSION['username'],
                'role' => $_SESSION['role'],
                'id' => $_SESSION['user_id']
            ]
        ], JSON_UNESCAPED_UNICODE);
    } else {
        echo json_encode(['success' => false], JSON_UNESCAPED_UNICODE);
    }
    exit;
}

echo json_encode(['success' => false, 'message' => 'Неизвестное действие'], JSON_UNESCAPED_UNICODE);
exit;
?>