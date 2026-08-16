<?php
require_once 'includes/config.php';

$tab = $_GET['t'] ?? 'points';
$validTabs = ['points', 'comments', 'uploads', 'level'];
if (!in_array($tab, $validTabs)) $tab = 'points';

$users = [];
try {
    if ($tab === 'points') {
        $stmt = $pdo->query("SELECT id, username, avatar, points, is_premium, is_admin, equipped_name_effect, equipped_name_plate, created_at FROM users WHERE is_banned = 0 OR is_banned IS NULL ORDER BY points DESC LIMIT 100");
    } elseif ($tab === 'comments') {
        $stmt = $pdo->query("SELECT u.id, u.username, u.avatar, u.points, u.is_premium, u.is_admin, u.equipped_name_effect, u.equipped_name_plate, u.created_at, COUNT(c.id) as cnt FROM users u LEFT JOIN comments c ON c.user_id = u.id WHERE u.is_banned = 0 OR u.is_banned IS NULL GROUP BY u.id ORDER BY cnt DESC LIMIT 100");
    } elseif ($tab === 'uploads') {
        $stmt = $pdo->query("SELECT u.id, u.username, u.avatar, u.points, u.is_premium, u.is_admin, u.equipped_name_effect, u.equipped_name_plate, u.created_at, COUNT(e.id) as cnt FROM users u LEFT JOIN episodes e ON e.uploaded_by = u.id WHERE u.is_banned = 0 OR u.is_banned IS NULL GROUP BY u.id HAVING cnt > 0 ORDER BY cnt DESC LIMIT 100");
    } else {
        $stmt = $pdo->query("SELECT id, username, avatar, points, is_premium, is_admin, equipped_name_effect, equipped_name_plate, created_at FROM users WHERE is_banned = 0 OR is_banned IS NULL ORDER BY points DESC LIMIT 100");
    }
    $users = $stmt->fetchAll();
} catch(PDOException $e) {}

$pageTitle = 'Liderler Tablosu';
include 'includes/header.php';
?>

<style>
.lb-page { max-width: 900px; margin: 0 auto; padding: 28px 20px 60px; }

/* Header */
.lb-hero {
    text-align: center;
    margin-bottom: 24px;
}
.lb-hero h1 {
    font-family: var(--font-d);
    font-size: clamp(2rem, 5vw, 2.8rem);
    letter-spacing: 1px;
    color: var(--text);
    margin-bottom: 6px;
}
.lb-hero p { font-size: 0.84rem; color: var(--text-3); }

/* Tabs */
.lb-tabs {
    display: flex;
    gap: 6px;
    margin-bottom: 20px;
    overflow-x: auto;
    padding-bottom: 4px;
    -webkit-overflow-scrolling: touch;
    justify-content: center;
    flex-wrap: wrap;
}
.lb-tab {
    padding: 8px 18px;
    border-radius: 99px;
    font-size: 0.78rem;
    font-weight: 700;
    border: 1px solid var(--border);
    background: var(--bg2);
    color: var(--text-3);
    text-decoration: none;
    transition: var(--t);
    white-space: nowrap;
    display: flex;
    align-items: center;
    gap: 6px;
}
.lb-tab:hover { border-color: var(--border-2); color: var(--text-2); }
.lb-tab.active {
    background: linear-gradient(135deg, var(--accent), var(--accent-2));
    color: #fff;
    border-color: transparent;
}

/* Top 3 podium */
.lb-podium {
    display: grid;
    grid-template-columns: 1fr 1.2fr 1fr;
    gap: 14px;
    margin-bottom: 28px;
    align-items: end;
}
.lb-podium-item {
    background: var(--bg2);
    border: 1px solid var(--border);
    border-radius: var(--r-lg);
    padding: 18px 12px;
    text-align: center;
    position: relative;
    transition: var(--t);
}
.lb-podium-item:hover { transform: translateY(-4px); }
.lb-podium-item.gold { border-color: rgba(250,204,21,0.4); background: linear-gradient(180deg, rgba(250,204,21,0.05), var(--bg2)); }
.lb-podium-item.silver { border-color: rgba(203,213,225,0.3); background: linear-gradient(180deg, rgba(203,213,225,0.04), var(--bg2)); }
.lb-podium-item.bronze { border-color: rgba(180,83,9,0.4); background: linear-gradient(180deg, rgba(180,83,9,0.04), var(--bg2)); }

.lb-podium-rank {
    font-family: var(--font-d);
    font-size: 1.6rem;
    margin-bottom: 8px;
}
.lb-podium-rank.gold { color: #facc15; }
.lb-podium-rank.silver { color: #cbd5e1; }
.lb-podium-rank.bronze { color: #b45309; }

.lb-podium-avatar {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    object-fit: cover;
    margin: 0 auto 10px;
    display: block;
    border: 3px solid var(--border-2);
}
.lb-podium-item.gold .lb-podium-avatar { border-color: #facc15; box-shadow: 0 0 18px rgba(250,204,21,0.3); }
.lb-podium-item.silver .lb-podium-avatar { border-color: #cbd5e1; }
.lb-podium-item.bronze .lb-podium-avatar { border-color: #b45309; }

.lb-podium-name {
    font-size: 0.88rem;
    font-weight: 700;
    color: var(--text);
    margin-bottom: 4px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.lb-podium-score {
    font-size: 0.78rem;
    color: var(--yellow);
    font-weight: 700;
}

/* List */
.lb-list {
    background: var(--bg2);
    border: 1px solid var(--border);
    border-radius: var(--r-lg);
    overflow: hidden;
}
.lb-row {
    display: flex;
    align-items: center;
    padding: 12px 16px;
    border-bottom: 1px solid rgba(255,255,255,0.04);
    transition: var(--t);
    text-decoration: none;
    gap: 12px;
}
.lb-row:hover { background: rgba(255,255,255,0.02); }
.lb-row:last-child { border-bottom: none; }
.lb-row-rank {
    font-family: var(--font-d);
    font-size: 1rem;
    color: var(--text-3);
    min-width: 36px;
    text-align: center;
}
.lb-row-avatar {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    object-fit: cover;
    flex-shrink: 0;
    border: 2px solid var(--border);
}
.lb-row-info { flex: 1; min-width: 0; }
.lb-row-name {
    font-size: 0.88rem;
    font-weight: 700;
    color: var(--text);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    display: flex;
    align-items: center;
    gap: 6px;
}
.lb-row-meta {
    font-size: 0.7rem;
    color: var(--text-3);
}
.lb-row-score {
    font-size: 0.85rem;
    font-weight: 700;
    color: var(--yellow);
    display: flex;
    align-items: center;
    gap: 4px;
}
.lb-row-score i { font-size: 0.72rem; }
.lb-badge {
    font-size: 0.55rem;
    padding: 1px 6px;
    border-radius: 4px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}
.lb-badge-premium { background: linear-gradient(135deg, #f59e0b, #f97316); color: #000; }
.lb-badge-admin { background: rgba(248,113,113,0.15); color: var(--red); border: 1px solid rgba(248,113,113,0.25); }

/* Name effects (mini) */
.lb-row-name .ne-flame, .lb-podium-name .ne-flame { background:linear-gradient(to top,#ff4500,#ff8c00,#ffd700,#ff4500);background-size:100% 300%;-webkit-background-clip:text;-webkit-text-fill-color:transparent;animation:neFlame 1.5s ease infinite }
.lb-row-name .ne-rainbow, .lb-podium-name .ne-rainbow { background:linear-gradient(90deg,#ff0000,#ff8800,#ffff00,#00ff00,#0088ff,#8800ff,#ff0088,#ff0000);background-size:400% 100%;-webkit-background-clip:text;-webkit-text-fill-color:transparent;animation:neRainbow 3s linear infinite }
.lb-row-name .ne-neon, .lb-podium-name .ne-neon { color:#00ffff;text-shadow:0 0 4px #00ffff,0 0 8px #00ccff }
.lb-row-name .ne-gold, .lb-podium-name .ne-gold { background:linear-gradient(135deg,#b8860b,#ffd700,#daa520,#ffd700,#b8860b);background-size:300% 100%;-webkit-background-clip:text;-webkit-text-fill-color:transparent;animation:neGold 3s ease infinite }
.lb-row-name .ne-purple_flame, .lb-podium-name .ne-purple_flame { background:linear-gradient(to top,#8b5cf6,#d946ef,#f0abfc,#8b5cf6);background-size:100% 300%;-webkit-background-clip:text;-webkit-text-fill-color:transparent;animation:neFlame 1.5s ease infinite }
@keyframes neFlame{0%,100%{background-position:0% 100%}50%{background-position:0% 0%}}
@keyframes neRainbow{0%{background-position:0% 50%}100%{background-position:400% 50%}}
@keyframes neGold{0%,100%{background-position:0% 50%}50%{background-position:100% 50%}}

@media (max-width:600px) {
    .lb-podium { grid-template-columns: 1fr; }
    .lb-podium-item { padding: 14px 10px; }
    .lb-podium-avatar { width: 56px; height: 56px; }
    .lb-row { padding: 10px 12px; gap: 10px; }
    .lb-row-rank { min-width: 26px; font-size: 0.85rem; }
    .lb-row-avatar { width: 34px; height: 34px; }
    .lb-row-name { font-size: 0.82rem; }
}
</style>

<div class="lb-page">
    <div class="lb-hero">
        <h1>🏆 Liderler Tablosu</h1>
        <p>Topluluğun en aktif ve değerli üyeleri</p>
    </div>

    <div class="lb-tabs">
        <a href="?t=points" class="lb-tab <?= $tab==='points'?'active':'' ?>"><i class="fas fa-coins"></i> Puan</a>
        <a href="?t=comments" class="lb-tab <?= $tab==='comments'?'active':'' ?>"><i class="fas fa-comments"></i> Yorum</a>
        <a href="?t=uploads" class="lb-tab <?= $tab==='uploads'?'active':'' ?>"><i class="fas fa-upload"></i> Yükleyici</a>
    </div>

    <?php
    $scoreField = $tab === 'points' ? 'points' : 'cnt';
    $scoreLabel = $tab === 'points' ? 'puan' : ($tab === 'comments' ? 'yorum' : 'bölüm');

    $top3 = array_slice($users, 0, 3);
    $rest = array_slice($users, 3);
    ?>

    <?php if (count($top3) >= 3): ?>
    <!-- Podium (Top 3) -->
    <div class="lb-podium">
        <!-- 2. -->
        <a href="profil.php?id=<?= $top3[1]['id'] ?>" class="lb-podium-item silver" style="text-decoration:none;">
            <div class="lb-podium-rank silver">2</div>
            <img src="<?= sanitize(mediaUrl($top3[1]['avatar'] ?: 'default.png', 'avatar')) ?>" class="lb-podium-avatar" onerror="this.src='<?= SITE_URL ?>/assets/img/avatars/default.png'">
            <div class="lb-podium-name <?= !empty($top3[1]['equipped_name_effect']) ? 'ne-'.sanitize($top3[1]['equipped_name_effect']) : '' ?>"><?= sanitize($top3[1]['username']) ?></div>
            <div class="lb-podium-score"><i class="fas fa-coins"></i> <?= number_format((int)$top3[1][$scoreField]) ?></div>
        </a>
        <!-- 1. -->
        <a href="profil.php?id=<?= $top3[0]['id'] ?>" class="lb-podium-item gold" style="text-decoration:none;">
            <div class="lb-podium-rank gold">👑 1</div>
            <img src="<?= sanitize(mediaUrl($top3[0]['avatar'] ?: 'default.png', 'avatar')) ?>" class="lb-podium-avatar" onerror="this.src='<?= SITE_URL ?>/assets/img/avatars/default.png'">
            <div class="lb-podium-name <?= !empty($top3[0]['equipped_name_effect']) ? 'ne-'.sanitize($top3[0]['equipped_name_effect']) : '' ?>"><?= sanitize($top3[0]['username']) ?></div>
            <div class="lb-podium-score"><i class="fas fa-coins"></i> <?= number_format((int)$top3[0][$scoreField]) ?></div>
        </a>
        <!-- 3. -->
        <a href="profil.php?id=<?= $top3[2]['id'] ?>" class="lb-podium-item bronze" style="text-decoration:none;">
            <div class="lb-podium-rank bronze">3</div>
            <img src="<?= sanitize(mediaUrl($top3[2]['avatar'] ?: 'default.png', 'avatar')) ?>" class="lb-podium-avatar" onerror="this.src='<?= SITE_URL ?>/assets/img/avatars/default.png'">
            <div class="lb-podium-name <?= !empty($top3[2]['equipped_name_effect']) ? 'ne-'.sanitize($top3[2]['equipped_name_effect']) : '' ?>"><?= sanitize($top3[2]['username']) ?></div>
            <div class="lb-podium-score"><i class="fas fa-coins"></i> <?= number_format((int)$top3[2][$scoreField]) ?></div>
        </a>
    </div>
    <?php endif; ?>

    <!-- List (4-100) -->
    <div class="lb-list">
        <?php foreach ($rest as $i => $u): $rank = $i + 4; ?>
        <a href="profil.php?id=<?= $u['id'] ?>" class="lb-row">
            <div class="lb-row-rank">#<?= $rank ?></div>
            <img src="<?= sanitize(mediaUrl($u['avatar'] ?: 'default.png', 'avatar')) ?>" class="lb-row-avatar" onerror="this.src='<?= SITE_URL ?>/assets/img/avatars/default.png'">
            <div class="lb-row-info">
                <div class="lb-row-name">
                    <span class="<?= !empty($u['equipped_name_effect']) ? 'ne-'.sanitize($u['equipped_name_effect']) : '' ?>"><?= sanitize($u['username']) ?></span>
                    <?php if (!empty($u['is_premium'])): ?><span class="lb-badge lb-badge-premium">★ Premium</span><?php endif; ?>
                    <?php if (!empty($u['is_admin'])): ?><span class="lb-badge lb-badge-admin">Admin</span><?php endif; ?>
                </div>
                <div class="lb-row-meta">Üye: <?= date('M Y', strtotime($u['created_at'])) ?></div>
            </div>
            <div class="lb-row-score">
                <i class="fas fa-coins"></i>
                <?= number_format((int)$u[$scoreField]) ?>
            </div>
        </a>
        <?php endforeach; ?>

        <?php if (empty($users)): ?>
        <div style="text-align:center;padding:40px;color:var(--text-3);">
            <i class="fas fa-trophy" style="font-size:2rem;opacity:0.3;display:block;margin-bottom:10px;"></i>
            Henüz veri yok.
        </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
