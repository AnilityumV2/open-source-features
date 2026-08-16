<?php
require_once 'includes/config.php';
if (session_status() === PHP_SESSION_NONE) { @session_start(); }
if (empty($_SESSION['user_id'])) { header('Location: /giris.php'); exit; }
if (!defined('SITE_URL')) define('SITE_URL', 'https://example.com');
?>
<!doctype html>
<html lang="tr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Mesajlar — OpenSocial</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<style>
:root{
  --bg:#05070d; --panel:#0a0f1c; --panel2:#0f1626; --panel3:#16203a;
  --line:rgba(59,130,246,.18); --accent:#3b82f6; --accent2:#06b6d4;
  --text:#e6f1ff; --muted:#8ea3c0; --green:#22c55e; --red:#ef4444; --orange:#f59e0b;
}
*{box-sizing:border-box;margin:0;padding:0}
body{background:var(--bg);color:var(--text);font-family:Inter,'Segoe UI',sans-serif;height:100vh;overflow:hidden}
button{font-family:inherit;cursor:pointer;border:none;background:none;color:inherit}
input,select{font-family:inherit}
::-webkit-scrollbar{width:6px;height:6px}
::-webkit-scrollbar-thumb{background:rgba(59,130,246,.35);border-radius:3px}
::-webkit-scrollbar-track{background:transparent}

.topbar{height:56px;display:flex;align-items:center;justify-content:space-between;padding:0 16px;background:var(--panel);border-bottom:1px solid var(--line)}
.topbar-left{display:flex;align-items:center;gap:14px}
.logo{width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,var(--accent),var(--accent2));display:grid;place-items:center;font-size:.9rem;color:#fff}
.back-btn{display:flex;align-items:center;gap:6px;color:var(--muted);font-size:.85rem;font-weight:600}
.back-btn:hover{color:var(--text)}
.page-title{display:flex;align-items:center;gap:8px;color:var(--accent);font-weight:700;font-size:.95rem}
.topbar-right{display:flex;align-items:center;gap:10px}
.palette-btn{width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,var(--accent),var(--accent2));display:grid;place-items:center;color:#fff;font-size:.9rem;transition:.2s}
.palette-btn:hover{transform:scale(1.08)}
.user-pill{display:flex;align-items:center;gap:8px;background:var(--panel2);border:1px solid var(--line);border-radius:999px;padding:4px 12px 4px 4px;font-size:.85rem;font-weight:600;text-decoration:none;color:var(--text)}
.user-pill img{width:28px;height:28px;border-radius:50%;object-fit:cover;background:var(--panel3)}

.body{display:flex;height:calc(100vh - 56px)}
.sidebar{width:290px;flex-shrink:0;background:var(--panel);border-right:1px solid var(--line);display:flex;flex-direction:column}
.sb-head{display:flex;align-items:center;justify-content:space-between;padding:14px 14px 10px}
.sb-title{font-size:.72rem;font-weight:800;letter-spacing:1px;color:var(--muted)}
.sb-actions{display:flex;gap:6px}
.sb-act{width:30px;height:30px;border-radius:8px;background:var(--panel2);border:1px solid var(--line);color:var(--accent);display:grid;place-items:center;font-size:.8rem;transition:.15s}
.sb-act:hover{background:var(--accent);color:#fff}
.sb-search{margin:0 14px 10px;position:relative}
.sb-search i{position:absolute;left:10px;top:50%;transform:translateY(-50%);color:var(--muted);font-size:.8rem}
.sb-search input{width:100%;background:var(--panel2);border:1px solid var(--line);border-radius:8px;padding:8px 10px 8px 30px;color:var(--text);font-size:.85rem;outline:none}
.sb-search input:focus{border-color:var(--accent)}
.tabs{display:flex;border-bottom:1px solid var(--line);padding:0 8px}
.tab{flex:1;padding:9px 4px;font-size:.78rem;font-weight:700;color:var(--muted);border-bottom:2px solid transparent;transition:.15s;position:relative}
.tab:hover{color:var(--text)}
.tab.active{color:var(--accent);border-bottom-color:var(--accent)}
.req-badge{position:absolute;top:4px;right:2px;background:var(--red);color:#fff;font-size:.6rem;font-weight:800;min-width:14px;height:14px;border-radius:7px;display:grid;place-items:center;padding:0 3px}
.list{flex:1;overflow-y:auto;padding:8px}
.conv-item{display:flex;align-items:center;gap:10px;padding:10px;border-radius:12px;cursor:pointer;transition:.15s;margin-bottom:4px;border:1px solid transparent}
.conv-item:hover{background:var(--panel2)}
.conv-item.active{background:linear-gradient(135deg,rgba(37,99,235,.25),rgba(6,182,212,.15));border-color:rgba(59,130,246,.4)}
.conv-av{position:relative;flex-shrink:0}
.conv-av img{width:42px;height:42px;border-radius:50%;object-fit:cover;background:var(--panel3)}
.conv-av .dot{position:absolute;bottom:0;right:0;width:11px;height:11px;border-radius:50%;background:var(--green);border:2px solid var(--panel)}
.conv-info{flex:1;min-width:0}
.conv-top{display:flex;justify-content:space-between;align-items:center;gap:6px}
.conv-name{font-size:.88rem;font-weight:700;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.conv-time{font-size:.68rem;color:var(--accent);font-weight:700;flex-shrink:0}
.conv-bottom{display:flex;justify-content:space-between;align-items:center;gap:6px;margin-top:2px}
.conv-last{font-size:.75rem;color:var(--muted);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.conv-badge{font-size:.62rem;font-weight:800;color:var(--orange);background:rgba(245,158,11,.15);border:1px solid rgba(245,158,11,.35);padding:1px 7px;border-radius:6px;flex-shrink:0}
.unread-pill{background:var(--accent);color:#fff;font-size:.62rem;font-weight:800;min-width:16px;height:16px;border-radius:8px;display:grid;place-items:center;padding:0 4px}
.empty-note{text-align:center;color:var(--muted);font-size:.8rem;padding:30px 10px;line-height:1.6}

.voice-bar{display:none;border-top:1px solid var(--line);background:linear-gradient(180deg,rgba(34,197,94,.1),rgba(10,15,28,.95));padding:10px 12px;flex-direction:column;gap:8px}
.voice-bar.open{display:flex}
.vb-top{display:flex;align-items:center;gap:8px;font-size:.78rem;font-weight:800;color:var(--green)}
.vb-top i.fa-signal{animation:pulse2 1.4s infinite}
@keyframes pulse2{0%,100%{opacity:1}50%{opacity:.4}}
.vb-dis{margin-left:auto;width:28px;height:28px;border-radius:8px;background:rgba(239,68,68,.15);color:var(--red);display:grid;place-items:center}
.vb-dis:hover{background:var(--red);color:#fff}
.vb-sub{font-size:.68rem;color:var(--muted);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.vb-actions{display:flex;gap:6px}
.vb-actions button{flex:1;height:32px;border-radius:8px;background:var(--panel2);border:1px solid var(--line);color:var(--muted);display:grid;place-items:center;font-size:.8rem;transition:.15s}
.vb-actions button:hover{color:var(--text);border-color:var(--accent)}
.vb-actions button.muted{background:var(--red);color:#fff;border-color:var(--red)}

.chat{flex:1;min-width:0;display:flex;flex-direction:column;position:relative}
.chat-header{height:60px;flex-shrink:0;display:flex;align-items:center;justify-content:space-between;padding:0 16px;background:rgba(10,15,28,.92);border-bottom:1px solid var(--line);backdrop-filter:blur(6px);z-index:5}
.ch-left{display:flex;align-items:center;gap:12px;min-width:0}
.ch-left img{width:40px;height:40px;border-radius:50%;object-fit:cover;background:var(--panel3)}
.ch-name{font-weight:800;font-size:.95rem}
.ch-sub{font-size:.72rem;color:var(--muted)}
.ch-badge{display:inline-flex;align-items:center;gap:5px;font-size:.66rem;font-weight:800;color:var(--green);background:rgba(34,197,94,.12);border:1px solid rgba(34,197,94,.4);border-radius:999px;padding:2px 9px;margin-left:8px}
.ch-actions{display:flex;gap:8px}
.ch-btn{width:34px;height:34px;border-radius:9px;background:var(--panel2);border:1px solid var(--line);color:var(--muted);display:grid;place-items:center;font-size:.85rem;transition:.15s}
.ch-btn:hover{color:var(--accent);border-color:var(--accent)}
.ch-btn.danger:hover{color:var(--red);border-color:var(--red)}
.ch-btn.call:hover{color:var(--green);border-color:var(--green)}

.chat-area{flex:1;min-height:0;position:relative;background:linear-gradient(180deg,#0a0f1c 0%,#05070d 100%);background-size:cover;background-position:center}
.chat-area .overlay{position:absolute;inset:0;background:rgba(2,6,16,.4);pointer-events:none}
.drop-overlay{position:absolute;inset:8px;z-index:9;border:3px dashed var(--accent);border-radius:16px;background:rgba(5,10,25,.85);display:none;flex-direction:column;align-items:center;justify-content:center;gap:12px;color:var(--accent);font-weight:800;font-size:1rem;pointer-events:none;backdrop-filter:blur(4px)}
.drop-overlay.show{display:flex}
.drop-overlay i{font-size:3rem;animation:bounce 1s infinite}
@keyframes bounce{0%,100%{transform:translateY(0)}50%{transform:translateY(-10px)}}
.messages{position:relative;z-index:1;height:100%;overflow-y:auto;padding:18px 20px;display:flex;flex-direction:column;gap:4px}

.day-sep{display:flex;align-items:center;gap:12px;margin:14px 0}
.day-sep::before,.day-sep::after{content:'';flex:1;height:1px;background:rgba(59,130,246,.3)}
.day-sep span{background:linear-gradient(135deg,var(--accent),var(--accent2));color:#fff;font-size:.68rem;font-weight:800;border-radius:999px;padding:4px 14px}

.msg-row{display:flex;flex-direction:column;max-width:70%;position:relative;margin:3px 0}
.msg-row.mine{align-self:flex-end;align-items:flex-end}
.msg-row.theirs{align-self:flex-start;align-items:flex-start}
.msg-head{display:flex;align-items:center;gap:6px;margin-bottom:3px}
.msg-head img{width:24px;height:24px;border-radius:50%;object-fit:cover}
.msg-author{font-size:.7rem;font-weight:700;color:var(--accent)}
.bubble{padding:9px 14px;border-radius:16px;font-size:.88rem;line-height:1.45;word-break:break-word;position:relative;max-width:100%}
.mine .bubble{background:linear-gradient(135deg,#2563eb,#06b6d4);color:#fff;border-bottom-right-radius:5px;box-shadow:0 4px 14px rgba(37,99,235,.35)}
.theirs .bubble{background:rgba(15,22,38,.9);border:1px solid var(--line);border-bottom-left-radius:5px}
.bubble img.msg-img{max-width:260px;max-height:260px;border-radius:10px;display:block;cursor:pointer}
.bubble img.msg-sticker{width:110px;height:110px;object-fit:contain}
.bubble video{max-width:280px;border-radius:10px;display:block}
.bubble audio{max-width:240px;display:block;margin-top:2px}
.file-card{display:flex;align-items:center;gap:10px;background:rgba(5,10,25,.6);border:1px solid var(--line);border-radius:12px;padding:10px 12px;margin-top:4px;text-decoration:none;color:var(--text);min-width:200px;transition:.15s}
.file-card:hover{border-color:var(--accent);transform:translateY(-1px)}
.file-card i{font-size:1.4rem;color:var(--accent)}
.file-card b{font-size:.8rem;display:block;max-width:180px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.file-card span{font-size:.66rem;color:var(--muted)}
.reply-quote{font-size:.72rem;border-left:3px solid var(--accent);padding:3px 8px;margin-bottom:6px;border-radius:4px;background:rgba(255,255,255,.08)}
.reply-quote b{color:#bfdbfe}
.msg-meta{display:flex;align-items:center;gap:5px;margin-top:3px;font-size:.64rem;color:var(--muted)}
.mine .msg-meta{justify-content:flex-end}
.msg-meta .ticks{color:var(--accent)}
.msg-acts{position:absolute;top:-14px;display:none;gap:4px;z-index:3;background:var(--panel2);border:1px solid var(--line);border-radius:999px;padding:3px 5px;box-shadow:0 4px 12px rgba(0,0,0,.4)}
.mine .msg-acts{left:0;transform:translateX(-100%)}
.theirs .msg-acts{right:0;transform:translateX(100%)}
.msg-row:hover .msg-acts{display:flex}
.m-act{width:24px;height:24px;border-radius:50%;display:grid;place-items:center;font-size:.72rem;color:var(--muted)}
.m-act:hover{color:var(--accent);background:rgba(59,130,246,.15)}
.react-pop{position:absolute;top:-46px;z-index:6;display:none;gap:2px;background:var(--panel2);border:1px solid var(--line);border-radius:999px;padding:4px 6px;box-shadow:0 6px 16px rgba(0,0,0,.5)}
.react-pop.open{display:flex}
.react-pop span{font-size:1rem;cursor:pointer;padding:2px 3px;border-radius:6px;transition:.1s}
.react-pop span:hover{transform:scale(1.25)}
.reactions{display:flex;gap:4px;margin-top:4px;flex-wrap:wrap}
.react-pill{display:flex;align-items:center;gap:4px;font-size:.72rem;background:rgba(15,22,38,.9);border:1px solid var(--line);border-radius:999px;padding:2px 8px;cursor:pointer}
.react-pill.me{border-color:var(--accent);background:rgba(59,130,246,.2)}
.react-pill .rc{color:var(--muted);font-size:.66rem;font-weight:700}
.new-msg-jump{position:absolute;bottom:80px;left:50%;transform:translateX(-50%);z-index:6;background:var(--accent);color:#fff;font-size:.72rem;font-weight:800;border-radius:999px;padding:6px 14px;display:none;box-shadow:0 6px 16px rgba(37,99,235,.4);cursor:pointer}

.composer{flex-shrink:0;display:flex;align-items:center;gap:8px;padding:10px 16px;background:rgba(10,15,28,.92);border-top:1px solid var(--line);backdrop-filter:blur(6px);z-index:5}
.comp-btn{width:38px;height:38px;border-radius:10px;background:var(--panel2);border:1px solid var(--line);color:var(--muted);display:grid;place-items:center;font-size:.95rem;transition:.15s;flex-shrink:0}
.comp-btn:hover{color:var(--accent);border-color:var(--accent)}
.comp-input{flex:1;background:var(--panel2);border:1px solid var(--line);border-radius:12px;padding:10px 14px;color:var(--text);font-size:.88rem;outline:none}
.comp-input:focus{border-color:var(--accent)}
.send-btn{width:42px;height:42px;border-radius:12px;background:linear-gradient(135deg,var(--accent),var(--accent2));color:#fff;display:grid;place-items:center;font-size:.95rem;flex-shrink:0;transition:.15s}
.send-btn:hover{transform:scale(1.06)}
.reply-banner{display:none;align-items:center;justify-content:space-between;padding:7px 16px;background:var(--panel2);border-top:1px solid var(--line);font-size:.78rem;color:var(--muted);z-index:5}
.reply-banner b{color:var(--accent)}
.file-preview{display:none;align-items:center;gap:10px;padding:8px 16px;background:var(--panel2);border-top:1px solid var(--line);z-index:5}
.file-preview .fp-ic{width:44px;height:44px;border-radius:8px;border:1px solid var(--line);background:var(--panel3);display:grid;place-items:center;color:var(--accent);font-size:1.1rem;overflow:hidden;flex-shrink:0}
.file-preview .fp-ic img{width:100%;height:100%;object-fit:cover}
.file-preview .fn{font-size:.78rem;font-weight:600;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.file-preview .fs{font-size:.68rem;color:var(--muted)}

.statusbar{position:absolute;bottom:0;left:50%;transform:translateX(-50%) translateY(100%);background:rgba(10,15,28,.95);border:1px solid var(--line);border-bottom:none;border-radius:12px 12px 0 0;padding:7px 18px;font-size:.75rem;color:var(--muted);display:flex;align-items:center;gap:8px;z-index:8;transition:.25s}
.statusbar.show{transform:translateX(-50%) translateY(0)}
.statusbar i{color:var(--orange)}

.bgpanel{position:fixed;top:56px;right:0;bottom:0;width:330px;background:rgba(10,15,28,.97);border-left:1px solid var(--line);z-index:50;transform:translateX(105%);transition:transform .25s ease;display:flex;flex-direction:column;backdrop-filter:blur(8px)}
.bgpanel.open{transform:translateX(0)}
.bp-head{display:flex;align-items:center;justify-content:space-between;padding:14px 16px;border-bottom:1px solid var(--line)}
.bp-title{font-size:.88rem;font-weight:800;display:flex;align-items:center;gap:8px}
.bp-close{width:30px;height:30px;border-radius:8px;background:var(--panel2);color:var(--muted);display:grid;place-items:center}
.bp-close:hover{color:var(--red)}
.bp-body{flex:1;overflow-y:auto;padding:16px}
.swatch-grid{display:grid;grid-template-columns:repeat(6,1fr);gap:8px}
.swatch{height:30px;border-radius:8px;cursor:pointer;border:2px solid transparent;transition:.12s}
.swatch:hover{transform:scale(1.1)}
.swatch.sel{border-color:#fff;box-shadow:0 0 0 2px var(--accent)}
.bp-apply-row{display:flex;align-items:center;gap:10px;margin:14px 0 4px}
.bp-preview{width:34px;height:34px;border-radius:9px;background:linear-gradient(135deg,var(--accent),var(--accent2));border:1px solid var(--line);flex-shrink:0}
.bp-apply{flex:1;padding:9px;border-radius:9px;background:rgba(59,130,246,.15);border:1px solid rgba(59,130,246,.5);color:var(--accent);font-size:.8rem;font-weight:800;transition:.15s}
.bp-apply:hover{background:var(--accent);color:#fff}
.bp-label{font-size:.66rem;font-weight:800;letter-spacing:1px;color:var(--muted);margin:16px 0 8px}
.bp-color-row{display:flex;gap:10px;align-items:center}
.bp-color-row input[type=color]{width:44px;height:38px;border-radius:9px;border:1px solid var(--line);background:var(--panel2);padding:3px;cursor:pointer}
.bp-upload{width:100%;border:2px dashed rgba(59,130,246,.5);border-radius:10px;padding:11px;color:var(--muted);font-size:.82rem;font-weight:700;display:flex;align-items:center;justify-content:center;gap:8px;transition:.15s}
.bp-upload:hover{border-color:var(--accent);color:var(--accent)}
.bp-img-preview{margin-top:10px;border-radius:10px;overflow:hidden;border:1px solid var(--line);display:none}
.bp-img-preview img{width:100%;height:110px;object-fit:cover;display:block}
.bp-foot{padding:12px 16px;border-top:1px solid var(--line)}
.bp-reset{width:100%;padding:10px;border-radius:10px;background:var(--panel2);border:1px solid var(--line);color:var(--muted);font-size:.8rem;font-weight:700;display:flex;align-items:center;justify-content:center;gap:8px}
.bp-reset:hover{color:var(--red);border-color:var(--red)}

.modal-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.7);z-index:200;align-items:center;justify-content:center;backdrop-filter:blur(3px)}
.modal-overlay.open{display:flex}
.modal{width:420px;max-width:92vw;background:var(--panel);border:1px solid var(--line);border-radius:14px;overflow:hidden;animation:pop .18s ease}
@keyframes pop{from{opacity:0;transform:scale(.94)}to{opacity:1;transform:scale(1)}}
.modal-head{padding:16px 18px;font-weight:800;font-size:.95rem;border-bottom:1px solid var(--line);display:flex;align-items:center;gap:8px}
.modal-body{padding:16px 18px;display:flex;flex-direction:column;gap:12px;max-height:50vh;overflow-y:auto}
.modal-body input{background:var(--panel2);border:1px solid var(--line);border-radius:9px;padding:10px 12px;color:var(--text);font-size:.88rem;outline:none;width:100%}
.modal-body input:focus{border-color:var(--accent)}
.search-result{display:flex;align-items:center;gap:10px;padding:8px;border-radius:10px;cursor:pointer}
.search-result:hover{background:var(--panel2)}
.search-result img{width:36px;height:36px;border-radius:50%;object-fit:cover}
.modal-foot{padding:12px 18px;background:var(--panel2);display:flex;justify-content:flex-end;gap:8px}
.btn{padding:9px 16px;border-radius:9px;font-size:.82rem;font-weight:700}
.btn.ghost{color:var(--muted)}
.btn.ghost:hover{color:var(--text)}
.friend-card{display:flex;align-items:center;gap:10px;padding:9px;border-radius:10px;border-top:1px solid var(--line)}
.friend-card img{width:38px;height:38px;border-radius:50%;object-fit:cover}
.friend-card .fi{flex:1;min-width:0}
.friend-card .fn2{font-size:.86rem;font-weight:700}
.friend-card .fs{font-size:.72rem;color:var(--muted);overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.f-act{width:30px;height:30px;border-radius:50%;background:var(--panel2);border:1px solid var(--line);color:var(--muted);display:grid;place-items:center;font-size:.75rem}
.f-act:hover{color:var(--accent);border-color:var(--accent)}
.f-act.ok:hover{color:var(--green);border-color:var(--green)}
.f-act.no:hover{color:var(--red);border-color:var(--red)}
.server-item{display:flex;align-items:center;gap:10px;padding:9px;border-radius:10px;cursor:pointer}
.server-item:hover{background:var(--panel2)}
.server-icon{width:38px;height:38px;border-radius:12px;background:var(--panel3);display:grid;place-items:center;font-size:1.1rem}
.chan-item{display:flex;align-items:center;gap:8px;padding:7px 10px 7px 26px;border-radius:8px;cursor:pointer;color:var(--muted);font-size:.84rem}
.chan-item:hover{background:var(--panel2);color:var(--text)}
.chan-item.active{background:rgba(59,130,246,.2);color:var(--accent)}

.call-overlay{display:none;position:fixed;inset:0;background:rgba(3,6,12,.97);z-index:300;flex-direction:column;backdrop-filter:blur(8px)}
.call-overlay.open{display:flex}
.call-top{display:flex;align-items:center;justify-content:space-between;padding:12px 20px;flex-shrink:0}
.call-top-left{display:flex;align-items:center;gap:10px;font-weight:800;font-size:.95rem}
.call-top-left>i{color:var(--muted)}
.call-timer{color:var(--green);font-size:.72rem;font-weight:800;background:rgba(34,197,94,.12);border:1px solid rgba(34,197,94,.35);padding:3px 12px;border-radius:999px}
.call-min{width:34px;height:34px;border-radius:9px;background:var(--panel2);border:1px solid var(--line);color:var(--muted);display:grid;place-items:center}
.call-min:hover{color:var(--text)}
.call-stage-wrap{flex:1;display:flex;align-items:stretch;justify-content:center;padding:0 24px;min-height:0}
.call-stage{position:relative;width:100%;border-radius:12px;border:2px solid rgba(34,197,94,.55);background:linear-gradient(180deg,#101828 0%,#0a0f1c 100%);overflow:hidden;box-shadow:0 0 0 1px rgba(34,197,94,.15),0 20px 60px rgba(0,0,0,.55)}
.call-stage video#remoteVideo{position:absolute;inset:0;width:100%;height:100%;object-fit:contain;background:transparent}
.call-center-av{position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);width:120px;height:120px;border-radius:50%;overflow:hidden;border:3px solid rgba(255,255,255,.14);box-shadow:0 10px 50px rgba(0,0,0,.7);animation:pulse 1.8s ease-in-out infinite}
@keyframes pulse{0%,100%{box-shadow:0 0 0 0 rgba(34,197,94,.35)}50%{box-shadow:0 0 0 22px rgba(34,197,94,0)}}
.call-center-av img{width:100%;height:100%;object-fit:cover}
.call-nametag{position:absolute;left:14px;bottom:12px;background:rgba(0,0,0,.78);padding:5px 14px;border-radius:8px;font-size:.8rem;font-weight:700;z-index:3}
.call-share-label{position:absolute;top:12px;left:14px;display:none;align-items:center;gap:8px;background:rgba(0,0,0,.78);padding:5px 12px;border-radius:8px;font-size:.72rem;font-weight:700;color:var(--green);z-index:3}
.call-share-label.show{display:flex}
.call-stage video.local{position:absolute;right:12px;bottom:12px;width:26%;min-width:150px;aspect-ratio:16/9;border-radius:10px;border:1px solid rgba(255,255,255,.2);object-fit:cover;box-shadow:0 10px 30px rgba(0,0,0,.6);z-index:3;background:#000}
.call-incoming{position:absolute;top:14px;left:50%;transform:translateX(-50%);display:none;gap:10px;background:rgba(10,15,28,.95);border:1px solid var(--line);border-radius:14px;padding:10px 14px;z-index:6;align-items:center}
.call-incoming.open{display:flex}
.call-incoming span{font-size:.8rem;font-weight:700;color:var(--green);margin-right:6px}
.ci-btn{width:42px;height:42px;border-radius:50%;display:grid;place-items:center;font-size:1rem;color:#fff}
.ci-btn.accept{background:var(--green)}
.ci-btn.decline{background:var(--red)}
.call-controls{display:flex;align-items:center;justify-content:center;gap:14px;padding:16px;flex-shrink:0}
.ctrl-group{display:flex;gap:6px;background:rgba(15,22,38,.92);border:1px solid var(--line);border-radius:12px;padding:6px}
.cbtn2{width:52px;height:42px;border-radius:9px;display:grid;place-items:center;font-size:1.05rem;color:var(--text);transition:.15s}
.cbtn2:hover{background:rgba(59,130,246,.18)}
.cbtn2.muted{background:var(--red);color:#fff}
.cbtn2.active-share{background:var(--accent);color:#fff}
.cbtn2.end{background:var(--red);color:#fff;width:70px;border-radius:12px}
.cbtn2.end:hover{background:#dc2626}
@media(max-width:860px){.sidebar{width:78px}.sb-head,.sb-search,.tabs,.conv-info,.voice-bar{display:none}.conv-item{justify-content:center}.bgpanel{width:100%}}
</style>
</head>
<body>

<div class="topbar">
  <div class="topbar-left">
    <div class="logo"><i class="fa-solid fa-water"></i></div>
    <button class="back-btn" onclick="history.back()"><i class="fa-solid fa-chevron-left"></i> Geri</button>
    <div class="page-title"><i class="fa-solid fa-paper-plane"></i> Mesajlar</div>
  </div>
  <div class="topbar-right">
    <button class="palette-btn" onclick="toggleBgPanel()" title="Sohbet Arka Planı"><i class="fa-solid fa-palette"></i></button>
    <a class="user-pill" href="<?= SITE_URL ?>/profile_link.php?user_id=<?= (int)$_SESSION['user_id'] ?>">
      <img src="<?= !empty($_SESSION['avatar']) ? htmlspecialchars($_SESSION['avatar']) : SITE_URL.'/assets/img/avatars/default.png' ?>" onerror="this.src='<?= SITE_URL ?>/assets/img/avatars/default.png'">
      <span><?= htmlspecialchars($_SESSION['username'] ?? 'Kullanıcı') ?></span>
    </a>
  </div>
</div>

<div class="body">
  <aside class="sidebar">
    <div class="sb-head">
      <span class="sb-title">MESAJLAR</span>
      <div class="sb-actions">
        <button class="sb-act" title="Yeni Mesaj" onclick="openModal('modalNewDm')"><i class="fa-solid fa-pen-to-square"></i></button>
        <button class="sb-act" title="Arkadaş Ekle" onclick="openModal('modalAddFriend')"><i class="fa-solid fa-user-plus"></i></button>
      </div>
    </div>
    <div class="sb-search"><i class="fa-solid fa-magnifying-glass"></i><input id="searchConv" placeholder="Konuşma ara..." oninput="renderCurrentList()"></div>
    <div class="tabs">
      <button class="tab active" data-tab="dm" onclick="switchTab('dm')">DM</button>
      <button class="tab" data-tab="grup" onclick="switchTab('grup')">Grup</button>
      <button class="tab" data-tab="arkadas" onclick="switchTab('arkadas')">Arkadaşlar</button>
      <button class="tab" data-tab="istek" onclick="switchTab('istek')">İstekler<span class="req-badge" id="reqBadge" style="display:none">0</span></button>
    </div>
    <div class="list" id="sideList"></div>
    <div class="voice-bar" id="voiceBar">
      <div class="vb-top"><i class="fa-solid fa-signal"></i><span id="vbTitle">Ses Bağlantısı Kuruldu</span><button class="vb-dis" onclick="endCall()" title="Bağlantıyı Kes"><i class="fa-solid fa-phone-slash"></i></button></div>
      <div class="vb-sub" id="vbSub">—</div>
      <div class="vb-actions">
        <button id="vbMic" onclick="toggleCallMic()" title="Mikrofon"><i class="fa-solid fa-microphone"></i></button>
        <button id="vbCam" onclick="toggleCallCam()" title="Kamera"><i class="fa-solid fa-video"></i></button>
        <button id="vbShare" onclick="toggleScreenShare()" title="Ekranı Paylaş"><i class="fa-solid fa-display"></i></button>
        <button onclick="expandCall()" title="Aramayı Büyüt"><i class="fa-solid fa-up-right-and-down-left-from-center"></i></button>
      </div>
    </div>
  </aside>

  <main class="chat">
    <div class="chat-header" id="chatHeader" style="display:none">
      <div class="ch-left">
        <img id="chAvatar" src="">
        <div style="min-width:0">
          <div class="ch-name" id="chName">—</div>
          <div class="ch-sub" id="chSub"></div>
        </div>
        <span class="ch-badge" id="chEncBadge"><i class="fa-solid fa-lock"></i> Şifreli</span>
      </div>
      <div class="ch-actions" id="chActions">
        <button class="ch-btn call" title="Sesli Arama" onclick="startCall('voice')"><i class="fa-solid fa-phone"></i></button>
        <button class="ch-btn call" title="Görüntülü Arama" onclick="startCall('video')"><i class="fa-solid fa-video"></i></button>
        <button class="ch-btn" title="Profili Görüntüle" onclick="openProfile()"><i class="fa-solid fa-user"></i></button>
        <button class="ch-btn danger" title="Engelle / Engeli Kaldır" onclick="toggleBlock()"><i class="fa-solid fa-ban"></i></button>
      </div>
    </div>

    <div class="chat-area" id="chatArea">
      <div class="overlay"></div>
      <div class="drop-overlay" id="dropOverlay"><i class="fa-solid fa-cloud-arrow-down"></i><div>Dosyayı buraya bırak 📎</div></div>
      <div class="messages" id="messageList">
        <div class="empty-note" style="margin:auto"><i class="fa-solid fa-comments" style="font-size:2.4rem;color:var(--accent);display:block;margin-bottom:10px"></i>Bir sohbet seç ve konuşmaya başla 💬<br><span style="font-size:.7rem">Dosyaları buraya sürükleyerek de yükleyebilirsin</span></div>
      </div>
      <button class="new-msg-jump" id="jumpBtn" onclick="jumpBottom()">↓ Yeni mesajlar</button>
    </div>

    <div class="reply-banner" id="replyBanner"><span><b id="replyAuthor"></b> kişisine yanıt veriyorsun</span><button class="m-act" onclick="cancelReply()"><i class="fa-solid fa-xmark"></i></button></div>
    <div class="file-preview" id="filePreview">
      <div class="fp-ic" id="fpIc"><i class="fa-solid fa-file"></i></div>
      <div style="flex:1;min-width:0"><div class="fn" id="fpName"></div><div class="fs" id="fpSize"></div></div>
      <button class="m-act" onclick="clearFile()"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <div class="composer" id="composer" style="display:none">
      <button class="comp-btn" title="Dosya Ekle (max 5 GB) — veya sürükle bırak" onclick="document.getElementById('msgFile').click()"><i class="fa-solid fa-circle-plus"></i></button>
      <input type="file" id="msgFile" style="display:none" onchange="stageFile(this.files[0]);this.value=''">
      <input class="comp-input" id="msgInput" placeholder="Bir mesaj yaz..." onkeypress="if(event.key==='Enter')sendMessage()">
      <button class="send-btn" onclick="sendMessage()"><i class="fa-solid fa-paper-plane"></i></button>
    </div>
    <div class="statusbar" id="statusBar"><i class="fa-solid fa-circle-exclamation"></i><span id="statusText"></span></div>
  </main>
</div>

<aside class="bgpanel" id="bgPanel">
  <div class="bp-head">
    <span class="bp-title"><i class="fa-solid fa-palette" style="color:var(--accent)"></i> Sohbet Arka Planı</span>
    <button class="bp-close" onclick="toggleBgPanel()"><i class="fa-solid fa-xmark"></i></button>
  </div>
  <div class="bp-body">
    <div class="swatch-grid" id="gradGrid"></div>
    <div class="bp-apply-row"><div class="bp-preview" id="bpPreview"></div><button class="bp-apply" onclick="applySelectedBg()"><i class="fa-solid fa-check"></i> Uygula</button></div>
    <div class="bp-label">HAZIR RENKLER</div>
    <div class="swatch-grid" id="presetGrid"></div>
    <div class="bp-label">ÖZEL RENK</div>
    <div class="bp-color-row"><input type="color" id="customColor" value="#0a0f1c"><button class="bp-apply" onclick="applyCustomColor()"><i class="fa-solid fa-check"></i> Uygula</button></div>
    <div class="bp-label">RESİM YÜKLE</div>
    <button class="bp-upload" onclick="document.getElementById('bgFile').click()"><i class="fa-solid fa-image"></i> Resim Seç</button>
    <input type="file" id="bgFile" accept="image/*" style="display:none" onchange="uploadBgImage(this)">
    <div class="bp-img-preview" id="bpImgPreview"><img id="bpImg" src=""></div>
  </div>
  <div class="bp-foot"><button class="bp-reset" onclick="resetBg()"><i class="fa-solid fa-rotate-left"></i> Varsayılana Sıfırla</button></div>
</aside>

<div class="modal-overlay" id="modalNewDm"><div class="modal">
  <div class="modal-head"><i class="fa-solid fa-pen-to-square" style="color:var(--accent)"></i> Yeni Mesaj</div>
  <div class="modal-body"><input id="newDmSearch" placeholder="Kullanıcı adı ara..." oninput="searchUsers(this.value,'newDmResults','dm')"><div id="newDmResults"></div></div>
  <div class="modal-foot"><button class="btn ghost" onclick="closeModal('modalNewDm')">Kapat</button></div>
</div></div>
<div class="modal-overlay" id="modalAddFriend"><div class="modal">
  <div class="modal-head"><i class="fa-solid fa-user-plus" style="color:var(--green)"></i> Arkadaş Ekle</div>
  <div class="modal-body"><input id="friendSearch" placeholder="Kullanıcı adı ara..." oninput="searchUsers(this.value,'friendResults','friend')"><div id="friendResults"></div></div>
  <div class="modal-foot"><button class="btn ghost" onclick="closeModal('modalAddFriend')">Kapat</button></div>
</div></div>

<div class="call-overlay" id="callOverlay">
  <div class="call-top">
    <div class="call-top-left">
      <i class="fa-solid fa-volume-high"></i>
      <span id="callTitle">Sesli Arama</span>
      <span class="call-timer" id="callStatus">Bağlanıyor...</span>
    </div>
    <button class="call-min" onclick="minimizeCall()" title="Küçült"><i class="fa-solid fa-minus"></i></button>
  </div>
  <div class="call-stage-wrap">
    <div class="call-stage" id="callStage">
      <video id="remoteVideo" autoplay playsinline></video>
      <div class="call-center-av" id="callAvatar"><img src="" alt=""></div>
      <div class="call-share-label" id="callShareLabel"><i class="fa-solid fa-display"></i> Ekran paylaşımı aktif</div>
      <div class="call-nametag" id="callNametag">—</div>
      <video id="localVideo" class="local" autoplay playsinline muted></video>
      <div class="call-incoming" id="callIncoming">
        <span>Gelen arama...</span>
        <button class="ci-btn accept" onclick="acceptIncomingCall()" title="Kabul Et"><i class="fa-solid fa-phone"></i></button>
        <button class="ci-btn decline" onclick="declineIncomingCall()" title="Reddet"><i class="fa-solid fa-phone-slash"></i></button>
      </div>
    </div>
  </div>
  <div class="call-controls">
    <div class="ctrl-group">
      <button class="cbtn2" id="callMicBtn" onclick="toggleCallMic()" title="Mikrofon"><i class="fa-solid fa-microphone"></i></button>
      <button class="cbtn2" id="callCamBtn" onclick="toggleCallCam()" title="Kamera"><i class="fa-solid fa-video"></i></button>
    </div>
    <div class="ctrl-group">
      <button class="cbtn2" id="callShareBtn" onclick="toggleScreenShare()" title="Ekranı Paylaş"><i class="fa-solid fa-display"></i></button>
    </div>
    <button class="cbtn2 end" onclick="endCall()" title="Aramayı Bitir"><i class="fa-solid fa-phone-slash"></i></button>
  </div>
</div>

<script>
const MBASE = '<?= SITE_URL ?>/api.php';
const SITE  = '<?= SITE_URL ?>';
const MTOKEN = localStorage.getItem('opensocial_token') || '';
const MY_ID = <?= (int)$_SESSION['user_id'] ?>;
const DEFAULT_AVT = '<?= SITE_URL ?>/assets/img/avatars/default.png';
const DEFAULT_BG = 'linear-gradient(180deg,#0a0f1c 0%,#05070d 100%)';
const MAX_FILE_BYTES = 5 * 1024 * 1024 * 1024;
const BLOCKED_EXT = ['php','php3','php4','php5','phtml','phar','cgi','pl','py','sh','bash','exe','com','msi','bat','cmd','ps1','asp','aspx','jsp','htaccess','vbs','jar'];

/* ══ BroadcastChannel: diğer sekmelere (ana sayfa vs.) bildirim ══ */
let messageBroadcast = null;
try { messageBroadcast = new BroadcastChannel('opensocial_messages'); } catch(e){}

let state = {
  tab:'dm', conversations:[], friends:[], friendIds:new Set(), requests:{incoming:[],outgoing:[]}, servers:[],
  mode:null, convId:null, otherUser:null, channel:null, serverName:'',
  messages:[], pendingFile:null, replyTo:null, selectedBg:null, openServerId:null, friendSetLoaded:false
};

/* ══════════════════════════════════════════════════════════
   SES MOTORU v3 — ÖNCE CACHE'DEN, ANINDA ÇALAR
══════════════════════════════════════════════════════════ */
const SOUND_EMBEDS = {
  msg:      'https://www.myinstants.com/instant/discord-notification-38119/embed/',
  incoming: 'https://www.myinstants.com/instant/discord-call-44910/embed/',
  outgoing: 'https://www.myinstants.com/instant/discord-christmas-winter-incoming-call-2025-22762/embed/',
  share:    'https://www.myinstants.com/instant/discord-user-moved-78733/embed/',
  leave:    'https://www.myinstants.com/instant/discord-leave-sound-60867/embed/'
};
let soundCache = {};
try { soundCache = JSON.parse(localStorage.getItem('dw_sounds') || '{}'); } catch(e){}
const soundAudios = {};
function saveSoundCache(){ try{ localStorage.setItem('dw_sounds', JSON.stringify(soundCache)); }catch(e){} }
function ensureAudio(type,url){
  if(!soundAudios[type]){
    const a=new Audio(url);
    a.preload='auto';
    a.volume=1;
    soundAudios[type]=a;
  }
}
// Önceden cache'lenmiş sesleri anında yükle
Object.keys(soundCache).forEach(t=>{
  if(soundCache[t]?.url) ensureAudio(t, soundCache[t].url);
});
async function resolveSoundUrl(type){
  if(soundCache[type]?.url && Date.now()-soundCache[type].ts<7*86400000) return soundCache[type].url;
  const embed=SOUND_EMBEDS[type]; if(!embed) return null;
  const proxies=[
    u=>'https://api.allorigins.win/raw?url='+encodeURIComponent(u),
    u=>'https://corsproxy.io/?url='+encodeURIComponent(u)
  ];
  for(const p of proxies){
    try{
      const r=await fetch(p(embed)); const html=await r.text();
      const m=html.match(/play\(\s*'([^']+\.mp3)'/i)||html.match(/(\/media\/sounds\/[^"'\s<>]+\.mp3)/i);
      if(m){
        const url='https://www.myinstants.com'+m[1];
        soundCache[type]={url,ts:Date.now()};
        saveSoundCache();
        ensureAudio(type,url);
        return url;
      }
    }catch(e){}
  }
  return null;
}
// Sayfa açılır açılmaz cache'leri yenile (arka planda)
Object.keys(SOUND_EMBEDS).forEach(t=>{ if(!soundCache[t]?.url) resolveSoundUrl(t); });

function beep(freqFrom,freqTo,dur,vol=0.12,type='sine'){
  try{
    const ctx=beep.ctx||(beep.ctx=new (window.AudioContext||window.webkitAudioContext)());
    if(ctx.state==='suspended') ctx.resume();
    const o=ctx.createOscillator(),g=ctx.createGain(),n=ctx.currentTime;
    o.type=type; o.connect(g); g.connect(ctx.destination);
    o.frequency.setValueAtTime(freqFrom,n);
    o.frequency.exponentialRampToValueAtTime(freqTo,n+dur);
    g.gain.setValueAtTime(vol,n);
    g.gain.exponentialRampToValueAtTime(.01,n+dur+.05);
    o.start(n); o.stop(n+dur+.05);
  }catch(e){}
}
function fallbackBeep(type){
  if(type==='msg') beep(520,880,.12,.08);
  else if(type==='incoming'){ beep(440,480,.3,.1); setTimeout(()=>beep(440,480,.3,.1),400); }
  else if(type==='outgoing'){ beep(480,440,.3,.1); setTimeout(()=>beep(480,440,.3,.1),450); }
  else if(type==='share') beep(600,900,.15,.08);
  else if(type==='leave') beep(659,392,.25,.1);
  else if(type==='join') beep(523,784,.15,.08);
}
function playSound(type){
  if(type==='pop'||type==='join'){ fallbackBeep(type); return; }
  // Önce cache'deki Audio nesnesini çal — anında
  if(soundAudios[type]){
    try{
      const clone = soundAudios[type].cloneNode();
      clone.volume=1;
      clone.play().catch(()=>fallbackBeep(type));
      return;
    }catch(e){}
  }
  // Cache'de Audio yoksa fallback + cache yenile
  fallbackBeep(type);
  resolveSoundUrl(type);
}
// İlk kullanıcı etkileşiminde cache'deki Audio'ları "uyandır" (autoplay policy için)
document.addEventListener('pointerdown',()=>{
  Object.keys(soundAudios).forEach(t=>{
    try{ soundAudios[t].play().then(()=>soundAudios[t].pause()).catch(()=>{}); }catch(e){}
  });
},{once:true});

/* ── API ── */
function authHeaders(json){const h={};if(MTOKEN)h['Authorization']='Bearer '+MTOKEN;if(json)h['Content-Type']='application/json';return h;}
async function apiGet(action,params={}){const qs=new URLSearchParams(params).toString();const r=await fetch(`${MBASE}?action=${action}${qs?'&'+qs:''}`,{headers:authHeaders(false)});return r.json();}
async function apiPostJson(action,payload){const r=await fetch(`${MBASE}?action=${action}`,{method:'POST',headers:authHeaders(true),body:JSON.stringify(payload)});return r.json();}
async function apiPostForm(action,fd){const r=await fetch(`${MBASE}?action=${action}`,{method:'POST',headers:authHeaders(false),body:fd});return r.json();}
function esc(t){const d=document.createElement('div');d.textContent=t??'';return d.innerHTML;}
function resolveUrl(v){if(!v)return null;if(/^https?:\/\//i.test(v))return v;return SITE+'/'+String(v).replace(/^\/+/,'');}
function hhmm(dt){if(!dt)return '';const d=new Date(String(dt).replace(' ','T'));return String(d.getHours()).padStart(2,'0')+':'+String(d.getMinutes()).padStart(2,'0');}
function dayLabel(dt){if(!dt)return '';const d=new Date(String(dt).replace(' ','T'));const now=new Date();const t=new Date(now.getFullYear(),now.getMonth(),now.getDate());const y=new Date(t);y.setDate(y.getDate()-1);const dd=new Date(d.getFullYear(),d.getMonth(),d.getDate());if(dd.getTime()===t.getTime())return 'Bugün';if(dd.getTime()===y.getTime())return 'Dün';return d.toLocaleDateString('tr-TR');}
function fmtSize(b){if(b>=1073741824)return (b/1073741824).toFixed(2)+' GB';if(b>=1048576)return (b/1048576).toFixed(1)+' MB';return Math.max(1,Math.round(b/1024))+' KB';}
function openModal(id){document.getElementById(id).classList.add('open');}
function closeModal(id){document.getElementById(id).classList.remove('open');}
let toastTimer=null;
function toast(msg,icon='circle-exclamation'){const sb=document.getElementById('statusBar');document.getElementById('statusText').textContent=msg;sb.querySelector('i').className='fa-solid fa-'+icon;sb.classList.add('show');clearTimeout(toastTimer);toastTimer=setTimeout(()=>sb.classList.remove('show'),4000);}

/* ── VERİ ── */
async function loadAll(){
  const [c,f,rq,s]=await Promise.all([apiGet('conversations'),apiGet('friends'),apiGet('friend_requests'),apiGet('community_servers')]);
  state.conversations=c.success?(c.data.conversations||[]):[];
  state.friends=f.success?(f.data.friends||[]):[];
  state.friendIds=new Set(state.friends.map(x=>(x.user||{}).id).filter(Boolean));
  state.friendSetLoaded=true;
  state.requests=rq.success?{incoming:rq.data.incoming||[],outgoing:rq.data.outgoing||[]}:{incoming:[],outgoing:[]};
  state.servers=s.success?(s.data.servers||[]):[];
  const b=document.getElementById('reqBadge'),pc=state.requests.incoming.length;
  b.style.display=pc?'grid':'none';b.textContent=pc;
  renderCurrentList();
}
function switchTab(t){state.tab=t;document.querySelectorAll('.tab').forEach(x=>x.classList.toggle('active',x.dataset.tab===t));renderCurrentList();}
function renderCurrentList(){
  const q=(document.getElementById('searchConv').value||'').toLowerCase();
  const el=document.getElementById('sideList');
  if(state.tab==='dm'){
    const items=state.conversations.filter(c=>((c.nickname||c.other_user?.username||'')+' '+(c.last_message?.content||'')).toLowerCase().includes(q));
    if(!items.length){el.innerHTML='<div class="empty-note">Henüz mesaj yok.<br>Yeni bir sohbet başlat! ✨</div>';return;}
    el.innerHTML=items.map(c=>{
      const u=c.other_user||{};const nm=c.nickname||u.username||'Sohbet';
      let lt=c.last_message?.content||'';const mt=c.last_message?.message_type;
      if(mt==='image')lt='📷 Fotoğraf';if(mt==='voice')lt='🎤 Ses kaydı';if(mt==='video')lt='🎬 Video';
      if(mt==='sticker')lt='🎭 Çıkartma';if(mt==='file')lt='📎 Dosya';
      if(!lt)lt='...';
      const pending=state.friendSetLoaded&&!state.friendIds.has(u.id);
      return `<div class="conv-item ${state.convId===c.id&&state.mode==='dm'?'active':''}" onclick="openConversation(${c.id})">
        <div class="conv-av"><img src="${esc(u.avatar||DEFAULT_AVT)}" onerror="this.src='${DEFAULT_AVT}'"><div class="dot"></div></div>
        <div class="conv-info">
          <div class="conv-top"><span class="conv-name">${esc(nm)}</span><span class="conv-time">${esc(c.time_ago||'')}</span></div>
          <div class="conv-bottom"><span class="conv-last">${esc(lt)}</span>${c.unread_count>0?`<span class="unread-pill">${c.unread_count}</span>`:(pending?'<span class="conv-badge">Bekliyor</span>':'')}</div>
        </div></div>`;
    }).join('');
  }else if(state.tab==='grup'){
    if(!state.servers.length){el.innerHTML='<div class="empty-note">Henüz bir sunucun yok.</div>';return;}
    el.innerHTML=state.servers.map(s=>{
      let chans='';
      if(state.openServerId===s.id){
        chans=(s.categories||[]).flatMap(c=>c.channels||[]).filter(ch=>ch.type==='text')
          .map(ch=>`<div class="chan-item ${state.channel&&state.channel.id===ch.id?'active':''}" onclick="event.stopPropagation();openChannel(${s.id},${ch.id},'${esc(ch.name).replace(/'/g,"\\'")}')"><i class="fa-solid fa-hashtag"></i>${esc(ch.name)}</div>`).join('');
      }
      return `<div class="server-item" onclick="state.openServerId=state.openServerId===${s.id}?null:${s.id};renderCurrentList()">
        <div class="server-icon">${s.icon||'🏰'}</div><div style="flex:1"><div style="font-weight:700;font-size:.88rem">${esc(s.name)}</div><div style="font-size:.7rem;color:var(--muted)">${s.member_count||0} üye</div></div>
        <i class="fa-solid fa-chevron-down" style="color:var(--muted);font-size:.7rem"></i></div>${chans}`;
    }).join('');
  }else if(state.tab==='arkadas'){
    if(!state.friends.length){el.innerHTML='<div class="empty-note">Arkadaş listen boş.<br>Arkadaş ekle butonuyla başla!</div>';return;}
    el.innerHTML=state.friends.map(f=>{const u=f.user||{};return `<div class="conv-item" onclick="openDmByUserId(${u.id})">
      <div class="conv-av"><img src="${esc(u.avatar||DEFAULT_AVT)}" onerror="this.src='${DEFAULT_AVT}'"><div class="dot"></div></div>
      <div class="conv-info"><div class="conv-top"><span class="conv-name">${esc(u.username)}</span></div>
      <div class="conv-bottom"><span class="conv-last">${esc(u.status_text||'Çevrimiçi')}</span></div></div></div>`;}).join('');
  }else{
    const inc=state.requests.incoming,out=state.requests.outgoing;
    if(!inc.length&&!out.length){el.innerHTML='<div class="empty-note">Bekleyen istek yok. 🎉</div>';return;}
    el.innerHTML=inc.map(r=>`<div class="friend-card"><img src="${esc(r.user?.avatar||DEFAULT_AVT)}" onerror="this.src='${DEFAULT_AVT}'">
      <div class="fi"><div class="fn2">${esc(r.user?.username)}</div><div class="fs">Gelen istek • ${esc(r.time_ago||'')}</div></div>
      <button class="f-act ok" title="Kabul Et" onclick="respondReq(${r.request_id},'accept')"><i class="fa-solid fa-check"></i></button>
      <button class="f-act no" title="Reddet" onclick="respondReq(${r.request_id},'decline')"><i class="fa-solid fa-xmark"></i></button></div>`).join('')
      +out.map(r=>`<div class="friend-card"><img src="${esc(r.user?.avatar||DEFAULT_AVT)}" onerror="this.src='${DEFAULT_AVT}'">
      <div class="fi"><div class="fn2">${esc(r.user?.username)}</div><div class="fs">Giden istek • Bekliyor</div></div>
      <button class="f-act no" title="İptal Et" onclick="respondReq(${r.request_id},'cancel')"><i class="fa-solid fa-user-xmark"></i></button></div>`).join('');
  }
}
async function respondReq(id,action){const d=await apiPostJson('friend_request_respond',{request_id:id,action});toast(d.message||'İşlem tamam','check');await loadAll();}

let searchTimer=null;
function searchUsers(q,target,mode){
  clearTimeout(searchTimer);
  const el=document.getElementById(target);
  if(!q||q.length<2){el.innerHTML='';return;}
  searchTimer=setTimeout(async()=>{
    const d=await apiGet('search_users',{q});
    const users=d.success?(d.data.users||[]):[];
    if(!users.length){el.innerHTML='<div class="empty-note">Sonuç bulunamadı</div>';return;}
    el.innerHTML=users.map(u=>`<div class="search-result" data-uid="${u.id}" data-mode="${mode}">
      <img src="${esc(u.avatar||DEFAULT_AVT)}" onerror="this.src='${DEFAULT_AVT}'">
      <div><div style="font-weight:700;font-size:.86rem">${esc(u.username)}</div>
      <div style="font-size:.7rem;color:var(--muted)">${mode==='dm'?'Mesaj gönder':'Arkadaşlık isteği gönder'}</div></div></div>`).join('');
  },300);
}
document.addEventListener('click',e=>{
  const item=e.target.closest('.search-result');
  if(!item)return;
  const uid=+item.dataset.uid;
  if(item.dataset.mode==='dm')openDmByUserId(uid);else sendFriendReq(uid);
});
async function sendFriendReq(uid){
  const d=await apiPostJson('friend_request_send',{to_user_id:uid});
  toast(d.message||'İstek gönderildi','user-plus');
  closeModal('modalAddFriend');loadAll();
}

async function openConversation(id){
  state.mode='dm';state.convId=id;state.channel=null;state.messages=[];
  document.getElementById('chatHeader').style.display='flex';
  document.getElementById('composer').style.display='flex';
  document.getElementById('messageList').innerHTML='<div class="empty-note" style="margin:auto"><i class="fa-solid fa-spinner fa-spin" style="font-size:1.6rem;color:var(--accent)"></i></div>';
  const d=await apiGet('messages',{conversation_id:id,limit:100});
  if(!d.success){toast(d.message||'Sohbet açılamadı','triangle-exclamation');return;}
  const conv=d.data.conversation||{};
  state.otherUser=conv.other_user||null;state.messages=d.data.messages||[];
  const u=state.otherUser||{};
  document.getElementById('chAvatar').src=u.avatar||DEFAULT_AVT;
  document.getElementById('chName').textContent=conv.nickname||u.username||'Sohbet';
  document.getElementById('chSub').textContent=u.status_text||'Çevrimiçi';
  document.getElementById('chActions').style.display='flex';
  document.getElementById('chEncBadge').style.display='inline-flex';
  applyBackground(conv.background_key);
  if(state.friendSetLoaded&&!state.friendIds.has(u.id))toast('Mesaj isteğiniz alındı','clock');
  renderMessages(false,true);renderCurrentList();
}
async function openDmByUserId(uid){
  const d=await apiGet('messages',{user_id:uid,limit:100});
  if(!d.success){toast(d.message||'Sohbet açılamadı','triangle-exclamation');return;}
  closeModal('modalNewDm');switchTab('dm');
  state.mode='dm';state.convId=d.data.conversation.id;state.channel=null;
  state.otherUser=d.data.conversation.other_user||null;state.messages=d.data.messages||[];
  const u=state.otherUser||{};
  document.getElementById('chatHeader').style.display='flex';
  document.getElementById('composer').style.display='flex';
  document.getElementById('chAvatar').src=u.avatar||DEFAULT_AVT;
  document.getElementById('chName').textContent=u.username||'Sohbet';
  document.getElementById('chSub').textContent=u.status_text||'Çevrimiçi';
  document.getElementById('chActions').style.display='flex';
  document.getElementById('chEncBadge').style.display='inline-flex';
  applyBackground(d.data.conversation.background_key);
  renderMessages(false,true);renderCurrentList();loadAll();
}
async function openChannel(serverId,chanId,chanName){
  state.mode='channel';state.convId=null;state.channel={id:chanId,name:chanName};
  state.serverName=state.servers.find(s=>s.id==serverId)?.name||'';
  document.getElementById('chatHeader').style.display='flex';
  document.getElementById('composer').style.display='flex';
  document.getElementById('chActions').style.display='none';
  document.getElementById('chEncBadge').style.display='none';
  document.getElementById('chAvatar').src=DEFAULT_AVT;
  document.getElementById('chName').textContent='#'+chanName;
  document.getElementById('chSub').textContent=state.serverName;
  applyBackground(null);
  const d=await apiGet('community_messages',{channel_id:chanId,limit:100});
  state.messages=d.success?(d.data.messages||[]):[];
  renderMessages(true,true);renderCurrentList();
}

function isNearBottom(){const el=document.getElementById('messageList');return el.scrollHeight-el.scrollTop-el.clientHeight<90;}
function jumpBottom(){const el=document.getElementById('messageList');el.scrollTop=el.scrollHeight;document.getElementById('jumpBtn').style.display='none';}
function renderMessages(isChannel=false,forceScroll=false){
  const el=document.getElementById('messageList');
  const nearBottom=isNearBottom();
  const msgs=state.messages;
  if(!msgs.length){el.innerHTML='<div class="empty-note" style="margin:auto">Henüz mesaj yok. İlk mesajı sen gönder! 💙</div>';return;}
  const lastMine=!isChannel&&msgs[msgs.length-1].sender_user_id===MY_ID;
  let html='',lastDay='';
  msgs.forEach(m=>{
    const dt=m.created_at,dl=dayLabel(dt);
    if(dl!==lastDay){html+=`<div class="day-sep"><span>${esc(dl)}</span></div>`;lastDay=dl;}
    if(isChannel){
      html+=`<div class="msg-row theirs"><div class="msg-head"><img src="${esc(m.sender?.avatar||DEFAULT_AVT)}" onerror="this.src='${DEFAULT_AVT}'"><span class="msg-author">${esc(m.sender?.username||'')}</span></div>
      <div class="bubble">${m.image_url?`<img class="msg-img" src="${esc(m.image_url)}">`:''}${m.content?esc(m.content):''}</div>
      <div class="msg-meta"><span>${hhmm(dt)}</span></div></div>`;return;
    }
    const mine=m.sender_user_id===MY_ID;
    let inner='';
    if(m.reply_to_message)inner+=`<div class="reply-quote"><b>@${esc(m.reply_to_message.sender_username)}</b> ${esc((m.reply_to_message.content||'').slice(0,60))}</div>`;
    if(m.image_url)inner+=`<img class="msg-img" src="${esc(m.image_url)}">`;
    if(m.message_type==='gif'&&m.gif_url)inner+=`<img class="msg-img" src="${esc(m.gif_url)}">`;
    if(m.sticker_url)inner+=`<img class="msg-sticker" src="${esc(m.sticker_url)}">`;
    if(m.voice_url)inner+=`<audio controls src="${esc(m.voice_url)}"></audio>`;
    if(m.video_url)inner+=`<video controls src="${esc(m.video_url)}"></video>`;
    if(m.file_url)inner+=`<a class="file-card" href="${esc(m.file_url)}" target="_blank" download><i class="fa-solid fa-file-arrow-down"></i><div><b>${esc(m.file_name||'Dosya')}</b><span>İndirmek için tıkla</span></div></a>`;
    if(m.content)inner+=`<div>${esc(m.content)}</div>`;
    if(!inner)inner='<i style="opacity:.6">Boş mesaj</i>';
    const reacts=(m.reactions||[]).map(r=>`<span class="react-pill ${r.reacted_by_me?'me':''}" onclick="reactMsg(${m.id},'${r.emoji}')">${r.emoji}<span class="rc">${r.count}</span></span>`).join('');
    html+=`<div class="msg-row ${mine?'mine':'theirs'}">
      <div class="msg-acts">
        <button class="m-act" title="Tepki" onclick="toggleReactPop(${m.id})"><i class="fa-solid fa-face-smile"></i></button>
        <button class="m-act" title="Yanıtla" onclick="setReply(${m.id},'${esc(m.sender?.username||'').replace(/'/g,"\\'")}')"><i class="fa-solid fa-reply"></i></button>
      </div>
      <div class="react-pop" id="rp-${m.id}">${['❤️','😂','👍','🔥','😮','💙'].map(e=>`<span onclick="reactMsg(${m.id},'${e}')">${e}</span>`).join('')}</div>
      ${!mine?`<div class="msg-head"><img src="${esc(m.sender?.avatar||DEFAULT_AVT)}" onerror="this.src='${DEFAULT_AVT}'"><span class="msg-author">${esc(m.sender?.username||'')}</span></div>`:''}
      <div class="bubble">${inner}</div>
      ${reacts?`<div class="reactions">${reacts}</div>`:''}
      <div class="msg-meta"><span>${hhmm(dt)}</span>${mine?`<span class="ticks"><i class="fa-solid fa-check${m.is_read?'-double':''}"></i></span>`:''}</div>
    </div>`;
  });
  el.innerHTML=html;
  if(forceScroll||nearBottom||lastMine)el.scrollTop=el.scrollHeight;
}
function toggleReactPop(id){document.querySelectorAll('.react-pop.open').forEach(p=>p.classList.remove('open'));document.getElementById('rp-'+id)?.classList.toggle('open');}
document.addEventListener('click',e=>{if(!e.target.closest('.react-pop')&&!e.target.closest('.m-act'))document.querySelectorAll('.react-pop.open').forEach(p=>p.classList.remove('open'));});
async function reactMsg(mid,emoji){if(state.mode!=='dm')return;const d=await apiPostJson('message_react',{message_id:mid,emoji});if(d.success&&d.data.message){const i=state.messages.findIndex(x=>x.id===mid);if(i>-1){state.messages[i]=d.data.message;renderMessages(false,true);}}}
function setReply(id,name){state.replyTo=id;document.getElementById('replyAuthor').textContent='@'+name;document.getElementById('replyBanner').style.display='flex';document.getElementById('msgInput').focus();}
function cancelReply(){state.replyTo=null;document.getElementById('replyBanner').style.display='none';}

function stageFile(f){
  if(!f)return;
  const ext=(f.name.split('.').pop()||'').toLowerCase();
  if(BLOCKED_EXT.includes(ext)){toast('".'+ext+'" gibi dosyalar güvenlik nedeniyle engellenir','shield-halved');return;}
  if(f.size>MAX_FILE_BYTES){toast('Dosya 5 GB sınırından büyük!','triangle-exclamation');return;}
  state.pendingFile=f;
  const ic=document.getElementById('fpIc');
  if(f.type.startsWith('image/')){const r=new FileReader();r.onload=e=>{ic.innerHTML=`<img src="${e.target.result}">`;};r.readAsDataURL(f);}
  else if(f.type.startsWith('video/'))ic.innerHTML='<i class="fa-solid fa-clapperboard"></i>';
  else if(f.type.startsWith('audio/'))ic.innerHTML='<i class="fa-solid fa-music"></i>';
  else if(['zip','rar','7z'].includes(ext))ic.innerHTML='<i class="fa-solid fa-file-zipper"></i>';
  else if(['pdf','doc','docx','txt','md'].includes(ext))ic.innerHTML='<i class="fa-solid fa-file-lines"></i>';
  else ic.innerHTML='<i class="fa-solid fa-file"></i>';
  document.getElementById('fpName').textContent=f.name;
  document.getElementById('fpSize').textContent=fmtSize(f.size)+' • göndermek için ➤';
  document.getElementById('filePreview').style.display='flex';
}
function clearFile(){state.pendingFile=null;document.getElementById('filePreview').style.display='none';document.getElementById('msgFile').value='';}
(function initDragDrop(){
  const area=document.getElementById('chatArea'),ov=document.getElementById('dropOverlay');
  let depth=0;
  ['dragenter','dragover'].forEach(ev=>area.addEventListener(ev,e=>{e.preventDefault();depth++;ov.classList.add('show');}));
  area.addEventListener('dragleave',e=>{e.preventDefault();depth=Math.max(0,depth-1);if(!depth)ov.classList.remove('show');});
  area.addEventListener('drop',e=>{e.preventDefault();depth=0;ov.classList.remove('show');const f=e.dataTransfer.files&&e.dataTransfer.files[0];if(f)stageFile(f);});
})();

/* ══ GÖNDERME — DÜZELTİLDİ: sadece dosya varken "gönderiliyor" yazısı ══ */
async function sendMessage(){
  const inp=document.getElementById('msgInput');
  const text=inp.value.trim();
  const hasFile = !!state.pendingFile;
  if(!text && !hasFile) return;

  if(state.mode==='channel'&&state.channel){
    if(!text)return;
    inp.value='';
    const d=await apiPostJson('community_message_send',{channel_id:state.channel.id,content:text});
    if(d.success){await refreshMessages(true);}
    else toast(d.message||'Mesaj gönderilemedi','triangle-exclamation');
    return;
  }
  if(state.mode!=='dm')return;

  const fd=new FormData();
  if(state.convId) fd.append('conversation_id',state.convId);
  else if(state.otherUser) fd.append('to_user_id',state.otherUser.id);
  if(text) fd.append('content',text);
  if(hasFile){
    const t=state.pendingFile.type;
    if(t.startsWith('image/')) fd.append('image',state.pendingFile);
    else if(t.startsWith('video/')) fd.append('video',state.pendingFile);
    else fd.append('file',state.pendingFile);
  }
  if(state.replyTo) fd.append('reply_to_message_id',state.replyTo);

  inp.value='';
  clearFile();
  cancelReply();

  // Sadece dosya varsa "gönderiliyor" yazısı göster (normal metin mesajları anında)
  if(hasFile) toast('Gönderiliyor...','spinner fa-spin');

  const d=await apiPostForm('message_send',fd);
  if(d.success){
    if(!state.convId&&d.data.conversation_id) state.convId=d.data.conversation_id;
    if(d.data.message) state.messages.push(d.data.message);
    renderMessages(false,true);
    loadAll();
  }else toast(d.message||'Mesaj gönderilemedi','triangle-exclamation');
}

/* ══ YENİLEME — mesaj alınca BroadcastChannel ile diğer sekmelere haber ver ══ */
async function refreshMessages(silent=false){
  if(state.mode==='dm'&&state.convId){
    const d=await apiGet('messages',{conversation_id:state.convId,limit:100});
    if(!d.success)return;
    const msgs=d.data.messages||[];
    const oldLast=state.messages[state.messages.length-1]?.id;
    const newLast=msgs[msgs.length-1]?.id;
    if(oldLast!==newLast||state.messages.length!==msgs.length){
      const wasNear=isNearBottom();
      const oldCount=state.messages.length;
      state.messages=msgs;
      const mine=msgs[msgs.length-1]?.sender_user_id===MY_ID;
      renderMessages(false,mine);
      const isNewFromOther = msgs.length>oldCount && !mine;
      if(!wasNear && !mine){
        document.getElementById('jumpBtn').style.display='block';
      } else {
        document.getElementById('jumpBtn').style.display='none';
      }
      if(isNewFromOther && !silent){
        playSound('msg');
        // Diğer sekmelere (ana sayfa vs.) bildirim gönder
        if(messageBroadcast){
          const lastMsg = msgs[msgs.length-1];
          messageBroadcast.postMessage({
            type:'new_dm',
            from: state.otherUser?.username || lastMsg.sender?.username || 'Biri',
            avatar: state.otherUser?.avatar || lastMsg.sender?.avatar || DEFAULT_AVT,
            content: lastMsg.content || (lastMsg.message_type==='image'?'📷 Fotoğraf':lastMsg.message_type==='video'?'🎬 Video':lastMsg.message_type==='voice'?'🎤 Ses':'📎 Dosya'),
            convId: state.convId,
            ts: Date.now()
          });
        }
      }
    }
  }else if(state.mode==='channel'&&state.channel){
    const d=await apiGet('community_messages',{channel_id:state.channel.id,limit:100});
    if(!d.success)return;
    const msgs=d.data.messages||[];
    if(state.messages[state.messages.length-1]?.id!==msgs[msgs.length-1]?.id){
      state.messages=msgs;renderMessages(true,false);
      if(!silent)playSound('msg');
    }
  }
}
document.getElementById('messageList').addEventListener('scroll',()=>{if(isNearBottom())document.getElementById('jumpBtn').style.display='none';});
setInterval(()=>{if(document.hasFocus())refreshMessages(true);},4000);
setInterval(()=>{if(document.hasFocus())loadAll();},15000);

/* ── ARKA PLAN ── */
const GRADS=['linear-gradient(135deg,#3b82f6,#1d4ed8)','linear-gradient(135deg,#06b6d4,#0e7490)','linear-gradient(135deg,#6366f1,#4338ca)','linear-gradient(135deg,#0ea5e9,#0369a1)','linear-gradient(135deg,#22d3ee,#0891b2)','linear-gradient(135deg,#2563eb,#7c3aed)','linear-gradient(135deg,#a855f7,#7c3aed)','linear-gradient(135deg,#ec4899,#be185d)','linear-gradient(135deg,#10b981,#047857)','linear-gradient(135deg,#f59e0b,#b45309)','linear-gradient(135deg,#ef4444,#b91c1c)','linear-gradient(135deg,#f97316,#c2410c)','linear-gradient(135deg,#1e3a8a,#172554)','linear-gradient(135deg,#0c4a6e,#082f49)','linear-gradient(135deg,#312e81,#1e1b4b)','linear-gradient(135deg,#164e63,#083344)','linear-gradient(135deg,#1e40af,#0ea5e9)','linear-gradient(135deg,#0f766e,#134e4a)','linear-gradient(135deg,#7c3aed,#2563eb)','linear-gradient(135deg,#06b6d4,#3b82f6)','linear-gradient(135deg,#334155,#1e293b)','linear-gradient(135deg,#475569,#334155)','linear-gradient(135deg,#0369a1,#1e40af)','linear-gradient(135deg,#0891b2,#155e75)'];
const PRESETS=['linear-gradient(180deg,#0a0f1c,#05070d)','linear-gradient(180deg,#0f1626,#0a0f1c)','linear-gradient(180deg,#000000,#0a0a0a)','linear-gradient(180deg,#0b1120,#030509)','linear-gradient(180deg,#101828,#0a0f1c)','linear-gradient(180deg,#082f49,#031018)','linear-gradient(180deg,#172554,#0a1128)','linear-gradient(180deg,#1e3a8a,#0f1f4b)','linear-gradient(180deg,#0c4a6e,#06263a)','linear-gradient(180deg,#164e63,#0a2830)','linear-gradient(180deg,#134e4a,#062422)','linear-gradient(180deg,#1e293b,#0f172a)','linear-gradient(135deg,#020617,#0f172a)','linear-gradient(135deg,#0a0a0a,#171717)','linear-gradient(135deg,#082f49,#164e63)','linear-gradient(135deg,#1e1b4b,#312e81)','linear-gradient(135deg,#052e16,#022c22)','linear-gradient(135deg,#450a0a,#7f1d1d)','linear-gradient(135deg,#111827,#1f2937)','linear-gradient(135deg,#030712,#111827)','linear-gradient(135deg,#0c0a09,#1c1917)','linear-gradient(135deg,#0a0f1c,#1d4ed8)','linear-gradient(135deg,#05070d,#06b6d4)','linear-gradient(135deg,#0f172a,#1e40af)'];
function buildSwatches(){
  document.getElementById('gradGrid').innerHTML=GRADS.map(g=>`<div class="swatch" style="background:${g}" onclick="selectBg(this,'${g.replace(/'/g,"\\'")}')"></div>`).join('');
  document.getElementById('presetGrid').innerHTML=PRESETS.map(g=>`<div class="swatch" style="background:${g}" onclick="selectBg(this,'${g.replace(/'/g,"\\'")}')"></div>`).join('');
}
function selectBg(el,val){document.querySelectorAll('.swatch.sel').forEach(s=>s.classList.remove('sel'));el.classList.add('sel');state.selectedBg=val;document.getElementById('bpPreview').style.background=val;}
function toggleBgPanel(){
  const p=document.getElementById('bgPanel');
  if(!p.classList.contains('open')&&state.mode!=='dm'){toast('Arka plan sadece özel mesajlarda değiştirilebilir','lock');return;}
  p.classList.toggle('open');
}
function applyBackground(key){
  const el=document.getElementById('chatArea');
  if(!key){el.style.background=DEFAULT_BG;return;}
  if(key.includes('gradient')){el.style.background=key;el.style.backgroundSize='cover';}
  else if(key.startsWith('#')){el.style.background=key;}
  else{el.style.background=`url('${resolveUrl(key)}') center/cover no-repeat`;
    document.getElementById('bpImg').src=resolveUrl(key);document.getElementById('bpImgPreview').style.display='block';}
}
async function applySelectedBg(){if(!state.selectedBg){toast('Önce bir renk seç','palette');return;}await saveBgKey(state.selectedBg);}
async function applyCustomColor(){await saveBgKey(document.getElementById('customColor').value);}
async function saveBgKey(key){
  if(!state.convId){toast('Önce bir sohbet seç','circle-exclamation');return;}
  const d=await apiPostJson('conversation_update_settings',{conversation_id:state.convId,background_key:key});
  if(d.success){applyBackground(key);toast('Arka plan uygulandı','check');}
  else toast(d.message||'Arka plan kaydedilemedi','triangle-exclamation');
}
async function uploadBgImage(inp){
  if(!inp.files||!inp.files[0])return;
  if(!state.convId){toast('Önce bir sohbet seç','circle-exclamation');inp.value='';return;}
  toast('Arka plan yükleniyor...','spinner fa-spin');
  const fd=new FormData();fd.append('conversation_id',state.convId);fd.append('image',inp.files[0]);
  const d=await apiPostForm('conversation_background_upload',fd);
  if(d.success&&d.data.conversation){applyBackground(d.data.conversation.background_key);toast('Arka plan yüklendi ✔','check');}
  else toast(d.message||'Yükleme başarısız','triangle-exclamation');
  inp.value='';
}
async function resetBg(){
  if(!state.convId){toast('Önce bir sohbet seç','circle-exclamation');return;}
  const d=await apiPostJson('conversation_update_settings',{conversation_id:state.convId,clear_background:true});
  if(d.success){applyBackground(null);document.getElementById('bpImgPreview').style.display='none';toast('Varsayılana sıfırlandı','rotate-left');}
}
function openProfile(){if(state.otherUser)window.open(`${MBASE}?action=profile_link&user_id=${state.otherUser.id}`,'_blank');}
async function toggleBlock(){if(!state.otherUser)return;const d=await apiPostJson('block_toggle',{user_id:state.otherUser.id});toast(d.message||'İşlem tamam','ban');}

/* ══ ARAMA + WEBRTC ══ */
const RTC_CONFIG={iceServers:[{urls:['stun:stun.l.google.com:19302','stun:stun1.l.google.com:19302']}]};
let call={id:null,role:null,state:'idle',media:'voice',afterId:0,startedAt:0,timer:null,peer:null,local:null,remote:null,micMuted:false,camMuted:false,minimized:false};
let callSignalTimer=null,ringTimer=null,screenStream=null,screenSender=null;

function setCallStatus(t){document.getElementById('callStatus').textContent=t;}
function openCallUI(name,media,status){
  document.getElementById('callTitle').textContent=(media==='video'?' ':'🔊 ')+(name||'Kullanıcı');
  document.getElementById('callNametag').textContent=name||'Kullanıcı';
  document.getElementById('callAvatar').innerHTML=`<img src="${esc(state.otherUser?.avatar||DEFAULT_AVT)}" onerror="this.src='${DEFAULT_AVT}'">`;
  setCallStatus(status||'Bağlanıyor...');
  document.getElementById('callOverlay').classList.add('open');
  call.minimized=false;
  document.getElementById('voiceBar').classList.add('open');
  document.getElementById('vbTitle').textContent=media==='video'?'Görüntülü Arama':'Ses Bağlantısı Kuruldu';
  document.getElementById('vbSub').textContent=(name||'—')+' / OpenSocial Mesajlar';
  updateCallBtns();
}
function minimizeCall(){document.getElementById('callOverlay').classList.remove('open');call.minimized=true;}
function expandCall(){if(call.id)document.getElementById('callOverlay').classList.add('open');}
function closeCallUI(){document.getElementById('callOverlay').classList.remove('open');document.getElementById('callIncoming').classList.remove('open');document.getElementById('voiceBar').classList.remove('open');}
function updateCallBtns(){
  const mic=document.getElementById('callMicBtn'),cam=document.getElementById('callCamBtn');
  const vbMic=document.getElementById('vbMic'),vbCam=document.getElementById('vbCam'),vbShare=document.getElementById('vbShare');
  mic.classList.toggle('muted',call.micMuted);
  mic.innerHTML=call.micMuted?'<i class="fa-solid fa-microphone-slash"></i>':'<i class="fa-solid fa-microphone"></i>';
  vbMic.classList.toggle('muted',call.micMuted);
  vbMic.innerHTML=call.micMuted?'<i class="fa-solid fa-microphone-slash"></i>':'<i class="fa-solid fa-microphone"></i>';
  cam.classList.toggle('muted',call.camMuted);
  cam.innerHTML=call.camMuted?'<i class="fa-solid fa-video-slash"></i>':'<i class="fa-solid fa-video"></i>';
  vbCam.classList.toggle('muted',call.camMuted);
  vbCam.innerHTML=call.camMuted?'<i class="fa-solid fa-video-slash"></i>':'<i class="fa-solid fa-video"></i>';
  vbShare.classList.toggle('active-share',!!screenStream);
  document.getElementById('callShareBtn').classList.toggle('active-share',!!screenStream);
}
async function ensureLocal(){
  if(call.local)return call.local;
  call.local=await navigator.mediaDevices.getUserMedia({audio:true,video:call.media==='video'});
  document.getElementById('localVideo').srcObject=call.local;
  return call.local;
}
function ensurePeer(){
  if(call.peer)return call.peer;
  call.remote=new MediaStream();
  document.getElementById('remoteVideo').srcObject=call.remote;
  call.remote.addEventListener('removetrack',()=>{
    if(!call.remote.getVideoTracks().length){
      document.getElementById('callAvatar').style.display='block';
      document.getElementById('callShareLabel').classList.remove('show');
    }
  });
  call.peer=new RTCPeerConnection(RTC_CONFIG);
  call.peer.ontrack=e=>{
    e.streams[0].getTracks().forEach(t=>call.remote.addTrack(t));
    if(e.track.kind==='video'){
      document.getElementById('callAvatar').style.display='none';
      const isScreen=/screen|capture|display/i.test(e.track.label||'');
      if(isScreen||call.state==='accepted'){
        document.getElementById('callShareLabel').classList.add('show');
        playSound('share');
      }
      e.track.onended=()=>{if(!call.remote.getVideoTracks().length){document.getElementById('callAvatar').style.display='block';document.getElementById('callShareLabel').classList.remove('show');}};
    }
  };
  call.peer.onicecandidate=e=>{if(e.candidate&&call.id)sendSignal('ice',e.candidate.toJSON()).catch(()=>{});};
  if(call.local)call.local.getTracks().forEach(t=>call.peer.addTrack(t,call.local));
  return call.peer;
}
async function sendSignal(type,payload){return apiPostJson('call_signal',{call_id:call.id,signal_type:type,payload});}
function startRing(kind){stopRing();playSound(kind);ringTimer=setInterval(()=>playSound(kind),kind==='incoming'?2200:4200);}
function stopRing(){if(ringTimer){clearInterval(ringTimer);ringTimer=null;}}
function startDurTimer(){
  stopDurTimer();call.startedAt=Date.now();
  call.timer=setInterval(()=>{const s=Math.floor((Date.now()-call.startedAt)/1000);setCallStatus(`${String(Math.floor(s/60)).padStart(2,'0')}:${String(s%60).padStart(2,'0')}`);},1000);
}
function stopDurTimer(){if(call.timer){clearInterval(call.timer);call.timer=null;}}
function startSignalPoll(){stopSignalPoll();callSignalTimer=setInterval(pollCallSignals,1200);}
function stopSignalPoll(){if(callSignalTimer){clearInterval(callSignalTimer);callSignalTimer=null;}}

async function startCall(media){
  if(state.mode!=='dm'||!state.convId){toast('Önce bir sohbet seç','phone');return;}
  if(!navigator.mediaDevices?.getUserMedia||!window.RTCPeerConnection){toast('Tarayıcı WebRTC desteklemiyor','triangle-exclamation');return;}
  if(call.id)await endCall(true);
  openCallUI(state.otherUser?.username,media,'Aranıyor...');
  call.media=media;
  try{
    const d=await apiPostJson('call_create',{conversation_id:state.convId,media_type:media});
    if(!d.success)throw new Error(d.message||'Arama başlatılamadı');
    const c=d.data.call;
    call.id=c.id;call.role='caller';call.state=c.status||'ringing';call.media=c.media_type||media;call.afterId=0;
    await ensureLocal();
    const pc=ensurePeer();
    const offer=await pc.createOffer();
    await pc.setLocalDescription(offer);
    await sendSignal('offer',offer);
    startRing('outgoing');
    startSignalPoll();
  }catch(e){
    setCallStatus('Arama başlatılamadı');
    setTimeout(closeCallUI,1600);
  }
}
async function pollIncoming(){
  if(call.id&&call.state!=='idle')return;
  try{
    const d=await apiGet('calls_pending');
    const c=d?.data?.call||null;
    if(!c)return;
    call.id=c.id;call.role='callee';call.state='ringing';call.media=c.media_type||'voice';call.afterId=0;
    openCallUI(c.other_user?.username,call.media,'Gelen Arama');
    document.getElementById('callIncoming').classList.add('open');
    startRing('incoming');
  }catch(e){}
}
async function acceptIncomingCall(){
  if(!call.id)return;
  stopRing();
  try{
    const d=await apiPostJson('call_action',{call_id:call.id,action:'accept'});
    if(!d.success)throw new Error(d.message||'Kabul edilemedi');
    call.state='accepted';
    document.getElementById('callIncoming').classList.remove('open');
    await ensureLocal();ensurePeer();
    startSignalPoll();startDurTimer();playSound('join');
  }catch(e){setCallStatus('Kabul edilemedi');}
}
async function declineIncomingCall(){
  if(!call.id)return;
  stopRing();
  await apiPostJson('call_action',{call_id:call.id,action:'decline'}).catch(()=>{});
  cleanupCall('Reddedildi');
}
async function pollCallSignals(){
  if(!call.id)return;
  try{
    const d=await apiGet('call_signals',{call_id:call.id,after_id:call.afterId});
    if(!d.success)return;
    const c=d.data?.call||null;
    if(c){
      call.state=c.status||call.state;
      if(c.status==='accepted'&&!call.timer){stopRing();startDurTimer();playSound('join');}
      if(['declined','ended','missed','canceled'].includes(c.status)){cleanupCall(c.status==='declined'?'Arama reddedildi':'Arama sona erdi');return;}
    }
    for(const s of (d.data?.signals||[])){
      call.afterId=Math.max(call.afterId,s.id||0);
      if(s.sender_user_id===MY_ID)continue;
      if(s.signal_type==='offer'){
        stopRing();
        const pc=ensurePeer();
        await pc.setRemoteDescription(new RTCSessionDescription(s.payload));
        const ans=await pc.createAnswer();
        await pc.setLocalDescription(ans);
        await sendSignal('answer',ans);
        if(!call.timer)startDurTimer();
      }else if(s.signal_type==='answer'){
        stopRing();
        await ensurePeer().setRemoteDescription(new RTCSessionDescription(s.payload));
        if(!call.timer)startDurTimer();
      }else if(s.signal_type==='ice'){
        try{await ensurePeer().addIceCandidate(new RTCIceCandidate(s.payload));}catch(e){}
      }
    }
  }catch(e){}
}
function toggleCallMic(){
  if(!call.local)return;
  call.micMuted=!call.micMuted;
  call.local.getAudioTracks().forEach(t=>t.enabled=!call.micMuted);
  updateCallBtns();
}
function toggleCallCam(){
  if(call.media!=='video'||!call.local)return;
  call.camMuted=!call.camMuted;
  call.local.getVideoTracks().forEach(t=>t.enabled=!call.camMuted);
  updateCallBtns();
}
async function toggleScreenShare(){
  if(screenStream){stopScreenShare();return;}
  if(!call.peer){toast('Önce bir arama başlat','display');return;}
  try{
    screenStream=await navigator.mediaDevices.getDisplayMedia({video:true,audio:false});
    const track=screenStream.getVideoTracks()[0];
    screenSender=call.peer.addTrack(track,screenStream);
    track.onended=()=>stopScreenShare();
    const offer=await call.peer.createOffer();
    await call.peer.setLocalDescription(offer);
    await sendSignal('offer',offer);
    document.getElementById('localVideo').srcObject=screenStream;
    document.getElementById('callAvatar').style.display='none';
    document.getElementById('callShareLabel').classList.add('show');
    updateCallBtns();
    toast('Ekran paylaşımı başladı','display');
  }catch(e){toast('Ekran paylaşımı iptal edildi','display');}
}
function stopScreenShare(){
  if(!screenStream)return;
  if(screenSender&&call.peer){try{call.peer.removeTrack(screenSender);}catch(e){}}
  screenStream.getTracks().forEach(t=>t.stop());
  screenStream=null;screenSender=null;
  document.getElementById('localVideo').srcObject=call.local;
  if(!call.remote||!call.remote.getVideoTracks().length)document.getElementById('callAvatar').style.display='block';
  document.getElementById('callShareLabel').classList.remove('show');
  updateCallBtns();
}
async function endCall(silent){
  const action=call.role==='caller'&&call.state==='ringing'?'cancel':'end';
  if(call.id)await apiPostJson('call_action',{call_id:call.id,action}).catch(()=>{});
  if(!silent)playSound('leave');
  cleanupCall(silent?'':'Arama kapatıldı');
}
function cleanupCall(statusText){
  stopRing();stopSignalPoll();stopDurTimer();stopScreenShare();
  if(call.peer){try{call.peer.close();}catch(e){}call.peer=null;}
  if(call.local){call.local.getTracks().forEach(t=>t.stop());call.local=null;}
  call.remote=null;call.id=null;call.role=null;call.state='idle';call.afterId=0;
  document.getElementById('localVideo').srcObject=null;
  document.getElementById('remoteVideo').srcObject=null;
  if(statusText){setCallStatus(statusText);setTimeout(closeCallUI,1200);}
  else closeCallUI();
}

buildSwatches();
loadAll();
setInterval(pollIncoming,3000);
pollIncoming();
</script>
</body>
</html>