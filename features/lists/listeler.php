<?php
require_once 'includes/config.php';

$page    = max(1, (int)($_GET['sayfa'] ?? 1));
$perPage = 24;
$offset  = ($page - 1) * $perPage;
$q       = trim((string)($_GET['q'] ?? ''));

/* ---------------------------------------------------------
   HATA FIX: user_lists tablosundaki başlık sütununu tespit et
   (name / title / list_name — hangisi varsa o kullanılır)
--------------------------------------------------------- */
$listCols = $pdo->query("SHOW COLUMNS FROM user_lists")->fetchAll(PDO::FETCH_COLUMN);
$nameCol  = null;
foreach (['name', 'title', 'list_name'] as $c) {
    if (in_array($c, $listCols, true)) { $nameCol = $c; break; }
}

$where  = "l.is_public = 1";
$params = [];
if ($q !== '') {
    $where   .= " AND l." . ($nameCol ?? 'slug') . " LIKE ?";
    $params[] = "%$q%";
}

$totalStmt = $pdo->prepare("SELECT COUNT(*) FROM user_lists l WHERE $where");
$totalStmt->execute($params);
$total      = (int)$totalStmt->fetchColumn();
$totalPages = max(1, (int)ceil($total / $perPage));

$sql = "
    SELECT l.*, u.username, u.avatar,
      (SELECT COUNT(*) FROM user_list_items i WHERE i.list_id = l.id) AS item_count,
      (SELECT a.cover_image FROM user_list_items i2 JOIN animes a ON a.id = i2.anime_id
         WHERE i2.list_id = l.id ORDER BY i2.sort_order ASC LIMIT 1) AS cover_image
    FROM user_lists l
    JOIN users u ON u.id = l.user_id
    WHERE $where
    ORDER BY l.updated_at DESC
    LIMIT $perPage OFFSET $offset
";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$lists = $stmt->fetchAll();

$pageTitle = 'Listeler';
include 'includes/header.php';
?>
<style>
/* =============================================
   SİYAH & MAVİ TEMA — kesfet.php ile uyumlu
============================================= */
.cr-theme {
    --bg:      #04070c;
    --panel:   #0a1220;
    --border:  #132649;
    --accent:  #2f7df6;
    --accent2: #00a2ff;
    --text:    #e8f1ff;
    --muted:   #8ba3c7;

    background:
        radial-gradient(1100px 480px at 50% -120px, rgba(47,125,246,.14), transparent),
        var(--bg);
    color: var(--text);
    font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
    min-height: 100vh;
    padding: 2rem 0;
}
.cr-container { max-width: 1200px; margin: 0 auto; padding: 0 1rem; }

/* ---------- Başlık ---------- */
.cr-header {
    display: flex; justify-content: space-between; align-items: flex-end;
    flex-wrap: wrap; gap: 1rem;
    border-bottom: 1px solid var(--border);
    padding-bottom: 1rem; margin-bottom: 2rem;
}
.cr-header h1 { font-size: 2.2rem; font-weight: 700; margin: 0; color: #fff; }
.cr-header h1 em { color: var(--accent2); font-style: normal; }
.cr-header p { color: var(--muted); margin: .5rem 0 0; font-size: .95rem; }

/* ---------- Arama ---------- */
.search-box {
    background: var(--panel); border: 1px solid var(--border);
    border-radius: 10px; padding: .65rem 1rem; color: #fff;
    min-width: 260px; outline: none; font-size: .95rem;
    transition: border-color .2s, box-shadow .2s;
}
.search-box:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(47,125,246,.18); }
.search-box::placeholder { color: #5f7ba6; }

/* ---------- Liste Kartları ---------- */
.list-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 1.5rem; }
.list-card {
    background: var(--panel); border: 1px solid var(--border);
    border-radius: 12px; overflow: hidden; text-decoration: none;
    color: #fff; display: block;
    box-shadow: 0 6px 18px rgba(0,0,0,.45);
    transition: transform .25s, border-color .25s, box-shadow .25s;
}
.list-card:hover {
    transform: translateY(-5px);
    border-color: var(--accent);
    box-shadow: 0 10px 28px rgba(47,125,246,.28);
    color: #fff;
}
.list-cover {
    aspect-ratio: 16/9; background: #0a1220 center/cover no-repeat; position: relative;
}
.list-cover::after {
    content: ""; position: absolute; inset: 0;
    background: linear-gradient(to top, rgba(4,7,12,.65), transparent 60%);
}
.list-body { padding: 1rem; }
.list-name { font-weight: 700; font-size: 1.05rem; margin-bottom: .5rem; transition: color .2s; }
.list-card:hover .list-name { color: #7cc4ff; }
.list-owner { display: flex; align-items: center; gap: .45rem; color: var(--muted); font-size: .82rem; margin-bottom: .45rem; }
.list-owner img { width: 22px; height: 22px; border-radius: 50%; object-fit: cover; border: 1px solid var(--border); }
.list-owner i { color: var(--accent); font-size: 1.1rem; }
.list-meta { color: #5f7ba6; font-size: .8rem; }

/* ---------- Sayfalama ---------- */
.pagination { display: flex; justify-content: center; flex-wrap: wrap; gap: .5rem; margin-top: 2.5rem; }
.pagination a {
    background: var(--panel); border: 1px solid var(--border); color: #cfe4ff;
    padding: .5rem .9rem; border-radius: 8px; text-decoration: none;
    font-size: .85rem; transition: .2s;
}
.pagination a:hover { border-color: var(--accent); color: var(--accent2); }
.pagination a.active {
    background: linear-gradient(90deg, #1d4ed8, var(--accent2));
    color: #fff; border-color: transparent; font-weight: bold;
}

/* ---------- Boş Durum ---------- */
.cr-empty { text-align: center; padding: 5rem 1rem; color: var(--muted); }
.cr-empty i { font-size: 3rem; margin-bottom: 1rem; color: #1d4ed8; }
.cr-empty h3 { color: #fff; margin-bottom: .5rem; }
.cr-empty .btn {
    display: inline-block; margin-top: 1rem;
    background: linear-gradient(90deg, #1d4ed8, var(--accent2));
    color: #fff; padding: .6rem 1.4rem; border-radius: 10px;
    text-decoration: none; font-weight: 600; transition: .2s;
}
.cr-empty .btn:hover { box-shadow: 0 4px 18px rgba(0,162,255,.4); transform: translateY(-2px); }

/* ---------- Mobil ---------- */
@media (max-width: 768px) {
    .cr-theme { padding: 1.25rem 0; }
    .cr-container { padding: 0 .85rem; }
    .cr-header { flex-direction: column; align-items: flex-start; gap: .6rem; }
    .cr-header h1 { font-size: 1.6rem; }
    .search-box { min-width: 0; width: 100%; }
    .list-grid { grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 1.1rem; }
}
@media (max-width: 480px) {
    .list-grid { grid-template-columns: 1fr; }
}
</style>

<div class="cr-theme">
<div class="cr-container">

    <div class="cr-header">
        <div>
            <h1>Anime <em>Listeler</em></h1>
            <p>Topluluğun herkese açık yaptığı anime listelerini keşfet.</p>
        </div>
        <form method="get">
            <input class="search-box" type="text" name="q" placeholder="Liste ara..." value="<?= sanitize($q) ?>">
        </form>
    </div>

    <?php if (!empty($lists)): ?>
        <div class="list-grid">
            <?php foreach ($lists as $l): ?>
                <?php
                    /* HATA FIX: eksik / null alan güvenliği */
                    $listName = ($nameCol !== null && isset($l[$nameCol]) && $l[$nameCol] !== '')
                              ? $l[$nameCol]
                              : (($l['slug'] ?? '') !== '' ? $l['slug'] : 'İsimsiz Liste');
                    $avatar = (string)($l['avatar'] ?? '');
                    $cover  = (string)($l['cover_image'] ?? '');
                ?>
                <a class="list-card" href="liste.php?id=<?= (int)$l['id'] ?>&slug=<?= sanitize((string)($l['slug'] ?? '')) ?>">
                    <div class="list-cover" style="background-image:url('<?= sanitize(mediaUrl($cover !== '' ? $cover : 'assets/img/placeholder.jpg', 'cover')) ?>')"></div>
                    <div class="list-body">
                        <div class="list-name"><?= sanitize($listName) ?></div>
                        <div class="list-owner">
                            <?php if ($avatar !== ''): ?>
                                <img src="<?= sanitize(mediaUrl($avatar, 'avatar')) ?>" alt="">
                            <?php else: ?>
                                <i class="fas fa-user-circle"></i>
                            <?php endif; ?>
                            <?= sanitize((string)($l['username'] ?? '')) ?>
                        </div>
                        <div class="list-meta"><?= (int)($l['item_count'] ?? 0) ?> anime · <?= timeAgo((string)($l['updated_at'] ?? '')) ?></div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>

        <?php if ($totalPages > 1): ?>
            <div class="pagination">
                <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                    <a href="?sayfa=<?= $p ?><?= $q !== '' ? '&q=' . urlencode($q) : '' ?>"
                       class="<?= $p === $page ? 'active' : '' ?>"><?= $p ?></a>
                <?php endfor; ?>
            </div>
        <?php endif; ?>

    <?php else: ?>
        <div class="cr-empty">
            <i class="fas fa-list"></i>
            <h3>Henüz herkese açık liste yok</h3>
            <p>İlk listeyi sen oluşturup paylaşabilirsin.</p>
            <?php if (isLoggedIn()): ?>
                <a class="btn" href="listelerim.php">Liste Oluştur</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>

</div>
</div>
<?php include 'includes/footer.php'; ?>