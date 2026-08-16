<?php
require_once 'includes/config.php';
if (!isLoggedIn()) { redirect('/giris.php'); }
$pageTitle = 'Düşünce Balonları';
include 'includes/header.php';
$myUserId = (int)$_SESSION['user_id'];
?>

<div class="thoughts-page">
    <div class="thoughts-header">
        <h1><span class="thought-emoji">💭</span> Düşünce Balonları</h1>
        <p class="thoughts-subtitle">Arkadaşlarının aklından neler geçiyor?</p>
    </div>

    <div class="my-thought-card">
        <div class="my-thought-top">
            <img src="<?= sanitize(mediaUrl($_SESSION['avatar'] ?? 'default.png', 'avatar')) ?>" class="my-thought-avatar" onerror="this.src='<?= SITE_URL ?>/assets/img/avatars/default.png'">
            <div>
                <strong>Senin düşüncen</strong>
                <span>Ne düşünüyorsun?</span>
            </div>
        </div>
        <div id="myThoughtDisplay" onclick="startEditThought()" style="cursor:pointer">
            <div class="thought-placeholder" id="thoughtPlaceholder">Düşünceni paylaşmak için dokun...</div>
        </div>
        <div id="myThoughtEdit" style="display:none">
            <div class="thought-edit-row">
                <input type="text" id="thoughtInput" placeholder="Düşünceni yaz... (max 120 karakter)" maxlength="120">
                <button onclick="saveThought()" class="thought-save-btn"><i class="fas fa-check"></i></button>
                <button onclick="cancelEditThought()" class="thought-cancel-btn"><i class="fas fa-times"></i></button>
            </div>
            <div class="thought-char-count"><span id="charCount">0</span>/120</div>
        </div>

        <div class="my-music-section">
            <div class="my-music-current" id="myMusicDisplay">
                <i class="fas fa-music" style="color:var(--blue)"></i>
                <span id="myMusicText" style="font-size:.85rem;color:var(--text-secondary)">Müzik eklenmedi</span>
            </div>
            <button class="thought-music-btn" onclick="openMusicSearch()"><i class="fas fa-search"></i> Şarkı Ara</button>
        </div>
    </div>

    <div class="thoughts-section-title">
        <i class="fas fa-users"></i> Arkadaşların Düşünceleri
    </div>

    <div id="friendThoughts" class="friend-thoughts-grid">
        <div class="dm-loading"><i class="fas fa-spinner fa-spin"></i> Yükleniyor...</div>
    </div>
</div>

<div class="shorts-modal" id="musicSearchModal" style="display:none">
    <div class="shorts-modal-overlay" onclick="document.getElementById('musicSearchModal').style.display='none'"></div>
    <div class="shorts-modal-content" style="max-height:80vh;border-radius:20px 20px 0 0">
        <div class="shorts-modal-header">
            <h3><i class="fas fa-music"></i> Şarkı Ara</h3>
            <button onclick="document.getElementById('musicSearchModal').style.display='none'"><i class="fas fa-times"></i></button>
        </div>
        <div style="padding:16px">
            <div style="display:flex;gap:8px;margin-bottom:16px">
                <input type="text" id="musicQuery" autocomplete="off" placeholder="Şarkı veya sanatçı ara..." style="flex:1;padding:12px;background:var(--bg-input);border:1px solid var(--border-color);border-radius:12px;color:var(--text-primary);outline:none;font-family:var(--font-main)" onkeypress="if(event.key==='Enter')searchMusic()">
                <button onclick="searchMusic()" style="padding:12px 18px;background:#fff;color:#000;border:none;border-radius:12px;font-weight:600;cursor:pointer"><i class="fas fa-search"></i></button>
            </div>
            <div id="musicResults" style="max-height:400px;overflow-y:auto;display:flex;flex-direction:column;gap:8px"></div>
        </div>
    </div>
</div>

<div class="shorts-modal" id="miniPlayerModal" style="display:none">
    <div class="shorts-modal-overlay" onclick="closeMiniPlayer()"></div>
    <div class="shorts-modal-content" style="border-radius:24px; max-width:320px; width:90%; padding:24px; text-align:center; position:relative; background:var(--bg-card); box-shadow: 0 10px 40px rgba(0,0,0,0.5);">
        <button onclick="closeMiniPlayer()" style="position:absolute; top:16px; right:16px; background:rgba(255,255,255,0.05); border:none; width:32px; height:32px; border-radius:50%; color:var(--text-muted); cursor:pointer; display:flex; align-items:center; justify-content:center; transition:0.2s;"><i class="fas fa-times"></i></button>
        
        <div style="position:relative; width:150px; height:150px; margin:0 auto 20px;">
            <img id="playerCover" src="" style="width:100%; height:100%; border-radius:20px; object-fit:cover; box-shadow:0 8px 24px rgba(0,0,0,0.4); background:#222;">
            <div style="position:absolute; bottom:-10px; right:-10px; width:44px; height:44px; background:var(--blue); border-radius:50%; display:flex; align-items:center; justify-content:center; color:#fff; font-size:1.1rem; box-shadow:0 4px 10px rgba(68,136,255,0.4);"><i class="fas fa-play"></i></div>
        </div>
        
        <div id="playerName" style="font-weight:800; font-size:1.15rem; margin-bottom:6px; color:var(--text-primary); white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">Şarkı Adı</div>
        <div id="playerArtist" style="color:var(--text-secondary); font-size:0.9rem; margin-bottom:24px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">Sanatçı</div>
        
        <audio id="customAudioPlayer" controls style="width:100%; height:44px; outline:none; border-radius:22px;"></audio>
    </div>
</div>

<style>
.thoughts-page{max-width:600px;margin:0 auto;padding:20px}
.thoughts-header{margin-bottom:24px}
.thoughts-header h1{font-size:1.6rem;font-weight:800;display:flex;align-items:center;gap:10px}
.thought-emoji{font-size:1.8rem;animation:float 3s ease-in-out infinite}
@keyframes float{0%,100%{transform:translateY(0)}50%{transform:translateY(-6px)}}
.thoughts-subtitle{font-size:.9rem;color:var(--text-muted);margin-top:6px}

/* Kendi düşünce kartı */
.my-thought-card{background:var(--bg-card);border:1px solid var(--border-color);border-radius:20px;padding:20px;margin-bottom:28px}
.my-thought-top{display:flex;align-items:center;gap:12px;margin-bottom:16px}
.my-thought-avatar{width:48px;height:48px;border-radius:50%;object-fit:cover;border:2px solid rgba(255,255,255,.15)}
.my-thought-top strong{display:block;font-size:.95rem}
.my-thought-top span{font-size:.8rem;color:var(--text-muted)}
.thought-placeholder{padding:16px;background:var(--bg-input);border-radius:14px;border:1px dashed var(--border-color);text-align:center;color:var(--text-muted);font-size:.9rem;transition:var(--transition)}
.thought-placeholder:hover{border-color:var(--text-secondary);background:rgba(255,255,255,.02)}

/* Düşünce balonu */
.thought-bubble{position:relative;background:rgba(255,255,255,.06);backdrop-filter:blur(12px);border-radius:18px;padding:14px 18px;border:1px solid rgba(255,255,255,.1);max-width:300px;animation:thoughtPop .4s ease both}
@keyframes thoughtPop{0%{transform:scale(.85) translateY(8px);opacity:0}50%{transform:scale(1.03) translateY(-2px)}100%{transform:scale(1) translateY(0);opacity:1}}
.thought-bubble p{font-size:.9rem;color:var(--text-primary);line-height:1.5;margin:0}
.thought-bubble-tail{position:absolute;bottom:-8px;left:22px;width:12px;height:12px;background:rgba(255,255,255,.06);border-radius:50%;border:1px solid rgba(255,255,255,.08)}
.thought-bubble-tail2{position:absolute;bottom:-16px;left:16px;width:7px;height:7px;background:rgba(255,255,255,.04);border-radius:50%;border:1px solid rgba(255,255,255,.06)}

/* Müzik balonu */
.thought-music{display:flex;align-items:center;gap:8px;margin-top:10px;padding:8px 12px;background:rgba(68,136,255,.1);border-radius:10px;cursor:pointer;border:none;width:100%;text-align:left;font-family:var(--font-main)}
.thought-music:hover{background:rgba(68,136,255,.16)}
.thought-music i{color:var(--blue);font-size:.85rem}
.thought-music span{font-size:.8rem;color:var(--blue);overflow:hidden;text-overflow:ellipsis;white-space:nowrap;flex:1}
.thought-music small{font-size:.68rem;color:var(--text-muted);white-space:nowrap}

.thought-edit-row{display:flex;gap:8px}
.thought-edit-row input{flex:1;padding:12px 16px;background:var(--bg-input);border:1px solid var(--border-color);border-radius:14px;color:var(--text-primary);font-size:.9rem;outline:none;font-family:var(--font-main)}
.thought-save-btn,.thought-cancel-btn{width:42px;height:42px;border-radius:12px;border:none;cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:1rem;transition:var(--transition)}
.thought-save-btn{background:#fff;color:#000}
.thought-cancel-btn{background:var(--bg-input);color:var(--text-muted);border:1px solid var(--border-color)}
.thought-char-count{font-size:.75rem;color:var(--text-muted);text-align:right;margin-top:6px}

.my-music-section{display:flex;align-items:center;justify-content:space-between;margin-top:14px;padding-top:14px;border-top:1px solid var(--border-color)}
.my-music-current{display:flex;align-items:center;gap:8px;flex:1;min-width:0}
.thought-music-btn{padding:8px 14px;background:var(--bg-input);border:1px solid var(--border-color);border-radius:10px;color:var(--text-secondary);font-size:.8rem;cursor:pointer;font-family:var(--font-main);transition:var(--transition);display:flex;align-items:center;gap:5px;white-space:nowrap}
.thought-music-btn:hover{color:var(--text-primary);border-color:var(--text-muted)}

/* Arkadaş düşünceleri */
.thoughts-section-title{font-size:1rem;font-weight:700;color:var(--text-secondary);margin-bottom:16px;display:flex;align-items:center;gap:8px}
.friend-thoughts-grid{display:flex;flex-direction:column;gap:18px;padding-bottom:40px}

.friend-thought-item{display:flex;gap:14px;align-items:flex-start;animation:fadeIn .4s ease both}
.friend-thought-item:nth-child(2){animation-delay:.1s}
.friend-thought-item:nth-child(3){animation-delay:.2s}
.friend-thought-item:nth-child(4){animation-delay:.3s}
@keyframes fadeIn{from{opacity:0;transform:translateY(10px)}to{opacity:1;transform:translateY(0)}}
.friend-thought-avatar{width:42px;height:42px;border-radius:50%;object-fit:cover;border:2px solid var(--border-color);flex-shrink:0;margin-top:4px;cursor:pointer}
.friend-thought-name{font-size:.85rem;font-weight:700;margin-bottom:6px;cursor:pointer}
.friend-thought-name:hover{text-decoration:underline}
.friend-thought-empty{text-align:center;padding:40px 20px;color:var(--text-muted)}
.friend-thought-empty i{font-size:2.5rem;margin-bottom:12px;display:block}

/* Müzik sonuçları */
.music-result-item{display:flex;align-items:center;gap:12px;padding:10px 12px;border-radius:12px;cursor:pointer;transition:var(--transition);border:1px solid transparent}
.music-result-item:hover{background:rgba(255,255,255,.04);border-color:var(--border-color)}
.music-result-item img{width:48px;height:48px;border-radius:8px;object-fit:cover}
.music-result-item .music-info{flex:1;min-width:0}
.music-result-item .music-name{font-weight:600;font-size:.9rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.music-result-item .music-artist{font-size:.8rem;color:var(--text-muted);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.music-result-item .music-select-btn{padding:6px 14px;background:rgba(68,136,255,.15);color:var(--blue);border:none;border-radius:8px;font-size:.8rem;font-weight:600;cursor:pointer;font-family:var(--font-main)}
.music-result-item .music-select-btn:hover{background:rgba(68,136,255,.24)}
.music-actions{display:flex;align-items:center;gap:6px;flex-shrink:0}

/* Ön İzleme Butonları */
.music-preview-btn{width:32px;height:32px;border-radius:50%;background:rgba(255,255,255,.08);border:none;color:var(--text-primary);cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:.8rem;flex-shrink:0}
.music-preview-btn:hover{background:rgba(255,255,255,.14)}
.spotify-open-btn{width:32px;height:32px;border-radius:50%;background:rgba(255,255,255,.08);border:none;color:var(--text-primary);cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:.8rem;flex-shrink:0;text-decoration:none}
</style>

<script>
const TBASE = '<?= SITE_URL ?>/api.php';
const TTOKEN = localStorage.getItem('opensocial_token') || '';
let currentAudio = null;
let playerAudio = null;

// Kendi düşüncemi yükle
async function loadMyProfile() {
    // Önce sessionStorage'dan hızlı yükle (F5 flash'ını önler)
    try {
        const cached = sessionStorage.getItem('my_music_cache');
        if (cached) {
            const m = JSON.parse(cached);
            setMyMusicDisplay(m.name, m.preview_url, m.spotify_url, m.cover_url);
        }
    } catch (e) {}

    try {
        const r = await fetch(`${TBASE}?action=me`, { headers: { 'Authorization': 'Bearer ' + TTOKEN } });
        const d = await r.json();
        if (d.success) {
            const u = d.data.user || d.data;
            const display = document.getElementById('myThoughtDisplay');
            if (u.status_text) {
                display.innerHTML = `<div class="thought-bubble"><p>${esc(u.status_text)}</p><div class="thought-bubble-tail"></div><div class="thought-bubble-tail2"></div></div>`;
            }
            if (u.status_music) {
                let previewUrl = u.status_music_preview_url || '';
                let coverUrl = '';
                if (!previewUrl) {
                    try {
                        const ir = await fetch(`https://itunes.apple.com/search?term=${encodeURIComponent(u.status_music)}&entity=song&limit=1`);
                        const id = await ir.json();
                        if (id.results && id.results.length > 0) {
                            previewUrl = id.results[0].previewUrl || '';
                            coverUrl = id.results[0].artworkUrl100 ? id.results[0].artworkUrl100.replace('100x100bb', '300x300bb') : '';
                        }
                    } catch (e) {}
                }
                const musicCache = {
                    name: u.status_music,
                    preview_url: previewUrl,
                    spotify_url: u.status_music_url || '',
                    cover_url: coverUrl
                };
                sessionStorage.setItem('my_music_cache', JSON.stringify(musicCache));
                setMyMusicDisplay(musicCache.name, musicCache.preview_url, musicCache.spotify_url, musicCache.cover_url);
            } else {
                sessionStorage.removeItem('my_music_cache');
                setMyMusicDisplay('', '', '', '');
            }
            document.getElementById('thoughtInput').value = u.status_text || '';
            updateCharCount();
        }
    } catch (e) {}
}

function startEditThought() {
    document.getElementById('myThoughtDisplay').style.display = 'none';
    document.getElementById('myThoughtEdit').style.display = 'block';
    document.getElementById('thoughtInput').focus();
}

function cancelEditThought() {
    document.getElementById('myThoughtDisplay').style.display = 'block';
    document.getElementById('myThoughtEdit').style.display = 'none';
}

async function saveThought() {
    const text = document.getElementById('thoughtInput').value.trim();
    try {
        const r = await fetch(`${TBASE}?action=update_status`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Authorization': 'Bearer ' + TTOKEN },
            body: JSON.stringify({ status_text: text })
        });
        const d = await r.json();
        if (d.success) {
            const display = document.getElementById('myThoughtDisplay');
            if (text) {
                display.innerHTML = `<div class="thought-bubble"><p>${esc(text)}</p><div class="thought-bubble-tail"></div><div class="thought-bubble-tail2"></div></div>`;
            } else {
                display.innerHTML = '<div class="thought-placeholder" id="thoughtPlaceholder">Düşünceni paylaşmak için dokun...</div>';
            }
            cancelEditThought();
        } else { alert(d.message || 'Kaydedilemedi'); }
    } catch (e) { alert('Bağlantı hatası'); }
}

document.getElementById('thoughtInput').addEventListener('input', updateCharCount);
function updateCharCount() {
    document.getElementById('charCount').textContent = document.getElementById('thoughtInput').value.length;
}

// Arkadaşların düşünceleri
async function loadFriendThoughts() {
    try {
        const r = await fetch(`${TBASE}?action=friends`, { headers: { 'Authorization': 'Bearer ' + TTOKEN } });
        const d = await r.json();
        if (d.success) {
            const friends = (d.data.friends || []).filter(f => f.user.status_text || f.user.status_music);
            const el = document.getElementById('friendThoughts');

            if (friends.length === 0) {
                el.innerHTML = '<div class="friend-thought-empty"><i class="fas fa-cloud"></i><h3>Sessizlik...</h3><p>Arkadaşlarının henüz bir düşüncesi yok</p></div>';
                return;
            }

            el.innerHTML = friends.map(f => {
                const avatar = f.user.avatar || '<?= SITE_URL ?>/assets/img/avatars/default.png';
                let bubbleHtml = '';
                if (f.user.status_text) {
                    bubbleHtml += `<div class="thought-bubble"><p>${esc(f.user.status_text)}</p><div class="thought-bubble-tail"></div><div class="thought-bubble-tail2"></div></div>`;
                }
                if (f.user.status_music) {
                    const musicPayload = encodeMusicData({
                        name: f.user.status_music,
                        preview_url: f.user.status_music_preview_url || '',
                        spotify_url: f.user.status_music_url || '',
                        cover_url: '' 
                    });
                    bubbleHtml += `<button type="button" class="thought-music" onclick="playThoughtMusicPayload('${musicPayload}')"><i class="fas fa-play-circle"></i><span>${esc(f.user.status_music)}</span><small>Dinle</small></button>`;
                }
                return `<div class="friend-thought-item">
                    <img class="friend-thought-avatar" src="${esc(avatar)}" onclick="location.href='profil.php?id=${f.user.id}'" onerror="this.src='<?= SITE_URL ?>/assets/img/avatars/default.png'">
                    <div>
                        <div class="friend-thought-name" onclick="location.href='profil.php?id=${f.user.id}'">${esc(f.user.username)}</div>
                        ${bubbleHtml}
                    </div>
                </div>`;
            }).join('');
        }
    } catch (e) {
        document.getElementById('friendThoughts').innerHTML = '<div class="friend-thought-empty">Yüklenemedi</div>';
    }
}

// Müzik arama (Ücretsiz & Limitsiz Apple Music Arama API'si Entegrasyonu)
function openMusicSearch() {
    document.getElementById('musicSearchModal').style.display = 'flex';
    document.getElementById('musicQuery').focus();
}

async function searchMusic() {
    const q = document.getElementById('musicQuery').value.trim();
    if (!q) return;
    const el = document.getElementById('musicResults');
    el.innerHTML = '<div style="text-align:center;padding:20px;color:var(--text-muted)"><i class="fas fa-spinner fa-spin"></i> Aranıyor...</div>';

    try {
        const r = await fetch(`https://itunes.apple.com/search?term=${encodeURIComponent(q)}&entity=song&limit=15`);
        const d = await r.json();
        
        if (d.results && d.results.length > 0) {
            el.innerHTML = d.results.map(t => {
                const trackData = {
                    id: t.trackId || '',
                    name: t.trackName || '',
                    artists: t.artistName || '',
                    album: t.collectionName || '',
                    preview_url: t.previewUrl || '',
                    spotify_url: t.trackViewUrl || '',
                    cover_url: t.artworkUrl100 ? t.artworkUrl100.replace('100x100bb', '300x300bb') : '' 
                };
                
                const payload = encodeMusicData(trackData);
                return `
                <div class="music-result-item" onclick="selectMusicPayload('${payload}')">
                    ${trackData.cover_url ? `<img src="${esc(trackData.cover_url)}" alt="">` : ''}
                    <div class="music-info">
                        <div class="music-name">${esc(trackData.name)}</div>
                        <div class="music-artist">${esc(trackData.artists)}${trackData.album ? ' • ' + esc(trackData.album) : ''}</div>
                    </div>
                    <div class="music-actions">
                        ${trackData.preview_url ? `<button class="music-preview-btn" title="Oynatıcıyı aç" onclick="event.stopPropagation();playThoughtMusicPayload('${payload}')"><i class="fas fa-play"></i></button>` : ''}
                        <button class="music-select-btn" onclick="event.stopPropagation();selectMusicPayload('${payload}')">Seç</button>
                    </div>
                </div>`;
            }).join('');
        } else {
            el.innerHTML = '<div style="text-align:center;padding:20px;color:var(--text-muted)">Sonuç bulunamadı</div>';
        }
    } catch (e) {
        el.innerHTML = '<div style="text-align:center;padding:20px;color:var(--text-muted)">Arama sırasında bir hata oluştu</div>';
    }
}

function encodeMusicData(track) {
    return encodeURIComponent(JSON.stringify({
        id: track.id || '',
        name: track.name || '',
        artists: track.artists || '',
        album: track.album || '',
        preview_url: track.preview_url || '',
        spotify_url: track.spotify_url || '',
        cover_url: track.cover_url || ''
    })).replace(/'/g, '%27');
}

function decodeMusicData(payload) {
    try { return JSON.parse(decodeURIComponent(payload)); } catch (e) { return {}; }
}

// Şarkıya tıklandığında ne olacağını belirleyen ana fonksiyon
async function playThoughtMusicPayload(payload) {
    const track = decodeMusicData(payload);
    
    if (currentAudio) { currentAudio.pause(); currentAudio = null; }

    // Eğer şarkının ses önizleme dosyası ZATEN VARSA doğrudan modalı aç
    if (track.preview_url) {
        openMiniPlayer(track);
        return;
    }

    // EĞER SES DOSYASI YOKSA (Eski Spotify kayıtlarıysa), ARKAPLANDA OTOMATİK BUL!
    if (track.name) {
        try {
            let cleanQuery = track.name.replace(/ - /g, ' '); 
            const r = await fetch(`https://itunes.apple.com/search?term=${encodeURIComponent(cleanQuery)}&entity=song&limit=1`);
            const d = await r.json();
            
            if (d.results && d.results.length > 0) {
                track.preview_url = d.results[0].previewUrl || '';
                track.cover_url = d.results[0].artworkUrl100 ? d.results[0].artworkUrl100.replace('100x100bb', '300x300bb') : '';
                
                if (track.preview_url) {
                    openMiniPlayer(track);
                    return;
                }
            }
        } catch (e) {
            console.error("Eski şarkı için ses dosyası bulunamadı.", e);
        }
    }

    // Hiçbir şekilde bulunamazsa, son çare olarak Spotify linkini aç
    if (track.spotify_url) {
        openSpotifyUrl(encodeURIComponent(track.spotify_url));
    } else {
        alert("Bu şarkının ses dosyası bulunamadı.");
    }
}

function openMiniPlayer(track) {
    const audioEl = document.getElementById('customAudioPlayer');
    const coverEl = document.getElementById('playerCover');
    
    if (playerAudio) { playerAudio.pause(); }

    document.getElementById('playerName').textContent = track.name || 'Bilinmeyen Şarkı';
    
    let artistText = track.artists || '';
    if (!artistText && track.name && track.name.includes(' - ')) {
        const parts = track.name.split(' - ');
        document.getElementById('playerName').textContent = parts[0];
        artistText = parts[1];
    }
    document.getElementById('playerArtist').textContent = artistText || 'Müzik Ön İzleme';

    if (track.cover_url) {
        coverEl.src = track.cover_url;
    } else {
        const initial = (track.name || 'M').charAt(0).toUpperCase();
        coverEl.src = `https://ui-avatars.com/api/?name=${initial}&background=random&color=fff&size=150&font-size=0.5`;
    }

    audioEl.src = track.preview_url;
    document.getElementById('miniPlayerModal').style.display = 'flex';
    playerAudio = audioEl;

    audioEl.play().catch(() => console.log("Otomatik oynatma engellendi, kullanıcının butona basması gerekiyor."));
}

function closeMiniPlayer() {
    const audioEl = document.getElementById('customAudioPlayer');
    audioEl.pause();
    audioEl.src = '';
    playerAudio = null;
    document.getElementById('miniPlayerModal').style.display = 'none';
}

function openSpotifyUrl(encodedUrl) {
    const url = decodeURIComponent(encodedUrl || '');
    if (url && /^https?:\/\//.test(url)) {
        window.open(url, '_blank', 'noopener,noreferrer');
    }
}

function setMyMusicDisplay(name, previewUrl = '', spotifyUrl = '', coverUrl = '') {
    const textEl = document.getElementById('myMusicText');
    const displayEl = document.getElementById('myMusicDisplay');
    textEl.textContent = name || 'Müzik eklenmedi';
    
    const payload = encodeMusicData({ 
        name: name, 
        preview_url: previewUrl, 
        spotify_url: spotifyUrl,
        cover_url: coverUrl
    });
    
    displayEl.style.cursor = name ? 'pointer' : 'default';
    displayEl.onclick = name ? () => playThoughtMusicPayload(payload) : null;
    displayEl.title = name ? 'Müziği oynat' : '';
}

function selectMusicPayload(payload) {
    selectMusic(decodeMusicData(payload));
}

async function selectMusic(track) {
    const name = `${track.name || ''}${track.artists ? ' - ' + track.artists : ''}`.trim();
    if (!name) return alert('Şarkı adı alınamadı');

    try {
        const r = await fetch(`${TBASE}?action=update_status`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Authorization': 'Bearer ' + TTOKEN },
            body: JSON.stringify({
                status_music: name,
                status_music_url: track.spotify_url || '',
                status_music_preview_url: track.preview_url || ''
            })
        });
        const d = await r.json();
        if (d.success) {
            const musicCache = {
                name: name,
                preview_url: track.preview_url || '',
                spotify_url: track.spotify_url || '',
                cover_url: track.cover_url || ''
            };
            sessionStorage.setItem('my_music_cache', JSON.stringify(musicCache));
            setMyMusicDisplay(name, musicCache.preview_url, musicCache.spotify_url, musicCache.cover_url);
            document.getElementById('musicSearchModal').style.display = 'none';
            if (currentAudio) { currentAudio.pause(); currentAudio = null; }
            if (playerAudio) { playerAudio.pause(); playerAudio = null; }
            loadFriendThoughts();
        } else { alert(d.message || 'Kaydedilemedi'); }
    } catch (e) { alert('Hata'); }
}

function esc(t) { const d = document.createElement('div'); d.textContent = t || ''; return d.innerHTML; }

// Init
loadMyProfile();
loadFriendThoughts();
</script>

<?php include 'includes/footer.php'; ?>