<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="pendisconnect.id — platform digital pengelolaan layanan dan proses pengajuan di lingkungan Direktorat Jenderal Pendidikan Islam.">
    <title>pendisconnect.id | Platform Digital Ditjen Pendidikan Islam</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --pc-green-950: #022d20;
            --pc-green-900: #064e3b;
            --pc-green-800: #075e45;
            --pc-green-700: #087a50;
            --pc-green-600: #0a8f5b;
            --pc-green-500: #10a66a;
            --pc-gold: #c9a227;
            --pc-gold-light: #e4c75a;
            --pc-navy: #0b2545;
            --pc-cyan: #18b7c9;
            --pc-bg: #f7faf8;
            --pc-text: #17332a;
            --pc-muted: #64756e;
            --pc-border: #dce8e2;
        }

        html { scroll-behavior: smooth; }
        body {
            font-family: "Plus Jakarta Sans", sans-serif;
            color: var(--pc-text);
            background: #fff;
            overflow-x: hidden;
        }
        a { text-decoration: none; }

        .navbar {
            background: rgba(255,255,255,.94);
            backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(6,78,59,.08);
        }
        .navbar-brand img {
            width: 48px; height: 48px; object-fit: cover; border-radius: 14px;
        }
        .brand-word {
            font-weight: 800; letter-spacing: -.04em; color: var(--pc-green-900);
            font-size: 1.18rem;
        }
        .brand-word span { color: var(--pc-green-600); }
        .brand-sub { font-size: .59rem; letter-spacing: .08em; color: #74837d; font-weight: 700; }

        .btn-pc {
            background: linear-gradient(135deg, var(--pc-green-900), var(--pc-green-600));
            color: #fff; border: 0; border-radius: 12px; padding: .72rem 1.15rem;
            font-weight: 700; box-shadow: 0 10px 24px rgba(6,78,59,.18);
        }
        .btn-pc:hover { color: #fff; transform: translateY(-1px); }
        .btn-outline-pc {
            color: var(--pc-green-900); border: 1px solid rgba(6,78,59,.22);
            background: #fff; border-radius: 12px; padding: .72rem 1.15rem; font-weight: 700;
        }
        .btn-outline-pc:hover { color: var(--pc-green-900); background: #f1f8f4; border-color: var(--pc-green-600); }

        /* PERBAIKAN UTAMA HERO BANNER AGAR TEK TIDAK TERTUTUP ELEMENT */
        .hero {
            position: relative;
            min-height: 750px;
            display: flex;
            align-items: center;
            padding: 100px 0;
            background: 
                radial-gradient(circle at 80% 20%, rgba(24,183,201,.12), transparent 32%),
                radial-gradient(circle at 10% 80%, rgba(201,162,39,.12), transparent 30%),
                linear-gradient(135deg, #fbfdfc 0%, #f2f8f5 100%);
            overflow: hidden;
        }
        .hero::before {
            content: ""; position: absolute; inset: 0; opacity: .5;
            background-image: linear-gradient(rgba(6,78,59,.035) 1px, transparent 1px),
                            linear-gradient(90deg, rgba(6,78,59,.035) 1px, transparent 1px);
            background-size: 42px 42px;
            pointer-events: none;
        }
        .hero-orbit {
            position: absolute; width: 560px; height: 560px; border: 1px solid rgba(6,78,59,.10);
            border-radius: 50%; right: -100px; top: 50%; transform: translateY(-50%);
            pointer-events: none;
            z-index: 1;
        }
        .hero-orbit::before, .hero-orbit::after {
            content: ""; position: absolute; border: 1px solid rgba(201,162,39,.14); border-radius: 50%;
            inset: 55px; transform: rotate(35deg);
        }
        .hero-orbit::after { inset: 110px; transform: rotate(-35deg); border-color: rgba(24,183,201,.13); }

        .eyebrow {
            display: inline-flex; align-items: center; gap: .5rem; padding: .45rem .75rem;
            border-radius: 999px; background: #eaf6f0; border: 1px solid #d4eadf;
            color: var(--pc-green-900); font-size: .72rem; font-weight: 800; letter-spacing: .05em;
            text-transform: uppercase;
        }
        .hero h1 {
            font-size: clamp(2.35rem, 4.5vw, 4.2rem); line-height: 1.15; letter-spacing: -.035em;
            font-weight: 800; color: #103b2e;
        }
        .hero h1 .accent {
            background: linear-gradient(90deg, var(--pc-green-900), var(--pc-green-600), var(--pc-cyan));
            -webkit-background-clip: text; background-clip: text; color: transparent;
        }
        .hero-copy { max-width: 650px; color: #586b64; font-size: 1.03rem; line-height: 1.85; }

        .hero-panel {
            position: relative; background: rgba(255,255,255,.85); border: 1px solid rgba(6,78,59,.12);
            border-radius: 28px; padding: 22px; box-shadow: 0 30px 80px rgba(7,56,42,.12);
            backdrop-filter: blur(16px);
            z-index: 2; /* Memastikan panel logo berada di atas orbit */
        }
        .hero-logo {
            width: 100%; max-width: 460px; display: block; margin: auto; border-radius: 24px;
            box-shadow: 0 20px 50px rgba(6,78,59,.14);
        }
        .signal {
            display: flex; gap: 10px; align-items: center; font-size: .72rem; color: #65766f; font-weight: 600;
        }
        .signal-dot { width: 9px; height: 9px; border-radius: 50%; background: var(--pc-green-500); box-shadow: 0 0 0 5px rgba(16,166,106,.10); }

        .section { padding: 100px 0; }
        .section-soft { background: var(--pc-bg); }
        .section-title { font-weight: 800; letter-spacing: -.035em; color: #123c2f; }
        .section-lead { color: var(--pc-muted); line-height: 1.8; }

        .tech-line {
            height: 3px; width: 58px; border-radius: 999px;
            background: linear-gradient(90deg, var(--pc-gold), var(--pc-green-600), var(--pc-cyan));
        }

        .service-card {
            height: 100%; padding: 30px; border: 1px solid var(--pc-border); border-radius: 22px;
            background: #fff; position: relative; overflow: hidden;
            transition: .25s ease; box-shadow: 0 8px 28px rgba(10,55,41,.05);
        }
        .service-card:hover { transform: translateY(-5px); border-color: #bcd9ca; box-shadow: 0 18px 45px rgba(10,55,41,.10); }
        .service-icon {
            width: 56px; height: 56px; border-radius: 16px; display: grid; place-items: center;
            font-size: 1.25rem; margin-bottom: 22px;
        }
        .icon-green { color: var(--pc-green-900); background: #eaf6f0; border: 1px solid #cfe9dc; }
        .icon-gold { color: #896b0b; background: #fbf5dc; border: 1px solid #efe1a7; }
        .icon-cyan { color: #087889; background: #e7f8fa; border: 1px solid #c9edf1; }
        .icon-danger {
            color: #b42318;
            background: #fef0ef;
            border: 1px solid #f9d5d2;
        }
        .service-card h3 { font-size: 1.05rem; font-weight: 800; color: #183e32; }
        .service-card p { font-size: .88rem; line-height: 1.75; color: #6a7b74; }
        .service-list { list-style: none; padding: 0; margin: 22px 0 0; }
        .service-list li { display: flex; gap: 10px; margin: 10px 0; color: #566861; font-size: .82rem; }
        .service-list i { color: var(--pc-green-600); margin-top: 3px; }

        .feature-wrap {
            border: 1px solid var(--pc-border); background: #fff; border-radius: 26px;
            box-shadow: 0 14px 50px rgba(8,62,45,.07); overflow: hidden;
        }
        .feature { padding: 30px; border-bottom: 1px solid #edf2ef; }
        .feature:last-child { border-bottom: 0; }
        .feature-number {
            width: 40px; height: 40px; border-radius: 12px; background: var(--pc-green-900);
            color: #fff; display: grid; place-items: center; font-weight: 800; font-size: .8rem; flex: 0 0 auto;
        }
        .feature h4 { font-size: 1rem; font-weight: 800; margin: 0; color: #173c30; }
        .feature p { margin: .4rem 0 0; color: #6b7b75; font-size: .84rem; line-height: 1.7; }

        .workflow { position: relative; }
        .workflow::before {
            content: ""; position: absolute; left: 30px; right: 30px; top: 30px; height: 1px;
            background: linear-gradient(90deg, var(--pc-gold), var(--pc-green-600), var(--pc-cyan));
            opacity: .35;
        }
        .step { position: relative; z-index: 1; text-align: center; }
        .step-no {
            width: 60px; height: 60px; border-radius: 18px; margin: 0 auto 18px;
            display: grid; place-items: center; background: #fff; border: 1px solid #cfe0d8;
            box-shadow: 0 10px 25px rgba(8,62,45,.08); font-weight: 800; color: var(--pc-green-900);
        }
        .step h5 { font-size: .92rem; font-weight: 800; color: #173c30; }
        .step p { font-size: .78rem; line-height: 1.65; color: #718079; }

        .tracking-box {
            border-radius: 28px; background: linear-gradient(135deg,#073e2e,#0b6950);
            color: #fff; box-shadow: 0 25px 70px rgba(4,63,46,.2); overflow: hidden; position: relative;
        }
        .tracking-box::after {
            content: ""; position: absolute; width: 360px; height: 360px; border: 1px solid rgba(255,255,255,.10);
            border-radius: 50%; right: -100px; top: -170px;
        }
        .tracking-input { border: 0; border-radius: 12px 0 0 12px!important; padding: .95rem 1rem; }
        .tracking-btn { border-radius: 0 12px 12px 0!important; background: var(--pc-gold); color: #17220f; font-weight: 800; border: 0; padding: 0 1.2rem; }

        .role-card {
            background: #fff; border: 1px solid var(--pc-border); border-radius: 18px; padding: 22px; height: 100%;
        }
        .role-card i { color: var(--pc-green-600); font-size: 1.2rem; margin-bottom: 14px; }
        .role-card h5 { font-size: .9rem; font-weight: 800; }
        .role-card p { font-size: .77rem; line-height: 1.7; color: #708079; margin: 0; }

        .faq .accordion-item { border: 1px solid var(--pc-border); border-radius: 15px!important; overflow: hidden; margin-bottom: 12px; }
        .faq .accordion-button { font-weight: 700; color: #173c30; background: #fff; box-shadow: none; font-size: .9rem; }
        .faq .accordion-button:not(.collapsed) { color: var(--pc-green-900); background: #f4faf7; }
        .faq .accordion-body { color: #697972; font-size: .82rem; line-height: 1.8; }

        footer { background: #052e22; color: #d8e7e0; }
        footer .footer-brand { color: #fff; font-weight: 800; font-size: 1.15rem; }
        footer p, footer li { color: #a8bdb4; font-size: .78rem; line-height: 1.8; }
        footer a { color: #b9ccc5; }
        footer a:hover { color: #fff; }
        .footer-line { border-color: rgba(255,255,255,.1)!important; }

        @media(max-width: 991px){
            .hero { min-height: auto; padding: 80px 0; text-align: center; }
            .hero-copy { margin-left: auto; margin-right: auto; }
            .hero .d-flex.flex-wrap { justify-content: center; }
            .hero-orbit { display: none; } /* Sembunyikan orbit di layar kecil agar teks tidak tertutup */
            .workflow::before { display: none; }
        }
        @media(max-width: 575px){
            .section { padding: 72px 0; }
            .hero h1 { font-size: 2.1rem; }
            .hero-panel { padding: 14px; }
        }
    </style>

<style id="ultra-high-visual-layer">
:root{
    --pc-green-950:#022d20;
    --pc-green-900:#064e3b;
    --pc-green-800:#075e45;
    --pc-green-700:#087a50;
    --pc-green-600:#0a8f5b;
    --pc-green-500:#10a66a;
    --pc-gold:#c9a227;
    --pc-gold-light:#e4c75a;
    --pc-cyan:#18b7c9;
    --pc-bg:#f4f9f7;
    --pc-text:#17332a;
    --pc-muted:#64756e;
    --pc-border:#d6e6df;
}

body{
    background:
      radial-gradient(circle at 8% 8%,rgba(16,166,106,.045),transparent 26%),
      radial-gradient(circle at 92% 12%,rgba(24,183,201,.055),transparent 25%),
      #fff;
}

/* precision utility grid */
.navbar{
    background:rgba(255,255,255,.88)!important;
    backdrop-filter:blur(22px) saturate(180%);
    -webkit-backdrop-filter:blur(22px) saturate(180%);
    border-bottom:1px solid rgba(6,78,59,.10);
    box-shadow:0 8px 30px rgba(4,63,46,.045);
}
.navbar:after{
    content:"";
    position:absolute;left:0;right:0;bottom:-1px;height:1px;
    background:linear-gradient(90deg,transparent,rgba(16,166,106,.55),rgba(24,183,201,.45),transparent);
}

.brand-word{
    letter-spacing:-.055em;
}
.navbar-brand img{
    border-radius:16px;
    box-shadow:0 8px 22px rgba(6,78,59,.14),0 0 0 1px rgba(255,255,255,.9);
}

.btn-pc{
    position:relative;
    overflow:hidden;
    border-radius:13px;
    background:linear-gradient(135deg,#064e3b 0%,#087a50 58%,#10a66a 100%);
    box-shadow:0 12px 30px rgba(6,78,59,.20),inset 0 1px 0 rgba(255,255,255,.18);
    transition:transform .25s ease,box-shadow .25s ease;
}
.btn-pc:before{
    content:"";
    position:absolute;inset:0;
    background:linear-gradient(110deg,transparent 25%,rgba(255,255,255,.24) 48%,transparent 70%);
    transform:translateX(-120%);
    transition:transform .7s ease;
}
.btn-pc:hover{
    transform:translateY(-2px);
    box-shadow:0 18px 38px rgba(6,78,59,.25);
}
.btn-pc:hover:before{transform:translateX(120%);}

.btn-outline-pc{
    border-color:rgba(6,78,59,.20);
    box-shadow:0 7px 20px rgba(6,78,59,.045),inset 0 1px 0 #fff;
    transition:.25s ease;
}
.btn-outline-pc:hover{
    transform:translateY(-2px);
    box-shadow:0 12px 25px rgba(6,78,59,.10);
}

/* Hero: clean white, advanced glass + holographic geometry */
.hero{
    min-height:780px;
    background:
      radial-gradient(ellipse at 77% 28%,rgba(24,183,201,.16),transparent 24%),
      radial-gradient(ellipse at 85% 72%,rgba(16,166,106,.13),transparent 30%),
      radial-gradient(ellipse at 13% 78%,rgba(201,162,39,.10),transparent 25%),
      linear-gradient(135deg,#ffffff 0%,#f5faf8 55%,#edf8f5 100%);
}
.hero:before{
    opacity:.58;
    background-image:
      linear-gradient(rgba(6,78,59,.035) 1px,transparent 1px),
      linear-gradient(90deg,rgba(6,78,59,.035) 1px,transparent 1px);
    background-size:34px 34px;
    mask-image:linear-gradient(to bottom,black,transparent 88%);
}
.hero:after{
    content:"";
    position:absolute;
    width:620px;height:620px;
    right:-130px;top:35px;
    border-radius:50%;
    background:conic-gradient(from 15deg,
      transparent 0 8%,rgba(16,166,106,.12) 9% 10%,transparent 11% 29%,
      rgba(24,183,201,.10) 30% 31%,transparent 32% 62%,
      rgba(201,162,39,.10) 63% 64%,transparent 65%);
    filter:blur(.2px);
    pointer-events:none;
    animation:ultraSpin 28s linear infinite;
}
@keyframes  ultraSpin{to{transform:rotate(360deg)}}

.hero-orbit{
    width:650px;height:650px;
    right:-195px;top:52px;
    border:1px solid rgba(6,78,59,.12);
    box-shadow:0 0 0 20px rgba(16,166,106,.012),0 0 70px rgba(24,183,201,.07);
    animation:ultraFloat 9s ease-in-out infinite;
}
.hero-orbit:before,.hero-orbit:after{
    border-color:rgba(16,166,106,.15);
}
.hero-orbit:after{border-color:rgba(24,183,201,.16);}
@keyframes  ultraFloat{
    0%,100%{transform:translate3d(0,0,0) rotate(0deg)}
    50%{transform:translate3d(0,-12px,0) rotate(2deg)}
}

.eyebrow{
    position:relative;
    background:rgba(234,246,240,.72);
    backdrop-filter:blur(10px);
    border-color:rgba(16,166,106,.18);
    box-shadow:0 8px 25px rgba(6,78,59,.07),inset 0 1px 0 rgba(255,255,255,.8);
}
.eyebrow:before{
    content:"";
    width:6px;height:6px;border-radius:50%;
    background:#10a66a;
    box-shadow:0 0 0 5px rgba(16,166,106,.09),0 0 16px rgba(16,166,106,.45);
}
.hero h1 {
    font-size:clamp(2.35rem,5vw,4.6rem);line-height:1.05;letter-spacing:-.055em;
    font-weight:800;color:#103b2e;
}
.hero h1 .accent{
    background:linear-gradient(90deg,var(--pc-green-900),var(--pc-green-600),var(--pc-cyan));
    animation:gradientFlow 7s ease infinite;
    -webkit-background-clip:text;background-clip:text;color:transparent;
}
@keyframes  gradientFlow{
    0%,100%{background-position:0% 50%}
    50%{background-position:100% 50%}
}
.hero-copy{
    font-size:1.05rem;
    color:#566a62;
}

.hero-panel{
    padding:16px;
    border-radius:32px;
    background:
      linear-gradient(145deg,rgba(255,255,255,.84),rgba(244,251,248,.58));
    border:1px solid rgba(255,255,255,.95);
    box-shadow:
      0 35px 100px rgba(5,66,48,.13),
      0 8px 30px rgba(5,66,48,.07),
      inset 0 1px 0 rgba(255,255,255,.95);
    backdrop-filter:blur(25px) saturate(160%);
    -webkit-backdrop-filter:blur(25px) saturate(160%);
    transform:perspective(1200px) rotateY(-2deg);
}
.hero-panel:before{
    content:"";
    position:absolute;inset:0;border-radius:32px;
    background:
      linear-gradient(115deg,rgba(255,255,255,.6),transparent 30%),
      radial-gradient(circle at 85% 15%,rgba(24,183,201,.12),transparent 25%);
    pointer-events:none;
}
.hero-logo{
    border-radius:25px;
    box-shadow:0 24px 65px rgba(6,78,59,.17);
    position:relative;
}
.signal{
    padding:7px 10px;
    border-radius:10px;
    background:rgba(255,255,255,.68);
    border:1px solid rgba(6,78,59,.07);
    box-shadow:0 7px 18px rgba(6,78,59,.04);
}

/* section architecture */
.section{padding:112px 0;}
.section-soft{
    position:relative;
    background:
      radial-gradient(circle at 90% 10%,rgba(24,183,201,.05),transparent 28%),
      linear-gradient(180deg,#f7fbf9,#f2f8f5);
}
.section-soft:before{
    content:"";
    position:absolute;left:0;right:0;top:0;height:1px;
    background:linear-gradient(90deg,transparent,#d7ebe2,transparent);
}
.section-title{
    letter-spacing:-.045em;
    font-size:clamp(1.8rem,3vw,2.7rem);
}
.tech-line{
    width:76px;height:3px;
    box-shadow:0 0 14px rgba(24,183,201,.22);
}

/* cards become precision glass modules */
.service-card,.role-card,.feature-wrap,.faq .accordion-item{
    border-color:rgba(6,78,59,.11);
    box-shadow:
      0 10px 35px rgba(8,62,45,.045),
      0 1px 0 rgba(255,255,255,.95) inset;
}
.service-card{
    border-radius:24px;
    background:
      linear-gradient(145deg,rgba(255,255,255,.98),rgba(247,252,250,.92));
    transition:transform .35s cubic-bezier(.2,.8,.2,1),box-shadow .35s ease,border-color .35s ease;
}
.service-card:before{
    content:"";
    position:absolute;left:0;right:0;top:0;height:2px;
    background:linear-gradient(90deg,transparent,#10a66a,#18b7c9,transparent);
    opacity:.0;
    transition:.35s ease;
}
.service-card:hover{
    transform:translateY(-9px);
    border-color:rgba(16,166,106,.25);
    box-shadow:0 25px 60px rgba(8,62,45,.11),0 0 0 1px rgba(16,166,106,.035);
}
.service-card:hover:before{opacity:1;}
.service-icon{
    box-shadow:0 10px 24px rgba(6,78,59,.07),inset 0 1px 0 rgba(255,255,255,.8);
}

.feature-wrap{
    border-radius:30px;
    background:rgba(255,255,255,.82);
    backdrop-filter:blur(14px);
    overflow:hidden;
}
.feature{
    padding:32px;
    transition:.25s ease;
}
.feature:hover{
    background:linear-gradient(90deg,rgba(234,246,240,.42),rgba(255,255,255,0));
}
.feature-number{
    box-shadow:0 10px 22px rgba(6,78,59,.16);
}

.workflow{
    padding:10px 0;
}
.workflow:before{
    top:73px;
    height:2px;
    background:linear-gradient(90deg,transparent,var(--pc-gold),var(--pc-green-500),var(--pc-cyan),transparent);
    opacity:.45;
    box-shadow:0 0 15px rgba(16,166,106,.13);
}
.step-no{
    width:70px;height:70px;border-radius:20px;
    border:1px solid rgba(16,166,106,.20);
    background:linear-gradient(145deg,#fff,#eef8f4);
    box-shadow:0 15px 32px rgba(8,62,45,.10),inset 0 1px 0 #fff;
    position:relative;
}
.step-no:after{
    content:"";
    position:absolute;inset:-5px;border-radius:24px;
    border:1px solid rgba(24,183,201,.10);
}

.tracking-box{
    border-radius:32px;
    background:
      radial-gradient(circle at 88% 12%,rgba(24,183,201,.22),transparent 25%),
      radial-gradient(circle at 8% 90%,rgba(201,162,39,.15),transparent 25%),
      linear-gradient(135deg,#043c2c,#087452 58%,#096f58);
    box-shadow:0 30px 85px rgba(4,63,46,.22),inset 0 1px 0 rgba(255,255,255,.10);
}
.tracking-box:before{
    content:"";
    position:absolute;inset:0;
    background-image:
      linear-gradient(rgba(255,255,255,.035) 1px,transparent 1px),
      linear-gradient(90deg,rgba(255,255,255,.035) 1px,transparent 1px);
    background-size:32px 32px;
    mask-image:linear-gradient(to bottom,black,transparent);
}
.tracking-box:after{
    width:500px;height:500px;
    border-color:rgba(255,255,255,.10);
    box-shadow:0 0 60px rgba(24,183,201,.07);
}
.tracking-input{
    box-shadow:0 8px 25px rgba(0,0,0,.10);
}
.tracking-btn{
    background:linear-gradient(135deg,#c9a227,#e4c75a);
    box-shadow:0 8px 22px rgba(201,162,39,.22);
}

.role-card{
    border-radius:22px;
    background:linear-gradient(145deg,#fff,#f8fbfa);
    transition:.3s ease;
}
.role-card:hover{
    transform:translateY(-5px);
    border-color:rgba(16,166,106,.22);
    box-shadow:0 18px 42px rgba(8,62,45,.09);
}

.faq .accordion-item{
    border-radius:18px!important;
    transition:.25s ease;
}
.faq .accordion-item:focus-within,
.faq .accordion-item:hover{
    border-color:rgba(16,166,106,.20);
    box-shadow:0 12px 30px rgba(8,62,45,.07);
}
.faq .accordion-button{
    padding:1.15rem 1.25rem;
}

footer{
    position:relative;
    background:
      radial-gradient(circle at 85% 0%,rgba(24,183,201,.10),transparent 28%),
      linear-gradient(135deg,#032b20,#052e22);
}
footer:before{
    content:"";
    position:absolute;left:0;right:0;top:0;height:1px;
    background:linear-gradient(90deg,transparent,rgba(201,162,39,.6),rgba(24,183,201,.5),transparent);
}

/* subtle high-end motion */
.service-card,.role-card,.feature,.step-no,.hero-panel,.tracking-box{
    will-change:transform;
}

@media(max-width:991px){
    .hero{min-height:auto;padding:100px 0 90px;}
    .hero-panel{transform:none;margin-top:25px;}
    .hero:after{right:-300px;opacity:.65;}
}
@media(max-width:575px){
    .section{padding:78px 0;}
    .hero h1{font-size:2.55rem;}
    .hero-panel{padding:12px;border-radius:24px;}
    .hero-panel:before{border-radius:24px;}
}
@media(prefers-reduced-motion:reduce){
    *,*:before,*:after{animation:none!important;transition:none!important;scroll-behavior:auto!important;}
}
</style>

<style id="ultra-hitech-precision-layer">
/* === Precision HUD refinement pass: monospace data language + hairline corner ticks === */

.eyebrow,
.text-uppercase.fw-bold.small,
.brand-sub,
.signal,
.tracking-input,
.tracking-btn,
.step-no,
.feature-number,
.metric-labelish{
    font-family:'JetBrains Mono',monospace;
}
.text-uppercase.fw-bold.small{
    letter-spacing:.16em;
    position:relative;
    padding-left:16px;
}
.text-uppercase.fw-bold.small:before{
    content:"";
    position:absolute;left:0;top:50%;
    width:9px;height:1px;
    background:currentColor;
    opacity:.55;
}
.text-center .text-uppercase.fw-bold.small{
    padding-left:0;
}
.text-center .text-uppercase.fw-bold.small:before{
    display:none;
}

/* real pulse, not a static ring */
.eyebrow:before{
    animation:eyebrowPulse 2.2s ease-in-out infinite;
}
@keyframes  eyebrowPulse{
    0%,100%{box-shadow:0 0 0 5px rgba(16,166,106,.09),0 0 16px rgba(16,166,106,.45);}
    50%{box-shadow:0 0 0 8px rgba(16,166,106,.05),0 0 22px rgba(16,166,106,.7);}
}

/* hairline HUD corner ticks -- reusable on any card-like block */
.hero-panel,
.service-card,
.role-card,
.feature-wrap,
.tracking-box{
    position:relative;
}
.hero-panel:after,
.service-card:after,
.role-card:after,
.feature-wrap:after,
.tracking-box:before{
    content:"";
    position:absolute;
    width:18px;height:18px;
    border-top:2px solid rgba(16,166,106,.35);
    border-left:2px solid rgba(16,166,106,.35);
    top:10px;left:10px;
    border-radius:6px 0 0 0;
    pointer-events:none;
    opacity:.9;
}
.tracking-box:before{
    border-color:rgba(228,199,90,.55);
}
.service-card:hover:after,
.role-card:hover:after{
    border-color:rgba(24,183,201,.55);
}

/* fine dot-grid wash on soft sections for a data-surface feel */
.section-soft{
    background-image:
      radial-gradient(circle at 90% 10%,rgba(24,183,201,.05),transparent 28%),
      radial-gradient(rgba(6,78,59,.09) 1px,transparent 1px),
      linear-gradient(180deg,#f7fbf9,#f2f8f5);
    background-size:auto,22px 22px,auto;
}

/* scanning sweep across the hero panel, echoing the orbiting ring motif */
.hero-panel{ overflow:hidden; }
.hero-panel .scan-sweep{
    position:absolute;left:0;right:0;top:0;height:2px;
    background:linear-gradient(90deg,transparent,rgba(24,183,201,.9),transparent);
    box-shadow:0 0 16px rgba(24,183,201,.6);
    animation:panelScan 4.5s linear infinite;
    pointer-events:none;
}
@keyframes  panelScan{
    0%{top:0;opacity:0;}
    8%{opacity:1;}
    92%{opacity:1;}
    100%{top:100%;opacity:0;}
}

/* tighten rhythm slightly for a cleaner, more disciplined grid */
.section-title{ margin-bottom:.6rem; }
.section-lead{ line-height:1.85; }
.hero-copy{ line-height:1.9; }

/* crisper, more technical numerals on step/feature markers */
.step-no,.feature-number{ font-weight:700; letter-spacing:-.02em; }

/* thin precision rule under nav, slightly stronger */
.navbar:after{
    height:2px;
}

@media(prefers-reduced-motion:reduce){
    .eyebrow:before,.hero-panel .scan-sweep{animation:none!important;}
}
</style>

</head>


<body>

<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container py-2">
        <a class="navbar-brand d-flex align-items-center gap-3" href="#beranda">
            <img src="data:image/jpeg;base64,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" alt="Logo pendisconnect.id">
            <div>
                <div class="brand-word">pendis<span>connect</span>.id</div>
                <div class="brand-sub">DIREKTORAT JENDERAL PENDIDIKAN ISLAM</div>
            </div>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <i class="fa-solid fa-bars text-success"></i>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                <li class="nav-item"><a class="nav-link px-3" href="#beranda">Beranda</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="#layanan">Layanan</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="#proses">Proses</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="#tracking">Pelacakan</a></li>
                <li class="nav-item ms-lg-2 mt-2 mt-lg-0"><a class="btn btn-pc" href="/login"><i class="fa-solid fa-right-to-bracket me-2"></i>Masuk Sistem</a></li>
            </ul>
        </div>
    </div>
</nav>

<main>

<section id="beranda" class="hero">
    <div class="hero-orbit"></div>
    <div class="container position-relative" style="z-index:2;">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <div class="eyebrow mb-4">
                    <i class="fa-solid fa-landmark"></i>
                    Direktorat Jenderal Pendidikan Islam
                </div>

                <h1 class="mb-4">
                    Layanan digital yang
                    <span class="accent">terstruktur, terlacak, dan terdokumentasi.</span>
                </h1>

                <p class="hero-copy mb-4">
                    <strong>pendisconnect.id</strong> merupakan platform digital untuk mendukung pengelolaan
                    pengajuan layanan dan proses kerja di lingkungan Direktorat Jenderal Pendidikan Islam,
                    dengan alur yang mengikuti jenis layanan dan SOP yang ditetapkan.
                </p>

                <div class="d-flex flex-wrap gap-3 mb-4">
                    <a href="#layanan" class="btn btn-pc">
                        <i class="fa-solid fa-layer-group me-2"></i>Lihat Layanan
                    </a>
                    <a href="#tracking" class="btn btn-outline-pc">
                        <i class="fa-solid fa-magnifying-glass me-2"></i>Lacak Pengajuan
                    </a>
                </div>

                <div class="d-flex flex-wrap gap-4">
                    <div class="signal"><span class="signal-dot"></span>Pengelolaan pengajuan</div>
                    <div class="signal"><span class="signal-dot"></span>Pelacakan proses</div>
                    <div class="signal"><span class="signal-dot"></span>Audit trail aktivitas</div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="hero-panel">
                    <div class="scan-sweep"></div>
                    <img class="hero-logo" src="data:image/jpeg;base64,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" alt="Konsep identitas pendisconnect.id">
                    <div class="row g-2 mt-3">
                        <div class="col-6">
                            <div class="p-3 rounded-4" style="background:#f3f8f5;">
                                <div class="small text-muted mb-1">Fokus</div>
                                <strong style="font-size:.8rem;color:#15533f;">Layanan & workflow</strong>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 rounded-4" style="background:#f9f6e9;">
                                <div class="small text-muted mb-1">Dokumen</div>
                                <strong style="font-size:.8rem;color:#725b0b;">Terarsip & terdokumentasi</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="layanan" class="section">
    <div class="container">
        <div class="text-center mx-auto mb-5" style="max-width:760px;">
            <div class="text-uppercase fw-bold small mb-2" style="color:var(--pc-green-600);letter-spacing:.12em;">Layanan Pendis Connect</div>
            <h2 class="section-title display-6 mb-3">Pengajuan mengikuti layanan dan SOP yang ditetapkan</h2>
            <div class="tech-line mx-auto mb-3"></div>
            <p class="section-lead mb-0">
                Platform menyediakan ruang pengelolaan pengajuan, dokumen, proses, dan tindak lanjut
                sesuai jenis layanan yang tersedia di dalam sistem.
            </p>
        </div>

        <div class="row g-4">
            <div class="col-lg-3">
                <div class="service-card">
                    <div class="service-icon icon-green"><i class="fa-solid fa-sitemap"></i></div>
                    <h3>Organisasi & Tata Laksana</h3>
                    <p>
                        Pengelolaan usulan yang berkaitan dengan proses organisasi dan tata laksana sesuai
                        SOP yang ditetapkan.
                    </p>
                    <ul class="service-list">
                        <li><i class="fa-solid fa-check"></i><span>Usulan perubahan Ortaker PTKIN</span></li>
                        <li><i class="fa-solid fa-check"></i><span>Verifikasi dan asesmen usulan</span></li>
                        <li><i class="fa-solid fa-check"></i><span>Dokumentasi hasil proses</span></li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-3">
                <div class="service-card">
                    <div class="service-icon icon-gold"><i class="fa-solid fa-user-gear"></i></div>
                    <h3>Kepegawaian</h3>
                    <p>
                        Pengelolaan pengajuan kepegawaian berdasarkan jenis jabatan dan SOP yang berlaku,
                        termasuk proses verifikasi dan validasi berkas.
                    </p>
                    <ul class="service-list">
                        <li><i class="fa-solid fa-check"></i><span>Mutasi jabatan fungsional</span></li>
                        <li><i class="fa-solid fa-check"></i><span>Verifikasi dan validasi berkas</span></li>
                        <li><i class="fa-solid fa-check"></i><span>Rekomendasi dan dokumentasi</span></li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-3">
                <div class="service-card">
                    <div class="service-icon icon-cyan"><i class="fa-solid fa-file-signature"></i></div>
                    <h3>Kerja Sama</h3>
                    <p>
                        Pengelolaan proses penyusunan dan telaah dokumen kerja sama, dengan tahapan
                        pemeriksaan, persetujuan, serta dokumentasi.
                    </p>
                    <ul class="service-list">
                        <li><i class="fa-solid fa-check"></i><span>Nota Kesepahaman (MoU)</span></li>
                        <li><i class="fa-solid fa-check"></i><span>Perjanjian Kerja Sama</span></li>
                        <li><i class="fa-solid fa-check"></i><span>Telaah substansi</span></li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-3">
                <div class="service-card">
                    <div class="service-icon icon-danger"><i class="fa-solid fa-scale-balanced"></i></div>
                    <h3>Layanan Hukum</h3>
                    <p>
                        Pengelolaan proses layanan hukum, penanganan aduan, serta fasilitasi konsultasi sesuai dengan SOP yang ditetapkan.
                    </p>
                    <ul class="service-list">
                        <li><i class="fa-solid fa-check"></i><span>Pengelolaan Surat Keputusan</span></li>
                        <li><i class="fa-solid fa-check"></i><span>Surat Pengantar</span></li>
                        <li><i class="fa-solid fa-check"></i><span>Konsultasi Advokasi dan Layanan Hukum</span></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="fitur" class="section section-soft">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-5">
                <div class="text-uppercase fw-bold small mb-2" style="color:var(--pc-green-600);letter-spacing:.12em;">Sistem Terintegrasi</div>
                <h2 class="section-title display-6 mb-3">Satu alur untuk pengajuan, proses, dan pemantauan</h2>
                <div class="tech-line mb-4"></div>
                <p class="section-lead">
                    Setiap pengajuan dapat dikelola melalui tahapan yang ditentukan, dengan status proses,
                    penugasan, SLA, dokumen, dan aktivitas yang tercatat dalam sistem.
                </p>
            </div>
            <div class="col-lg-7">
                <div class="feature-wrap">
                    <div class="feature d-flex gap-3">
                        <div class="feature-number">01</div>
                        <div>
                            <h4>Pengajuan layanan</h4>
                            <p>Pengguna membuat dan mengelola pengajuan sesuai layanan yang tersedia serta melengkapi dokumen pendukung.</p>
                        </div>
                    </div>
                    <div class="feature d-flex gap-3">
                        <div class="feature-number">02</div>
                        <div>
                            <h4>Workflow berbasis SOP</h4>
                            <p>Proses bergerak mengikuti langkah kerja dan aktor yang ditetapkan pada SOP layanan.</p>
                        </div>
                    </div>
                    <div class="feature d-flex gap-3">
                        <div class="feature-number">03</div>
                        <div>
                            <h4>Penugasan & SLA</h4>
                            <p>Assignment dan waktu proses dapat dikelola serta dipantau sesuai waktu baku pada langkah SOP.</p>
                        </div>
                    </div>
                    <div class="feature d-flex gap-3">
                        <div class="feature-number">04</div>
                        <div>
                            <h4>Audit trail & dokumentasi</h4>
                            <p>Aktivitas pengguna dan perjalanan proses dicatat untuk mendukung penelusuran dan dokumentasi pengajuan.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="proses" class="section">
    <div class="container">
        <div class="text-center mx-auto mb-5" style="max-width:760px;">
            <div class="text-uppercase fw-bold small mb-2" style="color:var(--pc-green-600);letter-spacing:.12em;">Alur Proses</div>
            <h2 class="section-title display-6 mb-3">Pengajuan diproses secara bertahap</h2>
            <div class="tech-line mx-auto mb-3"></div>
            <p class="section-lead mb-0">
                Tahapan aktual mengikuti master SOP dan dapat berbeda menurut jenis layanan.
                Tampilan berikut menggambarkan pola umum pengelolaan pengajuan.
            </p>
        </div>

        <div class="row g-4 workflow">
            <div class="col-lg-3">
                <div class="step">
                    <div class="step-no"><i class="fa-solid fa-file-circle-plus"></i></div>
                    <h5>Pengajuan</h5>
                    <p>Pengajuan dibuat dan dilengkapi dengan data serta dokumen yang dipersyaratkan.</p>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="step">
                    <div class="step-no"><i class="fa-solid fa-list-check"></i></div>
                    <h5>Pemeriksaan</h5>
                    <p>Dokumen dan substansi diproses oleh pihak yang ditugaskan sesuai langkah SOP.</p>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="step">
                    <div class="step-no"><i class="fa-solid fa-code-branch"></i></div>
                    <h5>Reviu & Persetujuan</h5>
                    <p>Langkah reviu, pemeriksaan, persetujuan, atau pengembalian mengikuti workflow layanan.</p>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="step">
                    <div class="step-no"><i class="fa-solid fa-box-archive"></i></div>
                    <h5>Penyelesaian & Dokumentasi</h5>
                    <p>Output proses didokumentasikan sesuai ketentuan SOP dan status pengajuan diperbarui.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="tracking" class="section section-soft">
    <div class="container">
        <div class="tracking-box p-4 p-lg-5">
            <div class="row align-items-center g-4 position-relative" style="z-index:2;">
                <div class="col-lg-6">
                    <div class="small text-uppercase fw-bold mb-2" style="color:#e8d276;letter-spacing:.12em;">Pelacakan Pengajuan</div>
                    <h2 class="fw-bold mb-3">Pantau status pengajuan Anda</h2>
                    <p class="mb-0" style="color:#c8ddd5;line-height:1.8;font-size:.88rem;">
                        Gunakan nomor tracking yang diberikan sistem atau judul pengajuan untuk menelusuri status dan perjalanan
                        pengajuan sesuai data yang tersedia.
                    </p>
                </div>
                <div class="col-lg-6">
                    <form id="trackingForm" novalidate>
                        <div class="input-group input-group-lg">
                            <input
                                id="trackingNumber"
                                name="query"
                                class="form-control tracking-input"
                                placeholder="Nomor tracking/Judul Pengajuan"
                                aria-label="Nomor tracking"
                                autocomplete="off"
                                required
                            >
                            <button id="trackingSubmit" class="tracking-btn" type="submit">
                                <i class="fa-solid fa-magnifying-glass me-2"></i>Lacak
                            </button>
                        </div>
                        <div id="trackMessage" class="small mt-3" style="color:#c8ddd5;" role="status" aria-live="polite"></div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="peran" class="section">
    <div class="container">
        <div class="text-center mx-auto mb-5" style="max-width:760px;">
            <div class="text-uppercase fw-bold small mb-2" style="color:var(--pc-green-600);letter-spacing:.12em;">Peran Pengguna</div>
            <h2 class="section-title display-6 mb-3">Setiap peran bekerja sesuai kewenangannya</h2>
            <div class="tech-line mx-auto mb-3"></div>
            <p class="section-lead mb-0">
                Sistem menggunakan pembagian peran untuk mendukung pengelolaan pengajuan, reviu,
                verifikasi, persetujuan, dan administrasi sistem.
            </p>
        </div>

        <div class="row g-3">
            <div class="col-md-6 col-lg-4"><div class="role-card"><i class="fa-solid fa-user-pen d-block"></i><h5>Operator Unit</h5><p>Membuat dan mengelola pengajuan pada unit kerja.</p></div></div>
            <div class="col-md-6 col-lg-4"><div class="role-card"><i class="fa-solid fa-magnifying-glass-chart d-block"></i><h5>Reviewer Unit Teknis</h5><p>Melakukan reviu substansi sesuai penugasan.</p></div></div>
            <div class="col-md-6 col-lg-4"><div class="role-card"><i class="fa-solid fa-clipboard-check d-block"></i><h5>Verifikator</h5><p>Memproses tahapan verifikasi sesuai workflow layanan.</p></div></div>
            <div class="col-md-6 col-lg-4"><div class="role-card"><i class="fa-solid fa-user-tie d-block"></i><h5>Pimpinan</h5><p>Melakukan persetujuan pada tahapan yang memerlukan approval.</p></div></div>
            <div class="col-md-6 col-lg-4"><div class="role-card"><i class="fa-solid fa-user-gear d-block"></i><h5>Admin</h5><p>Mengelola pengguna dan konfigurasi sistem sesuai kewenangan.</p></div></div>
            <div class="col-md-6 col-lg-4"><div class="role-card"><i class="fa-solid fa-shield-halved d-block"></i><h5>Audit Trail</h5><p>Aktivitas pengguna tercatat sebagai bagian dari penelusuran proses.</p></div></div>
        </div>
    </div>
</section>

<section id="faq" class="section section-soft faq">
    <div class="container" style="max-width:900px;">
        <div class="text-center mb-5">
            <div class="text-uppercase fw-bold small mb-2" style="color:var(--pc-green-600);letter-spacing:.12em;">Informasi</div>
            <h2 class="section-title display-6 mb-3">Pertanyaan yang sering muncul</h2>
            <div class="tech-line mx-auto"></div>
        </div>

        <div class="accordion" id="faqAccordion">
            <div class="accordion-item">
                <h2 class="accordion-header"><button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">Apa fungsi pendisconnect.id?</button></h2>
                <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">Pendis Connect digunakan untuk mendukung pengelolaan pengajuan layanan, proses workflow, dokumen, penugasan, SLA, pemantauan status, dan pencatatan aktivitas sesuai konfigurasi sistem dan SOP.</div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">Apakah setiap layanan memiliki alur yang sama?</button></h2>
                <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">Tidak. Tahapan dan aktivitas mengikuti master SOP untuk jenis layanan yang dipilih. Karena itu, alur dapat berbeda antar layanan.</div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">Apakah proses pengajuan dapat dilacak?</button></h2>
                <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">Sistem menyediakan pemantauan status dan perjalanan pengajuan berdasarkan data proses yang tercatat di dalam sistem.</div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">Bagaimana dengan waktu penyelesaian?</button></h2>
                <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">Waktu proses mengikuti waktu baku pada langkah SOP yang terkait dan dikelola melalui mekanisme SLA pada sistem. Tidak semua layanan memiliki durasi yang sama.</div>
                </div>
            </div>
        </div>
    </div>
</section>

</main>

<footer class="pt-5 pb-4">
    <div class="container">
        <div class="row g-4 pb-4 border-bottom footer-line">
            <div class="col-lg-5">
                <div class="footer-brand mb-2">pendisconnect.id</div>
                <p class="mb-0">
                    Platform digital untuk mendukung pengelolaan pengajuan layanan dan proses kerja
                    di lingkungan Direktorat Jenderal Pendidikan Islam.
                </p>
            </div>
            <div class="col-6 col-lg-2">
                <div class="text-white fw-bold small mb-3">Navigasi</div>
                <ul class="list-unstyled mb-0">
                    <li><a href="#layanan">Layanan</a></li>
                    <li><a href="#proses">Proses</a></li>
                    <li><a href="#tracking">Pelacakan</a></li>
                    <li><a href="#faq">FAQ</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-2">
                <div class="text-white fw-bold small mb-3">Sistem</div>
                <ul class="list-unstyled mb-0">
                    <li><a href="#fitur">Fitur</a></li>
                    <li><a href="#peran">Peran</a></li>
                    <li><a href="/login">Masuk Sistem</a></li>
                </ul>
            </div>
            <div class="col-lg-3">
                <div class="text-white fw-bold small mb-3">Identitas</div>
                <p class="mb-0">
                    Direktorat Jenderal Pendidikan Islam<br>
                    Kementerian Agama Republik Indonesia
                </p>
            </div>
        </div>
        <div class="pt-4 d-flex flex-column flex-md-row justify-content-between gap-2">
            <p class="mb-0">© 2026 pendisconnect.id. Seluruh hak dilindungi.</p>
            <p class="mb-0">Platform digital Direktorat Jenderal Pendidikan Islam</p>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('trackingForm');
    const input = document.getElementById('trackingNumber');
    const button = document.getElementById('trackingSubmit');
    const message = document.getElementById('trackMessage');

    if (!form || !input || !button || !message) return;

    form.addEventListener('submit', function (event) {
        event.preventDefault();

        const trackingNumber = input.value.trim();

        message.textContent = '';
        message.classList.remove('text-warning', 'text-danger');

        if (!trackingNumber) {
            message.textContent = 'Masukkan nomor tracking terlebih dahulu.';
            message.classList.add('text-warning');
            input.focus();
            return;
        }

        // Handler tracking: kirim nomor tracking ke endpoint aplikasi.
        // Endpoint dapat diubah sesuai route backend Pendis Connect.
        const trackingUrl = '/tracking?query=' + encodeURIComponent(trackingNumber);

        button.disabled = true;
        button.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-2"></i>Memproses...';

        window.location.href = trackingUrl;
    });
});
</script>
</body>
</html><?php /**PATH C:\xampp\htdocs\pendis\pendis\machine\resources\views/landing-page.blade.php ENDPATH**/ ?>