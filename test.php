<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width,initial-scale=1"/>
    <title>Maison Exalté — Campagne SS25</title>
    <meta name="theme-color" content="#0c0f16"/>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">
    <style>
        :root{
            --bg:#0c0f16; --panel:#0f131c; --ink:#f1f3f7; --muted:#b9c2d3; --line:#1a2130;
            --gold:#d8c4a8; --accent:#9bb8ff; --ok:#47d18c; --shadow:0 30px 90px rgba(0,0,0,.45);
            --radius:14px;
        }
        *{box-sizing:border-box}
        html,body{margin:0;background:var(--bg);color:var(--ink);font-family:Inter,system-ui,Segoe UI,Roboto,Helvetica,Arial,sans-serif}
        img,video{display:block;max-width:100%}
        a{color:inherit;text-decoration:none}
        .container{width:min(1400px,92%);margin-inline:auto}

        /* ===== Announcement bar ===== */
        .announce{border-bottom:1px solid var(--line);background:linear-gradient(180deg,#0f141e,#0b0f17)}
        .announce__row{display:flex;gap:1rem;align-items:center;justify-content:center;padding:.6rem 0;color:var(--muted);font-size:.9rem}
        .badge{display:inline-flex;align-items:center;gap:.4rem;padding:.25rem .55rem;border:1px solid var(--line);border-radius:999px;background:#0f1622}
        .dot{width:8px;height:8px;border-radius:999px;background:conic-gradient(from 120deg,var(--gold),#fff,var(--gold))}

        /* ===== Header (logo centré + nav) ===== */
        header{position:relative;border-bottom:1px solid var(--line);background:linear-gradient(180deg,#0e121b,#0c0f16)}
        .nav-top{display:grid;grid-template-columns:1fr auto 1fr;align-items:center;padding:.9rem 0}
        .brand{font-family:"Playfair Display",serif;letter-spacing:.18em;text-transform:uppercase;font-weight:800}
        .brand a{display:block}
        .actions{display:flex;justify-content:flex-end;gap:.5rem}
        .ico{display:grid;place-items:center;width:40px;height:36px;border:1px solid var(--line);border-radius:10px;background:linear-gradient(180deg,#121a2a,#0f1522);opacity:.95;transition:filter .2s,transform .2s}
        .ico:hover{filter:brightness(1.08);transform:translateY(-1px)}
        .burger{display:none}
        /* Rail */
        .nav-rail{display:flex;justify-content:center}
        .nav-rail>ul{display:flex;gap:2.2rem;list-style:none;margin:0;padding:.45rem 0 .8rem;position:relative}
        .nav-rail a{letter-spacing:.12em;text-transform:uppercase;font-weight:600;opacity:.9;padding:.35rem 0}
        .nav-rail a:hover,.nav-rail a:focus-visible{opacity:1}
        .rail-underline{position:absolute;bottom:0;height:2px;width:var(--uw,0);left:var(--ul,0);
            background:linear-gradient(90deg,var(--gold),var(--accent));box-shadow:0 0 12px rgba(216,196,168,.35);
            transition:left .35s cubic-bezier(.2,.8,.2,1), width .35s cubic-bezier(.2,.8,.2,1)}
        /* Mega */
        .has-mega{position:relative}
        .mega{position:absolute;left:50%;transform:translateX(-50%);top:calc(100% + 12px);
            width:min(1100px,96vw);background:linear-gradient(180deg,#121a2b,#0e1524);border:1px solid var(--line);
            border-radius:16px;box-shadow:var(--shadow);overflow:hidden;opacity:0;visibility:hidden;translate:0 -6px;
            transition:opacity .25s,visibility .25s,translate .25s}
        .has-mega:hover .mega,.has-mega:focus-within .mega{opacity:1;visibility:visible;translate:0 0}
        .mega__in{display:grid;grid-template-columns:1fr 1fr 1.2fr;gap:1rem;padding:1rem}
        .mega a{display:block;border:1px solid var(--line);border-radius:12px;background:#0f1728;padding:.7rem .8rem}
        .mega a:hover{filter:brightness(1.06)}
        .mega-tile{position:relative;border-radius:12px;border:1px solid var(--line);overflow:hidden}
        .mega-tile img{aspect-ratio:16/10;object-fit:cover;transition:transform .6s ease}
        .mega-tile span{position:absolute;left:12px;bottom:10px;padding:.35rem .6rem;border-radius:999px;background:rgba(0,0,0,.45);border:1px solid rgba(255,255,255,.18);font-weight:600}
        .mega-tile:hover img{transform:scale(1.06)}
        /* Mobile */
        @media (max-width: 980px){
            .nav-rail{display:none}
            .burger{display:grid;place-items:center}
            .nav-top{grid-template-columns:auto 1fr auto}
        }
        .sheet{position:fixed;inset:0;background:rgba(7,9,14,.6);backdrop-filter:blur(10px);z-index:60;transition:opacity .28s,visibility .28s}
        .sheet[hidden]{opacity:0;visibility:hidden}
        .sheet__in{width:min(520px,92%);margin:90px auto 0;display:grid;gap:.8rem;padding:1rem;border:1px solid var(--line);border-radius:16px;background:linear-gradient(180deg,#11192b,#0e1524)}
        .sheet__in a{border:1px solid var(--line);padding:.9rem 1rem;border-radius:12px;background:#0f1728}

        /* ===== Hero campagne ===== */
        .hero{position:relative}
        .hero .slide{min-height:76vh;display:grid;place-items:stretch;position:relative;overflow:hidden;border-bottom:1px solid var(--line)}
        .hero img{width:100%;height:100%;object-fit:cover;filter:saturate(.95) contrast(1.02)}
        .hero__legend{position:absolute;inset:auto 0 8% 0;display:grid;place-items:center;pointer-events:none}
        .legend{display:inline-flex;flex-direction:column;gap:.5rem;align-items:center;background:rgba(10,12,18,.55);backdrop-filter:blur(6px);padding:1rem 1.4rem;border:1px solid var(--line);border-radius:12px}
        .legend b{font-family:"Playfair Display",serif;letter-spacing:.16em;text-transform:uppercase;font-size:1.05rem}
        .legend small{color:var(--muted)}
        .hero__nav{position:absolute;inset:auto 0 18px 0;display:flex;justify-content:space-between;gap:.6rem;padding:0 1rem}
        .pill{display:grid;place-items:center;border:1px solid var(--line);border-radius:999px;width:44px;height:44px;background:linear-gradient(180deg,#121a2a,#0f1522);cursor:pointer}
        .pill svg{pointer-events:none}
        .hero__track{display:flex;transition:transform .8s cubic-bezier(.2,.8,.2,1)}
        .hero{overflow:hidden}
        .hero .slides{display:flex;width:100%}

        /* ===== Grille produits ===== */
        section{padding:3rem 0}
        .section__head{display:flex;align-items:end;justify-content:space-between;margin-bottom:1.2rem}
        h2{margin:0;font-family:"Playfair Display",serif;font-weight:800;font-size:clamp(1.4rem,3.2vw,2.1rem)}
        .sub{color:var(--muted)}
        .grid{display:grid;gap:12px}
        .grid.cols-4{grid-template-columns:repeat(4,1fr)}
        @media (max-width:1100px){ .grid.cols-4{grid-template-columns:repeat(3,1fr)} }
        @media (max-width:780px){ .grid.cols-4{grid-template-columns:1fr 1fr} }
        @media (max-width:520px){ .grid.cols-4{grid-template-columns:1fr} }

        .card{position:relative;border:1px solid var(--line);border-radius:var(--radius);overflow:hidden;background:#0d1422;transition:box-shadow .35s}
        .card:hover{box-shadow:var(--shadow)}
        .card .media{position:relative;aspect-ratio:4/5;overflow:hidden}
        .card img,.card video{width:100%;height:100%;object-fit:cover;transition:transform .8s ease}
        .card:hover img{transform:scale(1.06)}
        .card video{position:absolute;inset:0;opacity:0;transition:opacity .4s ease}
        .card:hover video{opacity:1}
        .card .info{display:flex;justify-content:space-between;gap:.6rem;padding:.8rem}
        .card .name{font-weight:600}
        .card .price{color:var(--muted);letter-spacing:.06em}

        /* ===== Éditorial split ===== */
        .editorial{display:grid;grid-template-columns:1.2fr .8fr;gap:1rem}
        .editorial img{border-radius:var(--radius);border:1px solid var(--line)}
        .editorial .panel{border:1px solid var(--line);border-radius:var(--radius);padding:1.1rem;background:linear-gradient(180deg,#121a2b,#0f1522)}
        .editorial h3{font-family:"Playfair Display",serif;margin:.2rem 0 .5rem}
        .btn{display:inline-block;padding:.8rem 1.1rem;border-radius:12px;border:1px solid var(--line);background:linear-gradient(180deg,#121a2b,#0f1522);font-weight:600}
        .btn--gold{background:linear-gradient(180deg,#f2dfc3,#c9ad86);border-color:#c7ac87;color:#0c0f16}

        /* ===== Marquee logos ===== */
        .marquee{border-top:1px solid var(--line);border-bottom:1px solid var(--line);background:linear-gradient(180deg,#0f141e,#0b0f17)}
        .marquee__view{overflow:hidden}
        .marquee__track{display:flex;gap:3rem;padding:1rem 0;will-change:transform}
        .marquee__track b{color:var(--muted);text-transform:uppercase;letter-spacing:.18em}

        /* ===== Footer ===== */
        footer{border-top:1px solid var(--line);padding:2rem 0;color:var(--muted)}
        .foot{display:grid;gap:1rem}
        .foot a{color:var(--ink)}
        @media (min-width:900px){ .foot{grid-template-columns:1fr 1fr 1fr} }

        /* ===== Reveals ===== */
        .reveal{opacity:0;transform:translateY(18px);transition:opacity .7s ease, transform .7s ease}
        .reveal.is-visible{opacity:1;transform:none}

        /* ===== V2: Parallax & 3D ===== */
        [data-parallax]{will-change:transform}
        .parallax-wrap{position:relative;overflow:clip}

        /* Hotspots */
        .hotspots{position:absolute;inset:0;pointer-events:none}
        .hotspot{
            position:absolute;width:26px;height:26px;border-radius:999px;pointer-events:auto;
            border:1px solid var(--line);background:linear-gradient(180deg,#121a2b,#0f1522);
            display:grid;place-items:center;cursor:pointer;transition:transform .25s ease,filter .25s ease;
        }
        .hotspot::after{content:"";width:6px;height:6px;border-radius:999px;background:var(--gold)}
        .hotspot:hover{transform:scale(1.08);filter:brightness(1.08)}
        .hotspot-card{
            position:absolute;left:50%;top:36px;transform:translateX(-50%) translateY(6px);
            min-width:200px;max-width:240px;padding:.7rem;border:1px solid var(--line);
            border-radius:12px;background:linear-gradient(180deg,#11192b,#0f1522);box-shadow:var(--shadow);
            opacity:0;visibility:hidden;transition:opacity .2s ease,transform .2s ease,visibility .2s;
        }
        .hotspot[aria-expanded="true"] + .hotspot-card{opacity:1;visibility:visible;transform:translateX(-50%) translateY(0)}

        @media (hover:none){ .hotspot-card{transform:translateX(-50%) translateY(0)} }

        /* Sticky mini-bar CTA */
        .minibar{
            position:fixed;left:50%;transform:translateX(-50%) translateY(20px);
            bottom:14px;z-index:70;display:flex;gap:.6rem;align-items:center;
            padding:.55rem .7rem;border:1px solid var(--line);border-radius:999px;
            background:linear-gradient(180deg,#121a2b,#0f1522);box-shadow:var(--shadow);
            opacity:0;visibility:hidden;transition:opacity .25s ease, transform .25s ease, visibility .25s;
        }
        .minibar.show{opacity:1;visibility:visible;transform:translateX(-50%) translateY(0)}

        /* 3D pop on reveal */
        .reveal-3d{opacity:0;transform:translateY(18px) scale(.98) rotateX(4deg);transform-origin:50% 80%;
            transition:opacity .7s ease, transform .7s ease;will-change:transform}
        .reveal-3d.is-visible{opacity:1;transform:none}

        /* Focus visible */
        :where(a,button,[role="button"],.ico,.pill,.hotspot):focus-visible{
            outline:2px solid var(--accent);outline-offset:2px;border-radius:10px;
        }

        /* Reduced motion */
        @media (prefers-reduced-motion:reduce){
            *{animation-duration:.01ms!important;animation-iteration-count:1!important;transition:none!important;scroll-behavior:auto!important}
        }
    </style>
</head>
<body>

<!-- Announcement -->
<div class="announce">
    <div class="container announce__row">
        <span class="badge"><span class="dot"></span> Livraison offerte & retours sous 30 jours</span>
        <span class="badge"><span class="dot"></span> Nouvelle campagne SS25</span>
    </div>
</div>

<!-- Header -->
<header>
    <div class="container nav-top">
        <div class="burger">
            <button class="ico" aria-label="Menu" id="openSheet">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M3 12h18M3 6h18M3 18h18"/></svg>
            </button>
        </div>

        <div class="brand"><a href="#">MAISON EXALTÉ</a></div>

        <div class="actions">
            <button class="ico" aria-label="Rechercher" id="openSearch">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
            </button>
            <a class="ico" href="#" aria-label="Compte">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M20 21a8 8 0 1 0-16 0"/><circle cx="12" cy="7" r="4"/></svg>
            </a>
            <a class="ico" href="#" aria-label="Panier">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M6 6h15l-1.5 9h-12z"/><circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/></svg>
            </a>
        </div>
    </div>

    <!-- Desktop nav -->
    <nav class="nav-rail" aria-label="Navigation">
        <ul>
            <li class="has-mega">
                <a href="#" data-rail>Femme</a>
                <div class="mega">
                    <div class="mega__in">
                        <div>
                            <a href="#">Nouveautés</a><a href="#">Sacs</a><a href="#">Chaussures</a><a href="#">Prêt-à-porter</a>
                        </div>
                        <div>
                            <a href="#">Maroquinerie</a><a href="#">Accessoires</a><a href="#">Bijoux</a><a href="#">Solaires</a>
                        </div>
                        <a class="mega-tile" href="#"><img src="https://picsum.photos/seed/mega-f/1200/750" alt=""><span>Campagne Femme</span></a>
                    </div>
                </div>
            </li>
            <li class="has-mega">
                <a href="#" data-rail>Homme</a>
                <div class="mega">
                    <div class="mega__in">
                        <div>
                            <a href="#">Nouveautés</a><a href="#">Sneakers</a><a href="#">Costumes</a><a href="#">Manteaux</a>
                        </div>
                        <div>
                            <a href="#">Petite maroquinerie</a><a href="#">Ceintures</a><a href="#">Montres</a><a href="#">Parfums</a>
                        </div>
                        <a class="mega-tile" href="#"><img src="https://picsum.photos/seed/mega-m/1200/750" alt=""><span>Édito Homme</span></a>
                    </div>
                </div>
            </li>
            <li><a href="#" data-rail>Voyage</a></li>
            <li><a href="#" data-rail>Beauté</a></li>
            <li><a href="#" data-rail>Maison</a></li>
            <span class="rail-underline" aria-hidden="true"></span>
        </ul>
    </nav>
</header>

<!-- Mobile sheet -->
<div class="sheet" hidden id="sheet">
    <div class="sheet__in">
        <a href="#">Femme</a><a href="#">Homme</a><a href="#">Voyage</a><a href="#">Beauté</a><a href="#">Maison</a>
        <a class="btn btn--gold" href="#">Voir la campagne</a>
    </div>
</div>

<!-- Hero slider -->
<section class="hero parallax-wrap">
    <div class="slides" id="heroSlides" data-parallax data-speed="0.08">
        <article class="slide">
            <img src="https://picsum.photos/seed/campaign1/1600/1000" alt="">
            <div class="hero__legend"><div class="legend"><b>Campagne SS25</b><small>Atelier Monteverde</small></div></div>

            <!-- Hotspots -->
            <div class="hotspots">
                <button class="hotspot" style="left:62%; top:52%;" aria-expanded="false" aria-label="Sac cabas"></button>
                <div class="hotspot-card">
                    <strong>Cabas Atelier</strong><br><small class="sub">Cuir grainé ivoire</small>
                    <div style="display:flex;gap:.6rem;margin-top:.6rem;align-items:center">
                        <a class="btn btn--gold" href="#">Ajouter</a><a class="btn" href="#">Détails</a>
                    </div>
                </div>

                <button class="hotspot" style="left:44%; top:68%;" aria-expanded="false" aria-label="Loafer"></button>
                <div class="hotspot-card">
                    <strong>Loafer Monteverde</strong><br><small class="sub">Semelle cuir</small>
                    <div style="display:flex;gap:.6rem;margin-top:.6rem;align-items:center">
                        <a class="btn btn--gold" href="#">Ajouter</a><a class="btn" href="#">Détails</a>
                    </div>
                </div>
            </div>
        </article>

        <article class="slide">
            <img src="https://picsum.photos/seed/campaign2/1600/1000" alt="">
            <div class="hero__legend"><div class="legend"><b>Édito Riviera</b><small>Palette ivoire & sable</small></div></div>
        </article>

        <article class="slide">
            <img src="https://picsum.photos/seed/campaign3/1600/1000" alt="">
            <div class="hero__legend"><div class="legend"><b>Icons</b><small>Pièces signatures</small></div></div>
        </article>
    </div>
    <div class="hero__nav container">
        <button class="pill" id="prev" aria-label="Précédent">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M15 18l-6-6 6-6"/></svg>
        </button>
        <button class="pill" id="next" aria-label="Suivant">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M9 6l6 6-6 6"/></svg>
        </button>
    </div>
</section>

<!-- Produits -->
<section class="container">
    <div class="section__head">
        <div>
            <h2>Pièces en vue</h2>
            <p class="sub">Notre sélection maison — lignes nettes, matières nobles.</p>
        </div>
        <a class="btn" href="#">Tout voir</a>
    </div>

    <!-- ✅ ajout reveal-3d ici -->
    <div class="grid cols-4 reveal reveal-3d" id="products">
        <article class="card">
            <div class="media">
                <img src="https://picsum.photos/seed/bag/800/1000" alt="Sac cabas">
                <video muted loop preload="none" playsinline data-src="assets/videos/bag.mp4"></video>
            </div>
            <div class="info"><span class="name">Cabas Atelier</span><span class="price">1 490€</span></div>
        </article>

        <article class="card">
            <div class="media">
                <img src="https://picsum.photos/seed/loafer/800/1000" alt="Loafer cuir">
                <video muted loop preload="none" playsinline data-src="assets/videos/loafer.mp4"></video>
            </div>
            <div class="info"><span class="name">Loafer Monteverde</span><span class="price">690€</span></div>
        </article>

        <article class="card">
            <div class="media">
                <img src="https://picsum.photos/seed/trench/800/1000" alt="Trench">
                <video muted loop preload="none" playsinline data-src="assets/videos/trench.mp4"></video>
            </div>
            <div class="info"><span class="name">Trench Sirocco</span><span class="price">1 250€</span></div>
        </article>

        <article class="card">
            <div class="media">
                <img src="https://picsum.photos/seed/scarf/800/1000" alt="Écharpe soie">
                <video muted loop preload="none" playsinline data-src="assets/videos/scarf.mp4"></video>
            </div>
            <div class="info"><span class="name">Écharpe Soie 90</span><span class="price">320€</span></div>
        </article>
    </div>
</section>

<!-- Éditorial -->
<section class="container">
    <div class="section__head">
        <h2>Journal de la Maison</h2>
        <a class="btn" href="#">Explorer</a>
    </div>
    <!-- ✅ ajout reveal-3d ici -->
    <div class="editorial reveal reveal-3d">
        <img src="https://picsum.photos/seed/editorialA/1300/1000" alt="">
        <div class="panel">
            <h3>Atelier — Les lignes de la saison</h3>
            <p style="color:var(--muted)">Une collection pensée pour le voyage : volumes fluides, teintes minérales, finitions sellier.</p>
            <a class="btn btn--gold" href="#">Découvrir la collection</a>
        </div>
    </div>
</section>

<!-- Marquee -->
<div class="marquee">
    <div class="container marquee__view">
        <div class="marquee__track" id="marquee">
            <b>Atelier Monteverde</b><b>Cuirs Italiens</b><b>La Qualité Avant Tout</b><b>Fait Pour Durer</b><b>Édition Limitée</b>
            <b>Atelier Monteverde</b><b>Cuirs Italiens</b><b>La Qualité Avant Tout</b><b>Fait Pour Durer</b><b>Édition Limitée</b>
        </div>
    </div>
</div>

<!-- Footer -->
<footer>
    <div class="container foot">
        <div><div class="brand">MAISON EXALTÉ</div><p>© <span id="year"></span> — Tous droits réservés.</p></div>
        <div><strong>Service client</strong><br><a href="#">Nous contacter</a><br><a href="#">Retours & échanges</a><br><a href="#">FAQ</a></div>
        <div><strong>La Maison</strong><br><a href="#">Boutiques</a><br><a href="#">Carrières</a><br><a href="#">Presse</a></div>
    </div>
</footer>

<script>
    // année
    document.getElementById('year').textContent = new Date().getFullYear();

    // ===== Mobile sheet
    const sheet = document.getElementById('sheet');
    document.getElementById('openSheet')?.addEventListener('click', () => {
        const h = sheet.hasAttribute('hidden'); if(h) sheet.removeAttribute('hidden'); else sheet.setAttribute('hidden','');
        document.body.style.overflow = h ? 'hidden' : '';
    });
    sheet?.addEventListener('click', e=>{ if(e.target===sheet){ sheet.setAttribute('hidden',''); document.body.style.overflow=''; }});

    // ===== Rail underline follow
    (() => {
        const links = [...document.querySelectorAll('[data-rail]')];
        const ul = document.querySelector('.rail-underline');
        const parent = document.querySelector('.nav-rail>ul');
        function move(el){
            if(!ul || !el) return;
            const r = el.getBoundingClientRect();
            const pr = parent.getBoundingClientRect();
            ul.style.setProperty('--ul', (r.left - pr.left) + 'px');
            ul.style.setProperty('--uw', r.width + 'px');
        }
        links.forEach(a => { a.addEventListener('mouseenter', () => move(a)); a.addEventListener('focus', () => move(a)); });
        move(links[0]);
    })();

    // ===== Hero slider (auto + boutons + drag + clavier)
    (() => {
        const wrap = document.getElementById('heroSlides');
        const slides = [...wrap.children];
        let idx = 0, sx = 0, dx = 0, dragging = false, timer;

        function go(i){ idx = (i + slides.length) % slides.length; wrap.style.transform = `translateX(-${idx*100}%)`; }
        function auto(){ clearInterval(timer); timer = setInterval(()=>go(idx+1), 5000); }

        document.getElementById('prev').addEventListener('click', ()=>{ go(idx-1); auto(); });
        document.getElementById('next').addEventListener('click', ()=>{ go(idx+1); auto(); });

        wrap.addEventListener('pointerdown', e=>{ dragging=true; sx=e.clientX; wrap.style.transition='none'; clearInterval(timer); });
        addEventListener('pointermove', e=>{ if(!dragging) return; dx=e.clientX-sx; wrap.style.transform=`translateX(calc(${-idx*100}% + ${dx}px))`; });
        addEventListener('pointerup', ()=>{ if(!dragging) return; wrap.style.transition=''; if(Math.abs(dx)>60) go(idx+(dx<0?1:-1)); else go(idx); dragging=false; dx=0; auto(); });

        addEventListener('keydown', e=>{ if(e.key==='ArrowRight') { go(idx+1); auto(); } else if(e.key==='ArrowLeft'){ go(idx-1); auto(); } });

        go(0); auto();
    })();

    // ===== Marquee auto
    (() => {
        const track = document.getElementById('marquee');
        let x = 0;
        function loop(){
            x -= .8;
            const w = track.scrollWidth/2;
            if(Math.abs(x) >= w) x = 0;
            track.style.transform = `translateX(${x}px)`;
            requestAnimationFrame(loop);
        }
        loop();
    })();

    // ===== Reveal IO
    (() => {
        const els = document.querySelectorAll('.reveal');
        const io = new IntersectionObserver((entries)=>{
            entries.forEach(e=>{ if(e.isIntersecting){ e.target.classList.add('is-visible'); io.unobserve(e.target); }});
        },{threshold:.2});
        els.forEach(el=> io.observe(el));
    })();

    // ===== Search overlay
    document.getElementById('openSearch')?.addEventListener('click', () => {
        const input = document.createElement('input');
        input.placeholder = 'Rechercher…';
        input.style.cssText = 'position:fixed;inset:20% 50% auto 50%;transform:translate(-50%,-50%);z-index:70;width:min(520px,92%);padding:.9rem 1rem;border-radius:12px;border:1px solid var(--line);background:#0f1728;color:#f1f3f7;box-shadow:var(--shadow)';
        const dim = document.createElement('div');
        dim.style.cssText = 'position:fixed;inset:0;background:rgba(7,9,14,.6);backdrop-filter:blur(10px);z-index:69';
        const close = ()=>{ input.remove(); dim.remove(); };
        dim.addEventListener('click', close);
        document.body.append(dim, input);
        setTimeout(()=> input.focus(), 30);
        addEventListener('keydown', e=>{ if(e.key==='Escape') close(); }, {once:true});
    });

    // ===== Hover video (lazy) + mobile tap
    (() => {
        const cards = document.querySelectorAll('.card .media');
        cards.forEach(m => {
            const vid = m.querySelector('video'); if(!vid) return;
            let loaded = false;
            const ensure = () => { if(loaded || !vid.dataset.src) return; vid.src = vid.dataset.src; loaded = true; };
            m.addEventListener('mouseenter', () => { ensure(); vid.play?.().catch(()=>{}); });
            m.addEventListener('mouseleave', () => { vid.pause?.(); });
            m.addEventListener('click', () => { // mobile
                ensure();
                if(vid.paused) vid.play().catch(()=>{}); else vid.pause();
            });
        });
    })();
</script>
<script>
    /* ===== Parallax au scroll ===== */
    (() => {
        const els = [...document.querySelectorAll('[data-parallax]')];
        if(!els.length) return;
        let oh = innerHeight;
        const tick = () => {
            els.forEach(el => {
                const r = el.getBoundingClientRect();
                const speed = parseFloat(el.dataset.speed || '0.06');
                const p = ((r.top + r.height/2) - oh/2) / (oh/2);
                el.style.transform = `translate3d(0, ${-p*speed*120}px, 0)`;
            });
            requestAnimationFrame(tick);
        };
        addEventListener('resize', () => { oh = innerHeight; }, {passive:true});
        tick();
    })();

    /* ===== Hotspots ===== */
    (() => {
        const nodes = document.querySelectorAll('.hotspot');
        nodes.forEach(btn=>{
            const card = btn.nextElementSibling;
            const closeAll = () => nodes.forEach(b => b.setAttribute('aria-expanded','false'));
            const toggle = () => { const now = btn.getAttribute('aria-expanded') === 'true'; closeAll(); btn.setAttribute('aria-expanded', String(!now)); };
            btn.addEventListener('click', (e)=>{ e.stopPropagation(); toggle(); });
            btn.addEventListener('keydown', (e)=>{ if(e.key==='Enter'||e.key===' ') { e.preventDefault(); toggle(); }});
            document.addEventListener('click', (e)=> { if(!card.contains(e.target) && e.target!==btn) btn.setAttribute('aria-expanded','false'); });
        });
    })();

    /* ===== Minibar sticky (apparaît à ~40%) ===== */
    (() => {
        const bar = document.getElementById('minibar'); if(!bar) return;
        let shown = false;
        const onScroll = () => {
            const h = document.documentElement.scrollHeight - innerHeight;
            const p = scrollY / Math.max(1,h);
            const want = p > 0.4;
            if(want !== shown){ shown = want; bar.classList.toggle('show', shown); }
        };
        addEventListener('scroll', onScroll, {passive:true});
        onScroll();
    })();

    /* ===== IO reveal 3D ===== */
    (() => {
        const toReveal = document.querySelectorAll('.reveal-3d');
        if(!toReveal.length) return;
        const io = new IntersectionObserver((entries)=>{
            entries.forEach(e=>{ if(e.isIntersecting){ e.target.classList.add('is-visible'); io.unobserve(e.target);} });
        }, {threshold:.22});
        toReveal.forEach(el=> io.observe(el));
    })();
</script>

<div class="minibar" id="minibar">
    <span class="badge"><span class="dot"></span> Nouvelle campagne</span>
    <a class="btn btn--gold" href="#">Acheter la sélection</a>
    <a class="btn" href="#">Trouver une boutique</a>
</div>
</body>
</html>