<?php
require_once 'includes/config.php';
if (!isLoggedIn()) { redirect('/giris.php'); }
$pageTitle = 'Arkadaş Bul';
include 'includes/header.php';
$myUserId = (int)$_SESSION['user_id'];
?>

<div class="fb-page">
    <div class="fb-header">
        <h1><i class="fas fa-user-plus"></i> Arkadaş Bul</h1>
        <p class="fb-subtitle">Tüm kullanıcıları keşfet, arkadaşlık isteği gönder</p>
    </div>

    <div class="fb-search-row">
        <i class="fas fa-search"></i>
        <input type="text" id="fbSearchInput" placeholder="Kullanıcı adı ara..." autocomplete="off">
    </div>

    <div id="fbUserList" class="fb-user-grid">
        <div class="dm-loading"><i class="fas fa-spinner fa-spin"></i> Yükleniyor...</div>
    </div>

    <div id="fbLoadMoreWrap" class="fb-load-more-wrap" style="display:none">
        <button id="fbLoadMoreBtn" class="fb-load-more-btn" onclick="loadUsers(false)">
            <i class="fas fa-chevron-down"></i> Daha Fazla Göster
        </button>
    </div>
</div>

<style>
.fb-page{max-width:800px;margin:0 auto;padding:20px}
.fb-header{margin-bottom:20px}
.fb-header h1{font-size:1.6rem;font-weight:800;display:flex;align-items:center;gap:10px}
.fb-header h1 i{color:var(--blue)}
.fb-subtitle{font-size:.9rem;color:var(--text-muted);margin-top:6px}

.fb-search-row{position:relative;margin-bottom:24px}
.fb-search-row i{position:absolute;left:16px;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:.9rem}
.fb-search-row input{width:100%;box-sizing:border-box;padding:13px 16px 13px 42px;background:var(--bg-input);border:1px solid var(--border-color);border-radius:14px;color:var(--text-primary);font-size:.9rem;outline:none;font-family:var(--font-main);transition:var(--transition)}
.fb-search-row input:focus{border-color:var(--blue)}

.fb-user-grid{display:flex;flex-direction:column;gap:10px;min-height:120px}

.fb-user-card{display:flex;align-items:center;gap:12px;background:var(--bg-card);border:1px solid var(--border-color);border-radius:16px;padding:12px 14px;animation:fbFadeIn .35s ease both}
@keyframes fbFadeIn{from{opacity:0;transform:translateY(8px)}to{opacity:1;transform:translateY(0)}}
.fb-user-avatar{width:48px;height:48px;border-radius:50%;object-fit:cover;border:2px solid var(--border-color);flex-shrink:0;cursor:pointer}
.fb-user-info{flex:1;min-width:0;cursor:pointer}
.fb-user-name{font-size:.92rem;font-weight:700;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;display:flex;align-items:center;gap:6px}
.fb-user-name .fb-admin-tag{font-size:.6rem;font-weight:700;background:#ef4444;color:#fff;padding:2px 6px;border-radius:4px;text-transform:uppercase}
.fb-user-thought{font-size:.78rem;color:var(--text-muted);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;margin-top:2px}
.fb-user-joined{font-size:.72rem;color:var(--text-muted);margin-top:2px}

.fb-action-btn{flex-shrink:0;display:flex;align-items:center;gap:6px;padding:9px 14px;border-radius:12px;font-size:.8rem;font-weight:600;cursor:pointer;border:none;font-family:var(--font-main);white-space:nowrap;transition:var(--transition)}
.fb-btn-add{background:var(--blue);color:#fff}
.fb-btn-add:hover{background:#3a78e0}
.fb-btn-pending{background:var(--bg-input);color:var(--text-secondary);border:1px solid var(--border-color)}
.fb-btn-pending:hover{color:#ef4444;border-color:#ef4444}
.fb-btn-accept{background:#22c55e;color:#fff}
.fb-btn-accept:hover{background:#1ea34e}
.fb-btn-friends{background:transparent;color:var(--text-muted);border:1px solid var(--border-color);cursor:default}
.fb-btn-friends i{color:#22c55e}

.fb-incoming-actions{display:flex;gap:6px;flex-shrink:0}
.fb-btn-decline{background:var(--bg-input);color:var(--text-muted);border:1px solid var(--border-color);padding:9px 12px}
.fb-btn-decline:hover{color:#ef4444}

.fb-empty{text-align:center;padding:50px 20px;color:var(--text-muted)}
.fb-empty i{font-size:2.5rem;margin-bottom:12px;display:block}

.fb-load-more-wrap{text-align:center;margin-top:20px}
.fb-load-more-btn{padding:11px 22px;background:var(--bg-input);border:1px solid var(--border-color);border-radius:12px;color:var(--text-secondary);font-size:.85rem;font-weight:600;cursor:pointer;font-family:var(--font-main);display:inline-flex;align-items:center;gap:8px;transition:var(--transition)}
.fb-load-more-btn:hover{color:var(--text-primary);border-color:var(--text-muted)}
.fb-load-more-btn:disabled{opacity:.6;cursor:default}
</style>

<script>
const FBASE = '<?= SITE_URL ?>/api.php';
const FTOKEN = localStorage.getItem('opensocial_token') || '';
const FMY_ID = <?= (int)$myUserId ?>;
const FDEFAULT_AVATAR = '<?= SITE_URL ?>/assets/img/avatars/default.png';

let fbPage = 1;
let fbTotalPages = 1;
let fbQuery = '';
let fbSearchTimer = null;

let friendIds = new Set();
let outgoingMap = new Map();  // targetUserId -> request_id
let incomingMap = new Map();  // senderUserId -> request_id

function fbEsc(t) { const d = document.createElement('div'); d.textContent = t || ''; return d.innerHTML; }

async function loadRelations() {
    try {
        const [friendsRes, requestsRes] = await Promise.all([
            fetch(`${FBASE}?action=friends`, { headers: { 'Authorization': 'Bearer ' + FTOKEN } }),
            fetch(`${FBASE}?action=friend_requests`, { headers: { 'Authorization': 'Bearer ' + FTOKEN } })
        ]);
        const friendsData = await friendsRes.json();
        const requestsData = await requestsRes.json();

        friendIds = new Set();
        if (friendsData.success) {
            (friendsData.data.friends || []).forEach(f => friendIds.add(f.user.id));
        }

        outgoingMap = new Map();
        incomingMap = new Map();
        if (requestsData.success) {
            (requestsData.data.outgoing || []).forEach(r => outgoingMap.set(r.user.id, r.request_id));
            (requestsData.data.incoming || []).forEach(r => incomingMap.set(r.user.id, r.request_id));
        }
    } catch (e) {}
}

function fbUserActionHtml(user) {
    if (user.id === FMY_ID) return '';

    if (friendIds.has(user.id)) {
        return `<button class="fb-action-btn fb-btn-friends" disabled><i class="fas fa-check-circle"></i> Arkadaşsınız</button>`;
    }
    if (incomingMap.has(user.id)) {
        const reqId = incomingMap.get(user.id);
        return `<div class="fb-incoming-actions">
            <button class="fb-action-btn fb-btn-accept" onclick="respondRequest(${reqId}, 'accept', this)"><i class="fas fa-check"></i> Kabul Et</button>
            <button class="fb-action-btn fb-btn-decline" onclick="respondRequest(${reqId}, 'decline', this)"><i class="fas fa-times"></i></button>
        </div>`;
    }
    if (outgoingMap.has(user.id)) {
        const reqId = outgoingMap.get(user.id);
        return `<button class="fb-action-btn fb-btn-pending" onclick="cancelRequest(${reqId}, this)"><i class="fas fa-clock"></i> İstek Gönderildi</button>`;
    }
    return `<button class="fb-action-btn fb-btn-add" onclick="sendRequest(${user.id}, this)"><i class="fas fa-user-plus"></i> Arkadaş Ekle</button>`;
}

function renderUsers(users, append) {
    const el = document.getElementById('fbUserList');
    const visible = users.filter(u => u.id !== FMY_ID);

    if (!append && visible.length === 0) {
        el.innerHTML = `<div class="fb-empty"><i class="fas fa-user-slash"></i><h3>Kullanıcı bulunamadı</h3><p>Farklı bir arama deneyebilirsin</p></div>`;
        return;
    }

    const html = visible.map(u => `
        <div class="fb-user-card" data-user-id="${u.id}">
            <img class="fb-user-avatar" src="${fbEsc(u.avatar || FDEFAULT_AVATAR)}" onerror="this.src='${FDEFAULT_AVATAR}'" onclick="location.href='profil.php?id=${u.id}'">
            <div class="fb-user-info" onclick="location.href='profil.php?id=${u.id}'">
                <div class="fb-user-name">${fbEsc(u.username)}${u.is_admin ? '<span class="fb-admin-tag">Admin</span>' : ''}</div>
                <div class="fb-user-joined"><i class="fas fa-calendar-alt"></i> ${u.created_at ? new Date(u.created_at).toLocaleDateString('tr-TR') : ''}</div>
            </div>
            ${fbUserActionHtml(u)}
        </div>
    `).join('');

    if (append) el.insertAdjacentHTML('beforeend', html);
    else el.innerHTML = html;
}

async function loadUsers(reset = true) {
    const listEl = document.getElementById('fbUserList');
    const loadMoreWrap = document.getElementById('fbLoadMoreWrap');
    const loadMoreBtn = document.getElementById('fbLoadMoreBtn');

    if (reset) {
        fbPage = 1;
        listEl.innerHTML = '<div class="dm-loading"><i class="fas fa-spinner fa-spin"></i> Yükleniyor...</div>';
        await loadRelations();
    } else {
        loadMoreBtn.disabled = true;
        loadMoreBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Yükleniyor...';
    }

    try {
        const qParam = fbQuery ? `&q=${encodeURIComponent(fbQuery)}` : '';
        const r = await fetch(`${FBASE}?action=search_users&page=${fbPage}${qParam}`, {
            headers: { 'Authorization': 'Bearer ' + FTOKEN }
        });
        const d = await r.json();

        if (d.success) {
            fbTotalPages = d.data.pagination.total_pages || 1;
            renderUsers(d.data.users || [], !reset);
            loadMoreWrap.style.display = fbPage < fbTotalPages ? 'block' : 'none';
        } else {
            if (reset) listEl.innerHTML = '<div class="fb-empty">Kullanıcılar yüklenemedi</div>';
        }
    } catch (e) {
        if (reset) listEl.innerHTML = '<div class="fb-empty">Bağlantı hatası</div>';
    } finally {
        loadMoreBtn.disabled = false;
        loadMoreBtn.innerHTML = '<i class="fas fa-chevron-down"></i> Daha Fazla Göster';
        if (!reset) fbPage++;
        else fbPage = 2;
    }
}

async function sendRequest(userId, btn) {
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
    try {
        const r = await fetch(`${FBASE}?action=friend_request_send`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Authorization': 'Bearer ' + FTOKEN },
            body: JSON.stringify({ to_user_id: userId })
        });
        const d = await r.json();
        if (d.success) {
            if (d.data.status === 'accepted') {
                friendIds.add(userId);
            } else {
                outgoingMap.set(userId, d.data.request_id);
            }
            refreshCard(userId);
        } else {
            alert(d.message || 'İstek gönderilemedi');
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-user-plus"></i> Arkadaş Ekle';
        }
    } catch (e) {
        alert('Bağlantı hatası');
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-user-plus"></i> Arkadaş Ekle';
    }
}

async function cancelRequest(requestId, btn) {
    btn.disabled = true;
    try {
        const r = await fetch(`${FBASE}?action=friend_request_respond`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Authorization': 'Bearer ' + FTOKEN },
            body: JSON.stringify({ request_id: requestId, action: 'cancel' })
        });
        const d = await r.json();
        if (d.success) {
            const userId = [...outgoingMap.entries()].find(([, rid]) => rid === requestId)?.[0];
            if (userId) { outgoingMap.delete(userId); refreshCard(userId); }
        } else {
            alert(d.message || 'İşlem başarısız');
        }
    } catch (e) {
        alert('Bağlantı hatası');
    } finally {
        btn.disabled = false;
    }
}

async function respondRequest(requestId, action, btn) {
    const wrap = btn.closest('.fb-incoming-actions');
    if (wrap) wrap.style.opacity = '0.5';
    try {
        const r = await fetch(`${FBASE}?action=friend_request_respond`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Authorization': 'Bearer ' + FTOKEN },
            body: JSON.stringify({ request_id: requestId, action: action })
        });
        const d = await r.json();
        if (d.success) {
            const userId = [...incomingMap.entries()].find(([, rid]) => rid === requestId)?.[0];
            if (userId) {
                incomingMap.delete(userId);
                if (action === 'accept') friendIds.add(userId);
                refreshCard(userId);
            }
        } else {
            alert(d.message || 'İşlem başarısız');
            if (wrap) wrap.style.opacity = '1';
        }
    } catch (e) {
        alert('Bağlantı hatası');
        if (wrap) wrap.style.opacity = '1';
    }
}

function refreshCard(userId) {
    const card = document.querySelector(`.fb-user-card[data-user-id="${userId}"]`);
    if (!card) return;
    const existingAction = card.querySelector('.fb-action-btn, .fb-incoming-actions');
    if (existingAction) existingAction.remove();
    card.insertAdjacentHTML('beforeend', fbUserActionHtml({ id: userId }));
}

document.getElementById('fbSearchInput').addEventListener('input', (e) => {
    clearTimeout(fbSearchTimer);
    fbSearchTimer = setTimeout(() => {
        fbQuery = e.target.value.trim();
        loadUsers(true);
    }, 400);
});

// Init
loadUsers(true);
</script>

<?php include 'includes/footer.php'; ?>
