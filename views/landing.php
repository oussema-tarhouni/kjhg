<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;800&family=Instrument+Sans:wght@400;600;700&display=swap" rel="stylesheet">
<style>
.page-root{--bg:#0e0d0a;--bg2:#171510;--bg3:#1f1c15;--line:rgba(245,238,220,.14);--white:#f6f1e4;--gray:#cfc8b6;--gold:#dcaa43;--gold-light:#f0cf85;--green-light:#dcaa43;
--display:'Bricolage Grotesque','Arial Black',sans-serif;--body:'Instrument Sans','Helvetica Neue',Arial,sans-serif;
margin:0;background:var(--bg);color:var(--white);font:400 16px/1.65 var(--body);overflow-x:clip}
html{scroll-behavior:smooth}
.page-root *{box-sizing:border-box}
.page-root img,.page-root video{max-width:100%}
.page-root svg{width:1.2em;height:1.2em;flex:none}
.page-root a{color:inherit}
.page-root h1,.page-root h2,.page-root h3,.page-root h4{font-family:var(--display);color:var(--white);line-height:1.08;margin:0 0 .5em;letter-spacing:-.02em}
.page-root h1{font-size:clamp(2.6rem,7vw,5rem);font-weight:800}
.page-root h2{font-size:clamp(1.9rem,4vw,2.8rem);font-weight:800}
.page-root h3{font-size:1.25rem;font-weight:600}
.page-root p{margin:0 0 1em;color:var(--gray);max-width:62ch}
.page-root .wrap{max-width:1120px;margin:0 auto;padding:0 24px}
.page-root section{padding:88px 0}
.page-root .eyebrow{display:inline-block;padding:6px 14px;margin-bottom:16px;border:1px solid rgba(220,170,67,.4);border-radius:999px;background:rgba(220,170,67,.1);color:var(--gold-light);font-weight:600;font-size:.85rem;line-height:1.3}
.page-root .section-head{text-align:center;margin-bottom:48px}
.page-root .section-head p{margin-inline:auto}
.page-root .btn{display:inline-block;padding:13px 28px;border-radius:999px;font-weight:700;text-decoration:none;border:1px solid transparent;cursor:pointer;white-space:nowrap;transition:background .2s,color .2s}
.page-root .btn--gold{background:var(--gold);color:#1a1405}
.page-root .btn--gold:hover{background:var(--gold-light)}
.page-root .btn--ghost{background:transparent;color:var(--white);border-color:rgba(246,241,228,.4)}
.page-root .btn--ghost:hover{background:rgba(246,241,228,.1)}
.page-root /* navbar: gradient that blends into the video,.page-root solid after scrolling */
.nav{position:fixed;top:0;left:0;right:0;z-index:60;border:0!important;box-shadow:none!important;background:linear-gradient(180deg,rgba(14,13,10,.7),rgba(14,13,10,0));transition:background .3s}
.page-root .nav.is-solid{background:rgba(14,13,10,.9);backdrop-filter:blur(10px);border-bottom:1px solid var(--line)!important}
.page-root .nav__row{display:flex;align-items:center;justify-content:space-between;gap:16px;height:72px}
.page-root .nav__brand{flex:none;text-decoration:none;font:800 1.5rem var(--display);color:var(--gold)}
.page-root .nav__brand img{width:auto;height:25px;max-width:none;display:block}
.page-root .nav__links{display:flex;gap:28px}
.page-root .nav__links a{text-decoration:none;color:var(--white);opacity:.85;font-weight:600}
.page-root .nav__links a:hover{opacity:1;color:var(--gold-light)}
.page-root .nav__actions{display:flex;align-items:center;gap:10px}
.page-root .nav__burger{display:none;background:none;border:0;color:var(--white);cursor:pointer}
.page-root .nav__burger-icon span{display:block;width:22px;height:2px;background:currentColor;margin:5px 0}
.page-root #mobile-menu{background:rgba(14,13,10,.96)}
.page-root /* hero (centered,.page-root video behind) */
.hero{position:relative;min-height:100vh;display:flex;align-items:center;justify-content:center;text-align:center;overflow:hidden;padding:120px 0 96px;background:linear-gradient(135deg,#2a2210,#0e0d0a 65%)}
.page-root .hero__bg,.page-root .hero__scrim{position:absolute;inset:0}
.page-root .hero__bg video{position:absolute;inset:0;width:100%;height:100%;object-fit:cover}
.page-root .hero__bg-blur{filter:blur(24px);opacity:.5}
.page-root .hero__bg-fg{opacity:.75}
.page-root .hero__scrim{background:linear-gradient(180deg,rgba(14,13,10,.6) 0%,rgba(14,13,10,.4) 45%,rgba(14,13,10,.92) 100%)}
.page-root .hero .wrap{width:100%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;}
.page-root .hero__content{position:relative;z-index:1}
.page-root .hero__eyebrow{display:flex;justify-content:center;align-items:center;gap:14px;margin-bottom:18px}
.page-root .hero__eyebrow .eyebrow{margin:0}
.page-root .hero h1{margin-inline:auto;max-width:18ch; text-align: center;}
.page-root .hero h1 span{color:var(--gold-light);-webkit-text-fill-color:initial;background:none; text-align: center;}
.page-root .lead{font-size:1.2rem;margin-inline:auto;max-width:56ch;color:var(--white);opacity:.9}
.page-root .hero__ctas{display:flex;justify-content:center;gap:12px;flex-wrap:wrap;margin-top:28px}
.page-root .hero__scroll{position:absolute;bottom:22px;left:0;right:0;text-align:center;z-index:1;color:var(--gray);font-size:.8rem}
.page-root .barbell{display:flex;align-items:center;gap:3px}
.page-root .barbell--center{justify-content:center;margin-bottom:20px}
.page-root .plate{width:10px;height:34px;background:var(--gold);border-radius:3px}
.page-root .plate.small{height:22px;background:var(--gold-light)}
.page-root /* stats */
.stats{background:var(--bg2);border-block:1px solid var(--line);padding:44px 0}
.page-root .stats__row{display:grid!important;grid-template-columns:repeat(3,1fr);max-width:900px;margin:0 auto;gap:0!important;text-align:center}
.page-root .stat{text-align:center;padding:8px 20px}
.page-root .stat::before,.page-root .stat::after{content:none!important}
.page-root .stat+.stat{border-inline-start:1px solid var(--line)}
.page-root .stat__num{font:800 clamp(2rem,4vw,2.8rem)/1.1 var(--display);color:var(--gold)!important}
.page-root .stat__label{color:var(--gray);margin-top:4px}
@media (max-width:640px){.page-root .stats__row{grid-template-columns:1fr}
.page-root .stat+.stat{border-inline-start:0;border-top:1px solid var(--line);margin-top:14px;padding-top:22px}}
.page-root /* about */
.about__grid{display:grid;gap:56px;grid-template-columns:minmax(0,5fr) minmax(0,6fr);align-items:center}
.page-root .about__media{position:relative}
.page-root .about__media img{display:block;width:100%;height:auto;aspect-ratio:4/5;max-height:600px;object-fit:cover;border-radius:24px;border:1px solid var(--line);background:linear-gradient(135deg,#2a2210,#171510)}
.page-root .about__badge{position:absolute;bottom:20px;inset-inline-start:20px;display:flex;align-items:center;gap:12px;padding:12px 18px;border-radius:16px;background:rgba(14,13,10,.85);backdrop-filter:blur(8px);border:1px solid rgba(220,170,67,.5);color:var(--white)}
.page-root .about__badge svg{width:26px;height:26px;color:var(--gold)}
.page-root .about__badge div{display:flex;flex-direction:column;line-height:1.3}
.page-root .about__badge b{color:var(--gold-light);font-family:var(--display)}
.page-root .about__badge span{font-size:.85rem;color:var(--gray)}
.page-root .about__pillars{display:grid;gap:14px;margin-top:28px}
.page-root .pillar{display:grid;grid-template-columns:48px 1fr;column-gap:16px;align-items:center;padding:16px 18px;background:var(--bg2);border:1px solid var(--line);border-radius:16px}
.page-root .pillar svg{grid-row:1/3;width:48px;height:48px;padding:12px;border-radius:12px;background:rgba(220,170,67,.12);color:var(--gold)}
.page-root .pillar b{grid-column:2;color:var(--white);display:block}
.page-root .pillar span{grid-column:2;color:var(--gray);font-size:.95rem}
.page-root .about>.wrap:not(.about__grid){text-align:center}
.page-root .about__team{max-width:1120px;margin:24px auto 0!important;padding:0 24px!important;background:none!important;border:0!important;box-shadow:none!important;border-radius:0!important}
.page-root .team__grid{display:flex!important;flex-wrap:wrap;justify-content:center;gap:28px 24px!important;background:none!important}
.page-root .team-card{width:190px;padding:0!important;background:none!important;border:0!important;border-radius:0!important;text-align:center;transform:none!important}
.page-root .team-card img{display:block;width:100%;aspect-ratio:1/1;object-fit:cover;object-position:center top;border-radius:20px;margin:0 0 12px;border:1px solid var(--line);background:linear-gradient(135deg,#2a2210,#171510)}
.page-root .team-card b{display:block;color:var(--white)}
.page-root .team-card span{display:block;font-size:.85rem;color:var(--gold-light);opacity:1;margin-top:2px}
.page-root /* programs */
.programs__grid{display:grid;gap:24px;grid-template-columns:repeat(auto-fit,minmax(260px,1fr))}
.page-root .card{background:var(--bg2);border:1px solid var(--line);border-radius:20px;overflow:hidden}
.page-root .card__media img,.page-root .card__media video{display:block;width:100%;aspect-ratio:16/10;object-fit:cover;background:linear-gradient(135deg,#2a2210,#171510)}
.page-root .card__body{padding:24px}
.page-root .card__tag{display:inline-block;color:var(--gold-light);font-weight:600;font-size:.85rem;margin-bottom:8px}
.page-root /* plans */
.plans{background:var(--bg2)}
.page-root .plans__tabs{display:flex;justify-content:center;gap:8px;margin-bottom:32px}
.page-root .plans__tab{font:600 1rem var(--body);color:var(--gray);background:transparent;border:1px solid var(--line);border-radius:999px;padding:10px 24px;cursor:pointer}
.page-root .plans__tab.is-active{background:var(--gold);color:#1a1405;border-color:var(--gold)}
.page-root .plans__panel{display:none}
.page-root .plans__panel.is-active{display:block}
.page-root .price-grid{display:grid;gap:20px;grid-template-columns:repeat(auto-fit,minmax(300px,1fr))}
.page-root .price-block{background:var(--bg);border:1px solid var(--line);border-radius:18px;padding:24px}
.page-root .price-block h3{margin-bottom:14px}
.page-root .price-table{width:100%;border-collapse:collapse}
.page-root .price-table td{padding:10px 0;border-top:1px solid var(--line);color:var(--white)}
.page-root .price-table td:last-child{text-align:end;font-weight:700;color:var(--gold);white-space:nowrap;padding-inline-start:12px}
.page-root .price-note{font-size:.82rem;margin:14px 0 0;color:var(--gray)}
.page-root /* banner */
.banner{position:relative;padding:120px 0;text-align:center;background:linear-gradient(135deg,#2a2210,#0e0d0a)}
.page-root .banner__bg{position:absolute;inset:0}
.page-root .banner__bg img{width:100%;height:100%;object-fit:cover;opacity:.45}
.page-root .banner__scrim{position:absolute;inset:0;background:rgba(14,13,10,.5)}
.page-root .banner__inner{position:relative;    display: flex;
    justify-content: center;
    align-items: center;
    flex-direction: column;}
.page-root .banner p{margin-inline:auto;color:var(--white);opacity:.9}
.page-root /* locations (large map) */
.loc__grid{max-width:1120px!important;margin:0 auto!important;grid-template-columns:1fr!important;display:block!important}
.page-root .loc{display:grid;grid-template-columns:minmax(0,1.7fr) minmax(0,1fr);max-width:none;background:var(--bg2);border:1px solid var(--line);border-radius:24px;overflow:hidden}
.page-root .loc__media{position:relative;min-height:520px;height:auto;margin:0}
.page-root .loc__media iframe{position:absolute;inset:0;width:100%!important;height:100%!important;border:0;display:block}
.page-root .loc__pin{display:none}
.page-root .loc__body{padding:40px;display:flex;flex-direction:column;justify-content:center}
.page-root .loc__hours{margin:0 0 16px}
.page-root .loc__hours span{display:block;font-size:.8rem;color:var(--gray)}
.page-root .loc__hours div{color:var(--white);font-weight:600}
.page-root .loc__link{display:inline-flex;align-items:center;gap:6px;color:var(--gold);font-weight:700;text-decoration:none}
.page-root .loc__link:hover{color:var(--gold-light)}
.page-root .loc__socials{display:flex;gap:10px;margin-top:22px}
.page-root .soc{display:inline-flex;align-items:center;justify-content:center;width:44px;height:44px;border:1px solid var(--line);border-radius:50%;color:var(--white)}
.page-root .soc svg{width:20px;height:20px}
.page-root .soc--wa{color:#4ade80}
.page-root .soc:hover{border-color:var(--gold)}
@media (max-width:860px){.page-root .loc{grid-template-columns:1fr}
.page-root .loc__media{min-height:380px}
.page-root .loc__body{padding:28px}}
.page-root /* cta + footer */
.cta{text-align:center;padding:100px 24px;background:linear-gradient(180deg,var(--bg),#1d1809)}
.page-root .cta p{margin-inline:auto}
.page-root footer{border-top:1px solid var(--line);padding:60px 0 28px}
.page-root .foot__grid{display:grid;gap:36px;grid-template-columns:1.4fr 1fr 1fr 1fr}
.page-root .foot__brand{margin-bottom:12px}
.page-root .foot__col h4{font-size:1rem;margin-bottom:14px}
.page-root .foot__col a,.page-root .foot__col p{display:block;color:var(--gray);text-decoration:none;margin:0 0 8px}
.page-root .foot__col a:hover{color:var(--gold-light)}
.page-root .foot__bottom{display:flex;justify-content:space-between;flex-wrap:wrap;gap:8px;margin-top:40px;padding-top:24px;border-top:1px solid var(--line);color:var(--gray);font-size:.9rem}
@media (max-width:900px){.page-root .foot__grid{grid-template-columns:1fr 1fr}}
@media (max-width:860px){.page-root .about__grid{grid-template-columns:1fr;gap:36px}}
@media (max-width:760px){.page-root .nav__links{display:none}
.page-root .nav__burger{display:block}
.page-root .nav__actions .btn--ghost{display:none}
.page-root .nav__row{height:64px}
.page-root .nav__actions{gap:8px}
.page-root .nav__actions .btn{padding:9px 16px;font-size:.9rem}
.page-root section{padding:64px 0}}
[dir=rtl] .page-root .hero__scrim{background:linear-gradient(180deg,rgba(14,13,10,.6) 0%,rgba(14,13,10,.4) 45%,rgba(14,13,10,.92) 100%)}
[dir=rtl] .page-root .loc__link svg{transform:scaleX(-1)}
.page-root .about>.wrap:not(.about__grid) h2{margin-bottom:32px}

/* ---- round 4: left alignment, scroll hint, pillars, socials, directions link ---- */
.page-root .hero{text-align:start}
.page-root .hero__eyebrow{justify-content:flex-start}
.page-root .hero h1{margin-inline:0}
.page-root .lead{margin-inline:0}
.page-root .hero__ctas{justify-content:flex-start}
.page-root .hero__scrim{background:linear-gradient(90deg,rgba(14,13,10,.85) 0%,rgba(14,13,10,.35) 70%,rgba(14,13,10,.2) 100%),linear-gradient(180deg,rgba(14,13,10,.5) 0%,rgba(14,13,10,0) 40%,rgba(14,13,10,.9) 100%)}
[dir=rtl] .page-root .hero__scrim{background:linear-gradient(270deg,rgba(14,13,10,.85) 0%,rgba(14,13,10,.35) 70%,rgba(14,13,10,.2) 100%),linear-gradient(180deg,rgba(14,13,10,.5) 0%,rgba(14,13,10,0) 40%,rgba(14,13,10,.9) 100%)}
.page-root .hero__scroll{left:auto;right:auto;inset-inline-end:max(24px,calc((100% - 1120px)/2 + 24px));bottom:28px;text-align:end;display:flex;align-items:center;gap:10px}
.page-root .hero__scroll::after{content:"";width:1px;height:36px;background:var(--gold);display:block}
.page-root .section-head,.page-root .about>.wrap:not(.about__grid){text-align:start}
.page-root .section-head p{margin-inline:0}
.page-root .plans__tabs{justify-content:flex-start}
.page-root .about__pillars{grid-template-columns:repeat(auto-fit,minmax(150px,1fr))}
.page-root .pillar{display:block;padding:20px}
.page-root .pillar svg{display:block;width:48px;height:48px;margin:0 0 14px}
.page-root .pillar b{display:block;margin-bottom:4px}
.page-root .pillar span{display:block}
.page-root .loc__socials{display:flex;gap:12px}
.page-root .soc{display:inline-flex!important;align-items:center;justify-content:center;flex:none;width:46px!important;height:46px!important;min-width:46px;padding:0!important;border-radius:50%!important;border:1px solid var(--line);background:rgba(246,241,228,.05);overflow:hidden}
.page-root .soc svg{width:20px!important;height:20px!important}
.page-root .soc:hover{border-color:var(--gold);background:rgba(220,170,67,.15)}
.page-root .loc__link{align-self:flex-start;display:inline-flex;align-items:center;gap:8px;padding:11px 20px;border:1px solid var(--gold);border-radius:999px;color:var(--gold);font-weight:700;text-decoration:underline;text-underline-offset:4px;transition:background .2s,color .2s}
.page-root .loc__link svg{transition:transform .2s}
.page-root .loc__link:hover{background:var(--gold);color:#1a1405}
.page-root .loc__link:hover svg{transform:translate(3px,-3px)}
[dir=rtl] .page-root .loc__link:hover svg{transform:scaleX(-1) translate(3px,-3px)}
@media (max-width:640px){.page-root .hero__scroll{display:none}}
</style>
<div class="page-root">
<nav class="nav" id="nav">
  <div class="wrap nav__row">
    <a class="nav__brand" href="#top">
      <img src="<?= BASE ?>/assets/logo.svg" alt="EOS" height="25" style="display:block;">
    </a>
    <div class="nav__links">
      <a href="#about">À propos</a>
      <a href="#programs">Programmes</a>
      <a href="#plans">Forfaits</a>
      <a href="#locations">Salles</a>
      <a href="#membership">Adhésion</a>
    </div>
    <div class="nav__actions">
      <a href="<?= url('login') ?>" class="btn btn--ghost">Connexion</a>
      <a href="<?= url('signup') ?>" class="btn btn--gold">Rejoindre</a>
      <button class="nav__burger" id="nav-burger" aria-label="Menu">
        <span class="nav__burger-icon"><span></span><span></span><span></span></span>
      </button>
    </div>
  </div>
  <div id="mobile-menu" style="display:none;">
    <div class="wrap" style="display:flex; flex-direction:column; gap:2px; padding-top:16px;">
      <a href="#about" style="padding:12px 0; border-top:1px solid var(--line); color:var(--gray); font-weight:600;">À propos</a>
      <a href="#programs" style="padding:12px 0; border-top:1px solid var(--line); color:var(--gray); font-weight:600;">Programmes</a>
      <a href="#plans" style="padding:12px 0; border-top:1px solid var(--line); color:var(--gray); font-weight:600;">Forfaits</a>
      <a href="#locations" style="padding:12px 0; border-top:1px solid var(--line); color:var(--gray); font-weight:600;">Salles</a>
      <a href="#membership" style="padding:12px 0; border-top:1px solid var(--line); color:var(--gray); font-weight:600;">Adhésion</a>
      <a href="<?= url('login') ?>" style="padding:12px 0; border-top:1px solid var(--line); color:var(--white); font-weight:700;">Connexion</a>
    </div>
  </div>
</nav>

<div id="top" class="hero">
  <div class="hero__bg">
    <video class="hero__bg-blur" src="<?= BASE ?>/assets/hero.mp4" autoplay muted loop playsinline></video>
    <video class="hero__bg-fg" src="<?= BASE ?>/assets/hero.mp4" autoplay muted loop playsinline></video>
  </div>
  <div class="hero__scrim"></div>
  <div class="wrap hero__content">
    <div class="hero__eyebrow">
      <div class="barbell barbell--left"><div class="plate small"></div><div class="plate"></div></div>
      <span class="eyebrow">Force · Pilates · Communauté</span>
    </div>
    <h1>Entraîne-toi comme si<br>chaque effort <span>comptait</span></h1>
    <p class="lead" style="text-align:center;">Poids libres, studio de pilates reformer et cours collectifs sous un même toit — avec un accueil qui se souvient de votre nom. Ouvert tôt, ouvert tard, trois étages près de chez vous.</p>
    <div class="hero__ctas">
      <a href="<?= url('signup') ?>" class="btn btn--gold">Rejoindre</a>
      <a href="#locations" class="btn btn--ghost">Localisation</a>
    </div>
</div>
</div>

<div class="stats">
  <div class="wrap">
    <div class="stats__row" style="display:flex;justify-content:center;flex-wrap:wrap;gap:24px 64px;text-align:center;">
      <div class="stat"><div class="stat__num">50+</div><div class="stat__label">Membres actifs</div></div>
      <div class="stat"><div class="stat__num">15+</div><div class="stat__label">Cours par semaine</div></div>
      <div class="stat"><div class="stat__num">8a–10p</div><div class="stat__label">Horaires quotidiens</div></div>
    </div>
  </div>
</div>

<section class="about" id="about">
  <div class="wrap about__grid">
    <div class="about__media">
      <img src="<?= BASE ?>/assets/gym/pilates-1.jpg" alt="Instructor coaching a member through a lift" />
      <div class="about__badge">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2l2.4 6.9L21 11l-6.6 2.1L12 20l-2.4-6.9L3 11l6.6-2.1z"/></svg>
        <div><b>Depuis 2025</b><span>Propriété locale, toujours coachée</span></div>
      </div>
    </div>
    <div class="about__text">
      <div class="eyebrow">À propos</div>
      <h2 class="display" style="font-size:clamp(30px,4vw,44px); margin-top:12px;">Une salle construite par des gens qui s'entraînent vraiment ici</h2>
      <p>EOS a commencé comme un seul plateau de musculation et une conviction tenace : une salle doit appartenir à ses membres, pas l'inverse. Dix ans plus tard, rien n'a changé — les mêmes coachs qui ont conçu les programmes sont toujours là à corriger vos mouvements.</p>
      <p>Nous avons réuni trois espaces sous un même toit : un vrai plateau de poids libres et machines, un studio de pilates reformer où les instructeurs surveillent chaque répétition, et un planning de cours que les gens suivent vraiment. Peu importe la porte que vous franchissez, quelqu'un connaît votre nom et vos objectifs.</p>
      <div class="about__pillars">
        <div class="pillar">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6.5 6.5 17.5 17.5M4 4l3 3M20 20l-3-3M2 8l2-2M22 16l-2 2M8 2l-2 2M16 22l2-2"/></svg>
          <b>Plateau Musculation</b><span>Poids libres &amp; machines, zéro attente.</span>
        </div>
        <div class="pillar">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 3v18M3 12h18"/></svg>
          <b>Studio Pilates</b><span>Reformer &amp; tapis, petits groupes.</span>
        </div>
        <div class="pillar">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 9h18M8 20v-4M16 20v-4"/></svg>
          <b>Salle de cours collectifs</b><span>Une salle dédiée aux cours collectifs.</span>
        </div>
      </div>
    </div>
  </div>

  <div class="wrap" style="margin-top:64px; margin-bottom:12px;">
    <div class="eyebrow">L'équipe</div>
    <h2 class="display" style="font-size:clamp(24px,3vw,32px); margin-top:12px;">Administration &amp; Coachs</h2>
  </div>
  <div class="about__team">
    <div class="team__grid" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,200px));justify-content:center;gap:24px;">
      <div class="team-card"><img src="<?= BASE ?>/assets/team/ameni.jpeg" alt="Ameni" /><b>Ameni</b><span>Coach</span></div>
      <div class="team-card"><img src="<?= BASE ?>/assets/team/ameur.jpeg" alt="Ameur" /><b>Ameur</b><span>Coach</span></div>
      <div class="team-card"><img src="<?= BASE ?>/assets/team/Mouhamed.jpeg" alt="Mouhamed" /><b>Mouhamed</b><span>Coach</span></div>
      <div class="team-card"><img src="<?= BASE ?>/assets/team/fedi.jpeg" alt="Fedi" /><b>Fedi</b><span>Coach</span></div>
      <div class="team-card"><img src="<?= BASE ?>/assets/team/nourane.jpeg" alt="Nourane" /><b>Nourane</b><span>Coach</span></div>
      <div class="team-card"><img src="<?= BASE ?>/assets/team/rami.jpeg" alt="Rami" /><b>Rami</b><span>Coach</span></div>
      <div class="team-card"><img src="<?= BASE ?>/assets/team/sourour.jpeg" alt="Sourour" /><b>Sourour</b><span>Coach</span></div>
      <div class="team-card"><img src="<?= BASE ?>/assets/team/ranim.jpeg" alt="Ranim" /><b>Ranim</b><span>Coach</span></div>
      <div class="team-card"><img src="<?= BASE ?>/assets/team/samia.jpeg" alt="Samia" /><b>Samia</b><span>Coach</span></div>
    </div>
  </div>
</section>

<section class="programs" id="programs">
  <div class="wrap">
    <div class="section-head">
      <div class="eyebrow">Programmes</div>
      <h2>Entraîne-toi à ta façon</h2>
      <p>Trois étages, un seul abonnement. Passez de l'un à l'autre selon votre entraînement.</p>
    </div>
    <div class="programs__grid">
      <div class="card">
        <div class="card__media"><video src="<?= BASE ?>/assets/1.mp4" aria-label="Strength training floor with free weights" autoplay muted loop playsinline preload="metadata"></video></div>
        <div class="card__body">
          <div class="card__tag">Force</div>
          <h3>Musculation &amp; Préparation physique</h3>
          <p>Un plateau complet de poids libres, machines guidées et plateformes pour lever sérieusement — avec programmation si vous le souhaitez.</p>
        </div>
      </div>
      <div class="card">
        <div class="card__media"><video src="<?= BASE ?>/assets/2.mp4" aria-label="Reformer pilates class in session" autoplay muted loop playsinline preload="metadata"></video></div>
        <div class="card__body">
          <div class="card__tag">Pilates</div>
          <h3>Reformer &amp; Pilates Tapis</h3>
          <p>Petits groupes encadrés par des instructeurs qui surveillent chaque mouvement — reformer, tapis, et tout le reste.</p>
        </div>
      </div>
      <div class="card">
        <div class="card__media"><video src="<?= BASE ?>/assets/3.mp4" aria-label="Group fitness class" autoplay muted loop playsinline preload="metadata"></video></div>
        <div class="card__body">
          <div class="card__tag">Cours collectifs</div>
          <h3>HIIT, Cycle &amp; Plus</h3>
          <p>Plus de 15 cours par semaine sur tous les étages. Réservez votre place sur l'app avant qu'elle ne soit complète.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="plans" id="plans">
  <div class="wrap">
    <div class="section-head">
      <div class="eyebrow">Forfaits</div>
      <h2>Des tarifs faits pour vous faire bouger</h2>
      <p>Musculation, pilates, ou les deux — choisissez votre voie. Tarifs promo affichés quand disponibles.</p>
    </div>
    <div class="plans__tabs">
      <button class="plans__tab is-active" data-tab="musc" data-action="switchPlan" data-arg="musc" onclick="__page.__run(event)">Musculation</button>
      <button class="plans__tab" data-tab="pilates" data-action="switchPlan" data-arg="pilates" onclick="__page.__run(event)">Pilates</button>
    </div>

    <div class="plans__panel is-active" id="panel-musc">
      <div class="price-grid">
        <div class="price-block">
          <h3>Musculation + Cours</h3>
          <table class="price-table">
            <tr><td>1 mois</td><td>110 DT</td></tr>
            <tr><td>2 mois</td><td>180 DT</td></tr>
            <tr><td>3 mois</td><td>250 DT</td></tr>
            <tr><td>6 mois</td><td>450 DT</td></tr>
            <tr><td>12 mois</td><td>750 DT</td></tr>
          </table>
        </div>
        <div class="price-block">
          <h3>Musculation + Cours + Pilates</h3>
          <table class="price-table">
            <tr><td>1 mois + cours + 8 R</td><td>360 DT</td></tr>
            <tr><td>2 mois + cours + 16 R</td><td>640 DT</td></tr>
            <tr><td>3 mois + cours + 24 R</td><td>800 DT</td></tr>
            <tr><td>6 mois + cours + 48 R</td><td>1530 DT</td></tr>
          </table>
          <p class="price-note">R = Reformer   P = Privé (Cadillac, Wunda Chair, Barrel, Tower)</p>
        </div>
        <div class="price-block">
          <h3>Coaching privé</h3>
          <table class="price-table">
            <tr><td>1 séance</td><td>30 DT</td></tr>
            <tr><td>8 séances</td><td>200 DT</td></tr>
            <tr><td>16 séances</td><td>320 DT</td></tr>
          </table>
        </div>
        <div class="price-block">
          <h3>Musculation à la séance</h3>
          <table class="price-table">
            <tr><td>1 séance</td><td>10 DT</td></tr>
            <tr><td>1 séance de cours</td><td>20 DT</td></tr>
          </table>
        </div>
      </div>
    </div>

    <div class="plans__panel" id="panel-pilates">
      <div class="price-grid">
        <div class="price-block">
          <h3>Essentiel — Reformer</h3>
          <table class="price-table">
            <tr><td>8 R · 30 jours</td><td>260 DT</td></tr>
            <tr><td>12 R · 45 jours</td><td>360 DT</td></tr>
            <tr><td>24 R · 90 jours</td><td>550 DT</td></tr>
            <tr><td>48 R · 180 jours</td><td>1050 DT</td></tr>
          </table>
        </div>
        <div class="price-block">
          <h3>Premium — Reformer + Privé</h3>
          <table class="price-table">
            <tr><td>5R + 3P · 30 jours</td><td>290 DT</td></tr>
            <tr><td>7R + 5P · 45 jours</td><td>420 DT</td></tr>
            <tr><td>16R + 8P · 90 jours</td><td>750 DT</td></tr>
            <tr><td>38R + 10P · 180 jours</td><td>1300 DT</td></tr>
          </table>
          <p class="price-note">R = Reformer   P = Privé (Cadillac, Wunda Chair, Barrel, Tower)</p>
        </div>
        <div class="price-block">
          <h3>Intégral — Pilates + Musculation</h3>
          <table class="price-table">
            <tr><td>1 mois · Musculation + 8 R</td><td>320 DT</td></tr>
            <tr><td>3 mois · Musculation + 24 R</td><td>700 DT</td></tr>
            <tr><td>6 mois · Musculation + 48 R</td><td>1350 DT</td></tr>
            <tr><td>12 mois · Musculation + 100 R</td><td>2650 DT</td></tr>
          </table>
        </div>
        <div class="price-block">
          <h3>Balance — Pilates + Cours</h3>
          <table class="price-table">
            <tr><td>1 mois · 8 R</td><td>300 DT</td></tr>
            <tr><td>2 mois · 16 R</td><td>560 DT</td></tr>
            <tr><td>3 mois · 24 R</td><td>670 DT</td></tr>
            <tr><td>6 mois · 48 R</td><td>1290 DT</td></tr>
          </table>
        </div>
        <div class="price-block">
          <h3>Super Premium — Reformer + Privé + Cours</h3>
          <table class="price-table">
            <tr><td>5R + 3P + cours</td><td>340 DT</td></tr>
            <tr><td>7R + 5P + cours</td><td>510 DT</td></tr>
            <tr><td>16R + 8P + cours</td><td>870 DT</td></tr>
            <tr><td>38R + 10P + cours</td><td>1520 DT</td></tr>
          </table>
          <p class="price-note">R = Reformer   P = Privé (Cadillac, Wunda Chair, Barrel, Tower)</p>
        </div>
        <div class="price-block">
          <h3>Pack Privé</h3>
          <table class="price-table">
            <tr><td>Pilates Reformer</td><td>35 DT</td></tr>
            <tr><td>Séance privée (toute machine)</td><td>45 DT</td></tr>
            <tr><td>8 séances privées</td><td>340 DT</td></tr>
          </table>
        </div>
      </div>
    </div>
  </div>
</section>

<div class="banner">
  <div class="banner__bg"><img src="<?= BASE ?>/assets/gym/pilates-5.jpg" alt="" /></div>
  <div class="banner__scrim"></div>
  <div class="wrap banner__inner">
    <div class="barbell barbell--center"><div class="plate small"></div><div class="plate"></div><div class="plate small"></div></div>
    <h2 style="text-align: center;">Une salle qui connaît votre nom</h2>
    <p>Cours collectifs, application réservée aux membres, et un accueil qui se souvient de vos objectifs — pas seulement de votre numéro de carte.</p>
  </div>
</div>

<section class="locations" id="locations">
  <div class="wrap">
    <div class="section-head">
      <div class="eyebrow">Salle</div>
      <h2>Trouvez-nous sur la carte</h2>
      <p>Un seul étage, ouvert tôt, ouvert tard. Passez dès que l'entraînement vous appelle.</p>
    </div>
    <div class="loc__grid" style="grid-template-columns:1fr; max-width:840px; margin:0 auto;">
      <div class="loc">
        <div class="loc__media">
          <iframe src="https://www.google.com/maps?q=Eos+gym+fitness+%26+pilates,+Bizerte&output=embed" width="100%" height="100%" style="border:0; display:block;" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
          <div class="loc__pin"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg></div>
        </div>
        <div class="loc__body">
          <h3>EOS Gym</h3>
          <p class="addr">Fitness &amp; Pilates<br>Gouvernorat de Bizerte, Tunisie</p>
          <div class="loc__hours">
            <div><span>Horaires quotidiens</span>8:00a – 10:00p</div>
          </div>
          <a class="loc__link" href="https://www.google.com/maps/place/Eos+gym+%7C+fitness+%26+pilates/@35.7609098,10.8309126,18z/data=!4m6!3m5!1s0x130213328e932abf:0x3764c48c05d7556c!8m2!3d35.7609098!4d10.8322001!16s%2Fg%2F11z22ls4df" target="_blank" rel="noopener">Itinéraire</a>
          <div class="loc__socials">
            <a href="https://wa.me/21654088881" target="_blank" rel="noopener" aria-label="WhatsApp" class="soc soc--wa">
              <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.5 2 2 6.5 2 12c0 1.8.5 3.5 1.3 5L2 22l5.2-1.3c1.4.8 3.1 1.3 4.8 1.3 5.5 0 10-4.5 10-10S17.5 2 12 2zm0 18c-1.5 0-3-.4-4.2-1.2l-.3-.2-3.1.8.8-3-.2-.3C4.4 15 4 13.5 4 12c0-4.4 3.6-8 8-8s8 3.6 8 8-3.6 8-8 8zm4.4-6c-.2-.1-1.4-.7-1.6-.8-.2-.1-.4-.1-.6.1-.2.2-.6.8-.8 1-.1.2-.3.2-.5.1-.2-.1-1-.4-2-1.2-.7-.6-1.2-1.4-1.4-1.6-.1-.2 0-.4.1-.5.1-.1.2-.3.4-.4.1-.1.2-.3.2-.4.1-.2 0-.3 0-.5-.1-.1-.6-1.4-.8-1.9-.2-.5-.4-.4-.6-.4h-.5c-.2 0-.5.1-.7.3-.2.2-.9.9-.9 2.2 0 1.3.9 2.5 1.1 2.7.1.2 1.8 2.8 4.4 3.9.6.3 1.1.4 1.5.5.6.2 1.2.2 1.6.1.5-.1 1.4-.6 1.6-1.1.2-.5.2-1 .1-1.1-.1-.1-.2-.2-.5-.3z"/></svg>
            </a>
            <a href="https://facebook.com/eosfitness" target="_blank" rel="noopener" aria-label="Facebook" class="soc">
              <svg viewBox="0 0 24 24" fill="currentColor"><path d="M22 12a10 10 0 1 0-11.6 9.9v-7H7.9V12h2.5V9.8c0-2.5 1.5-3.9 3.8-3.9 1.1 0 2.2.2 2.2.2v2.4h-1.3c-1.2 0-1.6.8-1.6 1.6V12h2.8l-.4 2.9h-2.4v7A10 10 0 0 0 22 12z"/></svg>
            </a>
            <a href="https://instagram.com/eosfitness" target="_blank" rel="noopener" aria-label="Instagram" class="soc">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<div id="membership" class="cta">
  <div class="barbell barbell--center" style="margin-bottom:22px;"><div class="plate small"></div><div class="plate"></div><div class="plate small"></div></div>
  <h2>Votre première répétition commence ici</h2>
  <p>Créez un compte gratuit et configurez votre abonnement en moins d'une minute — réservez vos cours, suivez vos séances, et gérez tout depuis l'app.</p>
  <a href="<?= url('signup') ?>" class="btn btn--gold">Rejoindre</a>
</div>

<footer>
  <div class="wrap">
    <div class="foot__grid">
      <div>
        <div class="foot__brand">
          <img src="<?= BASE ?>/assets/logo.svg" alt="EOS" height="25" style="display:block;">
        </div>
        <p style="max-width:280px; color:var(--gray); font-size:14px; line-height:1.7;">Musculation, pilates et cours collectifs sur trois étages — pensé pour ceux qui s'entraînent vraiment.</p>
      </div>
      <div class="foot__col">
        <h4>Explorer</h4>
        <a href="#about">À propos</a>
        <a href="#programs">Programmes</a>
        <a href="#locations">Salles</a>
        <a href="#membership">Adhésion</a>
      </div>
      <div class="foot__col">
        <h4>Compte</h4>
        <a href="<?= url('login') ?>">Connexion</a>
        <a href="<?= url('signup') ?>">Rejoindre</a>
        <a href="#">Planning des cours</a>
      </div>
      <div class="foot__col">
        <h4>Contact</h4>
        <p>hello.eosfitness.examplee</p>
        <p>(555) 019-2280</p>
      </div>
    </div>
    <div class="foot__bottom">
      <span>© 2026 EOS Fitness &amp; Pilates. Tous droits réservés.</span>
      <span>Monastir, Tunisia</span>
    </div>
  </div>
</footer>

</div>
<style>
.stat__num,.hero h1 span{-webkit-text-fill-color:initial;background:none}
.stats__row .stat:nth-child(odd) .stat__num{color:var(--gold)}
.stats__row .stat:nth-child(even) .stat__num{color:var(--green-light)}
.hero h1 span{color:var(--gold-light)}
.team-card{background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.08);border-radius:24px;padding:14px 14px 18px;text-align:center;transition:transform .25s,border-color .25s}
.team-card:hover{transform:translateY(-4px);border-color:var(--gold)}
.team-card img{width:100%;aspect-ratio:1/1;object-fit:cover;object-position:center top;border-radius:18px;display:block;margin:0 0 12px}
.team-card b{display:block;font-size:16px}
.team-card span{display:block;font-size:12px;opacity:.65;margin-top:2px}
.team-card:nth-child(even):hover{border-color:var(--green-light)}
</style>

<script>
/* navbar: transparent gradient over the video, solid once the page scrolls */
(function(){var n=document.getElementById('nav');if(!n)return;
function f(){n.classList.toggle('is-solid',window.scrollY>40)}f();
window.addEventListener('scroll',f,{passive:true});})();
</script>
