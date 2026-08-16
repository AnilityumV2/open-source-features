<?php
require_once 'includes/config.php';

$listId = (int)($_GET['id'] ?? 0);
$token  = trim($_GET['t'] ?? '');

if ($listId > 0) {
    $stmt = $pdo->prepare("SELECT l.*, u.username, u.avatar FROM user_lists l JOIN users u ON u.id = l.user_id WHERE l.id = ?");
    $stmt->execute([$listId]);
} elseif ($token !== '') {
    $stmt = $pdo->prepare("SELECT l.*, u.username, u.avatar FROM user_lists l JOIN users u ON u.id = l.user_id WHERE l.share_token = ?");
    $stmt->execute([$token]);
} else {
    redirect('/listeler.php');
}
$list = $stmt->fetch();

if (!$list) {
    $pageTitle = 'Liste Bulunamadı';
    include 'includes/header.php';
    echo '<div style="text-align:center;padding:100px 20px;color:#64748b;"><i class="fas fa-list" style="font-size:3rem;color:#ef4444;margin-bottom:20px;"></i><h3 style="color:#fff;">Liste Bulunamadı</h3><p>Bu liste silinmiş ya da hiç var olmamış olabilir.</p></div>';
    include 'includes/footer.php';
    exit;
}

$isOwner = isLoggedIn() && (int)$_SESSION['user_id'] === (int)$list['user_id'];

if (!$list['is_public'] && !$isOwner) {
    $pageTitle = 'Gizli Liste';
    include 'includes/header.php';
    echo '<div style="text-align:center;padding:100px 20px;color:#64748b;"><i class="fas fa-lock" style="font-size:3rem;color:#f47521;margin-bottom:20px;"></i><h3 style="color:#fff;">Bu Liste Gizli</h3><p>Sahibi bu listeyi herkese açık yapmamış.</p></div>';
    include 'includes/footer.php';
    exit;
}

// görüntülenme sayısı (sahibi değilse artır)
// views sütunu yoksa bu satırı kaldır ya da ALTER TABLE ile ekle
// $pdo->prepare("UPDATE user_lists SET views = views + 1 WHERE id = ?")->execute([$list['id']]);

$items = $pdo->prepare("
    SELECT a.id, a.title, a.slug, a.cover_image, a.type, a.rating
    FROM user_list_items i JOIN animes a ON a.id = i.anime_id
    WHERE i.list_id = ? ORDER BY i.sort_order ASC
");
$items->execute([$list['id']]);
$items = $items->fetchAll();

$shareUrl = SITE_URL . '/liste.php?id=' . $list['id'] . '&slug=' . $list['slug'];
$qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=240x240&margin=10&data=' . urlencode($shareUrl);

$pageTitle = $list['title'] . ' - Liste';
include 'includes/header.php';
?>
<style>
.cr-theme{background:#000;color:#fff;font-family:'Segoe UI',Roboto,Helvetica,Arial,sans-serif;min-height:100vh;padding:2rem 0}
.cr-container{max-width:1200px;margin:0 auto;padding:0 1rem}
.list-top{display:flex;justify-content:space-between;align-items:flex-start;gap:1.5rem;flex-wrap:wrap;margin-bottom:1.5rem;border-bottom:1px solid #1c1d22;padding-bottom:1.5rem}
.list-owner{display:flex;align-items:center;gap:.5rem;color:#a0a0a0;font-size:.9rem;margin-bottom:.6rem}
.list-owner img{width:24px;height:24px;border-radius:50%;object-fit:cover}
.list-owner a{color:#a0a0a0;text-decoration:none}
.list-owner a:hover{color:#f47521}
.list-top h1{font-size:2rem;margin:0 0 .4rem;font-weight:700}
.list-top p{color:#888;max-width:600px;margin:0}
.badge-status{display:inline-block;font-size:.75rem;padding:.25rem .6rem;border-radius:20px;font-weight:600;margin-left:.5rem;vertical-align:middle}
.badge-status.public{background:rgba(46,204,113,.15);color:#2ecc71;border:1px solid #2ecc71}
.badge-status.private{background:rgba(255,255,255,.08);color:#a0a0a0;border:1px solid #333}
.share-box{background:#0d0e11;border:1px solid #1c1d22;border-radius:8px;padding:1.2rem;min-width:260px;text-align:center}
.share-box img.qr{border-radius:6px;margin-bottom:.8rem;background:#fff;padding:6px}
.share-row{display:flex;gap:.5rem}
.share-row input{flex:1;background:#141519;border:1px solid #262730;border-radius:4px;color:#ccc;padding:.5rem;font-size:.8rem}
.cr-btn{display:inline-flex;align-items:center;gap:.4rem;background:#f47521;color:#000;border:none;text-decoration:none;padding:.5rem 1rem;font-weight:bold;border-radius:4px;cursor:pointer;font-size:.85rem}
.cr-btn:hover{background:#e06515;color:#000}
.cr-btn-outline{background:transparent;border:1px solid #333;color:#fff}
.owner-tools{display:flex;gap:.6rem;margin-top:.8rem;flex-wrap:wrap;justify-content:center}
.cr-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:2rem 1rem}
.cr-card{text-decoration:none;color:#fff;display:flex;flex-direction:column;position:relative}
.cr-card-img{aspect-ratio:2/3;overflow:hidden;background:#141519;border-radius:2px;position:relative}
.cr-card-img img{width:100%;height:100%;object-fit:cover}
.cr-card-title{font-weight:600;font-size:.95rem;margin-top:.6rem;line-height:1.3}
.remove-item{position:absolute;top:.4rem;right:.4rem;background:rgba(0,0,0,.75);border:none;color:#e74c3c;width:26px;height:26px;border-radius:50%;cursor:pointer;z-index:3}
.cr-empty{text-align:center;padding:5rem 1rem;color:#a0a0a0}
.cr-empty i{font-size:3rem;margin-bottom:1rem;color:#333}
</style>

<div class="cr-theme">
  <div class="cr-container">
    <div class="list-top">
      <div>
        <div class="list-owner">
          <img src="<?= sanitize(mediaUrl($list['avatar'],'avatar')) ?>" alt="">
          <a href="profil.php?id=<?= (int)$list['user_id'] ?>"><?= sanitize($list['username']) ?></a> tarafından oluşturuldu · <?= timeAgo($list['created_at']) ?>
        </div>
        <h1><?= sanitize($list['title']) ?>
          <?php if ($isOwner): ?>
          <span class="badge-status <?= $list['is_public'] ? 'public' : 'private' ?>" id="statusBadge">
            <?= $list['is_public'] ? '<i class="fas fa-globe"></i> Herkese Açık' : '<i class="fas fa-lock"></i> Gizli' ?>
          </span>
          <?php endif; ?>
        </h1>
        <p><?= sanitize($list['description'] ?: '') ?></p>
        <p style="margin-top:.5rem;color:#666;font-size:.85rem"><?= count($items) ?> anime</p>
      </div>

      <?php if ($list['is_public'] || $isOwner): ?>
      <div class="share-box">
        <img class="qr" src="<?= sanitize($qrUrl) ?>" alt="QR Kod" width="150" height="150">
        <div class="share-row">
          <input type="text" id="shareLink" readonly value="<?= sanitize($shareUrl) ?>">
          <button class="cr-btn" onclick="copyShareLink()"><i class="fas fa-copy"></i></button>
        </div>
        <?php if ($isOwner): ?>
        <div class="owner-tools">
          <button class="cr-btn cr-btn-outline" onclick="toggleListPublic()"><i class="fas fa-random"></i> Aç/Kapat</button>
          <a class="cr-btn cr-btn-outline" href="listelerim.php"><i class="fas fa-list"></i> Listelerim</a>
        </div>
        <?php endif; ?>
      </div>
      <?php endif; ?>
    </div>

    <?php if ($isOwner): ?>
    <div style="margin-bottom:1.5rem;display:flex;gap:.6rem;flex-wrap:wrap;align-items:center">
      <input type="text" id="animeSearchInput" placeholder="Listeye eklemek için anime ara..." style="flex:1;min-width:220px;background:#141519;border:1px solid #262730;border-radius:4px;color:#fff;padding:.6rem;font-size:.9rem">
      <div id="animeSearchResults" style="display:none;position:relative;width:100%"></div>
    </div>
    <?php endif; ?>

    <?php if (!empty($items)): ?>
    <div class="cr-grid" id="itemsGrid">
      <?php foreach ($items as $it): ?>
      <div class="cr-card" id="item-<?= (int)$it['id'] ?>">
        <?php if ($isOwner): ?>
        <button class="remove-item" onclick="removeItem(<?= (int)$it['id'] ?>)" title="Listeden çıkar"><i class="fas fa-times"></i></button>
        <?php endif; ?>
        <a href="anime.php?slug=<?= sanitize($it['slug']) ?>">
          <div class="cr-card-img">
            <img src="<?= sanitize(mediaUrl($it['cover_image'] ?: 'assets/img/placeholder.jpg','cover')) ?>" alt="<?= sanitize($it['title']) ?>" loading="lazy">
          </div>
          <div class="cr-card-title"><?= sanitize($it['title']) ?></div>
        </a>
      </div>
      <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div class="cr-empty">
      <i class="fas fa-film"></i>
      <h3 style="color:#fff">Bu liste henüz boş</h3>
      <?php if ($isOwner): ?><p>Yukarıdaki arama kutusunu kullanarak anime ekleyebilirsin.</p><?php endif; ?>
    </div>
    <?php endif; ?>
  </div>
</div>

<script>
function copyShareLink(){
  const el = document.getElementById('shareLink');
  el.select(); el.setSelectionRange(0,99999);
  navigator.clipboard.writeText(el.value).then(()=>{
    const btn = event.currentTarget;
    const old = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-check"></i>';
    setTimeout(()=>btn.innerHTML=old,1500);
  });
}

<?php if ($isOwner): ?>
function toggleListPublic(){
  const fd = new FormData();
  fd.append('action','toggle_public');
  fd.append('list_id', <?= (int)$list['id'] ?>);
  fetch('liste-islem.php',{method:'POST',body:fd}).then(r=>r.json()).then(res=>{
    if(res.success){
      const b = document.getElementById('statusBadge');
      if(res.is_public==1){ b.className='badge-status public'; b.innerHTML='<i class="fas fa-globe"></i> Herkese Açık'; }
      else { b.className='badge-status private'; b.innerHTML='<i class="fas fa-lock"></i> Gizli'; }
    } else alert(res.error||'Hata oluştu.');
  });
}

function removeItem(animeId){
  const fd = new FormData();
  fd.append('action','remove_item');
  fd.append('list_id', <?= (int)$list['id'] ?>);
  fd.append('anime_id', animeId);
  fetch('liste-islem.php',{method:'POST',body:fd}).then(r=>r.json()).then(res=>{
    if(res.success){ document.getElementById('item-'+animeId).remove(); }
    else alert(res.error||'Çıkarılamadı.');
  });
}

let searchTimer;
const searchInput = document.getElementById('animeSearchInput');
const resultsBox = document.getElementById('animeSearchResults');
searchInput.addEventListener('input', function(){
  clearTimeout(searchTimer);
  const q = this.value.trim();
  if(q.length < 2){ resultsBox.style.display='none'; resultsBox.innerHTML=''; return; }
  searchTimer = setTimeout(()=>{
    fetch('api.php?action=search&q=' + encodeURIComponent(q))
      .then(r=>r.json())
      .then(res=>{
        const results = (res.data && res.data.results) || [];
        if(!Array.isArray(results) || results.length === 0){
          resultsBox.innerHTML = '<div style="background:#141519;border:1px solid #262730;border-radius:4px;padding:.6rem;color:#888;font-size:.85rem">Sonuç bulunamadı.</div>';
        } else {
          resultsBox.innerHTML = '<div style="background:#141519;border:1px solid #262730;border-radius:4px;max-height:300px;overflow-y:auto">' +
            results.slice(0,10).map(a => `
              <div style="display:flex;align-items:center;gap:.6rem;padding:.5rem .7rem;border-bottom:1px solid #1c1d22;cursor:pointer" onclick="addAnimeToList(${a.id}, this)">
                <img src="${a.cover_image || a.cover || ''}" style="width:32px;height:44px;object-fit:cover;border-radius:2px" onerror="this.style.display='none'">
                <span style="font-size:.85rem">${a.title}</span>
              </div>`).join('') + '</div>';
        }
        resultsBox.style.display='block';
      })
      .catch(()=>{ resultsBox.style.display='none'; });
  }, 350);
});

function addAnimeToList(animeId, el){
  const fd = new FormData();
  fd.append('action','add_item');
  fd.append('list_id', <?= (int)$list['id'] ?>);
  fd.append('anime_id', animeId);
  fetch('liste-islem.php',{method:'POST',body:fd}).then(r=>r.json()).then(res=>{
    if(res.success){
      el.style.opacity='0.4';
      el.innerHTML += res.already ? ' <span style="color:#888">(zaten ekli)</span>' : ' <span style="color:#2ecc71">✓ eklendi, yenile</span>';
      setTimeout(()=>location.reload(), 700);
    } else alert(res.error||'Eklenemedi.');
  });
}
<?php endif; ?>
</script>

<?php include 'includes/footer.php'; ?>