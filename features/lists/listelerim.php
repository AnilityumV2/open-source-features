<?php
require_once 'includes/config.php';
if (!isLoggedIn()) redirect('/giris.php');
$userId = (int)$_SESSION['user_id'];
$stmt = $pdo->prepare("
SELECT l.*,
(SELECT COUNT(*) FROM user_list_items i WHERE i.list_id = l.id) AS item_count,
(SELECT a.cover_image FROM user_list_items i2 JOIN animes a ON a.id = i2.anime_id WHERE i2.list_id = l.id ORDER BY i2.sort_order ASC LIMIT 1) AS first_cover
FROM user_lists l
WHERE l.user_id = ?
ORDER BY l.created_at DESC
");
$stmt->execute([$userId]);
$rawLists = $stmt->fetchAll();
/* ── HATA FIX: null / eksik kolon güvenliği ── */
$lists = [];
foreach ($rawLists as $l) {
$lists[] = [
'id'          => (int)($l['id'] ?? 0),
'name'        => (string)($l['name'] ?? $l['list_name'] ?? $l['title'] ?? 'İsimsiz Liste'),
'description' => (string)($l['description'] ?? $l['list_description'] ?? ''),
'slug'        => (string)($l['slug'] ?? ''),
'is_public'   => (int)($l['is_public'] ?? 0),
'created_at'  => (string)($l['created_at'] ?? date('Y-m-d H:i:s')),
'item_count'  => (int)($l['item_count'] ?? 0),
'cover_image' => (string)($l['first_cover'] ?? ($l['cover_image'] ?? '')),
];
}
$pageTitle = 'Listelerim';
include 'includes/header.php';
?>
<style>
/* ═══════════ LİSTELERİM — SİYAH/MAVİ NEXT-GEN ═══════════ */
:root{
  --bg:#04070d; --panel:#0a1220; --panel2:#0d1730; --border:#16233f;
  --blue:#2f7df6; --blue-d:#1b5fd6; --cyan:#00c8ff; --gold:#f5c518;
  --text:#eaf2ff; --muted:#93a4c3; --dim:#5b6b8c;
}
body{background:var(--bg)!important;color:var(--text)!important;font-family:'Barlow',sans-serif!important;}
a{text-decoration:none;}
.ls-wrap{max-width:1240px;margin:0 auto;padding:44px 24px 90px;}
.ls-head{display:flex;justify-content:space-between;align-items:flex-end;gap:20px;flex-wrap:wrap;margin-bottom:30px;}
.ls-head h1{font-size:36px;font-weight:800;margin:0 0 6px;letter-spacing:.3px;}
.ls-head h1 span{color:var(--cyan);}
.ls-head p{color:var(--dim);font-size:14px;margin:0;}
.ls-btn{display:inline-flex;align-items:center;gap:8px;border:none;border-radius:8px;padding:12px 22px;font-family:'Barlow',sans-serif;font-size:13px;font-weight:800;letter-spacing:.4px;cursor:pointer;transition:.2s;text-transform:uppercase;}
.ls-btn.primary{background:linear-gradient(135deg,var(--blue),var(--blue-d));color:#fff;box-shadow:0 4px 18px rgba(47,125,246,.3);}
.ls-btn.primary:hover{filter:brightness(1.12);transform:translateY(-1px);}
.ls-btn.ghost{background:transparent;border:1px solid var(--border);color:var(--muted);}
.ls-btn.ghost:hover{border-color:var(--blue);color:var(--text);}
/* grid */
.ls-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(250px,1fr));gap:18px;}
.ls-card{background:var(--panel);border:1px solid var(--border);border-radius:12px;overflow:hidden;display:flex;flex-direction:column;transition:.2s;}
.ls-card:hover{border-color:var(--blue);transform:translateY(-3px);box-shadow:0 10px 30px rgba(0,0,0,.45);}
.ls-cover{aspect-ratio:16/9;background:var(--panel2) center/cover no-repeat;position:relative;}
.ls-cover::after{content:'';position:absolute;inset:0;background:linear-gradient(180deg,transparent 40%,rgba(4,7,13,.85) 100%);}
.ls-badge{position:absolute;top:10px;right:10px;z-index:2;font-size:11px;padding:4px 12px;border-radius:20px;font-weight:700;border:1px solid;backdrop-filter:blur(4px);}
.ls-badge.public{background:rgba(0,200,255,.12);color:var(--cyan);border-color:rgba(0,200,255,.45);}
.ls-badge.private{background:rgba(255,255,255,.06);color:var(--muted);border-color:var(--border);}
.ls-body{padding:16px;flex:1;display:flex;flex-direction:column;}
.ls-name{font-weight:800;font-size:16px;margin-bottom:4px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.ls-desc{color:var(--dim);font-size:13px;margin-bottom:10px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.ls-meta{color:var(--muted);font-size:12px;font-weight:600;margin-bottom:14px;margin-top:auto;}
.ls-actions{display:grid;grid-template-columns:1fr 1fr;gap:8px;}
.ls-actions button,.ls-actions a{display:flex;align-items:center;justify-content:center;gap:6px;background:var(--panel2);border:1px solid var(--border);color:var(--muted);padding:9px 6px;border-radius:7px;font-size:12px;font-weight:700;cursor:pointer;transition:.2s;font-family:'Barlow',sans-serif;}
.ls-actions button:hover,.ls-actions a:hover{border-color:var(--blue);color:var(--text);background:rgba(47,125,246,.08);}
.ls-actions button.del{color:#f87171;}
.ls-actions button.del:hover{border-color:rgba(248,113,113,.5);background:rgba(248,113,113,.08);}
/* empty */
.ls-empty{text-align:center;padding:80px 20px;color:var(--dim);}
.ls-empty i{font-size:52px;color:#1c2a44;display:block;margin-bottom:18px;}
.ls-empty h3{color:var(--text);font-size:20px;margin:0 0 8px;}
.ls-empty p{font-size:14px;max-width:420px;margin:0 auto 22px;line-height:1.6;}
/* modal */
.ls-overlay{display:none;position:fixed;inset:0;background:rgba(2,4,9,.8);backdrop-filter:blur(4px);z-index:2000;align-items:center;justify-content:center;padding:20px;}
.ls-overlay.open{display:flex;}
.ls-modal{background:var(--panel);border:1px solid var(--border);border-radius:14px;padding:26px;width:100%;max-width:440px;box-shadow:0 20px 60px rgba(0,0,0,.6);}
.ls-modal h3{margin:0 0 18px;font-size:19px;font-weight:800;}
.ls-modal label{display:block;font-size:12px;font-weight:700;color:var(--muted);margin:14px 0 6px;}
.ls-modal input[type=text],.ls-modal textarea{width:100%;background:var(--panel2);border:1px solid var(--border);border-radius:8px;padding:11px 14px;color:var(--text);font-size:14px;font-family:'Barlow',sans-serif;outline:none;transition:border-color .2s;}
.ls-modal input[type=text]:focus,.ls-modal textarea:focus{border-color:var(--blue);}
.ls-modal textarea{resize:vertical;min-height:64px;}
.ls-switch-row{display:flex;align-items:center;gap:10px;margin-top:16px;}
.ls-switch-row input{width:18px;height:18px;accent-color:var(--blue);}
.ls-switch-row label{margin:0;font-size:13px;color:var(--muted);font-weight:600;}
.ls-modal-actions{display:flex;gap:10px;justify-content:flex-end;margin-top:22px;}
@media(max-width:640px){
  .ls-head{align-items:flex-start;flex-direction:column;}
  .ls-grid{grid-template-columns:1fr;}
}
</style>

<div class="ls-wrap">
<div class="ls-head">
<div>
<h1>Anime <span>Listelerim</span></h1>
<p>Kendi temalı listelerini oluştur, herkese aç veya sadece kendine sakla.</p>
</div>
<button class="ls-btn primary" onclick="openCreateModal()"><i class="fas fa-plus"></i> Yeni Liste</button>
</div>

<?php if (!empty($lists)): ?>
<div class="ls-grid">
<?php foreach ($lists as $l): ?>
<div class="ls-card" id="list-card-<?= $l['id'] ?>"
data-name="<?= htmlspecialchars($l['name'], ENT_QUOTES) ?>"
data-desc="<?= htmlspecialchars($l['description'], ENT_QUOTES) ?>">
<div class="ls-cover" style="background-image:url('<?= sanitize(mediaUrl($l['cover_image'] !== '' ? $l['cover_image'] : 'assets/img/placeholder.jpg','cover')) ?>')">
<span class="ls-badge <?= $l['is_public'] ? 'public' : 'private' ?>" id="badge-<?= $l['id'] ?>">
<?= $l['is_public'] ? '<i class="fas fa-globe"></i> Herkese Açık' : '<i class="fas fa-lock"></i> Gizli' ?>
</span>
</div>
<div class="ls-body">
<div class="ls-name"><?= sanitize($l['name']) ?></div>
<div class="ls-desc"><?= sanitize($l['description'] !== '' ? $l['description'] : '—') ?></div>
<div class="ls-meta"><?= $l['item_count'] ?> anime · <?= timeAgo($l['created_at']) ?></div>
<div class="ls-actions">
<a href="liste.php?id=<?= $l['id'] ?>&slug=<?= sanitize($l['slug']) ?>"><i class="fas fa-eye"></i> Görüntüle</a>
<button onclick="openEditModal(<?= $l['id'] ?>)"><i class="fas fa-pen"></i> Düzenle</button>
<button onclick="togglePublic(<?= $l['id'] ?>)"><i class="fas fa-random"></i> Aç/Kapat</button>
<button onclick="deleteList(<?= $l['id'] ?>)" class="del"><i class="fas fa-trash"></i> Sil</button>
</div>
</div>
</div>
<?php endforeach; ?>
</div>
<?php else: ?>
<div class="ls-empty">
<i class="fas fa-list-ul"></i>
<h3>Henüz bir listen yok</h3>
<p>İstediğin temada anime listeleri oluştur; herkese açık yaparsan "Listeler" bölümünde ve profilinde görünür.</p>
<button class="ls-btn primary" onclick="openCreateModal()"><i class="fas fa-plus"></i> İlk Listeni Oluştur</button>
</div>
<?php endif; ?>
</div>

<!-- Oluştur / Düzenle Modal -->
<div class="ls-overlay" id="listModal">
<div class="ls-modal">
<h3 id="modalTitle">Yeni Liste</h3>
<input type="hidden" id="editListId" value="">
<label>Liste Adı</label>
<input type="text" id="listName" maxlength="150" placeholder="Örn. En Sevdiğim Isekailer">
<label>Açıklama (opsiyonel)</label>
<textarea id="listDesc" maxlength="500" placeholder="Bu liste ne hakkında?"></textarea>
<div class="ls-switch-row" id="publicRow">
<input type="checkbox" id="listPublic">
<label for="listPublic">Herkese açık olsun (Listeler bölümünde ve profilimde görünsün)</label>
</div>
<div class="ls-modal-actions">
<button class="ls-btn ghost" onclick="closeModal()">Vazgeç</button>
<button class="ls-btn primary" id="modalSaveBtn" onclick="saveList()">Kaydet</button>
</div>
</div>
</div>

<script>
function openCreateModal(){
document.getElementById('modalTitle').textContent='Yeni Liste';
document.getElementById('editListId').value='';
document.getElementById('listName').value='';
document.getElementById('listDesc').value='';
document.getElementById('listPublic').checked=false;
document.getElementById('publicRow').style.display='flex';
document.getElementById('listModal').classList.add('open');
}
function openEditModal(id){
const card=document.getElementById('list-card-'+id);
document.getElementById('modalTitle').textContent='Listeyi Düzenle';
document.getElementById('editListId').value=id;
document.getElementById('listName').value=card ? (card.dataset.name||'') : '';
document.getElementById('listDesc').value=card ? (card.dataset.desc||'') : '';
document.getElementById('publicRow').style.display='none';
document.getElementById('listModal').classList.add('open');
}
function closeModal(){ document.getElementById('listModal').classList.remove('open'); }
document.getElementById('listModal').addEventListener('click',function(e){ if(e.target===this) closeModal(); });
function saveList(){
const id=document.getElementById('editListId').value;
const name=document.getElementById('listName').value.trim();
const desc=document.getElementById('listDesc').value.trim();
if(!name){ alert('Liste adı gerekli.'); return; }
const isPublic=document.getElementById('listPublic').checked;
const fd=new FormData();
fd.append('action', id ? 'update_list' : 'create_list');
if(id) fd.append('list_id', id);
fd.append('name', name);
fd.append('description', desc);
if(!id) fd.append('is_public', isPublic ? '1':'0');
fetch('liste-islem.php',{method:'POST',body:fd})
.then(r=>r.json())
.then(res=>{ if(res.success){ location.reload(); } else alert(res.error || 'Bir hata oluştu.'); })
.catch(()=>alert('Bağlantı hatası.'));
}
function togglePublic(id){
const fd=new FormData();
fd.append('action','toggle_public');
fd.append('list_id', id);
fetch('liste-islem.php',{method:'POST',body:fd})
.then(r=>r.json())
.then(res=>{
if(res.success){
const badge=document.getElementById('badge-'+id);
if(res.is_public==1){ badge.className='ls-badge public'; badge.innerHTML='<i class="fas fa-globe"></i> Herkese Açık'; }
else { badge.className='ls-badge private'; badge.innerHTML='<i class="fas fa-lock"></i> Gizli'; }
} else alert(res.error || 'Bir hata oluştu.');
})
.catch(()=>alert('Bağlantı hatası.'));
}
function deleteList(id){
const card=document.getElementById('list-card-'+id);
const name=card ? (card.dataset.name||'liste') : 'liste';
if(!confirm('"'+name+'" listesini silmek istediğine emin misin? Bu işlem geri alınamaz.')) return;
const fd=new FormData();
fd.append('action','delete_list');
fd.append('list_id', id);
fetch('liste-islem.php',{method:'POST',body:fd})
.then(r=>r.json())
.then(res=>{
if(res.success){ if(card) card.remove(); }
else alert(res.error || 'Silinemedi.');
})
.catch(()=>alert('Bağlantı hatası.'));
}
</script>
<?php include 'includes/footer.php'; ?>