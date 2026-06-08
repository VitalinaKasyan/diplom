<?php
require_once 'config.php';

try {
    $stmt = $pdo->query("SELECT id, title, content, image_path, published_at FROM news ORDER BY published_at DESC LIMIT 6");
    $news = $stmt->fetchAll();
    
    foreach ($news as &$item) {
        $item['image_url'] = 'assets/uploads/' . $item['image_path'];
    }
    
    echo json_encode(['success' => true, 'news' => $news]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>