<!DOCTYPE html>
<html lang="fr"><head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php
  $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
  $site   = $scheme . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost');
  $base   = defined('BASE') ? rtrim(BASE, '/') : '';
  $root   = $site . $base . '/';
?>
<title>EOS Gym Monastir | Salle de sport, Musculation, Pilates &amp; Cours collectifs</title>
<meta name="description" content="EOS Gym Fitness &amp; Pilates à Monastir : salle de sport sur deux étages avec plateau de musculation, studio de Pilates sur machines (Reformer, Cadillac, Barrel) et cours collectifs. Ouvert 7j/7. Rejoignez-nous !">
<meta name="keywords" content="gym Monastir, salle de sport Monastir, fitness Monastir, musculation Monastir, pilates Monastir, pilates reformer Monastir, cours collectifs Monastir, salle de sport pour femmes Monastir, EOS Gym, EOS Fitness, abonnement salle de sport Monastir, coach sportif Monastir, gym Tunisie">
<meta name="author" content="EOS Gym Fitness &amp; Pilates">
<meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1">
<link rel="canonical" href="<?= $root ?>">
<link rel="alternate" hreflang="fr" href="<?= $root ?>">
<link rel="alternate" hreflang="x-default" href="<?= $root ?>">

<meta name="geo.region" content="TN-52">
<meta name="geo.placename" content="Monastir">
<meta name="geo.position" content="35.7609098;10.8322001">
<meta name="ICBM" content="35.7609098, 10.8322001">

<meta property="og:type" content="website">
<meta property="og:site_name" content="EOS Gym Fitness &amp; Pilates">
<meta property="og:locale" content="fr_TN">
<meta property="og:locale:alternate" content="en_US">
<meta property="og:title" content="EOS Gym Monastir | Musculation, Pilates &amp; Cours collectifs">
<meta property="og:description" content="Salle de sport à Monastir : musculation, studio de Pilates sur machines et cours collectifs variés, sur deux étages. Ouvert 7j/7.">
<meta property="og:url" content="<?= $root ?>">
<meta property="og:image" content="<?= $root ?>assets/og-image.jpg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="Plateau de musculation de EOS Gym Fitness &amp; Pilates à Monastir">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="EOS Gym Monastir | Musculation, Pilates &amp; Cours collectifs">
<meta name="twitter:description" content="Salle de sport à Monastir : musculation, Pilates sur machines et cours collectifs. Ouvert 7j/7.">
<meta name="twitter:image" content="<?= $root ?>assets/og-image.jpg">

<meta name="theme-color" content="#0e0d0a">
<link rel="icon" type="image/png" sizes="48x48" href="assets/landing/favicon-48.png">
<link rel="icon" type="image/png" sizes="512x512" href="assets/landing/icon-512.png">
<link rel="apple-touch-icon" href="assets/landing/apple-touch-icon.png">

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": ["HealthClub", "ExerciseGym"],
  "@id": "<?= $root ?>#gym",
  "name": "EOS Gym Fitness & Pilates",
  "alternateName": ["EOS Gym", "EOS Fitness"],
  "description": "Salle de sport à Monastir sur deux étages : plateau de musculation, studio de Pilates sur machines (Reformer, Cadillac, Barrel, Wunda chair) et salle de cours collectifs.",
  "url": "<?= $root ?>",
  "image": ["<?= $root ?>assets/og-image.jpg", "<?= $root ?>assets/gym/eos.png"],
  "logo": "<?= $root ?>assets/landing/icon-512.png",
  "telephone": "+21654088881",
  "foundingDate": "2026-03-28",
  "address": {
    "@type": "PostalAddress",
    "addressLocality": "Monastir",
    "addressRegion": "Gouvernorat de Monastir",
    "addressCountry": "TN"
  },
  "geo": { "@type": "GeoCoordinates", "latitude": 35.7609098, "longitude": 10.8322001 },
  "hasMap": "https://www.google.com/maps/place/Eos+gym+%7C+fitness+%26+pilates/@35.7609098,10.8309126,18z",
  "openingHoursSpecification": [
    { "@type": "OpeningHoursSpecification", "dayOfWeek": ["Monday","Tuesday","Wednesday","Thursday","Friday"], "opens": "07:00", "closes": "22:00" },
    { "@type": "OpeningHoursSpecification", "dayOfWeek": "Saturday", "opens": "08:00", "closes": "20:00" },
    { "@type": "OpeningHoursSpecification", "dayOfWeek": "Sunday", "opens": "09:00", "closes": "20:00" }
  ],
  "areaServed": { "@type": "City", "name": "Monastir" },
  "amenityFeature": [
    { "@type": "LocationFeatureSpecification", "name": "Plateau de musculation", "value": true },
    { "@type": "LocationFeatureSpecification", "name": "Studio de Pilates sur machines", "value": true },
    { "@type": "LocationFeatureSpecification", "name": "Cours collectifs", "value": true }
  ],
  "sameAs": ["https://facebook.com/eosfitness", "https://instagram.com/eosfitness", "https://wa.me/21654088881"]
}
</script>

<link rel="preload" as="image" href="assets/landing/logo.jpg">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;800&family=Instrument+Sans:wght@400;600;700&display=swap" rel="stylesheet">
<style>html,body{margin:0;background:#0e0d0a}</style>
<style>
/* New EOS landing design, scoped to .page-root */
.page-root{--bg:#0e0d0a;--bg2:#171510;--bg3:#1f1c15;--line:rgba(245,238,220,.14);--white:#f6f1e4;--gray:#cfc8b6;--gold:#dcaa43;--gold-light:#f0cf85;--green-light:#dcaa43;
--display:'Bricolage Grotesque','Arial Black',sans-serif;--body:'Instrument Sans','Helvetica Neue',Arial,sans-serif;
margin:0;background:var(--bg);color:var(--white);font:400 15px/1.65 var(--body);overflow-x:clip}
html{scroll-behavior:smooth}
.page-root *{box-sizing:border-box}
.page-root img,.page-root video{max-width:100%}
.page-root svg{width:1.2em;height:1.2em;flex:none}
.page-root a{color:inherit}
.page-root h1,.page-root h2,.page-root h3,.page-root h4{font-family:var(--display);color:var(--white);line-height:1.08;margin:0 0 .5em;letter-spacing:-.02em}
.page-root h1{font-size:clamp(1.9rem,4vw,3.1rem);font-weight:800;line-height:1.12}
.page-root h2{font-size:clamp(1.5rem,2.8vw,2.1rem);font-weight:800}
.page-root h3{font-size:1.1rem;font-weight:600}
.page-root p{margin:0 0 1em;color:var(--gray);max-width:62ch}
.page-root .wrap{max-width:1120px;margin:0 auto;padding:0 24px}
.page-root section{padding:72px 0}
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
.page-root .nav .wrap{max-width:1280px}
.page-root .nav__row{display:flex;align-items:center;justify-content:space-between;gap:20px;height:68px}
.page-root .nav__brand{flex:none;white-space:nowrap;text-decoration:none;font:800 1.5rem var(--display);color:var(--gold)}
.page-root .nav__brand img{width:auto;height:25px;max-width:none;display:block}
.page-root .nav__links{display:flex;gap:22px;flex-wrap:nowrap}
.page-root .nav__links a{text-decoration:none;color:var(--white);opacity:.85;font-weight:600;font-size:.9rem;white-space:nowrap}
.page-root .nav__links a:hover{opacity:1;color:var(--gold-light)}
.page-root .nav__actions{display:flex;align-items:center;gap:8px;flex:none}
.page-root .nav__actions .btn{padding:9px 18px;font-size:.88rem}
.page-root .nav__burger{display:none;background:none;border:0;color:var(--white);cursor:pointer}
.page-root .nav__burger-icon span{display:block;width:22px;height:2px;background:currentColor;margin:5px 0}
.page-root #mobile-menu{background:rgba(14,13,10,.96)}
.page-root .lang{position:relative}
.page-root .lang__btn{display:flex;align-items:center;gap:6px;background:rgba(14,13,10,.35);border:1px solid rgba(246,241,228,.3);color:var(--white);border-radius:999px;padding:8px 12px;cursor:pointer;font:600 .85rem var(--body)}
.page-root .lang__menu{display:none;position:absolute;inset-inline-end:0;top:115%;background:var(--bg2);border:1px solid var(--line);border-radius:14px;padding:6px;min-width:150px}
.page-root .lang__menu button{display:flex;gap:8px;width:100%;text-align:start;background:none;border:0;color:var(--white);padding:9px 12px;cursor:pointer;font:inherit;border-radius:8px}
.page-root .lang__menu button:hover{background:rgba(246,241,228,.08)}
.page-root /* hero (centered,.page-root video behind) */
.hero{position:relative;min-height:100vh;display:flex;align-items:center;justify-content:center;text-align:center;overflow:hidden;padding:120px 0 96px;background:linear-gradient(135deg,#2a2210,#0e0d0a 65%)}
.page-root .hero__bg,.page-root .hero__scrim{position:absolute;inset:0}
.page-root .hero__bg video{position:absolute;inset:0;width:100%;height:100%;object-fit:cover}
.page-root .hero__bg-blur{filter:blur(24px);opacity:.5}
.page-root .hero__bg-fg{opacity:.75}
.page-root .hero__scrim{background:linear-gradient(180deg,rgba(14,13,10,.6) 0%,rgba(14,13,10,.4) 45%,rgba(14,13,10,.92) 100%)}
.page-root .hero .wrap{width:100%}
.page-root .hero__content{position:relative;z-index:1}
.page-root .hero__eyebrow{display:flex;justify-content:center;align-items:center;gap:14px;margin-bottom:18px}
.page-root .hero__eyebrow .eyebrow{margin:0}
.page-root .hero h1{margin-inline:auto;max-width:24ch}
.page-root .hero h1 span{color:var(--gold-light);-webkit-text-fill-color:initial;background:none}
.page-root .lead{font-size:1rem;margin-inline:auto;max-width:60ch;color:var(--white);opacity:.9}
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
.page-root .stat__num{font:800 clamp(1.6rem,3vw,2.2rem)/1.1 var(--display);color:var(--gold)!important}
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
.page-root .card__media img{display:block;width:100%;aspect-ratio:16/10;object-fit:cover;background:linear-gradient(135deg,#2a2210,#171510)}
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
.page-root .banner__inner{position:relative}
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
@media (max-width:980px){.page-root .nav__links{display:none}.page-root .nav__burger{display:block}.page-root .nav__actions .btn--ghost{display:none}}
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
</head>
<body>

<div class="page-root">
<nav class="nav" id="nav">
  <div class="wrap nav__row">
    <a class="nav__brand" href="#top">
      <img src="assets/logo.svg" onerror="this.onerror=null;this.src='assets/landing/logo.jpg'" alt="EOS Gym Fitness &amp; Pilates Monastir" height="25" style="display:block;" class="x">
    </a>
    <div class="nav__links">
      <a href="#about" data-i18n="nav.about">À propos</a>
      <a href="#programs" data-i18n="nav.programs">Programmes</a>
      <a href="#plans" data-i18n="nav.plans">Abonnements</a>
      <a href="#locations" data-i18n="nav.locations">Localisation</a>
      <a href="#membership" data-i18n="nav.membership">Adhésion</a>
    </div>
    <div class="nav__actions">
      <div class="lang" id="lang-switch">
        <button class="lang__btn" id="lang-btn" aria-haspopup="true" aria-expanded="false">
          <span id="lang-flag">🇫🇷</span><span id="lang-code">FR</span>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="12" height="12"><path d="m6 9 6 6 6-6"></path></svg>
        </button>
        <div class="lang__menu" id="lang-menu">
          <button type="button" data-lang="en"><span>🇬🇧</span>English</button>
          <button type="button" data-lang="fr"><span>🇫🇷</span>Français</button>
          <button type="button" data-lang="tn"><span>🇹🇳</span>تونسي</button>
        </div>
      </div>
      <a href="login" class="btn btn--ghost" data-i18n="nav.login">Connexion</a>
      <a href="signup" class="btn btn--gold" data-i18n="nav.join">Rejoindre maintenant</a>
      <button class="nav__burger" id="nav-burger" aria-label="Menu">
        <span class="nav__burger-icon"><span></span><span></span><span></span></span>
      </button>
    </div>
  </div>
  <div id="mobile-menu" style="display:none;">
    <div class="wrap" style="display:flex; flex-direction:column; gap:2px; padding-top:16px;">
      <a href="#about" data-i18n="nav.about" style="padding:12px 0; border-top:1px solid var(--line); color:var(--gray); font-weight:600;">À propos</a>
      <a href="#programs" data-i18n="nav.programs" style="padding:12px 0; border-top:1px solid var(--line); color:var(--gray); font-weight:600;">Programmes</a>
      <a href="#plans" data-i18n="nav.plans" style="padding:12px 0; border-top:1px solid var(--line); color:var(--gray); font-weight:600;">Abonnements</a>
      <a href="#locations" data-i18n="nav.locations" style="padding:12px 0; border-top:1px solid var(--line); color:var(--gray); font-weight:600;">Localisation</a>
      <a href="#membership" data-i18n="nav.membership" style="padding:12px 0; border-top:1px solid var(--line); color:var(--gray); font-weight:600;">Adhésion</a>
      <a href="login" data-i18n="nav.login" style="padding:12px 0; border-top:1px solid var(--line); color:var(--white); font-weight:700;">Connexion</a>
    </div>
  </div>
</nav>

<div id="top" class="hero">
  <div class="hero__bg">
    <video class="hero__bg-blur" src="assets/hero.mp4" autoplay="" muted="" loop="" playsinline=""></video>
    <video class="hero__bg-fg" src="assets/hero.mp4" autoplay="" muted="" loop="" playsinline=""></video>
  </div>
  <div class="hero__scrim"></div>
  <div class="wrap hero__content">
    <div class="hero__eyebrow">
      <div class="barbell barbell--left"><div class="plate small"></div><div class="plate"></div></div>
      <span class="eyebrow">Musculation-Pilates-cours collectifs</span>
    </div>
    <h1>&nbsp;Repoussez vos limites, révélez votre potentiel et transformez chaque entraînement en un pas vers l'excellence.</h1>
    <p class="lead">Un espace entièrement dédié à votre bien-être et à votre performance : équipements de musculation complets, studio de Pilates sur machines et cours collectifs variés. Profitez d'un accueil chaleureux et personnalisé, d'horaires flexibles et de deux étages pensés pour vous accompagner dans chaque étape de votre progression.</p>
    <div class="hero__ctas">
      <a href="signup" class="btn btn--gold" data-i18n="nav.join">Rejoindre maintenant</a>
      <a href="#locations" class="btn btn--ghost" data-t="{&quot;en&quot;:&quot;Location&quot;,&quot;fr&quot;:&quot;Localisation&quot;,&quot;tn&quot;:&quot;الموقع&quot;}">Localisation</a>
    </div>
  </div>
  <div class="hero__scroll" data-i18n="hero.scroll">Défiler</div>
</div>

<div class="stats">
  <div class="wrap">
    <div class="stats__row" style="display:flex;justify-content:center;flex-wrap:wrap;gap:24px 64px;text-align:center;">
      <div class="stat"><div class="stat__num">200+</div><div class="stat__label"><div><br></div><div><br></div>Membres actifs</div></div>
      <div class="stat"><div class="stat__num">20+</div><div class="stat__label"><div><br></div><div><br></div>Cours par semaine</div></div>
      <div class="stat"><div class="stat__num">7h00-22h00</div><div class="stat__label" data-i18n="stats.hours">Horaires quotidiens</div></div>
    </div>
  </div>
</div>

<section class="about" id="about">
  <div class="wrap about__grid">
    <div class="about__media">
      <img loading="lazy" src="assets/gym/eos.png" alt="Coach accompagnant un membre en musculation chez EOS Gym, Monastir" class="x">
      <div class="about__badge">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2l2.4 6.9L21 11l-6.6 2.1L12 20l-2.4-6.9L3 11l6.6-2.1z"></path></svg>
        <div><b><br>fondée le 28mars 2026</b><span><br></span></div>
      </div>
    </div>
    <div class="about__text">
      <div class="eyebrow" data-i18n="about.eyebrow">À propos de nous</div>
      <h2 class="display" style="font-size:clamp(20px,2.4vw,28px); margin-top:12px;">Une salle de sport fondée par une femme passionnée, conçue pour tous ceux qui souhaitent se dépasser, progresser et atteindre leurs objectifs dans un environnement motivant et convivial.</h2>
      <p>Notre histoire<div>Fondée le 28 mars 2026, EOS est née d'une passion pour le sport et d'une vision : créer un espace moderne, convivial et accessible à tous.</div><div><br></div><div>Répartie sur deux étages, EOS réunit un espace complet de musculation, un studio de Pilates sur machines et une salle dédiée aux cours collectifs variés.</div><div><br></div><div>Bien plus qu'une salle de sport, EOS est un lieu de partage, de motivation et de progression, où chaque membre bénéficie d'un accueil chaleureux et d'un accompagnement personnalisé.</div><div><br></div><div>Chez EOS, chaque objectif compte et chaque progrès mérite d'être célébré.</div></p>
      <p><br></p>
      <div class="about__pillars">
        <div class="pillar">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6.5 6.5 17.5 17.5M4 4l3 3M20 20l-3-3M2 8l2-2M22 16l-2 2M8 2l-2 2M16 22l2-2"></path></svg>
          <b data-i18n="about.pillar1.title">Plateau de musculation</b><span>&nbsp;Poids libres et machines guidées&nbsp;</span>
        </div>
        <div class="pillar">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"></circle><path d="M12 3v18M3 12h18"></path></svg>
          <b data-i18n="about.pillar2.title">Studio de pilates</b><span><br>Reformer Cadillac, Barrel,Wunda chair</span>
        </div>
        <div class="pillar">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="2"></rect><path d="M3 9h18M8 20v-4M16 20v-4"></path></svg>
          <b data-t="{&quot;en&quot;:&quot;Group Class Room&quot;,&quot;fr&quot;:&quot;Salle de cours collectifs&quot;,&quot;tn&quot;:&quot;قاعة الكورسات الجماعية&quot;}">Salle de cours collectifs</b><span>cours collectifs variés</span>
        </div>
      </div>
    </div>
  </div>

  <div class="wrap" style="margin-top:64px; margin-bottom:12px;">
    <div class="eyebrow" data-i18n="team.eyebrow">Rencontrez l'équipe</div>
    <h2 class="display" style="font-size:clamp(20px,2.2vw,26px); margin-top:12px;">&nbsp;coachs</h2>
  </div>
  <div class="about__team">
    <div class="team__grid" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,200px));justify-content:center;gap:24px;">
      <div class="team-card"><img loading="lazy" src="assets/team/ameni.jpeg" onerror="this.onerror=null;this.src='assets/landing/team/ameni.jpg'" alt="Ameni, coach à EOS Gym Monastir" class="x"><b>Ameni</b><span data-i18n="team.coach">Coach</span></div>
      <div class="team-card"><img loading="lazy" src="assets/team/ameur.jpeg" onerror="this.onerror=null;this.src='assets/landing/team/ameur.jpg'" alt="Ameur, coach à EOS Gym Monastir" class="x"><b>Ameur</b><span data-i18n="team.coach">Coach</span></div>
      <div class="team-card"><img loading="lazy" src="assets/team/Mouhamed.jpeg" alt="Mouhamed" class="x"><b>Salem</b><span data-i18n="team.coach">Coach</span></div>
      <div class="team-card"><img loading="lazy" src="assets/team/fedi.jpeg" onerror="this.onerror=null;this.src='assets/landing/team/fedi.jpg'" alt="Fedi, coach à EOS Gym Monastir" class="x"><b>Fedi</b><span data-i18n="team.coach">Coach</span></div>
      <div class="team-card"><img loading="lazy" src="assets/team/selim.jpeg" onerror="this.onerror=null;this.src='assets/landing/team/selim.jpg'" alt="Selim, coach à EOS Gym Monastir" class="x"><b>Selim</b><span data-i18n="team.coach">Coach</span></div>
      <div class="team-card"><img loading="lazy" src="assets/team/rami.jpeg" onerror="this.onerror=null;this.src='assets/landing/team/rami.jpg'" alt="Rami, coach à EOS Gym Monastir" class="x"><b>Rami</b><span data-i18n="team.coach">Coach</span></div>
      <div class="team-card"><img loading="lazy" src="assets/team/sourour.jpeg" onerror="this.onerror=null;this.src='assets/landing/team/sourour.jpg'" alt="Sourour, coach à EOS Gym Monastir" class="x"><b>mouhamed</b><span data-i18n="team.coach">Coach</span></div>
      <div class="team-card"><img loading="lazy" src="assets/team/ranim.jpeg" onerror="this.onerror=null;this.src='assets/landing/team/ranim.jpg'" alt="Ranim, coach à EOS Gym Monastir" class="x"><b>Ranim</b><span data-i18n="team.coach">Coach</span></div>
      <div class="team-card"><img loading="lazy" src="assets/team/samia.jpeg" onerror="this.onerror=null;this.src='assets/landing/team/samia.jpg'" alt="Samia, coach à EOS Gym Monastir" class="x"><b>Samia</b><span data-i18n="team.coach">Coach</span></div>
    </div>
  </div>
</section>

<section class="programs" id="programs">
  <div class="wrap">
    <div class="section-head">
      <div class="eyebrow">Nos activités</div>
      <h2>&nbsp;Entraînez-vous à votre façon</h2>
      <p>profitez librement de tous nos espaces et adaptez vos entraînements selon vos envies et vos objectifs.</p>
    </div>
    <div class="programs__grid">
      <div class="card">
        <div class="card__media"><img loading="lazy" src="assets/gym/gym.jpg" alt="Plateau de musculation avec poids libres, salle de sport à Monastir" class="x"></div>
        <div class="card__body">
          <div class="card__tag">plateau de Musculation&nbsp;</div>
          <h3>&nbsp;Renforcement musculaire et conditionnement physique</h3>
          <p>Un espace complet équipé de poids libres, de machines à charges guidées et de plateformes d'haltérophilie pour repousser vos limites, développer votre force et suivre un programme adapté à vos objectifs.</p>
        </div>
      </div>
      <div class="card">
        <div class="card__media"><img loading="lazy" src="assets/gym/pilate.jpg" alt="Cours de Pilates Reformer à Monastir" class="x"></div>
        <div class="card__body">
          <div class="card__tag">studio de Pilates&nbsp;</div>
          <h3>Pilates machines ( Reformer, Cadillac, Barrel, Wunda chair&nbsp;</h3>
          <p>Des cours en petits groupes, encadrés par une instructrice attentive à votre posture et à chacun de vos mouvements</p>
        </div>
      </div>
      <div class="card">
        <div class="card__media"><img loading="lazy" src="assets/gym/cours_collectfis.jpg" alt="Cours collectif de fitness chez EOS Gym Monastir" class="x"></div>
        <div class="card__body">
          <div class="card__tag">espace de Cours collectifs</div>
          <h3><br></h3>
          <p>&nbsp;Plus de 15 cours collectifs par semaine. Réservez votre place directement depuis notre application et profitez pleinement de chaque séance.&nbsp;</p>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="plans" id="plans">
  <div class="wrap">
    <div class="section-head">
      <div class="eyebrow" data-i18n="plans.eyebrow">Abonnements</div>
      <h2>&nbsp;<span style="font-size: clamp(1.5rem, 2.8vw, 2.1rem); letter-spacing: -0.02em;">Nos tarifs</span><div><div><br></div></div></h2>
      <p>Découvrez nos différentes formules d'abonnement, pensées pour s'adapter à vos besoins, à vos objectifs et à votre rythme. Chez EOS, investissez dans votre bien-être et votre progression.</p>
    </div>
    <div class="plans__tabs">
      <button class="plans__tab is-active" data-tab="musc" data-action="switchPlan" data-arg="musc" data-i18n="plans.tabMusc">Musculation</button>
      <button class="plans__tab" data-tab="pilates" data-action="switchPlan" data-arg="pilates" data-i18n="plans.tabPilates">Pilates</button>
    </div>

    <div class="plans__panel is-active" id="panel-musc">
      <div class="price-grid">
        <div class="price-block">
          <h3>Musculation + Cours</h3>
          <table class="price-table">
            <tbody><tr><td>1 Mois</td><td>110 DT</td></tr>
            <tr><td>2 Mois</td><td>180 DT</td></tr>
            <tr><td>3 Mois</td><td>250 DT</td></tr>
            <tr><td>6 Mois</td><td>450 DT</td></tr>
            <tr><td>12 Mois</td><td>750 DT</td></tr>
          </tbody></table>
        </div>
        <div class="price-block">
          <h3>Musculation + Cours + Pilates</h3>
          <table class="price-table">
            <tbody><tr><td>1 Mois + cours + 8 R</td><td>360 DT</td></tr>
            <tr><td>2 Mois + cours + 16 R</td><td>640 DT</td></tr>
            <tr><td>3 Mois + cours + 24 R</td><td>800 DT</td></tr>
            <tr><td>6 Mois + cours + 48 R</td><td>1530 DT</td></tr>
          </tbody></table>
          <p class="price-note">R = Reformer&nbsp; &nbsp;</p>
        </div>
        <div class="price-block">
          <h3>Coaching Privé</h3>
          <table class="price-table">
            <tbody><tr><td>1 Séance</td><td>30 DT</td></tr>
            <tr><td>8 Séances</td><td>200 DT</td></tr>
            <tr><td>16 Séances</td><td>320 DT</td></tr>
          </tbody></table>
        </div>
        <div class="price-block">
          <h3>Par Séance</h3>
          <table class="price-table">
            <tbody><tr><td>1 Séance</td><td>10 DT</td></tr>
            <tr><td>1 Séance de cours</td><td>20 DT</td></tr>
          </tbody></table>
        </div>
      </div>
    </div>

    <div class="plans__panel" id="panel-pilates">
      <div class="price-grid">
        <div class="price-block">
          <h3>Essentiel — Reformer</h3>
          <table class="price-table">
            <tbody><tr><td>8 R · 30 jours</td><td>260 DT</td></tr>
            <tr><td>12 R · 45 jours</td><td>360 DT</td></tr>
            <tr><td>24 R · 90 jours</td><td>550 DT</td></tr>
            <tr><td>48 R · 180 jours</td><td>1050 DT</td></tr>
          </tbody></table>
        </div>
        <div class="price-block">
          <h3>Premium — Reformer + Privé</h3>
          <table class="price-table">
            <tbody><tr><td>5R + 3P · 30 jours</td><td>290 DT</td></tr>
            <tr><td>7R + 5P · 45 jours</td><td>420 DT</td></tr>
            <tr><td>16R + 8P · 90 jours</td><td>750 DT</td></tr>
            <tr><td>38R + 10P · 180 jours</td><td>1300 DT</td></tr>
          </tbody></table>
          <p class="price-note">R = Reformer &nbsp; P = Privé (Cadillac, Wunda Chair, Barrel, Tower)</p>
        </div>
        <div class="price-block">
          <h3>Intégral — Pilates + Musculation</h3>
          <table class="price-table">
            <tbody><tr><td>1 Mois · Musculation + 8 R</td><td>320 DT</td></tr>
            <tr><td>3 Mois · Musculation + 24 R</td><td>700 DT</td></tr>
            <tr><td>6 Mois · Musculation + 48 R</td><td>1350 DT</td></tr>
            <tr><td>12 Mois · Musculation + 100 R</td><td>2650 DT</td></tr>
          </tbody></table>
        </div>
        <div class="price-block">
          <h3>Balance — Pilates + cours</h3>
          <table class="price-table">
            <tbody><tr><td>1 Mois · 8 R</td><td>300 DT</td></tr>
            <tr><td>2 Mois · 16 R</td><td>560 DT</td></tr>
            <tr><td>3 Mois · 24 R</td><td>670 DT</td></tr>
            <tr><td>6 Mois · 48 R</td><td>1290 DT</td></tr>
          </tbody></table>
        </div>
        <div class="price-block">
          <h3>Super Premium — Reformer + Privé + Cours</h3>
          <table class="price-table">
            <tbody><tr><td>5R + 3P + cours</td><td>340 DT</td></tr>
            <tr><td>7R + 5P + cours</td><td>510 DT</td></tr>
            <tr><td>16R + 8P + cours</td><td>870 DT</td></tr>
            <tr><td>38R + 10P + cours</td><td>1520 DT</td></tr>
          </tbody></table>
          <p class="price-note">R = Reformer &nbsp; P = Privé (Cadillac, Wunda Chair, Barrel, Tower)</p>
        </div>
        <div class="price-block">
          <h3>Pack Privé</h3>
          <table class="price-table">
            <tbody><tr><td>Pilates Reformer</td><td>35 DT</td></tr>
            <tr><td>Séance privée (tout appareil)</td><td>45 DT</td></tr>
            <tr><td>8 séances privées</td><td>340 DT</td></tr>
          </tbody></table>
        </div>
      </div>
    </div>
  </div>
</section>

<div class="banner">
  <div class="banner__bg"><img loading="lazy" src="assets/gym/pilates-5.jpg" alt="" class="x"></div>
  <div class="banner__scrim"></div>
  <div class="wrap banner__inner">
    <div class="barbell barbell--center"><div class="plate small"></div><div class="plate"></div><div class="plate small"></div></div>
    <h2>Chez EOS, chaque membre compte. Un accueil personnalisé, une ambiance conviviale et un accompagnement qui fait la différence.</h2>
    <p>Des cours collectifs variés, une application dédiée aux membres et un accueil personnalisé qui prend en compte vos objectifs, vos besoins et votre progression. Chez EOS, vous êtes reconnu pour bien plus que votre numéro d'abonné.</p>
  </div>
</div>

<section class="locations" id="locations">
  <div class="wrap">
    <div class="section-head">
      <div class="eyebrow" data-i18n="locations.eyebrow">Localisation</div>
      <h2><div><span style="font-size: clamp(1.5rem, 2.8vw, 2.1rem); letter-spacing: -0.02em;">Retrouvez-nous facilement .</span></div><div><br></div><div><br></div><div><br></div></h2>
      <p><br></p>
    </div>
    <div class="loc__grid" style="grid-template-columns:1fr; max-width:840px; margin:0 auto;">
      <div class="loc">
        <div class="loc__media">
          <iframe title="Localisation EOS Gym Fitness &amp; Pilates, Monastir" src="https://www.google.com/maps?q=35.7609098,10.8322001&amp;z=17&amp;output=embed" width="100%" height="100%" style="border:0; display:block;" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
          <div class="loc__pin"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg></div>
        </div>
        <div class="loc__body">
          <h3>EOS Gym</h3>
          <p class="addr">Fitness &amp; Pilates<br>Gouvernorat de Monastir, Tunisie</p>
          <div class="loc__hours">
            <div><span>Horaires quotidiens</span>Lundi -Vendredi 7:00 – 22:00<div>Samedi 8:00-20:00</div><div>Dimanche 9:00-20:00</div></div>
          </div>
          <a class="loc__link" href="https://www.google.com/maps/place/Eos+gym+%7C+fitness+%26+pilates/@35.7609098,10.8309126,18z/data=!4m6!3m5!1s0x130213328e932abf:0x3764c48c05d7556c!8m2!3d35.7609098!4d10.8322001!16s%2Fg%2F11z22ls4df" target="_blank" rel="noopener" data-i18n="locations.directions">Itinéraire
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7M7 7h10v10"></path></svg>
          </a>
          <div class="loc__socials">
            <a href="https://wa.me/21654088881" target="_blank" rel="noopener" aria-label="WhatsApp" class="soc soc--wa">
              <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.5 2 2 6.5 2 12c0 1.8.5 3.5 1.3 5L2 22l5.2-1.3c1.4.8 3.1 1.3 4.8 1.3 5.5 0 10-4.5 10-10S17.5 2 12 2zm0 18c-1.5 0-3-.4-4.2-1.2l-.3-.2-3.1.8.8-3-.2-.3C4.4 15 4 13.5 4 12c0-4.4 3.6-8 8-8s8 3.6 8 8-3.6 8-8 8zm4.4-6c-.2-.1-1.4-.7-1.6-.8-.2-.1-.4-.1-.6.1-.2.2-.6.8-.8 1-.1.2-.3.2-.5.1-.2-.1-1-.4-2-1.2-.7-.6-1.2-1.4-1.4-1.6-.1-.2 0-.4.1-.5.1-.1.2-.3.4-.4.1-.1.2-.3.2-.4.1-.2 0-.3 0-.5-.1-.1-.6-1.4-.8-1.9-.2-.5-.4-.4-.6-.4h-.5c-.2 0-.5.1-.7.3-.2.2-.9.9-.9 2.2 0 1.3.9 2.5 1.1 2.7.1.2 1.8 2.8 4.4 3.9.6.3 1.1.4 1.5.5.6.2 1.2.2 1.6.1.5-.1 1.4-.6 1.6-1.1.2-.5.2-1 .1-1.1-.1-.1-.2-.2-.5-.3z"></path></svg>
            </a>
            <a href="https://facebook.com/eosfitness" target="_blank" rel="noopener" aria-label="Facebook" class="soc">
              <svg viewBox="0 0 24 24" fill="currentColor"><path d="M22 12a10 10 0 1 0-11.6 9.9v-7H7.9V12h2.5V9.8c0-2.5 1.5-3.9 3.8-3.9 1.1 0 2.2.2 2.2.2v2.4h-1.3c-1.2 0-1.6.8-1.6 1.6V12h2.8l-.4 2.9h-2.4v7A10 10 0 0 0 22 12z"></path></svg>
            </a>
            <a href="https://instagram.com/eosfitness" target="_blank" rel="noopener" aria-label="Instagram" class="soc">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="5"></rect><circle cx="12" cy="12" r="4"></circle><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"></circle></svg>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<div id="membership" class="cta">
  <div class="barbell barbell--center" style="margin-bottom:22px;"><div class="plate small"></div><div class="plate"></div><div class="plate small"></div></div>
  <h2>&nbsp;Votre parcours vers une meilleure forme commence ici, chez EOS.&nbsp;<div><br></div><div><br></div></h2>
  <p>Créez votre compte gratuitement en moins d'une minute et gérez votre expérience EOS en toute simplicité : choisissez votre abonnement, réservez vos cours, suivez vos séances et accédez à tous vos services directement depuis notre application.</p>
  <a href="signup" class="btn btn--gold" data-i18n="nav.join">Rejoindre maintenant</a>
</div>

<footer>
  <div class="wrap">
    <div class="foot__grid">
      <div>
        <div class="foot__brand">
          <img src="assets/logo.svg" onerror="this.onerror=null;this.src='assets/landing/logo.jpg'" alt="EOS Gym Fitness &amp; Pilates Monastir" height="25" style="display:block;" class="x">
        </div>
        <p style="max-width:280px; color:var(--gray); font-size:14px; line-height:1.7;">Musculation, Pilates machines et cours collectifs&nbsp;</p>
      </div>
      <div class="foot__col">
        <h4 data-i18n="foot.explore">Explorer</h4>
        <a href="#about" data-i18n="nav.about">À propos</a>
        <a href="#programs" data-i18n="nav.programs">Programmes</a>
        <a href="#locations" data-i18n="nav.locations">Localisation</a>
        <a href="#membership" data-i18n="nav.membership">Adhésion</a>
      </div>
      <div class="foot__col">
        <h4 data-i18n="foot.account">Compte</h4>
        <a href="login" data-i18n="nav.login">Connexion</a>
        <a href="signup" data-i18n="nav.join">Rejoindre maintenant</a>
        <a href="#" data-i18n="foot.schedule">Planning des cours</a>
      </div>
      <div class="foot__col">
        <h4 data-i18n="foot.contact">Contact</h4>
        <p>eosgym.tn@gmail.com</p>
        <p>+216 54088881</p>
      </div>
    </div>
    <div class="foot__bottom">
      <span data-i18n="foot.rights">© 2026 EOS Fitness &amp; Pilates. Tous droits réservés.</span>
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
(function(){
var T=[].slice.call(document.querySelectorAll('[data-t]'));
function ap(){var c=((document.getElementById('lang-code')||{}).textContent||'FR').trim().toLowerCase();T.forEach(function(e){try{var d=JSON.parse(e.getAttribute('data-t'));if(d[c])e.textContent=d[c]}catch(x){}})}
var lc=document.getElementById('lang-code');
if(lc)new MutationObserver(ap).observe(lc,{childList:true,characterData:true,subtree:true});
try{if(!localStorage.getItem('eos_fr_default')){localStorage.setItem('eos_fr_default','1');var b=document.querySelector('#lang-menu [data-lang="fr"]');if(b)b.click()}}catch(x){}
ap();
})();
</script>

<script>
/* navbar: transparent gradient over the video, solid once the page scrolls */
(function(){var n=document.getElementById('nav');if(!n)return;
function f(){n.classList.toggle('is-solid',window.scrollY>40)}f();
window.addEventListener('scroll',f,{passive:true});})();
</script>

<script>
(function(){
  var lb=document.getElementById('lang-btn'),lm=document.getElementById('lang-menu');
  if(lb)lb.addEventListener('click',function(){lm.style.display=lm.style.display==='block'?'none':'block'});
  document.querySelectorAll('[data-lang]').forEach(function(b){b.addEventListener('click',function(){
    document.getElementById('lang-code').textContent=b.dataset.lang.toUpperCase();
    document.getElementById('lang-flag').textContent=b.firstElementChild.textContent;lm.style.display='none';})});
  var bg=document.getElementById('nav-burger'),mm=document.getElementById('mobile-menu');
  if(bg)bg.addEventListener('click',function(){mm.style.display=mm.style.display==='none'?'block':'none'});
  document.querySelectorAll('.plans__tab').forEach(function(b){b.addEventListener('click',function(){
    document.querySelectorAll('.plans__tab').forEach(function(t){t.classList.toggle('is-active',t===b)});
    document.querySelectorAll('.plans__panel').forEach(function(p){p.classList.toggle('is-active',p.id==='panel-'+b.dataset.tab)});});});
  document.querySelectorAll('img').forEach(function(i){
    i.addEventListener('error',function(){i.classList.add('x')});
    if(i.complete&&!i.naturalWidth)i.classList.add('x');});
})();
</script>
<style>.page-root img.x{color:transparent;font-size:0}</style>







</body></html>