<?php
require_once 'includes/config.php';
$pageTitle = 'Dünya Haritası — Kimler Ne İzledi?';
include 'includes/header.php';
?>
<style>
.mp { max-width:1300px; margin:0 auto; padding:20px 14px 50px; }
.mp-head { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; margin-bottom:16px; }
.mp-head h1 { font-family:var(--font-d); font-size:1.5rem; color:var(--text); display:flex; align-items:center; gap:10px; margin:0; }
.mp-head h1 i { color:var(--accent); }
.mp-stats { display:flex; gap:8px; flex-wrap:wrap; }
.mp-stat { background:var(--bg2); border:1px solid var(--border); border-radius:var(--r-sm); padding:7px 16px; text-align:center; }
.mp-stat b { display:block; font-family:var(--font-d); font-size:1.2rem; color:var(--accent); }
.mp-stat span { font-size:0.66rem; color:var(--text-3); text-transform:uppercase; letter-spacing:.06em; }
.mp-filters { display:flex; gap:8px; align-items:center; flex-wrap:wrap; margin-bottom:12px; }
.mp-filters select { padding:6px 12px; background:var(--bg2); border:1px solid var(--border); border-radius:var(--r-sm); color:var(--text); font-size:.82rem; outline:none; cursor:pointer; }
.mp-filters select:focus { border-color:var(--accent); }
.mp-note { font-size:.72rem; color:var(--text-3); }
.mp-note i { color:var(--accent); }

/* Globe */
#globeWrap { position:relative; }
#globeCanvas {
    width:100%; height:560px; display:block;
    border-radius:var(--r-lg); border:1px solid var(--border);
    cursor:grab; touch-action:none; background:#000;
}
#globeCanvas:active { cursor:grabbing; }
#globeLoader {
    position:absolute; inset:0; display:flex; flex-direction:column;
    align-items:center; justify-content:center; gap:10px;
    background:rgba(0,0,0,.8); border-radius:var(--r-lg);
    font-size:.82rem; color:var(--text-3); pointer-events:none;
}
#globeLoader.gone { display:none; }
.spin { animation:spin 1s linear infinite; }
@keyframes spin { to { transform:rotate(360deg); } }

/* Tooltip */
.gtt {
    position:fixed; z-index:9999; pointer-events:none;
    background:var(--bg2); border:1px solid var(--accent);
    border-radius:10px; padding:11px 14px;
    font-size:.78rem; color:var(--text-2);
    max-width:240px; box-shadow:0 10px 40px rgba(0,0,0,.7);
    opacity:0; transition:opacity .15s; backdrop-filter:blur(6px);
}
.gtt.on { opacity:1; }
.gtt-user { display:flex; align-items:center; gap:8px; margin-bottom:6px; }
.gtt-user img { width:28px; height:28px; border-radius:50%; object-fit:cover; border:2px solid var(--accent); }
.gtt-user strong { color:var(--text); font-size:.84rem; }
.gtt-badge { font-size:.65rem; background:var(--accent); color:#000; padding:1px 6px; border-radius:99px; font-weight:700; margin-left:auto; }
.gtt-anime { color:var(--accent); font-weight:700; font-size:.82rem; margin-bottom:2px; line-height:1.3; }
.gtt-loc { display:flex; align-items:center; gap:5px; color:var(--text-3); font-size:.7rem; margin-bottom:2px; }
.gtt-loc i { font-size:.65rem; }
.gtt-ep { color:var(--text-3); font-size:.7rem; }
.gtt-more { margin-top:5px; padding-top:5px; border-top:1px solid var(--border); color:var(--text-3); font-size:.68rem; }

/* Legend */
.mp-legend { display:flex; gap:16px; flex-wrap:wrap; align-items:center; margin-top:10px; font-size:.73rem; color:var(--text-3); }
.ld { width:9px; height:9px; border-radius:50%; display:inline-block; vertical-align:middle; margin-right:4px; }

/* Columns */
.mp-cols { display:grid; grid-template-columns:1fr 1fr; gap:14px; margin-top:16px; }
@media(max-width:700px) { .mp-cols{grid-template-columns:1fr;} #globeCanvas{height:340px;} }
.mp-card { background:var(--bg2); border:1px solid var(--border); border-radius:var(--r-lg); padding:16px; max-height:360px; overflow-y:auto; }
.mp-card::-webkit-scrollbar { width:4px; }
.mp-card::-webkit-scrollbar-track { background:var(--bg3); }
.mp-card::-webkit-scrollbar-thumb { background:var(--border); border-radius:99px; }
.mp-card h2 { font-family:var(--font-d); font-size:.93rem; color:var(--text); margin:0 0 12px; display:flex; align-items:center; gap:8px; position:sticky; top:0; background:var(--bg2); padding-bottom:8px; border-bottom:1px solid var(--border); }
.mp-card h2 i { color:var(--accent); font-size:.78rem; }

/* Country rows */
.c-row { display:flex; align-items:center; gap:9px; padding:6px 0; border-bottom:1px solid var(--border); font-size:.79rem; }
.c-row:last-child { border-bottom:none; }
.c-flag { font-size:1.15rem; width:24px; text-align:center; flex-shrink:0; }
.c-name { flex:0 0 82px; color:var(--text); font-size:.77rem; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
.c-bar-w { flex:1; height:4px; background:var(--bg3); border-radius:99px; }
.c-bar { height:100%; background:linear-gradient(90deg,var(--accent),var(--accent-2,#7c3aed)); border-radius:99px; transition:width .5s; }
.c-num { font-size:.7rem; color:var(--text-3); white-space:nowrap; }

/* Viewer rows */
.v-row { display:flex; align-items:center; gap:9px; padding:6px 0; border-bottom:1px solid var(--border); font-size:.79rem; }
.v-row:last-child { border-bottom:none; }
.v-row img { width:32px; height:32px; border-radius:50%; object-fit:cover; flex-shrink:0; border:1px solid var(--border); }
.v-info { min-width:0; flex:1; }
.v-user { color:var(--text); font-weight:700; font-size:.8rem; text-decoration:none; }
.v-user:hover { color:var(--accent); }
.v-anime { color:var(--accent); font-size:.71rem; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
.v-loc { color:var(--text-3); font-size:.67rem; display:flex; align-items:center; gap:4px; }
.v-cnt { background:var(--bg3); border:1px solid var(--border); color:var(--text-3); font-size:.67rem; padding:2px 7px; border-radius:99px; white-space:nowrap; flex-shrink:0; }
.empty { text-align:center; padding:30px 0; color:var(--text-3); }
.empty i { display:block; font-size:2rem; opacity:.2; margin-bottom:8px; }
</style>

<div class="mp">
    <div class="mp-head">
        <h1><i class="fas fa-globe-asia"></i> Dünya Haritası</h1>
        <div class="mp-stats">
            <div class="mp-stat"><b id="stV">—</b><span>İzleyici</span></div>
            <div class="mp-stat"><b id="stA">—</b><span>Anime</span></div>
            <div class="mp-stat"><b id="stC">—</b><span>Ülke</span></div>
            <div class="mp-stat"><b id="stT">—</b><span>İzleme</span></div>
        </div>
    </div>

    <div class="mp-filters">
        <select id="fSel" onchange="loadData()">
            <option value="all">Tüm İzlemeler</option>
        </select>
        <span class="mp-note"><i class="fas fa-database"></i> Kalıcı kayıt — her izleme birikir</span>
    </div>

    <div id="globeWrap">
        <canvas id="globeCanvas"></canvas>
        <div id="globeLoader">
            <i class="fas fa-circle-notch fa-spin" style="font-size:1.5rem;color:var(--accent)"></i>
            <span>Dünya haritası yükleniyor…</span>
        </div>
    </div>

    <div class="mp-legend">
        <span><span class="ld" style="background:#22c55e"></span>1–2 kişi</span>
        <span><span class="ld" style="background:#eab308"></span>3–9 kişi</span>
        <span><span class="ld" style="background:#ef4444"></span>10+ kişi</span>
        <span style="margin-left:auto;font-size:.7rem;color:var(--text-3)"><i class="fas fa-hand-pointer"></i> Noktaya dokun/tıkla → detay</span>
    </div>

    <div class="mp-cols">
        <div class="mp-card">
            <h2><i class="fas fa-flag"></i> Ülkeler &amp; Şehirler</h2>
            <div id="cList"><div class="empty"><i class="fas fa-flag"></i>Yükleniyor…</div></div>
        </div>
        <div class="mp-card">
            <h2><i class="fas fa-history"></i> Son İzleyenler</h2>
            <div id="vList"><div class="empty"><i class="fas fa-users"></i>Yükleniyor…</div></div>
        </div>
    </div>
</div>

<div class="gtt" id="gtt"></div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
<script>
const SURL  = <?= json_encode(SITE_URL) ?>;
const DEFAV = SURL + '/assets/img/avatars/default.png';

// ═══════════════════════════════════════════════
// GLOBE — gerçekçi kara/deniz dokusu + şehirler
// ═══════════════════════════════════════════════
const canvas   = document.getElementById('globeCanvas');
const renderer = new THREE.WebGLRenderer({ canvas, antialias:true });
renderer.setPixelRatio(Math.min(devicePixelRatio, 2));
renderer.setClearColor(0x000510, 1);

const scene  = new THREE.Scene();
const camera = new THREE.PerspectiveCamera(40, 1, 0.1, 1000);
camera.position.z = 2.8;

// Yıldız arka planı
(function(){
    const geo = new THREE.BufferGeometry();
    const pos = [];
    for (let i=0;i<3000;i++){
        const r=50, phi=Math.random()*Math.PI*2, theta=Math.random()*Math.PI;
        pos.push(r*Math.sin(theta)*Math.cos(phi), r*Math.cos(theta), r*Math.sin(theta)*Math.sin(phi));
    }
    geo.setAttribute('position', new THREE.Float32BufferAttribute(pos,3));
    scene.add(new THREE.Points(geo, new THREE.PointsMaterial({ color:0xffffff, size:0.08, transparent:true, opacity:0.7 })));
})();

function resize(){
    const w=canvas.clientWidth, h=canvas.clientHeight;
    renderer.setSize(w,h,false);
    camera.aspect=w/h;
    camera.updateProjectionMatrix();
}
resize();
window.addEventListener('resize',resize);

// ── Küre dokusu: dünya haritasını Canvas ile çiz ──
function makeGlobeTexture(){
    const W=2048, H=1024;
    const c=document.createElement('canvas');
    c.width=W; c.height=H;
    const ctx=c.getContext('2d');

    // Okyanus — koyu mavi gradient
    const og=ctx.createLinearGradient(0,0,0,H);
    og.addColorStop(0,'#0a1628');
    og.addColorStop(0.5,'#0d2040');
    og.addColorStop(1,'#071020');
    ctx.fillStyle=og; ctx.fillRect(0,0,W,H);

    // Kıtalar — SVG path'lerden türetilmiş basit ülke poligonları
    ctx.fillStyle='#1a3a2a';
    ctx.strokeStyle='#2a5a3a';
    ctx.lineWidth=1;

    // Kıta verisi: [x%, y%] merkezleri ve yaklaşık radius (% cinsinden)
    // Gerçek kıta şekilleri için basitleştirilmiş elipsler kullanıyoruz
    const continents = [
        // Kuzey Amerika
        [[22,14],[18,25],[22,35],[30,30],[35,20],[32,12],[22,14]],
        // Güney Amerika
        [[25,35],[20,42],[22,60],[28,65],[32,55],[30,42],[25,35]],
        // Avrupa
        [[46,10],[42,14],[44,22],[50,20],[54,14],[50,10],[46,10]],
        // Afrika
        [[46,22],[42,30],[44,55],[50,58],[56,52],[58,35],[54,22],[46,22]],
        // Asya
        [[52,8],[50,12],[54,25],[65,20],[80,15],[85,25],[88,18],[82,8],[52,8]],
        // Avustralya
        [[77,50],[72,52],[72,62],[80,65],[86,58],[84,50],[77,50]],
        // Grönland
        [[30,5],[26,8],[28,14],[34,12],[34,6],[30,5]],
        // Japonya (küçük)
        [[88,22],[86,24],[88,28],[90,26],[88,22]],
    ];

    continents.forEach(pts=>{
        ctx.beginPath();
        ctx.moveTo(pts[0][0]/100*W, pts[0][1]/100*H);
        pts.slice(1).forEach(p=>ctx.lineTo(p[0]/100*W, p[1]/100*H));
        ctx.closePath();
        // Kara rengi — koyu yeşil ton
        const lg=ctx.createLinearGradient(0,0,0,H);
        lg.addColorStop(0,'#1e4030');
        lg.addColorStop(1,'#162e22');
        ctx.fillStyle=lg;
        ctx.fill();
        ctx.stroke();
    });

    // Şehir ışıkları efekti — küçük sarı noktalar
    const cities = [
        [39.9,39.9],[28.97,41.01],[35.7,51.4],[55.75,37.6],[2.35,48.85],
        [-0.12,51.5],[13.4,52.5],[12.5,41.9],[18.07,59.3],[23.72,37.97],
        [28.95,41.0],[-73.9,40.7],[-87.6,41.8],[-118.2,34.05],[-122.4,37.8],
        [-43.2,-22.9],[-58.4,-34.6],[103.8,1.35],[114.1,22.3],[121.5,31.2],
        [126.9,37.6],[139.7,35.7],[144.9,-37.8],[151.2,-33.9],[72.8,19.1],
        [77.2,28.6],[80.3,13.1],[88.4,22.6],[-79.4,43.7],[2.17,41.4],
        [30.3,59.9],[37.6,55.8],[4.9,52.4],[4.35,50.85],[16.37,48.2],
    ];
    cities.forEach(([lng,lat])=>{
        // lat/lng → equirectangular x,y
        const x = (lng+180)/360 * W;
        const y = (90-lat)/180 * H;
        const g = ctx.createRadialGradient(x,y,0,x,y,3);
        g.addColorStop(0,'rgba(255,240,120,0.9)');
        g.addColorStop(1,'rgba(255,200,80,0)');
        ctx.fillStyle=g;
        ctx.beginPath(); ctx.arc(x,y,3,0,Math.PI*2); ctx.fill();
    });

    // Atmosferik ışıma — kenarlarda mavi
    const ag=ctx.createRadialGradient(W/2,H/2,H*0.35,W/2,H/2,H*0.65);
    ag.addColorStop(0,'rgba(0,0,0,0)');
    ag.addColorStop(1,'rgba(10,40,80,0.3)');
    ctx.fillStyle=ag; ctx.fillRect(0,0,W,H);

    return new THREE.CanvasTexture(c);
}

const globeTex = makeGlobeTexture();

// Küre mesh
const globe = new THREE.Mesh(
    new THREE.SphereGeometry(1, 72, 72),
    new THREE.MeshPhongMaterial({
        map: globeTex,
        specular: new THREE.Color(0x1a3a6a),
        shininess: 8,
        transparent: false,
    })
);
scene.add(globe);

// Atmosfer halkası
const atm = new THREE.Mesh(
    new THREE.SphereGeometry(1.025, 64, 64),
    new THREE.MeshPhongMaterial({
        color:0x2255cc, emissive:0x112244,
        transparent:true, opacity:0.12, side:THREE.BackSide
    })
);
scene.add(atm);

// Parlama halkası (limb glow)
const limbGeo = new THREE.SphereGeometry(1.04, 64, 64);
const limbMat = new THREE.ShaderMaterial({
    uniforms: {},
    vertexShader: `
        varying vec3 vNormal;
        void main() {
            vNormal = normalize(normalMatrix * normal);
            gl_Position = projectionMatrix * modelViewMatrix * vec4(position,1.0);
        }`,
    fragmentShader: `
        varying vec3 vNormal;
        void main() {
            float intensity = pow(0.55 - dot(vNormal, vec3(0,0,1.0)), 3.0);
            gl_FragColor = vec4(0.15, 0.4, 1.0, 1.0) * intensity;
        }`,
    side: THREE.BackSide,
    blending: THREE.AdditiveBlending,
    transparent: true,
});
scene.add(new THREE.Mesh(limbGeo, limbMat));

// Işıklar
scene.add(new THREE.AmbientLight(0x334466, 1.0));
const sun = new THREE.DirectionalLight(0xffeedd, 1.2);
sun.position.set(5,2,4); scene.add(sun);

// Nokta grubu
const dotG = new THREE.Group();
scene.add(dotG);

// ── Koordinat dönüşümü ──
function ll3(lat, lng, r=1.01){
    const phi   = (90-lat)*Math.PI/180;
    const theta = (lng+180)*Math.PI/180;
    return new THREE.Vector3(
        -r*Math.sin(phi)*Math.cos(theta),
         r*Math.cos(phi),
         r*Math.sin(phi)*Math.sin(theta)
    );
}

function dotColor(n){
    if (n>=10) return { main:0xef4444, emit:0.7 };
    if (n>=3)  return { main:0xeab308, emit:0.6 };
    return              { main:0x22c55e, emit:0.55 };
}

function buildDots(points){
    while(dotG.children.length) dotG.remove(dotG.children[0]);
    const clusters={};
    points.forEach(p=>{
        const k=Math.round(+p.lat/1.5)*1.5+','+Math.round(+p.lng/1.5)*1.5;
        if(!clusters[k]) clusters[k]={lat:+p.lat, lng:+p.lng, items:[]};
        clusters[k].items.push(p);
    });

    Object.values(clusters).forEach(cl=>{
        const n=cl.items.length;
        const sz=0.018+Math.min(n*0.006,0.04);
        const {main,emit}=dotColor(n);
        const pos=ll3(cl.lat, cl.lng, 1.012);

        const dot=new THREE.Mesh(
            new THREE.SphereGeometry(sz,10,10),
            new THREE.MeshPhongMaterial({color:main,emissive:main,emissiveIntensity:emit,transparent:true,opacity:.95})
        );
        dot.position.copy(pos);
        dot.userData={items:cl.items, n};
        dotG.add(dot);

        // Halo
        const h=new THREE.Mesh(
            new THREE.SphereGeometry(sz*2.2,8,8),
            new THREE.MeshPhongMaterial({color:main,transparent:true,opacity:.12})
        );
        h.position.copy(pos);
        dotG.add(h);
    });
}

// ── Döndürme ──
let drag=false,lx=0,ly=0,ry=0.6,rx=0.2;
function setRot(){ globe.rotation.y=dotG.rotation.y=ry; globe.rotation.x=dotG.rotation.x=rx; }
setRot();

canvas.addEventListener('mousedown',e=>{drag=true;lx=e.clientX;ly=e.clientY;});
window.addEventListener('mouseup',()=>drag=false);
window.addEventListener('mousemove',e=>{
    if(!drag)return;
    ry+=(e.clientX-lx)*.005; rx=Math.max(-1.2,Math.min(1.2,rx+(e.clientY-ly)*.003));
    lx=e.clientX;ly=e.clientY;setRot();
});
canvas.addEventListener('touchstart',e=>{drag=true;lx=e.touches[0].clientX;ly=e.touches[0].clientY;},{passive:true});
window.addEventListener('touchend',()=>drag=false);
window.addEventListener('touchmove',e=>{
    if(!drag)return;
    ry+=(e.touches[0].clientX-lx)*.005; rx=Math.max(-1.2,Math.min(1.2,rx+(e.touches[0].clientY-ly)*.003));
    lx=e.touches[0].clientX;ly=e.touches[0].clientY;setRot();
},{passive:true});

// ── Zoom ──
canvas.addEventListener('wheel',e=>{
    e.preventDefault();
    camera.position.z=Math.max(1.6,Math.min(5,camera.position.z+e.deltaY*.003));
},{passive:false});

// ── Tooltip ──
const ray=new THREE.Raycaster(),mxy=new THREE.Vector2();
const tip=document.getElementById('gtt');
function avUrl(s){return(s&&s.startsWith('http'))?s:DEFAV;}

function showTip(items, ex, ey){
    const p=items[0];
    const locStr=[p.city,p.country_name].filter(Boolean).join(', ');
    tip.innerHTML=`
        <div class="gtt-user">
            <img src="${avUrl(p.avatar)}" onerror="this.src='${DEFAV}'">
            <strong>${p.username}</strong>
            ${items.length>1?`<span class="gtt-badge">${items.length} kişi</span>`:''}
        </div>
        <div class="gtt-anime">${p.anime_title}</div>
        ${locStr?`<div class="gtt-loc"><i class="fas fa-map-marker-alt"></i>${locStr}</div>`:''}
        <div class="gtt-ep">Bölüm ${p.episode_number} &middot; ${p.watch_count||1}x izlendi</div>
        ${items.length>1?`<div class="gtt-more">${items.slice(1,4).map(x=>`<span style="color:var(--text-2)">${x.username}</span>${x.city?` (${x.city})`:''}`).join(' &middot; ')}${items.length>4?` +${items.length-4} daha`:''}</div>`:''}`;
    tip.style.left=(ex+16)+'px';
    tip.style.top=(ey-20)+'px';
    tip.classList.add('on');
}

canvas.addEventListener('mousemove',e=>{
    if(drag){tip.classList.remove('on');return;}
    const r=canvas.getBoundingClientRect();
    mxy.x=((e.clientX-r.left)/r.width)*2-1;
    mxy.y=-((e.clientY-r.top)/r.height)*2+1;
    ray.setFromCamera(mxy,camera);
    const hits=ray.intersectObjects(dotG.children.filter(c=>c.userData.items));
    if(hits.length){
        showTip(hits[0].object.userData.items, e.clientX, e.clientY);
        canvas.style.cursor='pointer';
    } else {
        tip.classList.remove('on');
        canvas.style.cursor='grab';
    }
});
canvas.addEventListener('mouseleave',()=>tip.classList.remove('on'));

canvas.addEventListener('touchend',e=>{
    const t=e.changedTouches[0];
    const r=canvas.getBoundingClientRect();
    mxy.x=((t.clientX-r.left)/r.width)*2-1;
    mxy.y=-((t.clientY-r.top)/r.height)*2+1;
    ray.setFromCamera(mxy,camera);
    const hits=ray.intersectObjects(dotG.children.filter(c=>c.userData.items));
    if(hits.length){
        showTip(hits[0].object.userData.items,t.clientX,t.clientY);
        setTimeout(()=>tip.classList.remove('on'),4000);
    }
});

// ── Animasyon ──
let tick=0;
(function loop(){
    requestAnimationFrame(loop); tick+=.004;
    if(!drag){ry+=.0012;setRot();}
    // Halo pulse
    dotG.children.forEach((c,i)=>{
        if(!c.userData.items&&c.material)
            c.material.opacity=.08+.06*Math.sin(tick*2.5+i);
    });
    renderer.render(scene,camera);
})();

// ══════════════════════════════════════════
// VERİ
// ══════════════════════════════════════════
async function loadData(){
    const f=document.getElementById('fSel').value;
    document.getElementById('globeLoader').classList.remove('gone');
    const res=await fetch(`${SURL}/watch-party-api.php?action=map_data&filter=${encodeURIComponent(f)}`).catch(()=>null);
    document.getElementById('globeLoader').classList.add('gone');
    if(!res)return;
    const data=await res.json(); if(!data.ok)return;
    const pts=data.points||[], st=data.stats||{};

    document.getElementById('stV').textContent=st.total_viewers||0;
    document.getElementById('stA').textContent=st.total_animes||0;
    document.getElementById('stC').textContent=st.total_countries||0;
    document.getElementById('stT').textContent=Number(st.total_watches||0).toLocaleString('tr');

    buildDots(pts);

    // Son izleyenler
    const vl=document.getElementById('vList');
    vl.innerHTML=pts.length===0
        ?'<div class="empty"><i class="fas fa-users"></i>Henüz kayıt yok</div>'
        :pts.slice(0,18).map(p=>{
            const loc=[p.city,p.country_name].filter(Boolean).join(', ');
            return `<div class="v-row">
                <img src="${avUrl(p.avatar)}" onerror="this.src='${DEFAV}'" alt="">
                <div class="v-info">
                    <div><a class="v-user" href="${SURL}/profil.php?id=${p.user_id}">${p.username}</a></div>
                    <div class="v-anime">
                        <a href="${SURL}/izle.php?slug=${encodeURIComponent(p.anime_slug)}&bolum=${p.episode_number}" style="color:inherit;text-decoration:none">${p.anime_title}</a>
                    </div>
                    ${loc?`<div class="v-loc"><i class="fas fa-map-marker-alt"></i>${loc}</div>`:''}
                </div>
                <span class="v-cnt">${p.watch_count}x</span>
            </div>`;
        }).join('');
}

async function loadCountries(){
    const res=await fetch(`${SURL}/watch-party-api.php?action=countries`).catch(()=>null);
    if(!res)return;
    const data=await res.json(); if(!data.ok)return;
    const rows=data.countries||[], max=rows[0]?.watches||1;
    const cl=document.getElementById('cList');
    cl.innerHTML=rows.length===0
        ?'<div class="empty"><i class="fas fa-flag"></i>Henüz kayıt yok</div>'
        :rows.slice(0,15).map(r=>`
            <div class="c-row">
                <span class="c-flag">${flag(r.country_code)}</span>
                <span class="c-name" title="${r.country_name}">${r.country_name||r.country_code}</span>
                <div class="c-bar-w"><div class="c-bar" style="width:${Math.round(r.watches/max*100)}%"></div></div>
                <span class="c-num">${r.viewers}k &middot; ${r.watches}x</span>
            </div>`).join('');

    // Filtre dropdown
    const sel=document.getElementById('fSel');
    if(sel.children.length===1&&rows.length>0){
        const g=document.createElement('optgroup');
        g.label='Ülkeye Göre';
        rows.forEach(r=>{
            const o=document.createElement('option');
            o.value='country:'+r.country_code;
            o.textContent=flag(r.country_code)+' '+r.country_name;
            g.appendChild(o);
        });
        sel.appendChild(g);
    }
}

function flag(c){
    if(!c||c.length!==2)return'🌍';
    return String.fromCodePoint(...[...c.toUpperCase()].map(ch=>0x1F1E6+ch.charCodeAt(0)-65));
}

loadData();
loadCountries();
</script>
<?php include 'includes/footer.php'; ?>
