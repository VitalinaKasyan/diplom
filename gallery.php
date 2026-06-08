<?php
require_once 'config.php';

$action = $_GET['action'] ?? '';

if ($action === 'get') {
    try {
        $stmt = $pdo->query("SELECT id, image_path, caption, category FROM gallery ORDER BY id DESC");
        $gallery = $stmt->fetchAll();
        
        foreach ($gallery as &$item) {
            $item['image_url'] = 'assets/uploads/' . $item['image_path'];
        }
        
        echo json_encode(['success' => true, 'gallery' => $gallery]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}
?>