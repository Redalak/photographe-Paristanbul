<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>PHOTO DE STUDIO — Dark</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root{
            /* Palette sombre */
            --bg:#0b0c10;
            --bg-soft:#0f1114;
            --bg-card:#12151b;
            --bg-elev:#151821;
            --ink:#e9ecf2;
            --ink-soft:#c8cdda;
            --muted:#9aa2b1;
            --hero-text:#e9ebf2;
            --hero-soft:#cfd3df;
            --header-bg:#0d0f12;
            --border:rgba(255,255,255,.08);
            --border-softer:rgba(255,255,255,.06);
            --white:#fff;
            --container: 1200px;

            /* Motion */
            --t: 0;
            --scale-delta:.06;
            --shift:8px;
            --glow-fade:.65;
            --content-fade:.55;
            --spring:.22;
            --damping:.14;
            --threshold:6;
        }

        *{box-sizing:border-box}
        html,body{height:100%}
        body{
            margin:0;
            font-family: Inter, system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
            color:var(--ink);
            background:var(--bg);
        }
        a{color:inherit; text-decoration:none}

        /* ---------- Header ---------- */
        .site-header{
            position:sticky; top:0; z-index:50;
            background:var(--header-bg);
            border-bottom:1px solid var(--border-softer);
            backdrop-filter:saturate(1.2) blur(6px);
        }
        .nav{
            max-width:var(--container);
            margin:0 auto;
            height:76px;
            display:flex; align-items:center; justify-content:space-between;
            padding:0 24px;
        }
        .brand{display:flex; align-items:center; gap:14px; font-weight:700; letter-spacing:.04em;}
        .brand em{font-style:normal; font-weight:800}
        .badge-logo{
            width:42px; height:42px; border-radius:999px;
            background:#111318; display:grid; place-items:center;
            box-shadow: 0 2px 6px rgba(0,0,0,.25), inset 0 0 0 1px rgba(255,255,255,.06);
        }
        .badge-logo svg{width:22px; height:22px; fill:#ffffff}
        .menu{display:flex; align-items:center; gap:28px; font-weight:500;}
        .menu a{color:#d4d8e3; opacity:.85}
        .menu a:hover{opacity:1}

        /* ---------- Hero ---------- */
        .hero{
            position:relative; overflow:hidden;
            padding: clamp(64px, 12vh, 110px) 0 clamp(76px, 14vh, 120px);
            background:
                    radial-gradient(1200px 800px at 50% 48%, rgba(255,255,255,.08) 0%, rgba(255,255,255,.04) 24%, rgba(255,255,255,0) 60%),
                    radial-gradient(1800px 1200px at 50% 100%, #14161b 0%, #11141a 35%, #0f1218 70%, #0b0c10 100%);
            color:var(--hero-text);
        }
        .hero::after{
            content:"";
            position:absolute; inset:-12% -8% -14% -8%;
            background:repeating-radial-gradient(circle at 50% 48%, rgba(255,255,255,.06) 0px, rgba(255,255,255,.06) 2px, transparent 14px, transparent 32px);
            opacity:.16; pointer-events:none; filter: blur(1px);
        }
        .container{width:min(var(--container), 92vw); margin:0 auto; text-align:center}

        /* Bloc hero (carte retirée, style étendu) */
        .panel{
            width: min(1120px, 86vw);
            margin: 0 auto;
            background: transparent !important;
            border: 0 !important;
            border-radius: 0 !important;
            box-shadow: none !important;
            transform: translate3d(0, calc(var(--shift) * var(--t)), 0) scale(1) !important;
        }
        .panel::before{ display:none; }
        .panel__inner{ padding: clamp(16px, 4.8vmin, 28px); }

        .pill{
            display:inline-flex; align-items:center; gap:.6rem;
            margin-bottom:26px; padding:10px 16px;
            border-radius:999px; background:rgba(255,255,255,.10);
            color:#eef0f6; font-weight:600;
            box-shadow: inset 0 0 0 1px rgba(255,255,255,.10);
            opacity: calc(1 - var(--content-fade) * var(--t));
            transform: translateY(calc(6px * var(--t)));
            transition: opacity .12s linear;
        }
        .pill .spark{font-size:1.05rem; filter: drop-shadow(0 0 6px rgba(255,255,255,.18));}

        .hero h1{
            margin:0; font-weight:300; line-height:1.05; letter-spacing:-.02em;
            font-size: clamp(2.4rem, 8vw, 5.4rem);
            opacity: calc(1 - var(--content-fade) * var(--t));
            transform: translateY(calc(8px * var(--t)));
            transition: opacity .12s linear;
        }
        .hero .line-2{display:block; font-weight:800; color:#ffffff;}

        .lead{
            width:min(1000px, 90%); margin:18px auto 28px;
            color:var(--ink-soft); font-size: clamp(1.05rem, 2.3vw, 1.3rem); line-height:1.55;
            opacity: calc(1 - var(--content-fade) * var(--t));
            transform: translateY(calc(10px * var(--t)));
            transition: opacity .12s linear;
        }
        .cta-row{display:flex; gap:16px; justify-content:center; flex-wrap:wrap}
        .btn{
            display:inline-flex; align-items:center; justify-content:center; gap:.6rem;
            padding:14px 20px; background:var(--white); color:#1a1b1f;
            border-radius:12px; box-shadow: 0 6px 24px rgba(0,0,0,.35);
            font-weight:700; text-decoration:none; transition: transform .15s ease, box-shadow .15s ease;
            opacity: calc(1 - .25 * var(--t)); transform: translateY(calc(12px * var(--t)));
            position:relative; overflow:hidden;
        }
        .btn:hover{ transform: translateY(calc(12px * var(--t) - 2px)); box-shadow: 0 10px 28px rgba(0,0,0,.45); }
        .arrow{display:inline-block; transform: translateX(0); transition: transform .15s ease;}
        .btn:hover .arrow{ transform: translateX(3px); }

        /* ---------- SECTION STATS (sombre) ---------- */
        .stats{
            background: var(--bg-soft);
            border-top: 1px solid var(--border-softer);
            border-bottom: 1px solid var(--border-softer);
            padding: clamp(44px, 8vw, 72px) 0;
        }
        .stats .wrap{width:min(var(--container), 94vw); margin:0 auto; text-align:center}
        .stats h2{
            margin:0 0 28px;
            font-weight:400;
            font-size: clamp(1.6rem, 4.2vw, 2.2rem);
            letter-spacing:-.01em;
            color:#edf0f6;
        }
        .stats h2 .accent{font-weight:800; color:#ffffff}
        .stats-grid{
            display:grid; gap:18px;
            grid-template-columns: repeat(1, 1fr);
            margin-top: clamp(12px, 3vw, 18px);
        }
        @media(min-width:680px){ .stats-grid{ grid-template-columns: repeat(2, 1fr); } }
        @media(min-width:1024px){ .stats-grid{ grid-template-columns: repeat(4, 1fr); } }

        .stat{
            background:var(--bg-card);
            border:1px solid var(--border-softer);
            border-radius:16px;
            box-shadow: 0 10px 26px rgba(0,0,0,.35);
            padding: 22px 16px;
            display:grid; gap:6px; justify-items:center;
        }
        .num{
            font-weight:800; color:#f2f4f9;
            font-size: clamp(2rem, 5.8vw, 2.8rem);
            letter-spacing:.5px;
        }
        .num .plus{font-weight:700; opacity:.9}
        .label{ color:#b7bfcc; font-weight:600; font-size: .98rem; }

        @media (max-width:740px){
            .menu{gap:18px}
            .nav{height:70px}
        }

        /* ====== Portfolio (sombre) ====== */
        .pf-section{
            background:linear-gradient(180deg, #0f1116, #0d0f13);
            border-top:1px solid var(--border-softer);
            border-bottom:1px solid var(--border-softer);
            padding: clamp(48px, 8vw, 80px) 0;
            position: relative;
            overflow: hidden;
        }
        .pf-wrap{ width:min(1100px, 94vw); margin:0 auto; }
        .pf-head{ text-align:center; margin-bottom: clamp(24px, 4vw, 36px); }
        .pf-head h2{
            margin:0 0 8px; font-weight:300; letter-spacing:-.02em;
            font-size: clamp(1.8rem, 6vw, 3.2rem); color:#f2f4f8;
        }
        .pf-head .pf-accent{ font-weight:800; }
        .pf-sub{ margin:0; color:#a8b1c1; font-size: clamp(1rem, 2.2vw, 1.15rem); }

        .pf-deck{ position: relative; height: clamp(360px, 48vw, 520px); margin-top: clamp(16px, 4vw, 26px); }

        .pf-card{
            position: absolute;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 28px 60px rgba(0,0,0,.45), 0 8px 22px rgba(0,0,0,.3);
            transform: translateZ(0);
            will-change: transform;
            background:#0c0f14;
            isolation:isolate;
            border:1px solid var(--border);
        }
        .pf-card img{
            display:block; width:100%; height:100%; object-fit: cover;
            transition: transform .6s cubic-bezier(.2,.6,.18,1);
            transform-origin: 50% 50%;
        }
        .pf-card:hover img{ transform: scale(1.08); }

        /* positions */
        .pf-left{ left:max(-6vw,-60px); top:8%; width:clamp(220px,30vw,420px); height:clamp(280px,42vw,640px); transform: rotate(-10deg); }
        .pf-mid{ left:34%; top:16%; width:clamp(220px,26vw,360px); height:clamp(250px,36vw,520px); transform: rotate(-2deg); filter:saturate(1.05) contrast(1.02); }
        .pf-right{ right:max(-3vw,-30px); top:6%; width:clamp(240px,32vw,440px); height:clamp(300px,44vw,640px); transform: rotate(7deg); }

        .pf-low{
            bottom:-6%; width:clamp(160px,20vw,260px); height:clamp(120px,16vw,180px);
            filter: blur(.2px) saturate(.98);
            box-shadow: 0 14px 34px rgba(0,0,0,.4), 0 6px 16px rgba(0,0,0,.3);
        }
        .pf-low-left{ left:14%; transform: rotate(-8deg); }
        .pf-low-right{ right:18%; transform: rotate(8deg); }

        .pf-card{ opacity:0; transition: opacity .6s ease, transform .6s ease; }
        .pf-card.is-in{ opacity:1; transform: translateY(0) rotate(var(--pf-rot, 0deg)); }

        @media (max-width: 720px){
            .pf-left{ left:-10vw; transform: rotate(-8deg); }
            .pf-right{ right:-8vw; transform: rotate(6deg); }
            .pf-mid{ left: 28%; }
        }

        /* ===== Section WHY (déjà sombre, petits tweaks) ===== */
        .why{
            background: #0f1116;
            color: #eef0f3;
            padding: clamp(56px, 9vw, 90px) 0;
            border-top:1px solid var(--border-softer);
            border-bottom:1px solid var(--border-softer);
        }
        .why__head p{ color:#b9c0cd; }

        .why__reasons{
            -webkit-mask-image: linear-gradient(to bottom, transparent 0, #000 24px, #000 calc(100% - 24px), transparent 100%);
            mask-image: linear-gradient(to bottom, transparent 0, #000 24px, #000 calc(100% - 24px), transparent 100%);
        }
        .reason{
            background: rgba(255,255,255,.03);
            border: 1px solid var(--border-softer);
        }
        .reason .ico{ background:#171a21; color:#c7cfdd; }
        .reason p{ color:#b7bdc6 }

        .why__gallery{
            border: 1px solid var(--border-softer);
            background: linear-gradient(180deg, rgba(255,255,255,.03), rgba(255,255,255,.02));
        }
        .lane img{
            box-shadow: 0 20px 40px rgba(0,0,0,.45), 0 4px 14px rgba(0,0,0,.35);
            background:#0b0c10;
        }

        /* ===== Flow (sombre) ===== */
        .flow{
            background:#0e1117;
            border-top:1px solid var(--border-softer);
            border-bottom:1px solid var(--border-softer);
            padding: clamp(48px, 8vw, 80px) 0;
            color:#e9edf6;
        }
        .flow__head p{ color:#aeb6c6; }
        .step__icon{
            color:#f5f7fb; background:#1b1f2a;
            box-shadow:0 10px 24px rgba(0,0,0,.4), inset 0 0 0 1px rgba(255,255,255,.06);
        }
        .step h3{ color:#f0f3f9; }
        .step p{ color:#b1b8c6; }
        .step::after{ background: rgba(255,255,255,.1); }

        /* ===== Pricing (sombre) ===== */
        .pricing{ background:#0f1116; padding: clamp(54px, 8vw, 90px) 0; color:#e9edf5; border-top:1px solid var(--border-softer); border-bottom:1px solid var(--border-softer); }
        .pricing__head h2{ color:#f2f5fb; }
        .pricing__head p{ color:#aeb6c6; }

        .pricing__grid{ width:min(1200px, 94vw); margin:0 auto; display:grid; gap:clamp(16px,2.6vw,24px); grid-template-columns: repeat(3, 1fr); }
        @media (max-width:980px){ .pricing__grid{ grid-template-columns:1fr; } }

        .price-card{
            background:var(--bg-card);
            border-radius:18px; border:1px solid var(--border-softer);
            box-shadow:0 18px 40px rgba(0,0,0,.35);
            padding:22px 22px 20px; display:flex; flex-direction:column; gap:16px;
            transition: transform .2s ease, box-shadow .2s ease;
            color:#dfe4ef;
        }
        .price-card:hover{ transform: translateY(-4px); box-shadow: 0 24px 60px rgba(0,0,0,.45); }
        .price-card .pc-head h3{ margin:0 0 6px; font-weight:800; font-size:1.25rem; color:#fff; }
        .pc-sub{ margin:0; color:#aab3c2; }
        .pc-amt{ display:grid; gap:6px; justify-items:center; margin:6px 0 6px; }
        .pc-price{ font-size:clamp(2rem, 6vw, 2.8rem); font-weight:900; letter-spacing:.5px; color:#ffffff; }
        .pc-note{ color:#b9c1cf; font-weight:600; }
        .pc-list{ list-style:none; padding:0; margin:2px 0 10px; display:grid; gap:10px; color:#c7cfdb; }
        .pc-list li{ position:relative; padding-left:26px; line-height:1.45; }
        .pc-list li::before{
            content:""; position:absolute; left:0; top:.3em; width:18px; height:18px; border-radius:50%;
            background: radial-gradient(circle at 50% 50%, #e5e7eb 35%, #12151b 36%); box-shadow: inset 0 0 0 1px rgba(255,255,255,.08);
        }
        .pc-btn{
            display:inline-flex; align-items:center; justify-content:center; height:44px; border-radius:10px;
            background:#ffffff; color:#0f1114; font-weight:800; border:1px solid transparent; box-shadow:0 6px 18px rgba(0,0,0,.25);
            text-decoration:none; position:relative; overflow:hidden;
        }
        .pc-btn--dark{
            background:#191d27; color:#fff; border:1px solid var(--border);
        }
        .price-card--featured{
            background:#151a24; color:#eef1f6; border-color: var(--border); box-shadow: 0 22px 48px rgba(0,0,0,.45);
            position:relative; padding-top:34px;
        }
        .price-card--featured .pc-sub{ color:#c3c9d6; }
        .price-card--featured .pc-note{ color:#c7ccd6; }
        .price-card--featured .pc-list{ color:#dfe5f0; }
        .price-card--featured .pc-list li::before{
            background: radial-gradient(circle at 50% 50%, #ffffff 35%, #151a24 36%); box-shadow: inset 0 0 0 1px rgba(255,255,255,.12);
        }
        .price-card--featured .pc-btn{ background:#fff; color:#0f1114; border-color: transparent; }
        .pc-badge{
            position:absolute; left:50%; top:-14px; transform: translateX(-50%);
            background:#f6c85c; color:#111316; font-weight:800; font-size:.9rem; padding:8px 14px; border-radius:999px;
            box-shadow:0 10px 24px rgba(0,0,0,.45);
        }
        .price-card .pc-img{
            width: 100%;
            aspect-ratio: 16/10;
            object-fit: cover;
            border-radius: 12px;
            box-shadow: 0 10px 24px rgba(0,0,0,.3);
        }

        /* ====== Section Galerie (sombre) ====== */
        .gallery-sec{
            background:#0e1117;
            border-top:1px solid var(--border-softer);
            border-bottom:1px solid var(--border-softer);
            padding: clamp(54px, 8vw, 90px) 0;
            color:#e9edf6;
        }
        .gal-head{ text-align:center; width:min(900px, 92vw); margin:0 auto 20px; }
        .gal-head h2{ margin:0 0 8px; font-weight:300; letter-spacing:-.02em; font-size: clamp(2rem, 6.6vw, 3.2rem); color:#f4f7fb; }
        .gal-head h2 span{ font-weight:800; }
        .gal-head p{ margin:0; color:#aeb6c6; }

        .gal-grid{
            width: min(1500px, 96vw);
            margin: 22px auto 26px;
            display:grid; grid-template-columns: repeat(3, 1fr);
            gap: clamp(18px, 2.4vw, 28px);
        }
        @media (max-width: 900px){ .gal-grid{ grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 560px){ .gal-grid{ grid-template-columns: 1fr; } }

        .gal-card{
            position:relative; border-radius:16px; overflow:hidden;
            background:#0c0d10; box-shadow: 0 12px 26px rgba(0,0,0,.35);
            cursor:pointer; transform: translateZ(0);
            transition: transform .18s ease, box-shadow .18s ease, filter .18s ease;
            border:1px solid var(--border-softer);
        }
        .gal-card img{
            width:100%; height:auto; aspect-ratio: 16/11; object-fit:cover; display:block;
            transition: transform .25s ease;
            border-radius: 16px;
        }
        .gal-card:hover{ transform: translateY(-2px) scale(1.01); box-shadow: 0 18px 40px rgba(0,0,0,.45); }
        .gal-card:hover img{ transform: scale(1.05); }

        .gal-caption,.gal-eye{ opacity:0; pointer-events:none; transform: translateY(8px) scale(.98); transition: opacity .18s ease, transform .18s ease; }
        .gal-caption{
            position:absolute; left:0; right:0; bottom:0; padding:14px 16px; color:#fff; display:grid; gap:4px;
            background: linear-gradient(180deg, rgba(0,0,0,0) 0, rgba(0,0,0,.36) 40%, rgba(0,0,0,.55) 100%);
        }
        .gal-caption strong{ font-weight:800; }
        .gal-caption span{ opacity:.9; color:#e6e8ec; font-size:.95rem; }
        .gal-eye{
            position:absolute; top:10px; right:10px; width:34px; height:34px; border-radius:50%;
            border:1px solid rgba(255,255,255,.5); background: rgba(0,0,0,.45); display:grid; place-items:center; color:#fff; backdrop-filter: blur(4px);
        }
        .gal-eye svg{ width:22px; height:22px; }
        .gal-card:hover .gal-caption, .gal-card:hover .gal-eye{ opacity:1; pointer-events:auto; transform:none; }
        .gal-eye:hover{ transform: scale(1.06); background: rgba(0,0,0,.6); }
        .gal-eye:active{ transform: scale(.96); }

        .gal-cta{ text-align:center; }
        .gal-btn{
            display:inline-block; padding:12px 20px; border-radius:10px;
            border:1px solid var(--border); background:#ffffff; color:#0f1114; font-weight:800;
            box-shadow: 0 6px 18px rgba(0,0,0,.25); text-decoration:none;
        }

        /* ====== Lightbox ====== */
        .lightbox{ position: fixed; inset: 0; z-index: 60; display:none; }
        .lightbox.is-open{ display:block; }
        .lb-backdrop{ position:absolute; inset:0; background: rgba(0,0,0,.6); animation: lbFade .18s ease; }
        @keyframes lbFade{ from{ opacity:0 } to{ opacity:1 } }
        .lb-content{
            position: absolute; inset: 6% 8%;
            background:#0b0c10; border-radius:8px;
            overflow:hidden; box-shadow: 0 30px 80px rgba(0,0,0,.65);
            animation: lbIn .18s ease;
            border:1px solid var(--border-softer);
        }
        @keyframes lbIn{ from{ transform: scale(.96); opacity:.8 } to{ transform: none; opacity:1 } }
        .lb-content img{ width:100%; height:100%; object-fit: contain; background:#0b0c10; }
        .lb-caption{
            position:absolute; left:0; right:0; bottom:0;
            padding:16px 18px; color:#fff; display:grid; gap:4px;
            background: linear-gradient(180deg, rgba(0,0,0,0) 0, rgba(0,0,0,.6) 60%, rgba(0,0,0,.7) 100%);
        }
        .lb-caption strong{ font-size:1.05rem; }
        .lb-close{
            position:absolute; top:10px; right:10px; width:36px; height:36px; border-radius:50%;
            border:1px solid rgba(255,255,255,.6); background: rgba(0,0,0,.45); color:#fff;
            display:grid; place-items:center; font-size:18px; cursor:pointer; backdrop-filter: blur(4px);
            transition: transform .15s ease, background .15s ease;
        }
        .lb-close:hover{ transform: scale(1.06); background: rgba(0,0,0,.6); }
        .lb-close:active{ transform: scale(.96); }

        /* ===== CTA FINAL (identique, déjà sombre) ===== */
        .cta-final{
            position: relative; overflow: hidden;
            padding: clamp(36px, 9vh, 88px);
            color: #eef0f5;
            background:
                    radial-gradient(760px 540px at 85% 80%, rgba(255,255,255,.10) 0%, rgba(255,255,255,.06) 20%, rgba(255,255,255,.03) 38%, rgba(255,255,255,0) 60%),
                    radial-gradient(1200px 860px at 50% 0%, #232327 0%, #1b1c1f 45%, #17181b 70%, #16171a 100%);
        }
        .cta-final::after{
            content:""; position:absolute; inset:-10%;
            background: repeating-radial-gradient(circle at 85% 80%, rgba(255,255,255,.05) 0px, rgba(255,255,255,.05) 2px, rgba(255,255,255,0) 14px, rgba(255,255,255,0) 32px);
            opacity:.16; pointer-events:none; filter: blur(2px);
        }
        .cta-wrap{ width:min(1100px, 92vw); margin:0 auto; text-align:center; }
        .cta-final h2{ margin:0 0 6px; font-weight:300; letter-spacing:-.02em; line-height:1.04; font-size: clamp(1.4rem, 4.8vw, 2.8rem); }
        .cta-final h2 span{ display:block; font-weight:800; color:#ffffff; font-size: clamp(1.8rem, 6.6vw, 3.6rem); }
        .cta-sub{ margin:4px auto 18px; max-width:720px; color:#c6cad3; font-size: clamp(.9rem, 1.6vw, 1.05rem); line-height:1.5; }
        .cta-btn{
            display:inline-flex; align-items:center; justify-content:center; gap:.6rem;
            padding: 12px 16px; background:#ffffff; color:#0f1114; font-weight:800; border-radius:9px; text-decoration:none;
            box-shadow: 0 7px 20px rgba(0,0,0,.35); border: 1px solid rgba(0,0,0,.10);
            transition: transform .18s ease, box-shadow .18s ease;
            position:relative; overflow:hidden;
        }

        @media (prefers-reduced-motion: reduce){
            .cta-btn, .cta-arrow { transition: none !important; }
            .cta-final::after { opacity:.18; }
        }
        @media (max-width: 480px){
            .cta-final{ padding: 32px 0; }
            .cta-final h2{ font-size: 1.25rem; }
            .cta-final h2 span{ font-size: 1.9rem; }
            .cta-sub{ font-size: .9rem; margin-bottom: 14px; }
            .cta-btn{ padding: 10px 14px; font-size: .95rem; }
        }

        /* ===== Footer ===== */
        .site-footer{
            background:#000;
            color:#d6d9df;
            padding: clamp(32px, 6vw, 56px) 0 28px;
            border-top: 1px solid var(--border-softer);
        }
        .ft-wrap{ width:min(1200px, 94vw); margin:0 auto; }
        .ft-grid{
            display:grid; grid-template-columns: 1.2fr 1fr 1fr; gap: clamp(18px, 3vw, 32px); align-items:start;
        }
        .ft-logo{ display:flex; align-items:center; gap:10px; color:#e9ecf2; font-weight:800; letter-spacing:.02em; }
        .ft-logo svg{ width:24px; height:24px }
        .ft-name{ font-size:1.05rem }
        .ft-desc{ margin:12px 0 0; color:#b7bcc6; max-width:48ch; }
        .ft-nav h4, .ft-contact h4{ margin:0 0 10px; color:#f0f2f6; font-size:1.05rem; }
        .ft-nav ul, .ft-contact ul{ list-style:none; padding:0; margin:0; display:grid; gap:10px; }
        .ft-nav a, .ft-contact a{ color:#cbd0da; text-decoration:none; }
        .ft-nav a:hover, .ft-contact a:hover{ color:#ffffff; text-decoration:underline; }
        .ft-sep{ margin: clamp(18px, 4vw, 28px) 0 10px; border:0; height:1px; background: var(--border-softer); }
        .ft-copy{ color:#a7adb8; font-size:.95rem; text-align:center; }

        /* Ken Burns keyframes pour Portfolio */
        @keyframes kb-zoom {
            0%   { transform: scale(1) translate(0,0); }
            100% { transform: scale(1.12) translate(var(--kb-x, 0), var(--kb-y, 0)); }
        }

        /* ===== Animations ajoutées ===== */
        .char{
            display:inline-block;
            opacity:0;
            transform: translateY(12px) scale(.98);
            transition: transform .5s cubic-bezier(.2,.7,.2,1), opacity .5s linear;
            will-change: transform, opacity;
        }
        .word{ display:inline-block; }
        .char.in{ opacity:1; transform:none; }

        @keyframes softPulse {
            0%   { transform: translateZ(0) scale(1); box-shadow: 0 6px 24px rgba(0,0,0,.3); }
            50%  { transform: translateZ(0) scale(1.02); box-shadow: 0 10px 30px rgba(0,0,0,.35); }
            100% { transform: translateZ(0) scale(1); box-shadow: 0 6px 24px rgba(0,0,0,.3); }
        }
        .magnet{ animation: softPulse 3.2s ease-in-out infinite; }
        @media (prefers-reduced-motion: reduce){ .magnet{ animation:none !important; } }

        /* Images (raisons) */
        .reason .photo{
            width: 100%;
            max-width: 560px;
            aspect-ratio: 16/9;
            object-fit: cover;
            border-radius: 12px;
            margin-top: 6px;
            box-shadow: 0 16px 36px rgba(0,0,0,.45), 0 4px 12px rgba(0,0,0,.35);
        }

        /* --- CTA: zoom uniquement sur le texte --- */
        .cta-final .cta-zoom{
            transform: scale(.92);
            opacity: 0;
            transform-origin: center;
            transition: transform .60s cubic-bezier(.2,.7,.2,1), opacity .60s ease;
            will-change: transform, opacity;
        }
        .cta-final .cta-zoom.in{ transform: scale(1); opacity: 1; }
        .cta-final .cta-zoom.delay{ transition-delay: .12s; }
    </style>
</head>
<body>

<!-- Header -->
<header class="site-header">
    <div class="nav">
        <div class="brand">
            <div class="badge-logo" aria-hidden="true">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M9 3a1 1 0 0 0-.894.553L7.382 5H5a3 3 0 0 0-3 3v9a3 3 0 0 0 3 3h14a3 3 0 0 0 3-3V8a3 3 0 0 0-3-3h-2.382l-.724-1.447A1 1 0 0 0 14 3H9zm3 5a6 6 0 1 1 0 12 6 6 0 0 1 0-12zm0 2a4 4 0 1 0 0 8 4 4 0 0 0 0-8z"/>
                </svg>
            </div>
            <div><em>PHOTO</em> DE STUDIO</div>
        </div>

        <nav class="menu" aria-label="Navigation principale">
            <a href="#">Accueil</a>
            <a href="#portfolio">Galerie</a>
            <a href="#">À propos</a>
            <a href="#contact">Contact</a>
        </nav>
    </div>
</header>

<!-- Hero -->
<section class="hero">
    <div class="container">
        <div class="panel" id="heroPanel">
            <div class="panel__inner">
                <div class="pill" aria-label="Label d’excellence">
                    <span class="spark">✨</span> Photographie d’Excellence
                </div>

                <h1>
                    Capturer l’instant,<br>
                    <span class="line-2">Créer l’émotion</span>
                </h1>

                <p class="lead">
                    Photographe professionnel spécialisé dans les portraits, mariages et événements.
                    Transformez vos moments en souvenirs inoubliables.
                </p>

                <div class="cta-row">
                    <a class="btn magnet" href="#portfolio">
                        Voir la galerie <span class="arrow">→</span>
                    </a>
                    <a class="btn magnet" href="#contact">Nous contacter</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ======= SECTION STATS ======= -->
<section class="stats" aria-label="Indicateurs clés">
    <div class="wrap">
        <h2>Une expertise <span class="accent">reconnue</span></h2>
        <div class="stats-grid">
            <div class="stat">
                <div class="num" data-target="10">0 <span class="plus">+</span></div>
                <div class="label">Années d’expérience</div>
            </div>
            <div class="stat">
                <div class="num" data-target="450">0 <span class="plus">+</span></div>
                <div class="label">Clients satisfaits</div>
            </div>
            <div class="stat">
                <div class="num" data-target="25">0 <span class="plus">k</span></div>
                <div class="label">Photos capturées</div>
            </div>
            <div class="stat">
                <div class="num" data-target="120">0 <span class="plus">+</span></div>
                <div class="label">Mariages couverts</div>
            </div>
        </div>
    </div>
</section>

<!-- ===== Portfolio Créatif ===== -->
<section id="portfolio" class="pf-section" aria-label="Portfolio créatif">
    <div class="pf-wrap">
        <header class="pf-head">
            <h2>Portfolio <span class="pf-accent">Créatif</span></h2>
            <p class="pf-sub">Une sélection de mes travaux les plus inspirants</p>
        </header>

        <div class="pf-deck">
            <figure class="pf-card pf-left" data-depth="0.8">
                <img class="kb" src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?q=80&w=1600&auto=format&fit=crop" alt="Mer et vagues">
            </figure>

            <figure class="pf-card pf-mid" data-depth="0.4">
                <img class="kb" src="https://images.unsplash.com/photo-1487412720507-e7ab37603c6f?q=80&w=1600&auto=format&fit=crop" alt="Lumières bokeh">
            </figure>

            <figure class="pf-card pf-right" data-depth="0.9">
                <img class="kb" src="https://www.sylvaingelineau.com/wp-content/uploads/2019/12/seance-photo-studio-portrait-audrey-haff-0315-sylvain-gelineau-photographism-photographe-toulouse.jpg" alt="Portrait">
            </figure>

            <figure class="pf-card pf-low pf-low-left" data-depth="0.3" aria-hidden="true">
                <img class="kb" src="https://aventurearctique.com/tirages/wp-content/uploads/2019/09/2017_SPZ3542U.jpg" alt="">
            </figure>
            <figure class="pf-card pf-low pf-low-right" data-depth="0.3" aria-hidden="true">
                <img class="kb" src="https://images.unsplash.com/photo-1516035069371-29a1b244cc32?q=80&w=1200&auto=format&fit=crop" alt="">
            </figure>
        </div>
    </div>
</section>

<!-- ===== Pourquoi choisir mon expertise ===== -->
<section class="why">
    <div class="why__head">
        <h2>Pourquoi choisir <span>mon expertise&nbsp;?</span></h2>
        <p>Avec plus de 10 ans d'expérience, je combine technique professionnelle et vision artistique pour créer des images qui racontent votre histoire unique.</p>
    </div>

    <div class="why__grid">
        <!-- Colonne gauche : arguments (centrés) -->
        <ul class="why__reasons">
            <li class="reason">
                <div class="ico">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 2a5 5 0 0 0-5 5c0 2.05 1.24 3.8 3 4.58V22l2-1 2 1v-10.4A5.002 5.002 0 0 0 12 2Z"/></svg>
                </div>
                <div class="txt">
                    <h3>Qualité Premium</h3>
                    <p>Équipement professionnel de dernière génération pour des résultats exceptionnels</p>
                </div>
            </li>

            <li class="reason">
                <div class="ico">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 21s-7.5-4.35-9.5-8.5C.4 9.2 2.2 5 6.25 5 8.3 5 10 6.2 12 8.2 14 6.2 15.7 5 17.75 5 21.8 5 23.6 9.2 21.5 12.5 19.5 16.65 12 21 12 21Z"/></svg>
                </div>
                <div class="txt">
                    <h3>Approche Personnalisée</h3>
                    <p>Chaque projet est unique et traité avec attention et créativité</p>
                </div>
            </li>

            <li class="reason">
                <div class="ico">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="m12 2 2.9 6 6.6.9-4.8 4.6 1.2 6.5L12 17l-5.9 3 1.2-6.5L2.5 8.9l6.6-.9L12 2Z"/></svg>
                </div>
                <div class="txt">
                    <h3>Résultats Exceptionnels</h3>
                    <p>Des photos qui dépassent vos attentes et racontent votre histoire</p>
                </div>
            </li>
        </ul>

        <!-- Colonne droite : deux lanes -->
        <div class="why__gallery">
            <div class="lane lane--up" data-speed="26">
                <img src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?q=80&w=1000&auto=format&fit=crop" alt="">
                <img src="https://images.unsplash.com/photo-1511285560929-80b456fea0bc?q=80&w=1000&auto=format&fit=crop" alt="">
                <img src="https://images.unsplash.com/photo-1470137430626-983a37b8ea46?q=80&w=1000&auto=format&fit=crop" alt="">
                <img src="https://images.unsplash.com/photo-1519223400710-6da9a08be219?q=80&w=1000&auto=format&fit=crop" alt="">
            </div>

            <div class="lane lane--down" data-speed="26">
                <img src="https://images.unsplash.com/photo-1495360010541-f48722b34f7d?q=80&w=1000&auto=format&fit=crop" alt="">
                <img src="https://images.unsplash.com/photo-1520975922203-bc1cf8f3d4a5?q=80&w=1000&auto=format&fit=crop" alt="">
                <img src="https://images.unsplash.com/photo-1530026186672-2cd00ffc50fe?q=80&w=1000&auto=format&fit=crop" alt="">
                <img src="https://images.unsplash.com/photo-1460353581641-37baddab0fa2?q=80&w=1000&auto=format&fit=crop" alt="">
            </div>
        </div>
    </div>
</section>

<!-- ===== Comment ça fonctionne ===== -->
<section class="flow">
    <div class="flow__head">
        <h2>Comment ça <span>fonctionne</span></h2>
        <p>Un processus simple et transparent pour une expérience sans stress</p>
    </div>

    <ol class="flow__steps">
        <li class="step reveal">
            <div class="step__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24"><path fill="currentColor" d="M4 4h16a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H9l-5 4V6a2 2 0 0 1 2-2z"/></svg>
            </div>
            <div class="step__pill">Étape 1</div>
            <h3>Consultation</h3>
            <p>Discussion de vos besoins et vision pour le projet</p>
        </li>

        <li class="step reveal">
            <div class="step__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24"><path fill="currentColor" d="M7 2h2v2h6V2h2v2h3a2 2 0 0 1 2 2v14a2 2 0 0 1 2 2H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h3V2Zm13 8H4v10h16V10Z"/></svg>
            </div>
            <div class="step__pill">Étape 2</div>
            <h3>Planification</h3>
            <p>Définition du lieu, date et préparatifs nécessaires</p>
        </li>

        <li class="step reveal">
            <div class="step__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24"><path fill="currentColor" d="M9 3a1 1 0 0 0-.9.6L7.4 5H5a3 3 0 0 0-3 3v9a3 3 0 0 0 3 3h14a3 3 0 0 0 3-3V8a3 3 0 0 0-3-3h-2.4l-.7-1.4A1 1 0 0 0 14 3H9Zm3 5a6 6 0 1 1 0 12 6 6 0 0 1 0-12Z"/></svg>
            </div>
            <div class="step__pill">Étape 3</div>
            <h3>Séance photo</h3>
            <p>Capturez vos moments avec professionnalisme</p>
        </li>

        <li class="step reveal">
            <div class="step__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24"><path fill="currentColor" d="M12 3a9 9 0 0 0 0 18h1.5a2.5 2.5 0 0 0 0-5H12a1 1 0 0 1-1-1 4 4 0 0 1 4-4h1a3 3 0 1 0 0-6H12Zm-5 9.5a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3Z"/></svg>
            </div>
            <div class="step__pill">Étape 4</div>
            <h3>Retouche</h3>
            <p>Traitement et artistique des photos</p>
        </li>

        <li class="step reveal">
            <div class="step__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24"><path fill="currentColor" d="M2 3l20 9-20 9 4.5-9L2 3Zm6.5 9 1.9 4.1L18.2 12 10.4 8.9 8.5 12Z"/></svg>
            </div>
            <div class="step__pill">Étape 5</div>
            <h3>Livraison</h3>
            <p>Réception de vos photos finales en haute qualité</p>
        </li>
    </ol>
</section>

<!-- ==== Forfaits & tarifs ==== -->
<section class="pricing">
    <div class="pricing__head">
        <h2>Forfaits et <span>tarifs</span></h2>
        <p>Des options flexibles adaptées à tous vos besoins et budgets</p>
    </div>

    <div class="pricing__grid">
        <article class="price-card">
            <header class="pc-head">
                <h3>Essentiel</h3>
                <p class="pc-sub">Parfait pour les portraits individuels</p>
            </header>

            <img class="pc-img" src="https://images.unsplash.com/photo-1542037104857-ffbb0b9155fb?q=80&w=1600&auto=format&fit=crop" alt="Portrait studio — formule Essentiel">

            <div class="pc-amt">
                <span class="pc-price">250&nbsp;€</span>
                <span class="pc-note">Séance 1h</span>
            </div>
            <ul class="pc-list">
                <li>1 heure de tournage</li>
                <li>1 lieu au choix</li>
                <li>15 photos retouchées</li>
                <li>Galerie privée en ligne</li>
                <li>Photos en haute résolution</li>
            </ul>
            <a href="#" class="pc-btn pc-btn--dark magnet">Réserver</a>
        </article>

        <article class="price-card price-card--featured">
            <div class="pc-badge">Populaire</div>
            <header class="pc-head">
                <h3>Prime</h3>
                <p class="pc-sub">Idéal pour les événements importants</p>
            </header>

            <img class="pc-img" src="https://images.unsplash.com/photo-1519741497674-611481863552?q=80&w=1600&auto=format&fit=crop" alt="Événement — formule Prime">

            <div class="pc-amt">
                <span class="pc-price">850&nbsp;€</span>
                <span class="pc-note">Séance 4h</span>
            </div>
            <ul class="pc-list">
                <li>4 heures de tournage</li>
                <li>Plusieurs lieux possibles</li>
                <li>50+ photos retouchées</li>
                <li>Galerie privée en ligne</li>
                <li>Photos en haute résolution</li>
                <li>Album photo premium</li>
                <li>Soutenez</li>
            </ul>
            <a href="#" class="pc-btn magnet">Réserver</a>
        </article>

        <article class="price-card">
            <header class="pc-head">
                <h3>Luxe</h3>
                <p class="pc-sub">L'expérience complète pour votre mariage</p>
            </header>

            <img class="pc-img" src="https://images.unsplash.com/photo-1520854221256-17451cc331bf?q=80&w=1600&auto=format&fit=crop" alt="Mariage — formule Luxe">

            <div class="pc-amt">
                <span class="pc-price">2500&nbsp;€</span>
                <span class="pc-note">Journée complète</span>
            </div>
            <ul class="pc-list">
                <li>Couverture journée complète</li>
                <li>2 photographes</li>
                <li>200+ photos retouchées</li>
                <li>Vidéo teaser incluse</li>
                <li>Album photo de luxe</li>
                <li>Tirages encadrés</li>
                <li>Galerie privée illimitée</li>
                <li>Assistance 24h/24 et 7j/7</li>
            </ul>
            <a href="#" class="pc-btn pc-btn--dark magnet">Réserver</a>
        </article>
    </div>
</section>

<!-- ========= Œuvres Sélectionnées ========= -->
<section class="gallery-sec" aria-labelledby="gal-title">
    <div class="gal-head">
        <h2 id="gal-title">Œuvres <span>Sélectionnées</span></h2>
        <p>Découvrez une sélection de mes meilleurs travaux photographiques</p>
    </div>

    <div class="gal-grid">
        <figure class="gal-card" data-full="https://images.unsplash.com/photo-1598033129183-c4f50c736f10?q=80&w=2000&auto=format&fit=crop" data-title="Sourire naturel" data-sub="Portrait studio">
            <img src="https://images.unsplash.com/photo-1598033129183-c4f50c736f10?q=80&w=900&auto=format&fit=crop" alt="Portrait">
            <figcaption class="gal-caption">
                <strong>Sourire naturel</strong><span>Portrait studio</span>
            </figcaption>
            <button class="gal-eye" aria-label="Voir l’image">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 5C6.5 5 2 9.5 2 12s4.5 7 10 7 10-4.5 10-7-4.5-7-10-7Zm0 11a4 4 0 1 1 0-8 4 4 0 0 1 0 8Z"/></svg>
            </button>
        </figure>

        <figure class="gal-card" data-full="https://images.unsplash.com/photo-1606800052052-a08af7148866?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8YmFndWUlMjBkZSUyMG1hcmlhZ2V8ZW58MHx8MHx8fDA%3D&fm=jpg&q=60&w=3000" data-title="Moment Précieux" data-sub="Échange des alliances">
            <img src="https://images.unsplash.com/photo-1606800052052-a08af7148866?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8YmFndWUlMjBkZSUyMG1hcmlhZ2V8ZW58MHx8MHx8fDA%3D&fm=jpg&q=60&w=3000" alt="Alliances">
            <figcaption class="gal-caption">
                <strong>Moment précieux</strong><span>Échange d'alliances</span>
            </figcaption>
            <button class="gal-eye" aria-label="Voir l’image">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 5C6.5 5 2 9.5 2 12s4.5 7 10 7 10-4.5 10-7-4.5-7-10-7Zm0 11a4 4 0 1 1 0-8 4 4 0 0 1 0 8Z"/></svg>
            </button>
        </figure>

        <figure class="gal-card" data-full="https://www.stelvision.com/astro/wp-content/uploads/2023/03/Lumi-re-cendr-e-stel_d_de_cuevas-1.jpg" data-title="Instant de lumière" data-sub="Cérémonie">
            <img src="https://www.stelvision.com/astro/wp-content/uploads/2023/03/Lumi-re-cendr-e-stel_d_de_cuevas-1.jpg" alt="Cérémonie">
            <figcaption class="gal-caption">
                <strong>Instant de lumière</strong><span>Cérémonie</span>
            </figcaption>
            <button class="gal-eye" aria-label="Voir l’image">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 5C6.5 5 2 9.5 2 12s4.5 7 10 7 10-4.5 10-7-4.5-7-10-7Zm0 11a4 4 0 1 1 0-8 4 4 0 0 1 0 8Z"/></svg>
            </button>
        </figure>

        <figure class="gal-card" data-full="https://images.unsplash.com/photo-1519681393784-d120267933ba?q=80&w=2000&auto=format&fit=crop" data-title="Regard" data-sub="Portrait extérieur">
            <img src="https://images.unsplash.com/photo-1519681393784-d120267933ba?q=80&w=900&auto=format&fit=crop" alt="Portrait extérieur">
            <figcaption class="gal-caption">
                <strong>Regard</strong><span>Portrait extérieur</span>
            </figcaption>
            <button class="gal-eye" aria-label="Voir l’image">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 5C6.5 5 2 9.5 2 12s4.5 7 10 7 10-4.5 10-7-4.5-7-10-7Zm0 11a4 4 0 1 1 0-8 4 4 0 0 1 0 8Z"/></svg>
            </button>
        </figure>

        <figure class="gal-card" data-full="https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?q=80&w=2000&auto=format&fit=crop" data-title="Au-dessus des nuages" data-sub="Paysage alpin">
            <img src="https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?q=80&w=900&auto=format&fit=crop" alt="Montagnes">
            <figcaption class="gal-caption">
                <strong>Au-dessus des nuages</strong><span>Paysage alpin</span>
            </figcaption>
            <button class="gal-eye" aria-label="Voir l’image">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 5C6.5 5 2 9.5 2 12s4.5 7 10 7 10-4.5 10-7-4.5-7-10-7Zm0 11a4 4 0 1 1 0-8 4 4 0 0 1 0 8Z"/></svg>
            </button>
        </figure>

        <figure class="gal-card" data-full="https://images.unsplash.com/photo-1467269204594-9661b134dd2b?q=80&w=2000&auto=format&fit=crop" data-title="Ville dorée" data-sub="Crépuscule urbain">
            <img src="https://images.unsplash.com/photo-1467269204594-9661b134dd2b?q=80&w=900&auto=format&fit=crop" alt="Ville au coucher du soleil">
            <figcaption class="gal-caption">
                <strong>Ville dorée</strong><span>Crépuscule urbain</span>
            </figcaption>
            <button class="gal-eye" aria-label="Voir l’image">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 5C6.5 5 2 9.5 2 12s4.5 7 10 7 10-4.5 10-7-4.5-7-10-7Zm0 11a4 4 0 1 1 0-8 4 4 0 0 1 0 8Z"/></svg>
            </button>
        </figure>
    </div>

    <div class="gal-cta">
        <a class="gal-btn magnet" href="#">Voir toute la galerie →</a>
    </div>
</section>

<!-- Lightbox -->
<div class="lightbox" aria-hidden="true" role="dialog" aria-label="Aperçu de l’image">
    <div class="lb-backdrop"></div>
    <figure class="lb-content">
        <img id="lb-img" alt="">
        <figcaption class="lb-caption">
            <strong id="lb-title"></strong>
            <span id="lb-sub"></span>
        </figcaption>
        <button class="lb-close" aria-label="Fermer l’aperçu">✕</button>
    </figure>
</div>

<!-- ===== CTA Final ===== -->
<section class="cta-final" aria-labelledby="cta-title">
    <div class="cta-wrap">
        <h2 id="cta-title" class="cta-zoom">
            Prêt à créer<br>
            <span>quelque chose d'unique&nbsp;?</span>
        </h2>
        <p class="cta-sub cta-zoom delay">
            Contactez-moi dès aujourd'hui pour discuter de votre projet photographique
        </p>

        <a href="#contact" class="cta-btn magnet">
            Démarrer mon projet <span class="cta-arrow">→</span>
        </a>
    </div>
</section>

<!-- ===== Footer ===== -->
<footer class="site-footer" role="contentinfo">
    <div class="ft-wrap">
        <div class="ft-grid">
            <div class="ft-brand">
                <div class="ft-logo">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M9 3a1 1 0 0 0-.9.6L7.4 5H5a3 3 0 0 0-3 3v9a3 3 0 0 0 3 3h14a3 3 0 0 0 3-3V8a3 3 0 0 0-3-3h-2.4l-.7-1.4A1 1 0 0 0 14 3H9zm3 5a6 6 0 1 1 0 12 6 6 0 0 1 0-12z" fill="currentColor"/>
                    </svg>
                    <span class="ft-name">STUDIOPHOTO</span>
                </div>
                <p class="ft-desc">
                    Capturez vos moments précieux avec passion et créativité
                    depuis 2020.
                </p>
            </div>

            <nav class="ft-nav" aria-label="Navigation pied de page">
                <h4>Navigation</h4>
                <ul>
                    <li><a href="#accueil">Accueil</a></li>
                    <li><a href="#portfolio">Galerie</a></li>
                    <li><a href="#apropos">À propos</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </nav>

            <div class="ft-contact">
                <h4>Contact</h4>
                <ul>
                    <li><a href="mailto:contact@studiophoto.com">contact@studiophoto.com</a></li>
                    <li><a href="tel:+33612345678">+33 6 12 34 56 78</a></li>
                    <li>Paris, France</li>
                </ul>
            </div>
        </div>

        <hr class="ft-sep">
        <div class="ft-copy">
            © <span id="year"></span> StudioPhoto. Tous droits réservés.
        </div>
    </div>
</footer>

<script>
    document.getElementById('year').textContent = new Date().getFullYear();
</script>

<!-- Halo dynamique CTA -->
<script>
    (() => {
        const prefersReduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (prefersReduce) return;

        const sec = document.querySelector('.cta-final');
        if (!sec) return;

        let raf = 0, targetX = 0.85, targetY = 0.80;
        let curX = targetX, curY = targetY;

        function setBg(){
            curX += (targetX - curX) * 0.12;
            curY += (targetY - curY) * 0.12;

            sec.style.background = `
      radial-gradient(760px 540px at ${curX*100}% ${curY*100}%,
        rgba(255,255,255,.10) 0%,
        rgba(255,255,255,.06) 20%,
        rgba(255,255,255,.03) 38%,
        rgba(255,255,255,0) 60%),
      radial-gradient(1200px 860px at 50% 0%,
        #232327 0%, #1b1c1f 45%, #17181b 70%, #16171a 100%)`;
            raf = requestAnimationFrame(setBg);
        }

        sec.addEventListener('mousemove', (e) => {
            const r = sec.getBoundingClientRect();
            const x = (e.clientX - r.left) / r.width;
            const y = (e.clientY - r.top) / r.height;
            targetX = 0.75 + (x - 0.5) * 0.15;
            targetY = 0.75 + (y - 0.5) * 0.15;
            if (!raf) raf = requestAnimationFrame(setBg);
        });
        sec.addEventListener('mouseleave', () => { targetX = 0.85; targetY = 0.80; });
    })();
</script>

<!-- Lightbox -->
<script>
    (() => {
        const cards = document.querySelectorAll('.gal-card');
        const lb = document.querySelector('.lightbox');
        const lbImg = document.getElementById('lb-img');
        const lbTitle = document.getElementById('lb-title');
        const lbSub = document.getElementById('lb-sub');
        const lbClose = document.querySelector('.lb-close');
        const backdrop = document.querySelector('.lb-backdrop');

        if (!cards.length || !lb) return;

        function openLB(src, title, sub){
            lbImg.src = src; lbTitle.textContent = title || ''; lbSub.textContent = sub || '';
            lb.classList.add('is-open'); document.body.style.overflow = 'hidden';
        }
        function closeLB(){
            lb.classList.remove('is-open'); document.body.style.overflow = ''; lbImg.src = '';
        }

        cards.forEach(card => {
            const eye = card.querySelector('.gal-eye');
            if (!eye) return;
            eye.addEventListener('click', (e) => {
                e.stopPropagation();
                openLB(
                    card.dataset.full || card.querySelector('img').src,
                    card.dataset.title || card.querySelector('.gal-caption strong')?.textContent,
                    card.dataset.sub   || card.querySelector('.gal-caption span')?.textContent
                );
            });
        });

        lbClose.addEventListener('click', closeLB);
        backdrop.addEventListener('click', closeLB);
        window.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeLB(); });
    })();
</script>

<!-- Inertie hero -->
<script>
    (() => {
        const root = document.documentElement;
        const num = (name, fb) => {
            const v = getComputedStyle(root).getPropertyValue(name).trim();
            return v ? parseFloat(v) : fb;
        };

        let SPRING = num('--spring', .22);
        let DAMP   = num('--damping', .14);
        let THR    = num('--threshold', 6);

        let target = 0, value = 0, vel = 0;
        let lastY  = window.scrollY, accum = 0, raf = 0;

        const setT = (t) => root.style.setProperty('--t', String(t));

        function animate(){
            raf = 0;
            const force = (target - value) * SPRING;
            vel = (vel + force) * (1 - DAMP);
            value += vel;

            if (Math.abs(target - value) < 0.001 && Math.abs(vel) < 0.001){ value = target; vel = 0; }
            const clamped = Math.max(0, Math.min(1, value));
            setT(clamped);

            if (value !== target || Math.abs(vel) > 0.0001) raf = requestAnimationFrame(animate);
        }

        function drive(dy){
            accum = Math.min(240, accum + Math.abs(dy));
            if (accum > THR){
                target = dy > 0 ? 1 : 0;
                accum = 0;
            }
            if (!raf) raf = requestAnimationFrame(animate);
        }

        function onScroll(){
            const y = window.scrollY; drive(y - lastY); lastY = y;
        }

        let touchY = null;
        function onTS(e){ touchY = e.touches[0].clientY; }
        function onTM(e){
            const y = e.touches[0].clientY;
            const dy = (touchY ?? y) - y;
            touchY = y;
            drive(dy);
        }

        window.addEventListener('scroll', onScroll, {passive:true});
        window.addEventListener('wheel', onScroll, {passive:true});
        window.addEventListener('touchstart', onTS, {passive:true});
        window.addEventListener('touchmove',  onTM, {passive:true});

        setT(0);
    })();
</script>

<!-- Portfolio: reveal + parallax + Ken Burns -->
<script>
    (() => {
        const cards = document.querySelectorAll('.pf-card');

        cards.forEach(c => {
            const m = getComputedStyle(c).transform;
            let rot = 0;
            if (m && m !== 'none') {
                const a = new DOMMatrixReadOnly(m);
                rot = Math.round(Math.atan2(a.b, a.a) * (180/Math.PI));
            }
            c.style.setProperty('--pf-rot', rot + 'deg');
            c.style.transform += ' translateY(18px)';
        });

        const io = new IntersectionObserver((entries)=>{
            entries.forEach(e=>{
                if (e.isIntersecting){
                    e.target.classList.add('is-in');
                    io.unobserve(e.target);
                }
            });
        }, { threshold: 0.12 });
        cards.forEach(c=>io.observe(c));

        // micro parallax
        let ticking = false, lastY = window.scrollY;
        function onScroll(){
            lastY = window.scrollY;
            if (!ticking){
                requestAnimationFrame(()=>{
                    cards.forEach(el=>{
                        const depth = parseFloat(el.dataset.depth || '0.5');
                        const offset = (lastY * 0.02) * depth;
                        el.style.transform = `translateY(${offset}px) rotate(var(--pf-rot))`;
                    });
                    ticking = false;
                });
                ticking = true;
            }
        }
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();

        // Ken Burns
        const imgs = document.querySelectorAll('.pf-card img.kb');
        imgs.forEach((img, i) => {
            const dirX = (i % 2 ? 8 : -8) + 'px';
            const dirY = (i % 3 ? -6 : 6) + 'px';
            img.style.setProperty('--kb-x', dirX);
            img.style.setProperty('--kb-y', dirY);
            img.style.animation = `kb-zoom ${12 + (i%3)*3}s ease-in-out infinite alternate`;
        });
    })();
</script>

<!-- WHY Gallery — boucle infinie -->
<script>
    (() => {
        if (matchMedia('(prefers-reduced-motion: reduce)').matches) return;

        const lanes = document.querySelectorAll('.why__gallery .lane');
        if (!lanes.length) return;

        const waitImages = el => {
            const imgs = [...el.querySelectorAll('img')];
            return imgs.length
                ? Promise.all(imgs.map(i => (i.complete && i.naturalWidth) ? 1 : new Promise(r => {
                    i.addEventListener('load', r, {once:true});
                    i.addEventListener('error', r, {once:true});
                })))
                : Promise.resolve();
        };

        lanes.forEach(async lane => {
            await waitImages(lane);

            const originals = [...lane.children];
            originals.forEach(n => (n.draggable = false));
            const track = document.createElement('div');
            track.style.willChange = 'transform';
            track.style.transform = 'translate3d(0,0,0)';
            track.style.position = 'absolute';
            track.style.left = '0';
            track.style.right = '0';
            track.style.top = '0';
            track.style.padding = '0';
            track.style.margin = '0';

            originals.forEach(n => {
                n.style.display = 'block';
                track.appendChild(n);
            });

            lane.innerHTML = '';
            lane.style.position = 'relative';
            lane.style.overflow = 'hidden';
            lane.appendChild(track);

            const ensureFill = () => {
                const need = lane.clientHeight * 2;
                let safety = 0;
                while (track.scrollHeight < need && safety < 50) {
                    const clones = [...track.children].map(n => {
                        const c = n.cloneNode(true);
                        c.style.display = 'block';
                        return c;
                    });
                    clones.forEach(c => track.appendChild(c));
                    safety++;
                }
            };
            ensureFill();

            const dirUp = lane.classList.contains('lane--up');
            const speed = parseFloat(lane.dataset.speed || '26');

            let y = 0;
            let playing = true;
            let last = performance.now();

            lane.addEventListener('mouseenter', () => (playing = false));
            lane.addEventListener('mouseleave', () => (playing = true));

            const ro = new ResizeObserver(() => {
                ensureFill();
            });
            ro.observe(lane);
            ro.observe(track);

            const firstH = () => (track.firstElementChild?.getBoundingClientRect().height || 0);
            const lastH  = () => (track.lastElementChild?.getBoundingClientRect().height || 0);

            function frame(now){
                const dt = (now - last) / 1000; last = now;

                if (playing && track.children.length) {
                    const v = speed * dt * (dirUp ? -1 : +1);
                    y += v;

                    if (dirUp) {
                        while (-y >= firstH() && track.children.length) {
                            const h = firstH();
                            track.appendChild(track.firstElementChild);
                            y += h;
                        }
                    } else {
                        while (y > 0 && track.children.length) {
                            const h = lastH();
                            track.insertBefore(track.lastElementChild, track.firstElementChild);
                            y -= h;
                        }
                    }

                    track.style.transform = `translate3d(0, ${y}px, 0)`;
                }
                requestAnimationFrame(frame);
            }
            requestAnimationFrame(frame);
        });
    })();
</script>

<!-- Révèle les étapes au scroll -->
<script>
    (() => {
        const els = document.querySelectorAll('.flow .reveal');
        if (!els.length) return;
        const io = new IntersectionObserver((entries)=>{
            entries.forEach(e=>{
                if (e.isIntersecting){
                    e.target.classList.add('is-in');
                    io.unobserve(e.target);
                }
            });
        }, { threshold: .12 });
        els.forEach(el => io.observe(el));
    })();
</script>

<!-- Extras: magnétiques, ripple, compteurs, tilt -->
<script>
    (() => {
        // Boutons magnétiques + ripple
        const mags = document.querySelectorAll('.magnet');
        mags.forEach(btn => {
            btn.style.transform = 'translateZ(0)';
            btn.addEventListener('mousemove', (e)=>{
                const r = btn.getBoundingClientRect();
                const x = (e.clientX - r.left - r.width/2) * .12;
                const y = (e.clientY - r.top  - r.height/2) * .12;
                btn.style.transform = `translate(${x}px, ${y}px)`;
            });
            btn.addEventListener('mouseleave', ()=>{ btn.style.transform = ''; });
            btn.addEventListener('click', (e)=>{
                const ripple = document.createElement('span');
                const r = btn.getBoundingClientRect();
                const d = Math.max(r.width, r.height);
                ripple.style.cssText = `
        position:absolute; left:${e.clientX - r.left - d/2}px; top:${e.clientY - r.top - d/2}px;
        width:${d}px; height:${d}px; border-radius:999px;
        background:rgba(0,0,0,.12); transform:scale(0); pointer-events:none;
        transition: transform .4s ease, opacity .6s ease;`;
                btn.appendChild(ripple);
                requestAnimationFrame(()=>{ ripple.style.transform='scale(1)'; ripple.style.opacity='0'; });
                setTimeout(()=> ripple.remove(), 650);
            });
        });

        // Compteurs des stats
        const nums = document.querySelectorAll('.stats .num');
        const runCounter = (el) => {
            const target = parseFloat(el.dataset.target || '0');
            const suffix = el.querySelector('.plus')?.textContent || '';
            let cur = 0;
            const dur = 1200;
            const start = performance.now();
            function step(t){
                const k = Math.min(1, (t - start)/dur);
                cur = Math.floor(target * (0.5 - 0.5*Math.cos(Math.PI*k)));
                el.innerHTML = cur.toLocaleString('fr-FR') + ' <span class="plus">'+suffix+'</span>';
                if (k < 1) requestAnimationFrame(step);
            }
            requestAnimationFrame(step);
        };
        const obs = new IntersectionObserver((entries)=>{
            entries.forEach(e=>{
                if (e.isIntersecting){
                    runCounter(e.target);
                    obs.unobserve(e.target);
                }
            });
        }, {threshold:.6});
        nums.forEach(n=>obs.observe(n));

        // Tilt léger sur les cartes portfolio
        const pfDeck = document.querySelector('.pf-deck');
        if (pfDeck){
            pfDeck.addEventListener('mousemove', (e)=>{
                const r = pfDeck.getBoundingClientRect();
                const rx = ((e.clientY - r.top)/r.height - .5) * 6;
                const ry = ((e.clientX - r.left)/r.width - .5) * -6;
                pfDeck.style.transform = `perspective(800px) rotateX(${rx}deg) rotateY(${ry}deg)`;
            });
            pfDeck.addEventListener('mouseleave', ()=>{ pfDeck.style.transform=''; });
        }
    })();
</script>

<!-- CTA: zoom sur le texte uniquement -->
<script>
    (() => {
        const sec = document.querySelector('.cta-final');
        if (!sec) return;

        const title = sec.querySelector('h2');
        const sub   = sec.querySelector('.cta-sub');

        if (title) title.classList.add('cta-zoom');
        if (sub)   sub.classList.add('cta-zoom', 'delay');

        const prefersReduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (prefersReduce){
            [title, sub].forEach(el => el && el.classList.add('in'));
            return;
        }

        const io = new IntersectionObserver((entries) => {
            entries.forEach(e => {
                if (e.isIntersecting){
                    [title, sub].forEach(el => el && el.classList.add('in'));
                    io.disconnect();
                }
            });
        }, { threshold: .25 });

        io.observe(sec);
    })();
</script>

<!-- Split texte -->
<script>
    (() => {
        const prefersReduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        const splitTargets = [
            '.hero h1', '.lead',
            '.pf-head h2', '.why__head h2', '.flow__head h2', '.pricing__head h2', '.gal-head h2'
        ];

        function splitTextElement(el){
            if (!el || el.dataset.splitDone) return;
            if (el.querySelector('.char')) { el.dataset.splitDone = '1'; return; }

            const walker = document.createTreeWalker(el, NodeFilter.SHOW_TEXT, {
                acceptNode: (n) => n.nodeValue.trim().length ? NodeFilter.FILTER_ACCEPT : NodeFilter.FILTER_REJECT
            });

            const textNodes = [];
            let node;
            while ((node = walker.nextNode())) textNodes.push(node);

            textNodes.forEach(tn => {
                const frag = document.createDocumentFragment();
                const parts = tn.nodeValue.split(/(\s+)/);

                parts.forEach(part => {
                    if (!part) return;
                    if (/^\s+$/.test(part)) {
                        frag.appendChild(document.createTextNode(part));
                    } else {
                        const w = document.createElement('span');
                        w.className = 'word';
                        for (let i = 0; i < part.length; i++){
                            const ch = part[i];
                            const span = document.createElement('span');
                            span.className = 'char';
                            span.textContent = ch;
                            w.appendChild(span);
                        }
                        frag.appendChild(w);
                    }
                });

                tn.parentNode.replaceChild(frag, tn);
            });

            el.dataset.splitDone = '1';
        }

        const targets = document.querySelectorAll(splitTargets.join(','));
        targets.forEach(splitTextElement);

        if (!prefersReduce){
            const io = new IntersectionObserver((entries) => {
                entries.forEach(e => {
                    if (!e.isIntersecting) return;
                    const chars = e.target.querySelectorAll('.char');
                    chars.forEach((c, i) => {
                        c.style.transitionDelay = (i * 14) + 'ms';
                        requestAnimationFrame(() => c.classList.add('in'));
                    });
                    io.unobserve(e.target);
                });
            }, { threshold: .3 });

            targets.forEach(t => io.observe(t));
        } else {
            document.querySelectorAll('.char').forEach(c => c.classList.add('in'));
        }
    })();
</script>

</body>
</html>

