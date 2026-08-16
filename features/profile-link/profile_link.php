<?php
$userId = max(0, (int)($_GET['user_id'] ?? 0));
$username = trim((string)($_GET['username'] ?? ''));
$profileTitle = $username !== '' ? '@' . $username . ' — OpenSocial Profili' : 'OpenSocial Profili';
$profileDescription = $username !== ''
    ? '@' . $username . ' profilini OpenSocial uygulamasında aç.'
    : 'Bu OpenSocial profilini uygulamada aç.';
$deepLink = 'opensocial://profile?user_id=' . $userId;
if ($username !== '') {
    $deepLink .= '&username=' . rawurlencode($username);
}

$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'example.com';
$requestUri = $_SERVER['REQUEST_URI'] ?? '/profile_link.php?user_id=' . $userId;
$currentUrl = $scheme . '://' . $host . $requestUri;
$intentUrl = 'intent://profile?user_id=' . $userId;
if ($username !== '') {
    $intentUrl .= '&username=' . rawurlencode($username);
}
$intentUrl .= '#Intent;scheme=opensocial;package=com.example.gg;S.browser_fallback_url=' . rawurlencode($currentUrl) . ';end';

$safeTitle = htmlspecialchars($profileTitle, ENT_QUOTES, 'UTF-8');
$safeDescription = htmlspecialchars($profileDescription, ENT_QUOTES, 'UTF-8');
$safeUsername = htmlspecialchars($username, ENT_QUOTES, 'UTF-8');
$safeCurrentUrl = htmlspecialchars($currentUrl, ENT_QUOTES, 'UTF-8');
$safeDeepLink = htmlspecialchars($deepLink, ENT_QUOTES, 'UTF-8');
$safeIntentUrl = htmlspecialchars($intentUrl, ENT_QUOTES, 'UTF-8');

$initial = $username !== '' ? mb_strtoupper(mb_substr($username, 0, 1)) : 'A';

header('Content-Type: text/html; charset=utf-8');
?>
<!doctype html>
<html lang="tr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="theme-color" content="#1a1614">
<title><?= $safeTitle ?></title>
<meta name="description" content="<?= $safeDescription ?>">
<meta property="og:title" content="<?= $safeTitle ?>">
<meta property="og:description" content="<?= $safeDescription ?>">
<meta property="og:type" content="website">
<meta property="og:url" content="<?= $safeCurrentUrl ?>">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,500;0,9..144,600;1,9..144,400&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

<style>
:root{
  --bg:#15121d;--bg-2:#1d1828;--paper:#251f33;--paper-2:#2f2740;
  --cream:#ede7f6;--cream-dim:#c9bfdb;--ink:#15121d;
  --border:rgba(237,231,246,.08);--border-2:rgba(237,231,246,.16);
  --text:#ede7f6;--muted:#9d92b5;--muted-2:#6f6489;
  --amber:#a78bfa;--amber-2:#8b6cf5;--rust:#7c3aed;
  --radius:4px;--radius-lg:8px;
}
*{margin:0;padding:0;box-sizing:border-box;-webkit-tap-highlight-color:transparent}
html,body{background:var(--bg);color:var(--text);font-family:'Inter',sans-serif;-webkit-font-smoothing:antialiased;min-height:100vh}
a{color:inherit;text-decoration:none}

body::before{
  content:'';position:fixed;inset:0;z-index:-2;pointer-events:none;
  background:
    radial-gradient(800px 500px at 80% 20%,rgba(167,139,250,.10),transparent 70%),
    radial-gradient(600px 400px at 10% 90%,rgba(124,58,237,.08),transparent 70%),
    var(--bg);
}
body::after{
  content:'';position:fixed;inset:0;z-index:-1;pointer-events:none;opacity:.4;
  background-image:repeating-linear-gradient(0deg,transparent,transparent 2px,rgba(237,231,246,.008) 2px,rgba(237,231,246,.008) 3px);
}

.wrap{
  min-height:100vh;display:flex;align-items:center;justify-content:center;
  padding:24px;
}
.card{
  width:100%;max-width:440px;
  background:var(--bg-2);border:1px solid var(--border-2);
  border-radius:var(--radius-lg);padding:36px 32px;
  position:relative;overflow:hidden;
}
.card::before{
  content:'';position:absolute;top:0;left:0;right:0;height:120px;
  background:linear-gradient(135deg,#5b21b6 0%,#7c3aed 50%,#a78bfa 100%);
  opacity:.18;pointer-events:none;
}
.brand{
  display:flex;align-items:center;gap:10px;
  font-family:'Fraunces',serif;font-size:18px;font-weight:600;letter-spacing:-.3px;
  margin-bottom:30px;position:relative;
}
.brand .dot{width:28px;height:28px;background:var(--amber);border-radius:50%;position:relative}
.brand .dot::after{content:'';position:absolute;top:5px;left:5px;width:8px;height:8px;background:var(--ink);border-radius:50%}
.brand em{font-style:italic;color:var(--amber);font-weight:400}

.kicker{
  font-family:'JetBrains Mono',monospace;font-size:10px;letter-spacing:3px;
  color:var(--amber);text-transform:uppercase;margin-bottom:14px;position:relative;
}
.avatar{
  width:80px;height:80px;border-radius:50%;
  background:var(--amber);color:var(--ink);
  display:flex;align-items:center;justify-content:center;
  font-family:'Fraunces',serif;font-weight:500;font-size:36px;
  margin-bottom:18px;position:relative;
  border:3px solid var(--bg-2);box-shadow:0 8px 24px rgba(0,0,0,.4);
}
h1{
  font-family:'Fraunces',serif;font-size:28px;font-weight:500;letter-spacing:-.6px;
  line-height:1.2;margin-bottom:8px;position:relative;
}
h1 em{font-style:italic;color:var(--amber);font-weight:400}
.desc{
  color:var(--cream-dim);font-size:14px;line-height:1.6;
  margin-bottom:26px;position:relative;
}

.actions{display:flex;flex-direction:column;gap:10px;position:relative}
.btn{
  display:inline-flex;align-items:center;justify-content:center;gap:8px;
  padding:14px 18px;border-radius:var(--radius);
  font-weight:600;font-size:13px;letter-spacing:.2px;font-family:inherit;
  transition:.15s;cursor:pointer;border:none;
}
.btn-primary{background:var(--amber);color:var(--ink)}
.btn-primary:hover{background:var(--amber-2)}
.btn-secondary{background:var(--paper);color:var(--text);border:1px solid var(--border-2)}
.btn-secondary:hover{background:var(--paper-2);border-color:var(--amber)}

.hint{
  margin-top:22px;padding-top:18px;border-top:1px solid var(--border);
  font-family:'JetBrains Mono',monospace;font-size:11px;color:var(--muted-2);
  letter-spacing:.4px;line-height:1.6;text-align:center;position:relative;
}
.foot{
  margin-top:18px;text-align:center;
  font-family:'Fraunces',serif;font-style:italic;font-size:12px;
  color:var(--muted-2);position:relative;
}
</style>
</head>
<body>

<div class="wrap">
    <div class="card">
        <div class="brand">
            <div class="dot"></div>
            <span>Anim<em>ius</em></span>
        </div>

        <div class="kicker">— Profil bağlantısı</div>

        <div class="avatar"><?= htmlspecialchars($initial, ENT_QUOTES, 'UTF-8') ?></div>

        <h1>
            <?php if ($username !== ''): ?>
                <em>@<?= $safeUsername ?></em>
            <?php else: ?>
                OpenSocial <em>profili</em>
            <?php endif; ?>
        </h1>
        <p class="desc"><?= $safeDescription ?></p>

        <div class="actions">
            <a class="btn btn-primary" href="<?= $safeIntentUrl ?>" id="openAppButton">
                Uygulamada aç →
            </a>
            <a class="btn btn-secondary" href="<?= $safeDeepLink ?>">
                Deep link dene
            </a>
        </div>

        <p class="hint" id="openHint">Uygulama yüklüyse otomatik olarak açılmaya çalışacak.</p>
        <p class="foot">— Anilityum Network</p>
    </div>
</div>

<script>
(function(){
  var deepLink = <?= json_encode($deepLink, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>;
  var intentUrl = <?= json_encode($intentUrl, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>;
  var hint = document.getElementById("openHint");
  var isAndroid = /Android/i.test(navigator.userAgent || "");
  var targetUrl = isAndroid ? intentUrl : deepLink;
  var opened = false;

  var tryOpen = function () {
    if (opened) return;
    opened = true;
    window.location.href = targetUrl;
  };

  window.addEventListener("load", function () {
    setTimeout(tryOpen, 120);
    setTimeout(function () {
      if (document.visibilityState === "visible" && hint) {
        hint.textContent = "Uygulama açılmadıysa yukarıdaki düğmeye dokunarak tekrar deneyebilirsin.";
      }
    }, 1800);
  });
})();
</script>

</body>
</html>
