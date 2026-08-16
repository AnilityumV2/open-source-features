<?php
/**
 * İsim Plakası (Nameplate) Dosya Sunma Scripti
 * WebM, MP4, PNG, JPG gibi dosyaları serve eder
 */

// MIME types
$mimeTypes = [
    'webm' => 'video/webm',
    'mp4' => 'video/mp4',
    'ogg' => 'video/ogg',
    'ogv' => 'video/ogg',
    'png' => 'image/png',
    'jpg' => 'image/jpeg',
    'jpeg' => 'image/jpeg',
    'gif' => 'image/gif',
    'webp' => 'image/webp',
];

// Parametre al
$file = isset($_GET['f']) ? basename($_GET['f']) : '';

if (!$file) {
    http_response_code(400);
    echo 'Dosya parametresi gerekli';
    exit;
}

// Güvenlik: sadece alfanumerik + bazı karakterler izin ver
if (!preg_match('/^[a-zA-Z0-9._\-]+$/', $file)) {
    http_response_code(400);
    echo 'Geçersiz dosya adı';
    exit;
}

// Uzantıyı al ve MIME type'ı belirle
$ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
if (!isset($mimeTypes[$ext])) {
    http_response_code(415);
    echo 'Desteklenmeyen dosya türü';
    exit;
}

// Dosya yolu (uploads/market/name_plates/ klasörüne bakacak şekilde ayarla)
$baseDirs = [
    'uploads/market/name_plates/',
    'uploads/market/nameplates/',
    'uploads/nameplate/',
    'uploads/nameplates/',
];

$filePath = null;
foreach ($baseDirs as $dir) {
    $testPath = __DIR__ . '/' . $dir . $file;
    if (file_exists($testPath) && is_file($testPath)) {
        $filePath = $testPath;
        break;
    }
}

if (!$filePath) {
    http_response_code(404);
    echo 'Dosya bulunamadı';
    exit;
}

// CORS başlıkları ekle (video tag'ının crossorigin="anonymous" çalışması için)
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, HEAD, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Range');
header('Access-Control-Expose-Headers: Content-Length, Content-Range');

// OPTIONS isteğine cevap ver
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Content-Type başlığı
header('Content-Type: ' . $mimeTypes[$ext]);
header('Content-Length: ' . filesize($filePath));

// Cache kontrolü (1 saat cache, ancak her zaman sunucudan doğrula)
header('Cache-Control: public, max-age=3600, must-revalidate');
header('ETag: "' . md5_file($filePath) . '"');
header('Last-Modified: ' . gmdate('r', filemtime($filePath)));

// Range request desteği (video scrubbing için gerekli)
if (isset($_SERVER['HTTP_RANGE'])) {
    if (preg_match('/bytes=(\d+)-(\d*)/', $_SERVER['HTTP_RANGE'], $matches)) {
        $start = intval($matches[1]);
        $end = $matches[2] !== '' ? intval($matches[2]) : filesize($filePath) - 1;
        
        if ($start >= 0 && $end >= $start && $end < filesize($filePath)) {
            http_response_code(206);
            header('Content-Range: bytes ' . $start . '-' . $end . '/' . filesize($filePath));
            header('Content-Length: ' . ($end - $start + 1));
            
            $fp = fopen($filePath, 'rb');
            fseek($fp, $start);
            echo fread($fp, $end - $start + 1);
            fclose($fp);
            exit;
        }
    }
}

// Dosyayı gönder
readfile($filePath);
exit;
?>
