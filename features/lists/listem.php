<?php
require_once 'includes/config.php';

if (!isLoggedIn()) redirect('/giris.php');

$activeTab = $_GET['tab'] ?? 'İzliyorum';
$validTabs = ['İzliyorum', 'Tamamladım', 'Bıraktım', 'Planlıyorum'];
if (!in_array($activeTab, $validTabs)) $activeTab = 'İzliyorum';

$stmt = $pdo->prepare("
    SELECT a.*, w.status as watch_status, w.created_at as added_at
    FROM watchlist w
    INNER JOIN animes a ON w.anime_id = a.id
    WHERE w.user_id = ? AND w.status = ?
    ORDER BY w.created_at DESC
");
$stmt->execute([$_SESSION['user_id'], $activeTab]);
$animes = $stmt->fetchAll();

$counts = [];
foreach ($validTabs as $tab) {
    $c = $pdo->prepare("SELECT COUNT(*) FROM watchlist WHERE user_id = ? AND status = ?");
    $c->execute([$_SESSION['user_id'], $tab]);
    $counts[$tab] = $c->fetchColumn();
}

$total = array_sum($counts);

$pageTitle = 'Listem';
include 'includes/header.php';
?>

<style>
/* Crunchyroll Tarzı Karanlık & Sade Tasarım */
.cr-theme {
    background-color: #000000;
    color: #ffffff;
    font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
    min-height: 100vh;
    padding: 2rem 0;
}
.cr-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 1rem;
}

/* Başlık Alanı */
.cr-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    margin-bottom: 2rem;
}
.cr-header h1 {
    font-size: 2.2rem;
    font-weight: 400;
    margin: 0;
    color: #fff;
}
.cr-header h1 em {
    color: #f47521;
    font-style: normal;
    font-weight: 700;
}
.cr-header p {
    color: #a0a0a0;
    margin: 0.5rem 0 0;
    font-size: 0.95rem;
}
.cr-count {
    font-size: 0.9rem;
    color: #a0a0a0;
}
.cr-count span {
    color: #f47521;
    font-weight: bold;
}

/* Liste Sekmeleri (Tabs) */
.cr-tabs {
    display: flex;
    gap: 0;
    border-bottom: 2px solid #222;
    margin-bottom: 2rem;
    overflow-x: auto;
    scrollbar-width: none;
}
.cr-tabs::-webkit-scrollbar {
    display: none;
}
.cr-tab {
    padding: 1rem 1.5rem;
    color: #a0a0a0;
    text-decoration: none;
    font-weight: 600;
    font-size: 0.95rem;
    border-bottom: 2px solid transparent;
    margin-bottom: -2px; /* Çizginin üstüne binmesi için */
    transition: all 0.2s;
    white-space: nowrap;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}
.cr-tab:hover {
    color: #fff;
}
.cr-tab.active {
    color: #f47521;
    border-bottom-color: #f47521;
}
.cr-tab span {
    background: #141519;
    padding: 0.1rem 0.5rem;
    border-radius: 10px;
    font-size: 0.75rem;
    color: #888;
}
.cr-tab.active span {
    background: rgba(244, 117, 33, 0.1);
    color: #f47521;
}

/* Anime Kartları */
.cr-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
    gap: 2rem 1rem;
}
.cr-card {
    text-decoration: none;
    color: #fff;
    display: flex;
    flex-direction: column;
    transition: transform 0.2s;
}
.cr-card:hover {
    transform: translateY(-4px);
}
.cr-card:hover .cr-card-title {
    color: #f47521;
}
.cr-card-img {
    aspect-ratio: 2/3;
    position: relative;
    overflow: hidden;
    background: #141519;
    border-radius: 2px;
}
.cr-card-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s;
}
.cr-card:hover .cr-card-img img {
    transform: scale(1.05);
}
.cr-badge-type {
    position: absolute;
    top: 0.5rem;
    left: 0.5rem;
    background: rgba(0,0,0,0.8);
    color: #fff;
    padding: 0.2rem 0.5rem;
    font-size: 0.7rem;
    font-weight: bold;
    border-left: 2px solid #f47521;
    z-index: 2;
}
.cr-rating-bar {
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    background: linear-gradient(to top, rgba(0,0,0,0.9) 0%, transparent 100%);
    padding: 1.5rem 0.5rem 0.5rem;
    color: #fff;
    font-size: 0.85rem;
    display: flex;
    align-items: center;
    gap: 0.3rem;
    z-index: 2;
}
.cr-rating-bar i {
    color: #f47521;
}

.cr-card-info {
    padding-top: 0.8rem;
}
.cr-card-title {
    font-weight: 600;
    font-size: 0.95rem;
    line-height: 1.3;
    margin-bottom: 0.3rem;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    transition: color 0.2s;
}
.cr-card-meta {
    display: flex;
    justify-content: space-between;
    font-size: 0.8rem;
    color: #888;
}

/* Boş Durum & Buton */
.cr-empty {
    text-align: center;
    padding: 5rem 1rem;
    color: #a0a0a0;
}
.cr-empty i.fa-bookmark {
    font-size: 3rem;
    margin-bottom: 1rem;
    color: #333;
}
.cr-empty h3 {
    color: #fff;
    margin-bottom: 0.5rem;
}
.cr-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    background: #f47521;
    color: #000;
    text-decoration: none;
    padding: 0.8rem 1.5rem;
    font-weight: bold;
    border-radius: 2px;
    transition: background 0.2s;
    margin-top: 1.5rem;
}
.cr-btn:hover {
    background: #e06515;
}
</style>

<div class="cr-theme">
    <div class="cr-container">
        
        <!-- Başlık Alanı -->
        <div class="cr-header">
            <div>
                <h1>Anime <em>Listem</em></h1>
                <p>İzlediğin, planladığın ve tamamladığın animeler — tek yerden.</p>
            </div>
            <div class="cr-count">Toplam <span><?= $total ?></span></div>
        </div>

        <!-- Sekmeler (Tabs) -->
        <div class="cr-tabs">
            <?php foreach ($validTabs as $tab): ?>
                <a href="?tab=<?= urlencode($tab) ?>" class="cr-tab <?= $activeTab === $tab ? 'active' : '' ?>">
                    <?= sanitize($tab) ?> <span><?= $counts[$tab] ?></span>
                </a>
            <?php endforeach; ?>
        </div>

        <!-- Anime Listesi -->
        <?php if (!empty($animes)): ?>
        <div class="cr-grid">
            <?php foreach ($animes as $anime): ?>
            <a href="anime.php?slug=<?= sanitize($anime['slug']) ?>" class="cr-card">
                <div class="cr-card-img">
                    <img src="<?= sanitize(mediaUrl($anime['cover_image'] ?: 'assets/img/placeholder.jpg', 'cover')) ?>" alt="<?= sanitize($anime['title']) ?>" loading="lazy">
                    <span class="cr-badge-type"><?= sanitize($anime['type']) ?></span>
                    <div class="cr-rating-bar">
                        <i class="fas fa-star"></i> <?= number_format($anime['rating'], 1) ?>
                    </div>
                </div>
                <div class="cr-card-info">
                    <div class="cr-card-title"><?= sanitize($anime['title']) ?></div>
                    <div class="cr-card-meta">
                        <span><?= sanitize($anime['status']) ?></span>
                        <span><?= timeAgo($anime['added_at']) ?></span>
                    </div>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
        
        <!-- Boş Durum -->
        <?php else: ?>
        <div class="cr-empty">
            <i class="fas fa-bookmark"></i>
            <h3>Bu listede anime yok</h3>
            <p>Seçtiğin listede henüz bir anime bulunmuyor. Keşfet sayfasından yeni animeler bulabilirsin.</p>
            <a href="kesfet.php" class="cr-btn"><i class="fas fa-compass"></i> Keşfet'e Git</a>
        </div>
        <?php endif; ?>

    </div>
</div>

<?php include 'includes/footer.php'; ?>