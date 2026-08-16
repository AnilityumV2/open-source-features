<?php
require_once 'includes/config.php';
header('Content-Type: application/json; charset=utf-8');

if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Giriş yapmalısınız.']);
    exit;
}

$userId = (int)$_SESSION['user_id'];
$action = $_POST['action'] ?? '';

function uniqueListSlug($pdo, $userId, $name, $ignoreId = 0) {
    $base = slugify($name);
    if ($base === '') $base = 'liste';
    $slug = $base;
    $i = 2;
    while (true) {
        $st = $pdo->prepare("SELECT id FROM user_lists WHERE user_id = ? AND slug = ? AND id != ?");
        $st->execute([$userId, $slug, $ignoreId]);
        if (!$st->fetch()) return $slug;
        $slug = $base . '-' . $i;
        $i++;
    }
}

try {
    switch ($action) {

        case 'create_list': {
            $name = trim($_POST['name'] ?? '');
            $desc = trim($_POST['description'] ?? '');
            $isPublic = !empty($_POST['is_public']) ? 1 : 0;

            if ($name === '') {
                echo json_encode(['success' => false, 'error' => 'Liste adı boş olamaz.']);
                exit;
            }
            if (mb_strlen($name) > 150) $name = mb_substr($name, 0, 150);

            $cntStmt = $pdo->prepare("SELECT COUNT(*) FROM user_lists WHERE user_id = ?");
            $cntStmt->execute([$userId]);
            if ($cntStmt->fetchColumn() >= 50) {
                echo json_encode(['success' => false, 'error' => 'En fazla 50 liste oluşturabilirsin.']);
                exit;
            }

            $slug = uniqueListSlug($pdo, $userId, $name);
            $token = bin2hex(random_bytes(8));

            $stmt = $pdo->prepare("INSERT INTO user_lists (user_id, title, slug, description, is_public, share_token) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$userId, $name, $slug, $desc !== '' ? $desc : null, $isPublic, $token]);
            $listId = $pdo->lastInsertId();

            echo json_encode([
                'success' => true,
                'list' => [
                    'id' => $listId,
                    'name' => $name,
                    'slug' => $slug,
                    'is_public' => $isPublic,
                    'url' => SITE_URL . '/liste.php?id=' . $listId . '&slug=' . $slug,
                ],
            ]);
            break;
        }

        case 'update_list': {
            $listId = (int)($_POST['list_id'] ?? 0);
            $name = trim($_POST['name'] ?? '');
            $desc = trim($_POST['description'] ?? '');

            $owns = $pdo->prepare("SELECT id, slug FROM user_lists WHERE id = ? AND user_id = ?");
            $owns->execute([$listId, $userId]);
            $row = $owns->fetch();
            if (!$row) { echo json_encode(['success' => false, 'error' => 'Liste bulunamadı.']); exit; }

            if ($name === '') { echo json_encode(['success' => false, 'error' => 'Liste adı boş olamaz.']); exit; }
            if (mb_strlen($name) > 150) $name = mb_substr($name, 0, 150);

            $slug = uniqueListSlug($pdo, $userId, $name, $listId);

            $stmt = $pdo->prepare("UPDATE user_lists SET title = ?, slug = ?, description = ? WHERE id = ? AND user_id = ?");
            $stmt->execute([$name, $slug, $desc !== '' ? $desc : null, $listId, $userId]);

            echo json_encode(['success' => true, 'slug' => $slug]);
            break;
        }

        case 'toggle_public': {
            $listId = (int)($_POST['list_id'] ?? 0);
            $owns = $pdo->prepare("SELECT is_public FROM user_lists WHERE id = ? AND user_id = ?");
            $owns->execute([$listId, $userId]);
            $row = $owns->fetch();
            if (!$row) { echo json_encode(['success' => false, 'error' => 'Liste bulunamadı.']); exit; }

            $new = $row['is_public'] ? 0 : 1;
            $stmt = $pdo->prepare("UPDATE user_lists SET is_public = ? WHERE id = ? AND user_id = ?");
            $stmt->execute([$new, $listId, $userId]);

            echo json_encode(['success' => true, 'is_public' => $new]);
            break;
        }

        case 'delete_list': {
            $listId = (int)($_POST['list_id'] ?? 0);
            $stmt = $pdo->prepare("DELETE FROM user_lists WHERE id = ? AND user_id = ?");
            $stmt->execute([$listId, $userId]);
            echo json_encode(['success' => $stmt->rowCount() > 0]);
            break;
        }

        case 'add_item': {
            $listId = (int)($_POST['list_id'] ?? 0);
            $animeId = (int)($_POST['anime_id'] ?? 0);

            $owns = $pdo->prepare("SELECT id FROM user_lists WHERE id = ? AND user_id = ?");
            $owns->execute([$listId, $userId]);
            if (!$owns->fetch()) { echo json_encode(['success' => false, 'error' => 'Liste bulunamadı.']); exit; }

            $animeCheck = $pdo->prepare("SELECT id FROM animes WHERE id = ?");
            $animeCheck->execute([$animeId]);
            if (!$animeCheck->fetch()) { echo json_encode(['success' => false, 'error' => 'Anime bulunamadı.']); exit; }

            $maxOrd = $pdo->prepare("SELECT COALESCE(MAX(sort_order),0) FROM user_list_items WHERE list_id = ?");
            $maxOrd->execute([$listId]);
            $nextOrd = (int)$maxOrd->fetchColumn() + 1;

            $stmt = $pdo->prepare("INSERT IGNORE INTO user_list_items (list_id, anime_id, sort_order) VALUES (?, ?, ?)");
            $stmt->execute([$listId, $animeId, $nextOrd]);

            echo json_encode(['success' => true, 'already' => $stmt->rowCount() === 0]);
            break;
        }

        case 'remove_item': {
            $listId = (int)($_POST['list_id'] ?? 0);
            $animeId = (int)($_POST['anime_id'] ?? 0);

            $owns = $pdo->prepare("SELECT id FROM user_lists WHERE id = ? AND user_id = ?");
            $owns->execute([$listId, $userId]);
            if (!$owns->fetch()) { echo json_encode(['success' => false, 'error' => 'Liste bulunamadı.']); exit; }

            $stmt = $pdo->prepare("DELETE FROM user_list_items WHERE list_id = ? AND anime_id = ?");
            $stmt->execute([$listId, $animeId]);
            echo json_encode(['success' => true]);
            break;
        }

        case 'my_lists': {
            $stmt = $pdo->prepare("SELECT id, title AS name, is_public FROM user_lists WHERE user_id = ? ORDER BY created_at DESC");
            $stmt->execute([$userId]);
            echo json_encode(['success' => true, 'lists' => $stmt->fetchAll()]);
            break;
        }

        default:
            echo json_encode(['success' => false, 'error' => 'Geçersiz işlem.']);
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage(),
        'line' => $e->getLine(),
    ]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage(),
        'line' => $e->getLine(),
    ]);
}