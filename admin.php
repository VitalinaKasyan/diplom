<?php
require_once 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Доступ запрещён']);
    exit;
}

$action = $_GET['action'] ?? $_POST['action'] ?? '';

// ---- Статистика ----
if ($action === 'stats') {
    $users = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
    $bookings = $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
    $reviews_pending = $pdo->query("SELECT COUNT(*) FROM reviews WHERE status = 'pending'")->fetchColumn();
    $news_count = $pdo->query("SELECT COUNT(*) FROM news")->fetchColumn();
    echo json_encode(['success' => true, 'stats' => compact('users', 'bookings', 'reviews_pending', 'news_count')]);
    exit;
}

// ---- Пользователи ----
if ($action === 'users') {
    $stmt = $pdo->query("SELECT id, username, email, phone, role_id FROM users ORDER BY id");
    echo json_encode(['success' => true, 'users' => $stmt->fetchAll()]);
    exit;
}
if ($action === 'change_role') {
    $userId = (int)$_POST['user_id'];
    $roleId = (int)$_POST['role_id'];
    $stmt = $pdo->prepare("UPDATE users SET role_id = ? WHERE id = ?");
    $stmt->execute([$roleId, $userId]);
    echo json_encode(['success' => true, 'message' => 'Роль обновлена']);
    exit;
}

// ---- Бронирования ----
if ($action === 'update_booking') {
    $bookingId = (int)$_POST['booking_id'];
    $status = $_POST['status'];
    $stmt = $pdo->prepare("UPDATE bookings SET status = ? WHERE id = ?");
    $stmt->execute([$status, $bookingId]);
    echo json_encode(['success' => true, 'message' => 'Статус обновлён']);
    exit;
}

// ---- Отзывы ----
if ($action === 'pending_reviews') {
    $stmt = $pdo->query("SELECT r.*, u.email FROM reviews r LEFT JOIN users u ON r.user_id = u.id WHERE r.status = 'pending' ORDER BY r.created_at DESC");
    echo json_encode(['success' => true, 'reviews' => $stmt->fetchAll()]);
    exit;
}
if ($action === 'approve_review') {
    $reviewId = (int)$_POST['review_id'];
    $stmt = $pdo->prepare("UPDATE reviews SET status = 'approved' WHERE id = ?");
    $stmt->execute([$reviewId]);
    echo json_encode(['success' => true, 'message' => 'Отзыв одобрен']);
    exit;
}
if ($action === 'reject_review') {
    $reviewId = (int)$_POST['review_id'];
    $stmt = $pdo->prepare("DELETE FROM reviews WHERE id = ?");
    $stmt->execute([$reviewId]);
    echo json_encode(['success' => true, 'message' => 'Отзыв удалён']);
    exit;
}

// ---- Экспорт CSV ----
if ($action === 'export_csv') {
    $stmt = $pdo->query("SELECT b.*, u.username FROM bookings b JOIN users u ON b.user_id = u.id ORDER BY b.date DESC");
    $bookings = $stmt->fetchAll();
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="bookings_' . date('Y-m-d') . '.csv"');
    $output = fopen('php://output', 'w');
    fputcsv($output, ['ID', 'Пользователь', 'Дата', 'Время', 'Статус', 'Код']);
    foreach ($bookings as $b) {
        fputcsv($output, [$b['id'], $b['username'], $b['date'], $b['time_slot'], $b['status'], $b['booking_code']]);
    }
    fclose($output);
    exit;
}

// ---- Управление мероприятиями (CRUD) ----
if ($action === 'get_events') {
    $stmt = $pdo->query("SELECT * FROM events ORDER BY event_date ASC");
    echo json_encode(['success' => true, 'events' => $stmt->fetchAll()]);
    exit;
}
// Список уникальных мероприятий для выбора в форме добавления
if ($action === 'get_events_list') {
    $stmt = $pdo->query("SELECT DISTINCT id, title, price, description, image_path, max_tickets FROM events ORDER BY title");
    echo json_encode(['success' => true, 'events' => $stmt->fetchAll()]);
    exit;
}
if ($action === 'add_event') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $event_date = $_POST['event_date'] ?? '';
    $event_time = $_POST['event_time'] ?? '';
    $price = (float)($_POST['price'] ?? 0);
    $max_tickets = (int)($_POST['max_tickets'] ?? 50);
    $image_path = trim($_POST['image_path'] ?? '');
    if (empty($title) || empty($event_date)) {
        echo json_encode(['success' => false, 'message' => 'Заполните название и дату']);
        exit;
    }
    $stmt = $pdo->prepare("INSERT INTO events (title, description, event_date, event_time, price, max_tickets, image_path) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$title, $description, $event_date, $event_time, $price, $max_tickets, $image_path]);
    echo json_encode(['success' => true, 'message' => 'Мероприятие добавлено']);
    exit;
}
if ($action === 'update_event') {
    $id = (int)$_POST['id'];
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $event_date = $_POST['event_date'] ?? '';
    $event_time = $_POST['event_time'] ?? '';
    $price = (float)($_POST['price'] ?? 0);
    $max_tickets = (int)($_POST['max_tickets'] ?? 50);
    $image_path = trim($_POST['image_path'] ?? '');
    $stmt = $pdo->prepare("UPDATE events SET title=?, description=?, event_date=?, event_time=?, price=?, max_tickets=?, image_path=? WHERE id=?");
    $stmt->execute([$title, $description, $event_date, $event_time, $price, $max_tickets, $image_path, $id]);
    echo json_encode(['success' => true, 'message' => 'Мероприятие обновлено']);
    exit;
}
if ($action === 'delete_event') {
    $id = (int)$_POST['id'];
    $stmt = $pdo->prepare("DELETE FROM events WHERE id = ?");
    $stmt->execute([$id]);
    echo json_encode(['success' => true, 'message' => 'Мероприятие удалено']);
    exit;
}

// ---- Управление новостями (CRUD) ----
if ($action === 'get_news') {
    $stmt = $pdo->query("SELECT * FROM news ORDER BY published_at DESC");
    echo json_encode(['success' => true, 'news' => $stmt->fetchAll()]);
    exit;
}
if ($action === 'add_news') {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $image_path = trim($_POST['image_path'] ?? '');
    $published_at = $_POST['published_at'] ?? date('Y-m-d H:i:s');
    if (empty($title) || empty($content)) {
        echo json_encode(['success' => false, 'message' => 'Заполните заголовок и текст новости']);
        exit;
    }
    $stmt = $pdo->prepare("INSERT INTO news (title, content, image_path, published_at) VALUES (?, ?, ?, ?)");
    $stmt->execute([$title, $content, $image_path, $published_at]);
    echo json_encode(['success' => true, 'message' => 'Новость добавлена']);
    exit;
}
if ($action === 'update_news') {
    $id = (int)$_POST['id'];
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $image_path = trim($_POST['image_path'] ?? '');
    $published_at = $_POST['published_at'] ?? date('Y-m-d H:i:s');
    $stmt = $pdo->prepare("UPDATE news SET title=?, content=?, image_path=?, published_at=? WHERE id=?");
    $stmt->execute([$title, $content, $image_path, $published_at, $id]);
    echo json_encode(['success' => true, 'message' => 'Новость обновлена']);
    exit;
}
if ($action === 'delete_news') {
    $id = (int)$_POST['id'];
    $stmt = $pdo->prepare("DELETE FROM news WHERE id = ?");
    $stmt->execute([$id]);
    echo json_encode(['success' => true, 'message' => 'Новость удалена']);
    exit;
}

echo json_encode(['success' => false, 'message' => 'Неизвестное действие']);
exit;
?>