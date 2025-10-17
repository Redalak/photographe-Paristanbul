<!DOCTYPE html>
<html lang="fr">
<head>
    <link rel="preload" as="image" href="https://picsum.photos/seed/wed1/800/600">
    <link rel="preconnect" href="https://picsum.photos">
    <link rel="preload" as="image" href="https://picsum.photos/seed/hero-bridal/900/650">
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Photographe Mariage — Maquette Vitrine</title>
    <meta name="description" content="Maquette de site vitrine pour photographe de mariage — élégant, moderne, animations fluides, portfolio, avis clients, tarifs et contact." />
    <meta name="theme-color" content="#0f1117">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;800&display=swap" rel="stylesheet">
    <meta name="color-scheme" content="dark">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="alternate icon" href="/favicon.ico">
    <script type="application/ld+json">
        {
            "@context":"https://schema.org",
            "@type":"ProfessionalService",
            "name":"Nom Photographe",
            "areaServed":"Île-de-France",
            "url":"https://exemple.com",
            "image":"https://exemple.com/og.jpg",
            "sameAs":["https://instagram.com/…"]
        }
    </script>

    <style>
        :root{
            --bg:#0f1117; --panel:#121723; --ink:#e9edf3; --muted:#a2adbf; --line:#1b2233;
            --gold:#cab08a; --rose:#ff8fab; --accent:#9bb8ff; --ok:#47d18c; --danger:#ff6b6b;
            --shadow:0 10px 30px rgba(0,0,0,.25);
        }
        *{box-sizing:border-box}
        html,body{margin:0;padding:0;background:var(--bg);color:var(--ink);font-family:Inter,system-ui,Segoe UI,Roboto,Helvetica,Arial,sans-serif;scroll-behavior:smooth}
        img{max-width:100%;display:block}
        a{color:inherit;text-decoration:none}
        .container{width:min(1200px,92%);margin-inline:auto}

        /* ===== HERO ===== */
        .hero{position:relative;isolation:isolate;overflow:clip}
        .hero__bg{position:absolute;inset:-10% -10% 0;z-index:-1;filter:contrast(1.05) saturate(1.1)}
        .hero__bg::before{content:"";position:absolute;inset:0;background:
                radial-gradient(60% 60% at 20% 20%, rgba(155,184,255,.25), transparent 60%),
                radial-gradient(50% 50% at 80% 10%, rgba(202,176,138,.22), transparent 60%),
                radial-gradient(40% 40% at 70% 70%, rgba(255,111,145,.15), transparent 70%);
            transform:scale(1.2)
        }
        .hero__wrap{display:grid;grid-template-columns:1.1fr .9fr;gap:2.2rem;align-items:end;padding:4.5rem 0 2.5rem}
        .kicker{display:inline-flex;align-items:center;gap:.6rem;padding:.35rem .6rem;border:1px solid var(--line);border-radius:999px;background:rgba(18,23,35,.7);color:var(--muted);font-size:.85rem}
        .kicker i{width:7px;height:7px;border-radius:999px;background:var(--ok)}
        h1{font-family:"Playfair Display",serif;font-weight:800;line-height:1.05;font-size:clamp(2rem,4vw,3.2rem);margin:.75rem 0 1rem}
        .lead{font-size:1.05rem;color:var(--muted);max-width:60ch}
        .hero__cta{display:flex;gap:.8rem;flex-wrap:wrap;margin-top:1.1rem}
        .hero__card{border:1px solid var(--line);background:linear-gradient(180deg,#141b23,#0f141f);padding:1rem;border-radius:16px;box-shadow:var(--shadow)}
        .hero__stats{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:1rem;margin-top:1.25rem}
        .stat{padding:1rem;border:1px dashed #2a3447;border-radius:14px;text-align:center}
        .stat b{display:block;font-size:1.35rem}

        /* Trust bar */
        .trust{border-top:1px solid var(--line);border-bottom:1px solid var(--line);background:rgba(18,23,35,.6)}
        .trust__row{display:flex;gap:1.5rem;align-items:center;padding:1rem 0;overflow:auto;scrollbar-width:none}
        .trust__row::-webkit-scrollbar{display:none}
        .trust__item{white-space:nowrap;color:var(--muted);opacity:.9}

        /* Sections */
        section{padding:3.2rem 0}
        .section__head{display:flex;align-items:end;justify-content:space-between;margin-bottom:1.4rem}
        h2{font-family:"Playfair Display",serif;font-size:clamp(1.4rem,3.1vw,2.1rem);margin:0}
        .sub{color:var(--muted)}

        /* Grid gallery */
        .grid{display:grid;gap:10px}
        .grid.cols-3{grid-template-columns:repeat(3,1fr)}
        .card{position:relative;border-radius:14px;overflow:hidden;border:1px solid var(--line);background:#0e1320}
        .card img{width:100%;height:auto;object-fit:cover;aspect-ratio:4/3;transform:scale(1.02);transition:transform .6s ease}
        .card:hover img{transform:scale(1.08)}
        .tag{position:absolute;left:10px;top:10px;padding:.3rem .55rem;border-radius:999px;font-size:.8rem;background:rgba(18,23,35,.75);border:1px solid var(--line)}

        /* Services */
        .pricing{display:grid;grid-template-columns:repeat(3,1fr);gap:1rem}
        .price{border:1px solid var(--line);border-radius:16px;padding:1.2rem;background:linear-gradient(180deg,#161e2d,#0f1522)}
        .price h3{margin:.2rem 0 .6rem}
        .price ul{margin:0;padding-left:1.1rem;color:var(--muted)}
        .price .amount{font-size:1.8rem;font-weight:800;font-family:"Playfair Display",serif}
        /* === Pricing flip back === */
        .price{ position:relative; perspective:1000px; overflow:visible; }
        .price .flip{
            position:relative; height:100%;
            transform-style:preserve-3d;
            transition: transform .6s cubic-bezier(.2,.8,.2,1);
        }
        .price:hover .flip,
        .price.is-flipped .flip{                     /* mobile via JS */
            transform: rotateY(180deg);
        }
        .price .front, .price .back{
            position:absolute; inset:0; padding:1.2rem; border-radius:16px;
            backface-visibility:hidden; -webkit-backface-visibility:hidden;
        }
        .price .front{
            background:linear-gradient(180deg,#161e2d,#0f1522);
            border:1px solid var(--line);
        }
        .price .back{
            transform: rotateY(180deg);
            background:linear-gradient(180deg,#141b27,#0f1522);
            border:1px solid var(--line);
        }
        /* évite les “sauts” quand la back est plus longue */
        .price{ min-height: 300px; }

        /* Testimonials */
        .slider{position:relative;overflow:hidden;border-radius:16px;border:1px solid var(--line)}
        .slides{display:flex;transition:transform .6s ease}
        .slide{min-width:100%;padding:1.2rem;background:linear-gradient(180deg,#151c2b,#101622)}
        .who{display:flex;align-items:center;gap:.8rem;margin-top:.7rem;color:var(--muted)}

        /* About */
        .about{display:grid;grid-template-columns:1.1fr .9fr;gap:1.4rem}
        .about img{border-radius:16px;border:1px solid var(--line)}

        /* Contact */
        form{display:grid;grid-template-columns:1fr 1fr;gap:.8rem}
        form .full{grid-column:1/-1}
        input,textarea,select{width:100%;padding:.8rem;border-radius:12px;border:1px solid var(--line);background:#0d1320;color:var(--ink)}
        textarea{min-height:120px}

        /* Footer */
        footer{border-top:1px solid var(--line);padding:2rem 0;color:var(--muted)}

        /* Reveal + extras */
        .reveal{opacity:0;transform:translateY(18px) scale(.98);transition:opacity .7s ease, transform .7s ease}
        .reveal.is-visible{opacity:1;transform:none}
        section::before{content:"";display:block;height:1px;width:100%;background:linear-gradient(90deg,transparent,var(--line),transparent);transform:scaleX(0);transform-origin:left;transition:transform .8s ease;}
        section.is-visible::before{transform:scaleX(1)}

        /* Cursor glow */
        #cursor{position:fixed;inset:auto auto 0 0;width:220px;height:220px;transform:translate(-50%,-50%);pointer-events:none;z-index:999;border-radius:50%;
            background: radial-gradient(circle, rgba(155,184,255,.18), rgba(202,176,138,.12) 40%, transparent 65%);filter: blur(18px);mix-blend-mode: screen;opacity:.8;}

        /* Floaters */
        .floaters{ position:absolute; inset:0; overflow:hidden; z-index:0; }
        .floaters span{ position:absolute; width:140px; height:140px; border-radius:999px; background: radial-gradient(closest-side, rgba(255,255,255,.08), rgba(255,255,255,0)); filter: blur(2px); animation: floatY 16s ease-in-out infinite; }
        @keyframes floatY{ 0%,100%{ transform: translateY(0) translateX(0) } 50%{ transform: translateY(-30px) translateX(12px) } }

        /* Hero image + skeleton */
        .hero__card{ position: relative; padding: 1rem; }
        .hero__card .ph{ position:absolute; inset:0; border-radius:12px; overflow:hidden; background: linear-gradient(180deg,#151b28,#101622); }
        .hero__card .ph::after{content:"";position:absolute;inset:0;background:linear-gradient(90deg,transparent,rgba(255,255,255,.06),transparent);transform:translateX(-100%);animation:ske 1.2s linear infinite}
        @keyframes ske { to { transform: translateX(100%); } }
        .hero-img{ display:block; width:100%; height:auto; aspect-ratio:900/650; opacity:0; transition:opacity .28s ease; }
        .hero-img.is-loaded{ opacity:1; }

        /* Buttons */
        .btn{display:inline-block;padding:.8rem 1.1rem;border-radius:12px;border:1px solid var(--line);background:linear-gradient(180deg,#1a2335,#141b2a);color:var(--ink);font-weight:600;transition:.25s transform,.25s filter; position:relative;overflow:hidden}
        .btn:hover{transform:translateY(-1px);filter:brightness(1.15)}
        .btn--gold{background:linear-gradient(180deg,#f2dfc3,#c9ad86);color:#0e1220;border-color:#c7ac87}
        .btn::after{content:"";position:absolute;inset:0;pointer-events:none;opacity:0;background:radial-gradient(circle at var(--rx,50%) var(--ry,50%), rgba(255,255,255,.2), transparent 35%);transition:opacity .25s ease}
        .btn:hover::after{opacity:1}

        /* ===== HEADER LUXE (non-collant) ===== */
        .lux-header{
            position: relative; top:auto; z-index:90;     /* non sticky */
            background:linear-gradient(180deg, rgba(12,16,26,.75), rgba(12,16,26,.58));
            backdrop-filter: blur(10px) saturate(160%);
            border-bottom:1px solid var(--line);
        }
        .lux-row{display:flex;align-items:center;justify-content:space-between;padding:.8rem 0}
        .lux-brand{font-family:"Playfair Display",serif;letter-spacing:.18em;text-transform:uppercase;font-weight:800;font-size:1.1rem;color:var(--ink)}
        .lux-actions{display:flex;align-items:center;gap:.4rem}
        .lux-ico{display:grid;place-items:center;width:40px;height:36px;border-radius:10px;border:1px solid var(--line);background:linear-gradient(180deg,#1a2335,#141b2a);color:var(--ink);opacity:.9;transition:filter .2s ease, transform .2s ease}
        .lux-ico:hover{filter:brightness(1.12);transform:translateY(-1px)}
        .lux-burger{display:none;width:44px;height:38px;border-radius:10px;border:1px solid var(--line);background:linear-gradient(180deg,#1a2335,#141b2a);cursor:pointer}
        .lux-burger span{display:block;height:2px;margin:7px 9px;background:var(--ink);border-radius:2px;transition:.25s}
        .lux-burger[aria-expanded="true"] span:nth-child(1){transform:translateY(9px) rotate(45deg)}
        .lux-burger[aria-expanded="true"] span:nth-child(2){opacity:0}
        .lux-burger[aria-expanded="true"] span:nth-child(3){transform:translateY(-9px) rotate(-45deg)}
        .lux-nav{display:flex;justify-content:center}
        .lux-nav>ul{display:flex;gap:2.2rem;list-style:none;margin:0;padding:.35rem 0 .6rem}
        .lux-link{background:none;border:none;color:var(--ink);cursor:pointer;font-weight:600;letter-spacing:.12em;text-transform:uppercase;font-size:.9rem;opacity:.9;position:relative;padding:.3rem 0}
        .lux-link:hover{opacity:1}
        .lux-link::after{content:"";position:absolute;left:0;bottom:-6px;height:2px;width:0%;background:linear-gradient(90deg,var(--gold),var(--accent));transition:width .35s cubic-bezier(.2,.8,.2,1)}
        .lux-link:hover::after,.lux-link:focus-visible::after{width:100%}
        .has-mega{position:relative}
        .lux-mega{position:absolute;left:50%;transform:translateX(-50%);top:calc(100% + 14px);width:min(1100px,96vw);background:linear-gradient(180deg,#121b2c,#0e1524);border:1px solid var(--line);border-radius:16px;overflow:hidden;box-shadow:var(--shadow);opacity:0;visibility:hidden;translate:0 -6px;transition:opacity .25s ease,visibility .25s ease,translate .25s ease}
        .has-mega:hover .lux-mega,.has-mega:focus-within .lux-mega{opacity:1;visibility:visible;translate:0 0}
        .lux-mega-inner{display:grid;grid-template-columns:1fr 1fr 1.4fr;gap:1rem;padding:1rem}
        .lux-col{display:grid;gap:.35rem;padding:.6rem .6rem 1rem}
        .lux-col a{padding:.55rem .7rem;border-radius:10px;border:1px solid var(--line);background:#0f1728;color:var(--ink);font-weight:500}
        .lux-col a:hover{filter:brightness(1.06)}
        .lux-tile{position:relative;display:block;border-radius:12px;overflow:hidden;border:1px solid var(--line);isolation:isolate}
        .lux-tile img{width:100%;height:100%;object-fit:cover;aspect-ratio:16/10;transition:transform .6s ease}
        .lux-tile span{position:absolute;left:12px;bottom:10px;padding:.4rem .6rem;border-radius:999px;background:rgba(0,0,0,.45);border:1px solid rgba(255,255,255,.15);font-weight:600}
        .lux-tile:hover img{transform:scale(1.06)}
        /* Search overlay — non-collante */
        .lux-search{position:static;top:auto;z-index:auto;background:linear-gradient(180deg, rgba(12,16,26,.85), rgba(12,16,26,.75));border-bottom:1px solid var(--line)}
        .lux-search .container{padding:.65rem 0}
        .lux-search input{width:100%;padding:.9rem 1rem;border-radius:12px;border:1px solid var(--line);background:#0f1728;color:var(--ink);font-size:1rem}
        @media (max-width:980px){ .lux-nav{display:none} .lux-burger{display:block} .lux-brand{font-size:1rem;letter-spacing:.16em} }

        /* Responsive bits */
        @media (max-width:980px){
            .hero__wrap,.about{grid-template-columns:1fr}
            .pricing{grid-template-columns:1fr;}
            .grid.cols-3{grid-template-columns:1fr 1fr}
        }
        @media (max-width:640px){
            .grid.cols-3{grid-template-columns:1fr}
            .hero__stats{grid-template-columns:1fr 1fr}
            .hero__wrap{padding:3rem 0 1.5rem}
            form{grid-template-columns:1fr}
        }
        /* Titre stable : fade + léger slide + balayage */
        .hero h1{
            opacity:0;
            transform: translateY(6px);
            animation: h1Fade .7s cubic-bezier(.2,.7,.2,1) .05s forwards;
            position: relative;
        }
        .hero h1::after{
            content:"";
            position:absolute; inset:0;
            pointer-events:none;
            background:linear-gradient(90deg, transparent 0%, rgba(255,255,255,.35) 40%, transparent 80%);
            transform:translateX(-120%);
            filter: blur(1px);
            animation: h1Sweep .9s ease .15s forwards;
        }
        @keyframes h1Fade{ to{ opacity:1; transform:none; } }
        @keyframes h1Sweep{ to{ transform:translateX(120%); } }
        @media (prefers-reduced-motion: reduce){
            .hero h1, .hero h1::after{ animation: none !important; opacity:1; transform:none; }
        }
        :root{ --radius:16px; --shadow:0 18px 50px rgba(25,30,40,.08); }

        .hero__card{ border-radius: var(--radius); box-shadow: var(--shadow); }
        .hero__card img{ border-radius: calc(var(--radius) - 4px); }

        .btn{ border-radius:14px; box-shadow: 0 6px 20px rgba(20,25,35,.06); }
        .stat, .price, .card{ border-radius:16px; box-shadow: 0 12px 32px rgba(20,25,35,.05); }
        /* Sheet mobile (fond + panneau) */
        .lux-sheet{ position:fixed; inset:0; background:rgba(0,0,0,.35);
            backdrop-filter: blur(2px); display:grid; place-items:end center; z-index:95; }
        .lux-sheet[hidden]{ display:none; }
        .lux-sheet-inner{ width:min(560px,94%); margin:0 auto 1rem; border:1px solid var(--line);
            border-radius:16px; background:linear-gradient(180deg,#141a25,#0f141f); box-shadow:var(--shadow); }
        .lux-sheet-inner a{ display:block; padding:.7rem .9rem; border:1px solid var(--line);
            border-radius:12px; background:linear-gradient(180deg,#1a2335,#141b2a); }

        /* Barre de progression top */
        .scrollbar{ position:fixed; left:0; top:0; height:3px; width:0;
            background:linear-gradient(90deg,var(--accent), var(--gold));
            box-shadow:0 2px 10px rgba(155,184,255,.25); z-index:120; }

        /* Focus visible (a11y) */
        :focus-visible{ outline:2px solid var(--accent); outline-offset:2px; border-radius:8px; }
        .lux-link:focus-visible::after{ width:100%; }

        /* Petites touches d’interaction */
        .btn:active{ transform:translateY(0); filter:brightness(1.05); }
        @media (prefers-reduced-motion: reduce){
            .reveal{ opacity:1 !important; transform:none !important; transition:none !important; }
        }
    </style>
</head>
<body>
<!-- Cursor glow + progress -->
<div id="cursor"></div>
<div class="scrollbar" id="scrollbar"></div>

<!-- ===== HEADER ===== -->
<header class="lux-header" data-lux-header>
    <div class="container lux-row">
        <button class="lux-burger" aria-label="Ouvrir le menu" aria-expanded="false" aria-controls="luxMobile">
            <span></span><span></span><span></span>
        </button>
        <a href="#" class="lux-brand">NOM PHOTOGRAPHE</a>
        <div class="lux-actions">
            <button class="lux-ico" aria-label="Rechercher" data-open-search>
                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.6">
                    <circle cx="11" cy="11" r="7"></circle><path d="M20 20l-3.5-3.5"></path>
                </svg>
            </button>
            <a class="lux-ico" href="#contact" aria-label="Contact">
                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.6">
                    <path d="M21 15a2 2 0 0 1-2 2H8l-5 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                </svg>
            </a>
        </div>
    </div>

    <!-- Desktop nav rail -->
    <nav class="lux-nav" aria-label="Navigation principale">
        <ul>
            <li class="has-mega">
                <button class="lux-link">PORTFOLIO</button>
                <div class="lux-mega">
                    <div class="lux-mega-inner">
                        <div class="lux-col">
                            <a href="#portfolio">Sélection</a>
                            <a href="#portfolio">Cérémonie</a>
                            <a href="#portfolio">Couple</a>
                            <a href="#portfolio">Soirée</a>
                        </div>
                        <div class="lux-col">
                            <a href="#portfolio">Préparatifs</a>
                            <a href="#portfolio">Famille</a>
                            <a href="#portfolio">Détails</a>
                        </div>
                        <a class="lux-tile" href="#portfolio" aria-label="Aperçu">
                            <img src="https://picsum.photos/seed/mega1/560/360" alt="">
                            <span>Voir la galerie</span>
                        </a>
                    </div>
                </div>
            </li>
            <li><a class="lux-link" href="#services">PRESTATIONS</a></li>
            <li><a class="lux-link" href="#temoignages">AVIS</a></li>
            <li><a class="lux-link" href="#a-propos">À&nbsp;PROPOS</a></li>
        </ul>
    </nav>

    <!-- Mobile sheet -->
    <div id="luxMobile" class="lux-sheet" hidden>
        <div class="lux-sheet-inner">
            <a href="#portfolio">Portfolio</a>
            <a href="#services">Prestations</a>
            <a href="#temoignages">Avis</a>
            <a href="#a-propos">À propos</a>
            <a class="btn btn--gold" href="#contact">Demander un devis</a>
        </div>
    </div>

    <!-- Search overlay (optionnel) -->
    <div class="lux-search" hidden>
        <div class="container">
            <input type="search" placeholder="Rechercher une galerie, une prestation…" aria-label="Rechercher">
        </div>
    </div>
</header>

<!-- ===== HERO ===== -->
<section class="hero">
    <div class="hero__bg"></div>
    <div class="floaters" aria-hidden="true"></div>
    <div class="container hero__wrap">
        <div>
            <span class="kicker"><i></i> Disponible partout en Île-de-France</span>
            <h1>Des souvenirs vrais, élégants et intemporels</h1>
            <p class="lead">Je capture l'authenticité de votre journée avec une approche documentaire et artistique. Une présence discrète, des couleurs naturelles, des émotions fortes.</p>
            <div class="hero__cta">
                <a class="btn btn--gold" href="#contact">Réserver une date</a>
                <a class="btn" href="#portfolio">Voir le portfolio</a>
            </div>
            <div class="hero__stats">
                <div class="stat"><b id="c1">120+</b><small>mariages couverts</small></div>
                <div class="stat"><b id="c2">4.9/5</b><small>moyenne avis clients</small></div>
                <div class="stat"><b id="c3">72h</b><small>teaser photo livré</small></div>
            </div>
        </div>
        <div class="hero__card reveal">
            <img src="https://picsum.photos/seed/hero-bridal/900/650" width="900" height="650" alt="Mariés s'embrassant en golden hour" loading="eager" fetchpriority="high" decoding="async" class="hero-img" style="border-radius:12px"/>
        </div>
    </div>
</section>

<!-- Trust bar -->
<div class="trust">
    <div class="container trust__row" aria-label="Logos de confiance">
        <div class="trust__item">📸 Recommandé par <b>Wedding Stories</b></div>
        <div class="trust__item">🏆 Lauréat <b>Best of Mariage 2024</b></div>
        <div class="trust__item">🤝 Partenaire <b>Château de Montfort</b></div>
        <div class="trust__item">✨ Membre <b>Fearless Photographers</b></div>
        <div class="trust__item">🔒 Contrat & galerie sécurisés</div>
    </div>
</div>

<!-- Portfolio -->
<section id="portfolio" class="container">
    <div class="section__head">
        <div>
            <h2>Portfolio sélection</h2>
            <p class="sub">Une vision lumineuse, naturelle et élégante — des préparatifs à la soirée.</p>
        </div>
        <a class="btn" href="#contact">Demander un accès à une galerie complète</a>
    </div>

    <div class="grid cols-3" id="gallery">
        <article class="card reveal"><span class="tag">Cérémonie</span><img loading="lazy" src="https://picsum.photos/seed/wed1/800/600" alt="Cérémonie"/></article>
        <article class="card reveal"><span class="tag">Couple</span><img loading="lazy" src="https://picsum.photos/seed/wed2/800/600" alt="Couple"/></article>
        <article class="card reveal"><span class="tag">Soirée</span><img loading="lazy" src="https://picsum.photos/seed/wed3/800/600" alt="Soirée"/></article>
        <article class="card reveal"><span class="tag">Préparatifs</span><img loading="lazy" src="https://picsum.photos/seed/wed4/800/600" alt="Préparatifs"/></article>
        <article class="card reveal"><span class="tag">Détail</span><img loading="lazy" src="https://picsum.photos/seed/wed5/800/600" alt="Détail"/></article>
        <article class="card reveal"><span class="tag">Famille</span><img loading="lazy" src="https://picsum.photos/seed/wed6/800/600" alt="Famille"/></article>
        <article class="card reveal"><span class="tag">Cocktail</span><img loading="lazy" src="https://picsum.photos/seed/wed7/800/600" alt="Cocktail"/></article>
        <article class="card reveal"><span class="tag">First look</span><img loading="lazy" src="https://picsum.photos/seed/wed8/800/600" alt="First look"/></article>
        <article class="card reveal"><span class="tag">Danse</span><img loading="lazy" src="https://picsum.photos/seed/wed9/800/600" alt="Danse"/></article>
    </div>
</section>

<!-- Services -->
<section id="services" class="container">
    <div class="section__head">
        <div>
            <h2>Prestations & formules</h2>
            <p class="sub">Des offres simples et transparentes. Toutes incluent tri, retouche fine, et galerie privée HD.</p>
        </div>
    </div>
    <div class="pricing">
        <div class="price reveal">
            <div class="amount">990€</div>
            <h3>Essentiel</h3>
            <ul>
                <li>Reportage 4 heures</li>
                <li>~200 photos retouchées</li>
                <li>Galerie privée 3 mois</li>
                <li>Option albums</li>
            </ul>
            <br><a class="btn" href="#contact">Vérifier une dispo</a>
        </div>
        <div class="price reveal" style="outline:2px solid rgba(202,176,138,.35)">
            <div class="amount">1690€</div>
            <h3>Classique</h3>
            <ul>
                <li>Reportage 8 heures</li>
                <li>~400 photos retouchées</li>
                <li>Galerie privée 6 mois</li>
                <li>Teaser 72h</li>
            </ul>
            <br><a class="btn btn--gold" href="#contact">Choisir Classique</a>
        </div>
        <div class="price reveal">
            <div class="amount">2290€</div>
            <h3>Signature</h3>
            <ul>
                <li>Journée complète</li>
                <li>~600 photos retouchées</li>
                <li>Galerie privée 1 an</li>
                <li>Album 30×30 inclus</li>
            </ul>
            <br><a class="btn" href="#contact">Demander un devis</a>
        </div>
    </div>
</section>

<!-- Testimonials -->
<section id="temoignages" class="container">
    <div class="section__head">
        <div>
            <h2>Ils racontent leur expérience</h2>
            <p class="sub">Des couples heureux, des souvenirs précieux — et un accompagnement aux petits soins.</p>
        </div>
        <div style="display:flex;gap:.5rem">
            <button class="btn" id="prev">←</button>
            <button class="btn" id="next">→</button>
        </div>
    </div>
    <div class="slider reveal" aria-roledescription="carousel">
        <div class="slides" id="slides">
            <article class="slide">
                <p>“Des clichés sublimes et authentiques. Nous avons revécu notre journée en parcourant la galerie !”</p>
                <div class="who"><img src="https://picsum.photos/seed/ava1/48/48" alt="" style="border-radius:999px;border:1px solid var(--line)"> <span>Sarah & Malik — Paris</span></div>
            </article>
            <article class="slide">
                <p>“Discret, pro et super sympa. Il a su capter tous les moments importants sans jamais s’imposer.”</p>
                <div class="who"><img src="https://picsum.photos/seed/ava2/48/48" alt="" style="border-radius:999px;border:1px solid var(--line)"> <span>Claire & Hugo — Reims</span></div>
            </article>
            <article class="slide">
                <p>“Traitement rapide, couleurs naturelles, compositions au top. On recommande à 200% !”</p>
                <div class="who"><img src="https://picsum.photos/seed/ava3/48/48" alt="" style="border-radius:999px;border:1px solid var(--line)"> <span>Lina & Théo — Fontainebleau</span></div>
            </article>
        </div>
    </div>
</section>

<!-- About -->
<section id="a-propos" class="container">
    <div class="section__head"><h2>À propos</h2></div>
    <div class="about">
        <img class="reveal" src="https://picsum.photos/seed/portrait/900/900" alt="Portrait du photographe">
        <div class="reveal">
            <h3 style="margin-top:0">Bonjour, moi c’est <span style="color:var(--gold)">[Votre Nom]</span>.</h3>
            <p style="color:var(--muted)">Amoureux des histoires vraies, je photographie les mariages depuis 2016. Mon style : lumière naturelle, couleurs fidèles et cadrages graphiques. J’interviens partout en Île-de-France (et au-delà) et j’accompagne chaque couple avant, pendant et après le jour J.</p>
            <ul style="line-height:1.9;color:var(--muted)">
                <li>Brief pré-mariage pour cerner vos attentes</li>
                <li>Livraison sous 4 semaines en moyenne</li>
                <li>Galerie privée sécurisée & albums haut de gamme</li>
            </ul>
            <a class="btn" href="#contact">Parler de votre projet</a>
        </div>
    </div>
</section>

<!-- Contact -->
<section id="contact" class="container">
    <div class="section__head">
        <div>
            <h2>On prépare votre journée ?</h2>
            <p class="sub">Donnez quelques détails et je reviens vers vous sous 24h.</p>
        </div>
    </div>
    <form class="reveal" action="#" method="post">
        <div><label for="nom">Nom</label><input id="nom" name="nom" placeholder="Votre nom" required></div>
        <div><label for="email">Email</label><input id="email" type="email" name="email" placeholder="vous@exemple.fr" required></div>
        <div><label for="date">Date du mariage</label><input id="date" type="date" name="date"></div>
        <div><label for="lieu">Lieu</label><input id="lieu" name="lieu" placeholder="Ville / lieu"></div>
        <div class="full"><label for="message">Message</label><textarea id="message" name="message" placeholder="Parlez-moi de vous, de l’ambiance, du nombre d’invités…"></textarea></div>
        <div class="full" style="display:flex;gap:.6rem;align-items:center;justify-content:space-between">
            <small style="color:var(--muted)">En envoyant ce formulaire, vous acceptez la politique de confidentialité.</small>
            <button class="btn btn--gold" type="submit">Envoyer</button>
        </div>
    </form>
</section>

<footer>
    <div class="container" style="display:flex;flex-wrap:wrap;gap:1rem;align-items:center;justify-content:space-between">
        <div>© <span id="year"></span> Nom Photographe — SIREN 123 456 789</div>
        <div style="display:flex;gap:.6rem">
            <a class="btn" href="#" aria-label="Instagram">Instagram</a>
            <a class="btn" href="#" aria-label="Pinterest">Pinterest</a>
            <a class="btn" href="#" aria-label="Mentions légales">Mentions</a>
        </div>
    </div>
</footer>

<script>
    // Year
    document.getElementById('year').textContent = new Date().getFullYear();

    // Simple counter
    function countTo(el, target, dur=1400){
        const start = 0; const t0 = performance.now();
        function step(t){
            const p = Math.min((t-t0)/dur,1); const val = Math.floor(start + (target-start)*p);
            el.textContent = target > 100 ? val+"+" : val;
            if(p<1) requestAnimationFrame(step);
        }
        requestAnimationFrame(step);
    }
    countTo(document.getElementById('c1'), 120);

    // Scrollbar only (plus d'effets header)
    const bar = document.getElementById('scrollbar');
    function onScrollBar(){
        const h = document.documentElement.scrollHeight - innerHeight;
        const p = Math.max(0, Math.min(1, scrollY / h));
        if (bar) bar.style.width = (p * 100).toFixed(2) + '%';
    }
    addEventListener('scroll', onScrollBar, {passive:true}); onScrollBar();

    // Parallax image tilt
    (() => {
        const card = document.querySelector('.hero__card img'); if (!card) return;
        const wrap = card.closest('.hero__card'); let rx=0, ry=0, ax=0, ay=0;
        const RAF = () => { ax += (rx-ax)*0.08; ay += (ry-ay)*0.08;
            card.style.transform = `perspective(900px) rotateX(${ay*6}deg) rotateY(${ax*-6}deg) translateZ(10px)`; requestAnimationFrame(RAF); };
        RAF();
        wrap.addEventListener('mousemove', e=>{ const r=wrap.getBoundingClientRect(); rx=(e.clientX-r.left)/r.width-.5; ry=(e.clientY-r.top)/r.height-.5; });
        wrap.addEventListener('mouseleave', ()=>{ rx=0; ry=0; });
    })();

    // Buttons ripple
    document.querySelectorAll('.btn').forEach(btn=>{
        btn.addEventListener('mousemove', e=>{
            const r=btn.getBoundingClientRect();
            btn.style.setProperty('--rx', ((e.clientX-r.left)/r.width)*100 + '%');
            btn.style.setProperty('--ry', ((e.clientY-r.top)/r.height)*100 + '%');
        });
        btn.addEventListener('click', e=>{
            const ripple=document.createElement('span'); const r=btn.getBoundingClientRect();
            ripple.style.cssText=`position:absolute;border-radius:999px;pointer-events:none;width:10px;height:10px;left:${e.clientX-r.left-5}px;top:${e.clientY-r.top-5}px;background:rgba(255,255,255,.35);transform:scale(1);opacity:1;transition:transform .5s ease, opacity .5s ease;`;
            btn.appendChild(ripple); requestAnimationFrame(()=>{ ripple.style.transform='scale(18)'; ripple.style.opacity='0'; }); setTimeout(()=>ripple.remove(),520);
        });
    });

    // Reveal IO + section underline
    (() => {
        const toReveal=[...document.querySelectorAll('.reveal')]; let batch=[];
        const io=new IntersectionObserver(entries=>{
            entries.forEach(e=>{ if(e.isIntersecting){ batch.push(e.target); io.unobserve(e.target); } });
            if(batch.length){ batch.sort((a,b)=>a.getBoundingClientRect().top-b.getBoundingClientRect().top);
                batch.forEach((el,i)=> setTimeout(()=> el.classList.add('is-visible'), i*80)); batch=[]; }
        },{threshold:.2}); toReveal.forEach(el=>io.observe(el));

        const sections=document.querySelectorAll('section');
        const io2=new IntersectionObserver(es=> es.forEach(e=> e.target.classList.toggle('is-visible', e.isIntersecting)), {threshold:.1});
        sections.forEach(s=> io2.observe(s));
    })();

    // Lightbox
    document.addEventListener('click', e=>{
        const img = e.target.closest('#gallery img'); if(!img) return;
        const overlay=document.createElement('div');
        overlay.style.cssText='position:fixed;inset:0;background:rgba(0,0,0,.85);display:grid;place-items:center;z-index:60;';
        const big=document.createElement('img'); big.src=img.src.replace(/\/(\d+)\/(\d+)$/, '/1400/1000'); overlay.appendChild(big);
        overlay.addEventListener('click',()=>overlay.remove()); document.body.appendChild(overlay);
    }, true);

    // Cursor glow
    (()=>{ const c=document.getElementById('cursor'); if(!c) return;
        let x=innerWidth/2,y=innerHeight/2,ax=x,ay=y;
        addEventListener('mousemove',e=>{x=e.clientX;y=e.clientY},{passive:true});
        const RAF=()=>{ ax+=(x-ax)*0.12; ay+=(y-ay)*0.12; c.style.transform=`translate(${ax}px,${ay}px)`; requestAnimationFrame(RAF); }; RAF();
    })();

    // Floaters
    (()=>{ const box=document.querySelector('.floaters'); if(!box) return;
        const count=6; for(let i=0;i<count;i++){ const s=document.createElement('span'); const r=Math.random();
            s.style.left=10+Math.random()*80+'%'; s.style.top=10+Math.random()*60+'%';
            s.style.width=90+Math.floor(r*120)+'px'; s.style.height=s.style.width;
            s.style.animationDelay=(Math.random()*-10).toFixed(2)+'s'; box.appendChild(s); }
    })();

    // Testimonials slider (auto + drag)
    (()=>{ const wrap=document.getElementById('slides'); if(!wrap) return;
        const slides=[...wrap.children]; let idx=0,startX=0,dx=0,drag=false,timer;
        const setActive=()=> slides.forEach((s,i)=> s.classList.toggle('is-active', i===idx));
        const go=i=>{ idx=(i+slides.length)%slides.length; wrap.style.transform=`translateX(-${idx*100}%)`; setActive(); };
        const auto=()=>{ clearInterval(timer); timer=setInterval(()=>go(idx+1), 4500); };
        wrap.addEventListener('pointerdown',e=>{drag=true;startX=e.clientX;wrap.style.transition='none';clearInterval(timer);});
        addEventListener('pointermove',e=>{ if(!drag) return; dx=e.clientX-startX; wrap.style.transform=`translateX(calc(${-idx*100}% + ${dx}px))`; });
        addEventListener('pointerup',()=>{ if(!drag) return; wrap.style.transition=''; if(Math.abs(dx)>60) go(idx+(dx<0?1:-1)); else go(idx); drag=false; dx=0; auto(); });
        setActive(); auto();
    })();

    // Pricing: ensure equal height
    (()=>{ const cards=document.querySelectorAll('.price'); const measure=card=>{ const h=card.scrollHeight; card.style.minHeight=h+'px'; };
        cards.forEach(c=> requestAnimationFrame(()=>measure(c))); addEventListener('resize',()=> cards.forEach(c=>measure(c)));
    })();

    // Hero skeleton -> show when loaded
    (()=>{ const img=document.querySelector('.hero__card img'); if(!img) return;
        const ph=document.createElement('div'); ph.className='ph'; img.before(ph);
        const ready=new Promise(res=>{ if(img.complete&&img.naturalWidth) res(); else img.addEventListener('load',res,{once:true}); setTimeout(res,900); });
        ready.then(()=>{ img.classList.add('is-loaded'); ph.remove(); });
    })();

    // Smooth scroll with dynamic offset (header non-collant => offset 0)
    document.querySelectorAll('a[href^="#"]').forEach(a=>{
        a.addEventListener('click',e=>{
            const id=a.getAttribute('href').slice(1); const el=document.getElementById(id); if(!el) return;
            e.preventDefault();
            const header=document.querySelector('.lux-header');
            const pos= header ? getComputedStyle(header).position : 'static';
            const offset= (pos==='sticky'||pos==='fixed') ? header.offsetHeight : 0;
            const y = el.getBoundingClientRect().top + window.scrollY - offset;
            scrollTo({ top:y, behavior:'smooth' });
        });
    });

    // LUX header interactions (menu + search) — sans effets de scroll
    (() => {
        const burger=document.querySelector('.lux-burger');
        const sheet=document.getElementById('luxMobile');
        const searchBar=document.querySelector('.lux-search');
        const open=v=>{ burger.setAttribute('aria-expanded', v?'true':'false'); sheet.hidden=!v; document.body.style.overflow=v?'hidden':''; };
        burger?.addEventListener('click', ()=> open(burger.getAttribute('aria-expanded')!=='true'));
        sheet?.addEventListener('click', e=>{ if(e.target===sheet) open(false); });
        sheet?.querySelectorAll('a').forEach(a=> a.addEventListener('click', ()=> open(false)));
        document.querySelector('[data-open-search]')?.addEventListener('click', ()=>{
            const hidden=searchBar.hasAttribute('hidden'); if(hidden) searchBar.removeAttribute('hidden'); else searchBar.setAttribute('hidden','');
            if(hidden) setTimeout(()=> searchBar.querySelector('input')?.focus(), 10);
        });
    })();
</script>
<script>
    /* Build automatique des faces + hauteur */
    (function(){
        const cards = document.querySelectorAll('.price');
        cards.forEach(card=>{
            if(card.querySelector('.flip')) return;       // déjà fait
            const wrap  = document.createElement('div');  wrap.className = 'flip';
            const front = document.createElement('div');  front.className = 'front';
            const back  = document.createElement('div');  back.className  = 'back';

            // FRONT = contenu existant
            while(card.firstChild){ front.appendChild(card.firstChild); }

            // BACK = contenu par défaut (à custom si tu veux)
            back.innerHTML = `
      <h3 style="margin-top:0">Détails inclus</h3>
      <ul style="color:var(--muted);padding-left:1.1rem;margin:0">
        <li>Tri & retouche fine</li>
        <li>Galerie privée HD</li>
        <li>Contrat & sauvegardes</li>
        <li>Conseils planning</li>
      </ul>
      <p class="sub" style="margin:.8rem 0 0">Sur-mesure possible 🧡</p>
    `;

            wrap.append(front, back);
            card.appendChild(wrap);

            // fixe une hauteur confortable selon le front
            requestAnimationFrame(()=>{
                const h = front.scrollHeight;
                if(h) card.style.minHeight = h + 'px';
            });

            // mobile: tap pour retourner (sans gêner les liens)
            card.addEventListener('click', (e)=>{
                if(e.target.closest('a,button')) return; // laisse les CTA fonctionner
                card.classList.toggle('is-flipped');
            });
        });
    })();
</script>
</body>
</html>