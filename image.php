<?php
require_once 'db.php';

$id = $_GET['id'] ?? 0;
$type = $_GET['type'] ?? 'event'; // event, news, gallery, about, hero

$tables = [
    'event' => ['table' => 'events', 'column' => 'image_path'],
    'news' => ['table' => 'news', 'column' => 'image_path'],
    'gallery' => ['table' => 'gallery', 'column' => 'image_path'],
    'about' => ['table' => 'settings', 'column' => 'about_image'],
    'hero' => ['table' => 'settings', 'column' => 'hero_image']
];

if (!isset($tables[$type])) {
    http_response_code(400);
    exit('Invalid type');
}

$config = $tables[$type];
$stmt = $pdo->prepare("SELECT {$config['column']} FROM {$config['table']} WHERE id = ?");
$stmt->execute([$id]);
$row = $stmt->fetch();

if (!$row || empty($row[$config['column']])) {
    // Возвращаем заглушку
    header('Content-Type: image/svg+xml');
    echo '<svg xmlns="http://www.w3.org/2000/svg" width="800" height="600"><rect fill="#12121d" width="800" height="600"/><text fill="#e63946" font-family="Arial" font-size="24" x="50%" y="50%" text-anchor="middle">Image not found</text></svg>';
    exit;
}

$filename = $row[$config['column']];
$filepath = __DIR__ . '/../assets/img/' . $filename;

if (!file_exists($filepath)) {
    // Файл не найден — возвращаем заглушку
    header('Content-Type: image/svg+xml');
    echo '<svg xmlns="http://www.w3.org/2000/svg" width="800" height="600"><rect fill="#12121d" width="800" height="600"/><text fill="#e63946" font-family="Arial" font-size="24" x="50%" y="50%" text-anchor="middle">File not found: ' . htmlspecialchars($filename) . '</text></svg>';
    exit;
}

// Определяем MIME-тип
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mimeType = finfo_file($finfo, $filepath);
finfo_close($finfo);

// Отдаём изображение с кэшированием
header('Content-Type: ' . $mimeType);
header('Content-Length: ' . filesize($filepath));
header('Cache-Control: public, max-age=86400');
header('Last-Modified: ' . gmdate('D, d M Y H:i:s', filemtime($filepath)) . ' GMT');
readfile($filepath);