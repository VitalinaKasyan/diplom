<?php
require_once 'config.php';

while (ob_get_level()) ob_end_clean();
header('Content-Type: application/json; charset=utf-8');

$action = $_GET['action'] ?? $_POST['action'] ?? '';

if ($action === 'get_approved') {
    try {
        $stmt = $pdo->prepare("
            SELECT id, username, rating, comment, created_at 
            FROM reviews 
            WHERE status = 'approved' 
            ORDER BY created_at DESC 
            LIMIT 20
        ");
        $stmt->execute();
        $reviews = $stmt->fetchAll();
        
        foreach ($reviews as &$review) {
            $review['comment'] = htmlspecialchars($review['comment'], ENT_QUOTES, 'UTF-8');
            $review['username'] = htmlspecialchars($review['username'], ENT_QUOTES, 'UTF-8');
        }
        
        echo json_encode(['success' => true, 'reviews' => $reviews], JSON_UNESCAPED_UNICODE);
        exit;
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        exit;
    }
}

if ($action === 'add') {
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['success' => false, 'message' => 'Требуется авторизация']);
        exit;
    }
    
    $rating = (int)($_POST['rating'] ?? 0);
    $comment = trim($_POST['comment'] ?? '');
    $username = $_SESSION['username'] ?? 'Гость';
    
    if ($rating < 1 || $rating > 5) {
        echo json_encode(['success' => false, 'message' => 'Оценка от 1 до 5']);
        exit;
    }
    if (strlen($comment) < 5) {
        echo json_encode(['success' => false, 'message' => 'Текст отзыва слишком короткий']);
        exit;
    }
    
    try {
        $stmt = $pdo->prepare("INSERT INTO reviews (user_id, username, rating, comment, status, created_at) VALUES (?, ?, ?, ?, 'pending', NOW())");
        $stmt->execute([$_SESSION['user_id'], $username, $rating, $comment]);
        echo json_encode(['success' => true, 'message' => 'Спасибо за отзыв! Он будет опубликован после модерации.']);
        exit;
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        exit;
    }
}

if ($action === 'get_user_reviews') {
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['success' => false, 'message' => 'Требуется авторизация']);
        exit;
    }
    
    try {
        $stmt = $pdo->prepare("SELECT id, rating, comment, status, created_at FROM reviews WHERE user_id = ? ORDER BY created_at DESC");
        $stmt->execute([$_SESSION['user_id']]);
        $reviews = $stmt->fetchAll();
        
        foreach ($reviews as &$review) {
            $review['comment'] = htmlspecialchars($review['comment'], ENT_QUOTES, 'UTF-8');
        }
        
        echo json_encode(['success' => true, 'reviews' => $reviews], JSON_UNESCAPED_UNICODE);
        exit;
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        exit;
    }
}

if ($action === 'get_pending') {
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
        echo json_encode(['success' => false, 'message' => 'Доступ запрещён']);
        exit;
    }
    
    try {
        $stmt = $pdo->prepare("SELECT r.*, u.email FROM reviews r LEFT JOIN users u ON r.user_id = u.id WHERE r.status = 'pending' ORDER BY r.created_at DESC");
        $stmt->execute();
        $reviews = $stmt->fetchAll();
        
        foreach ($reviews as &$review) {
            $review['comment'] = htmlspecialchars($review['comment'], ENT_QUOTES, 'UTF-8');
        }
        
        echo json_encode(['success' => true, 'reviews' => $reviews], JSON_UNESCAPED_UNICODE);
        exit;
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        exit;
    }
}

if ($action === 'approve') {
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
        echo json_encode(['success' => false, 'message' => 'Доступ запрещён']);
        exit;
    }
    
    $reviewId = (int)($_POST['review_id'] ?? 0);
    try {
        $stmt = $pdo->prepare("UPDATE reviews SET status = 'approved' WHERE id = ?");
        $stmt->execute([$reviewId]);
        echo json_encode(['success' => true, 'message' => 'Отзыв одобрен']);
        exit;
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        exit;
    }
}

if ($action === 'reject') {
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
        echo json_encode(['success' => false, 'message' => 'Доступ запрещён']);
        exit;
    }
    
    $reviewId = (int)($_POST['review_id'] ?? 0);
    try {
        $stmt = $pdo->prepare("DELETE FROM reviews WHERE id = ?");
        $stmt->execute([$reviewId]);
        echo json_encode(['success' => true, 'message' => 'Отзыв удалён']);
        exit;
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        exit;
    }
}

echo json_encode(['success' => false, 'message' => 'Неизвестное действие']);
exit;
?>