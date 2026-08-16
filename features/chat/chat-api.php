<?php
require_once 'includes/config.php';
ensure_schema();

$pdo = pdo_connect();
$currentUserId = get_current_user_id();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $payload = json_decode(file_get_contents('php://input'), true) ?: [];
    $action = $payload['action'] ?? '';

    if ($action === 'create_room') {
        $name = trim($payload['name'] ?? '');
        if ($name === '') {
            json_response(['ok' => false, 'error' => 'name_required']);
            exit;
        }
        $stmt = $pdo->prepare('INSERT INTO rooms (name) VALUES (:name)');
        $stmt->execute([':name' => $name]);
        json_response(['ok' => true, 'room_id' => (int)$pdo->lastInsertId()]);
        exit;
    }

    if ($action === 'send_room_message') {
        $roomId = (int)($payload['room_id'] ?? 0);
        $content = trim($payload['content'] ?? '');
        if ($roomId > 0 && $content !== '') {
            $stmt = $pdo->prepare('INSERT INTO room_messages (room_id, user_id, content) VALUES (:room_id, :user_id, :content)');
            $stmt->execute([':room_id' => $roomId, ':user_id' => $currentUserId, ':content' => $content]);
        }
        json_response(['ok' => true]);
        exit;
    }

    if ($action === 'create_dm') {
        $targetUserId = (int)($payload['user_id'] ?? 0);
        if ($targetUserId > 0 && $targetUserId !== $currentUserId) {
            $stmt = $pdo->prepare('SELECT id FROM dms WHERE (user_a = :a AND user_b = :b) OR (user_a = :b AND user_b = :a) LIMIT 1');
            $stmt->execute([':a' => $currentUserId, ':b' => $targetUserId]);
            $existing = $stmt->fetch();
            if (!$existing) {
                $stmt = $pdo->prepare('INSERT INTO dms (user_a, user_b) VALUES (:a, :b)');
                $stmt->execute([':a' => $currentUserId, ':b' => $targetUserId]);
                $dmId = (int)$pdo->lastInsertId();
            } else {
                $dmId = (int)$existing['id'];
            }
            json_response(['ok' => true, 'dm_id' => $dmId]);
            exit;
        }
    }

    if ($action === 'send_dm_message') {
        $dmId = (int)($payload['dm_id'] ?? 0);
        $content = trim($payload['content'] ?? '');
        if ($dmId > 0 && $content !== '') {
            $stmt = $pdo->prepare('INSERT INTO dm_messages (dm_id, sender_id, content) VALUES (:dm_id, :sender_id, :content)');
            $stmt->execute([':dm_id' => $dmId, ':sender_id' => $currentUserId, ':content' => $content]);
        }
        json_response(['ok' => true]);
        exit;
    }

    json_response(['ok' => false]);
    exit;
}

$action = $_GET['action'] ?? '';

if ($action === 'rooms') {
    $stmt = $pdo->query('SELECT r.id, r.name, (SELECT COUNT(*) FROM room_messages rm WHERE rm.room_id = r.id) AS message_count FROM rooms r ORDER BY r.id');
    json_response(['rooms' => $stmt->fetchAll()]);
    exit;
}

if ($action === 'room_messages') {
    $roomId = (int)($_GET['room_id'] ?? 0);
    $stmt = $pdo->prepare('SELECT rm.id, rm.content, rm.created_at, u.username FROM room_messages rm JOIN users u ON u.id = rm.user_id WHERE rm.room_id = :room_id ORDER BY rm.id ASC');
    $stmt->execute([':room_id' => $roomId]);
    json_response(['messages' => $stmt->fetchAll()]);
    exit;
}

if ($action === 'dms') {
    $stmt = $pdo->prepare('SELECT d.id, CASE WHEN d.user_a = :me THEN u2.username ELSE u1.username END AS title, (SELECT COUNT(*) FROM dm_messages dm WHERE dm.dm_id = d.id) AS message_count FROM dms d JOIN users u1 ON u1.id = d.user_a JOIN users u2 ON u2.id = d.user_b WHERE :me IN (d.user_a, d.user_b) ORDER BY d.id');
    $stmt->execute([':me' => $currentUserId]);
    json_response(['dms' => $stmt->fetchAll()]);
    exit;
}

if ($action === 'dm_messages') {
    $dmId = (int)($_GET['dm_id'] ?? 0);
    $stmt = $pdo->prepare('SELECT dm.id, dm.content, dm.created_at, u.username FROM dm_messages dm JOIN users u ON u.id = dm.sender_id WHERE dm.dm_id = :dm_id ORDER BY dm.id ASC');
    $stmt->execute([':dm_id' => $dmId]);
    json_response(['messages' => $stmt->fetchAll()]);
    exit;
}

if ($action === 'users') {
    $stmt = $pdo->query('SELECT id, username, status, status_text FROM users ORDER BY id');
    json_response(['users' => $stmt->fetchAll()]);
    exit;
}

json_response(['ok' => false, 'error' => 'unknown_action']);
