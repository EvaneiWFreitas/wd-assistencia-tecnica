<?php
$empresa = $empresa ?? [];
$categorias = $categorias ?? [];
$marcas = $marcas ?? [];
$errors = $errors ?? [];
$old = $old ?? [];
$sucesso = $sucesso ?? null;
$nomeEmpresa = $empresa['nome'] ?? 'W&D Assistência Técnica';
$tel = $empresa['telefone'] ?? '';
$waRaw = preg_replace('/\D+/', '', (string) ($empresa['whatsapp'] ?? $tel));
$waLink = $waRaw ? 'https://wa.me/55' . $waRaw : '#contato';
$enderecoCompleto = trim(($empresa['endereco'] ?? '') . (($empresa['cidade'] ?? '') ? ' - ' . $empresa['cidade'] . '/' . ($empresa['estado'] ?? '') : ''));
?>
<style>
:root {
  --wd-navy:#0b1f3a; --wd-navy-2:#122b4d; --wd-blue:#1a73e8; --wd-cyan:#19b3a6;
  --wd-ink:#1f2d3d; --wd-muted:#6b7a8d; --wd-bg:#f6f8fb; --wd-card:#ffffff; --wd-line:#e6ebf2;
}
*{box-sizing:border-box}
body{margin:0;font-family:'Segoe UI',system-ui,-apple-system,Arial,sans-serif;color:var(--wd-ink);background:#fff;line-height:1.5}
img{max-width:100%;display:block}
a{color:inherit}
.container{width:min(1160px,calc(100% - 48px));margin:0 auto}
.topbar{background:var(--wd-navy);color:#d7e3f5;font-size:13px;padding:10px 0}
.topbar .row{display:flex;gap:16px;align-items:center;justify-content:space-between;flex-wrap:wrap}
.topbar .items{display:flex;gap:20px;flex-wrap:wrap;align-items:center}
.topbar i{color:var(--wd-cyan);margin-right:8px}
.topbar a{color:#d7e3f5;text-decoration:none}
.header{position:sticky;top:0;z-index:50;background:rgba(255,255,255,.96);backdrop-filter:saturate(140%) blur(10px);border-bottom:1px solid var(--wd-line)}
.nav{display:flex;align-items:center;justify-content:space-between;gap:20px;min-height:76px}
.brand{display:flex;align-items:center;gap:14px;text-decoration:none;color:var(--wd-navy);font-weight:800;font-size:22px;letter-spacing:-.02em}
.brand-mark{width:44px;height:44px;border-radius:12px;background:linear-gradient(135deg,var(--wd-blue),var(--wd-cyan));display:grid;place-items:center;color:#fff;font-size:20px;box-shadow:0 8px 20px rgba(26,115,232,.25);flex:0 0 auto}
.brand-logo{max-height:48px;max-width:170px;width:auto;object-fit:contain;border-radius:8px;flex:0 0 auto}
.brand small{display:block;font-size:11px;font-weight:700;color:var(--wd-muted);letter-spacing:.12em;text-transform:uppercase;margin-top:2px}
.nav-links{display:flex;gap:28px;align-items:center}
.nav-links a{text-decoration:none;color:#42556b;font-weight:700;font-size:16px;letter-spacing:.1px}
.nav-links a:hover{color:var(--wd-blue)}
.nav-cta{display:flex;gap:10px;align-items:center}
.btn{display:inline-flex;align-items:center;gap:10px;padding:13px 22px;border-radius:10px;border:1px solid transparent;font-weight:700;font-size:15px;text-decoration:none;cursor:pointer;transition:.2s ease;white-space:nowrap}
.btn-primary{background:var(--wd-blue);color:#fff;box-shadow:0 10px 24px rgba(26,115,232,.22)}
.btn-primary:hover{background:#1666cf;transform:translateY(-1px)}
.btn-outline{background:#fff;color:var(--wd-navy);border-color:#cfd9e6}
.btn-outline:hover{border-color:#9fb3cc;background:#f8fbff}
.btn-light{background:#fff;color:var(--wd-navy)}
.btn-light:hover{background:#f0f6ff}
.mobile-toggle{display:none;background:none;border:0;font-size:22px;color:var(--wd-navy);padding:8px}

/* hero */
.hero{background:#111827;color:#fff;padding:72px 0 56px;position:relative;overflow:hidden}
.hero-bg-slider{position:absolute;inset:0;z-index:0}
.hero-bg-slide{position:absolute;inset:0;background-size:cover;background-position:center;opacity:0;transition:opacity 1s ease;transform:scale(1.02)}
.hero-bg-slide.active{opacity:1}
.hero-overlay{position:absolute;inset:0;z-index:1;background:linear-gradient(90deg,rgba(10,15,24,.50) 0%,rgba(10,15,24,.26) 55%,rgba(10,15,24,.15) 100%)}
.hero-content{position:relative;z-index:2}
.hero-dots{display:flex;gap:8px;margin-top:18px}
.hero-dot{width:10px;height:10px;border-radius:50%;border:0;background:rgba(255,255,255,.35);cursor:pointer;padding:0}
.hero-dot.active{background:#fff;transform:scale(1.2)}
.hero-grid{display:grid;grid-template-columns:1.1fr .9fr;gap:40px;align-items:center}
.eyebrow{display:inline-flex;align-items:center;gap:10px;background:rgba(15,23,42,.42);border:1px solid rgba(255,255,255,.28);padding:8px 14px;border-radius:999px;font-size:13px;font-weight:700;letter-spacing:.04em;margin-bottom:20px;text-shadow:0 1px 6px rgba(0,0,0,.4)}
.eyebrow span{width:8px;height:8px;border-radius:50%;background:#4be3c2;box-shadow:0 0 0 4px rgba(75,227,194,.15)}
.hero h1{font-size:52px;line-height:1.1;margin:0 0 18px;letter-spacing:-.03em;max-width:760px;text-shadow:0 2px 14px rgba(0,0,0,.55)}
.hero h1 .accent{color:#7ec0ff}
.hero p{font-size:18px;color:#f1f5f9;max-width:640px;margin:0 0 28px;text-shadow:0 1px 10px rgba(0,0,0,.55)}
.hero-actions{display:flex;gap:14px;flex-wrap:wrap;margin-bottom:28px}
.hero-trust{display:flex;gap:26px;flex-wrap:wrap;color:#f1f5f9;font-size:14px;font-weight:600;text-shadow:0 1px 8px rgba(0,0,0,.55)}
.hero-trust div{display:flex;align-items:center;gap:10px}
.hero-trust i{color:#4be3c2}
.hero-card{background:rgba(255,255,255,.98);color:var(--wd-ink);border-radius:20px;padding:30px;box-shadow:0 25px 60px rgba(0,0,0,.22);max-width:480px;margin-left:auto}
.hero-card h3{margin:0 0 8px;font-size:24px;color:var(--wd-navy)}
.hero-card p{color:var(--wd-muted);font-size:15px;margin:0 0 20px}
.hero-card .mini-form label{display:block;font-size:13px;font-weight:700;color:#3f5268;margin-bottom:6px}
.hero-card .mini-form input,.hero-card .mini-form select,.hero-card .mini-form textarea{width:100%;padding:13px 14px;border:1px solid #d6deea;border-radius:10px;font:inherit;font-size:15px;background:#fbfcfe}
.hero-card .mini-form input:focus,.hero-card .mini-form select:focus,.hero-card .mini-form textarea:focus{outline:none;border-color:#8ab4f5;box-shadow:0 0 0 4px rgba(26,115,232,.08)}
.hero-card .field{margin-bottom:14px}
.hero-card .btn{width:100%;justify-content:center;padding:15px 22px;font-size:16px}
.hero-card .note{font-size:12px;color:#7a8898;margin-top:12px;text-align:center}

/* trust bar */
.trustbar{background:#fff;border-bottom:1px solid var(--wd-line);padding:22px 0}
.trustbar-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:24px}
.trust-item{display:flex;gap:14px;align-items:flex-start}
.trust-icon{width:46px;height:46px;border-radius:12px;background:#eef5ff;color:var(--wd-blue);display:grid;place-items:center;font-size:18px;flex:0 0 auto}
.trust-item h4{margin:0 0 4px;font-size:15px;color:var(--wd-navy)}
.trust-item p{margin:0;font-size:13px;color:var(--wd-muted);line-height:1.45}

/* sections */
.section{padding:80px 0}
.section.alt{background:var(--wd-bg)}
.section-head{max-width:700px;margin:0 auto 44px;text-align:center}
.section-kicker{display:inline-block;color:var(--wd-blue);font-weight:800;font-size:13px;letter-spacing:.12em;text-transform:uppercase;margin-bottom:12px}
.section-head h2{margin:0 0 14px;font-size:40px;line-height:1.15;color:var(--wd-navy);letter-spacing:-.02em}
.section-head p{margin:0;color:var(--wd-muted);font-size:18px}

/* services */
.services-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:24px}
.service-card{background:var(--wd-card);border:1px solid var(--wd-line);border-radius:16px;padding:28px;transition:.2s ease}
.service-card:hover{transform:translateY(-4px);box-shadow:0 16px 36px rgba(20,40,80,.08);border-color:#d5e3f7}
.service-icon{width:58px;height:58px;border-radius:14px;background:linear-gradient(135deg,#eaf3ff,#e8fbf8);color:var(--wd-blue);display:grid;place-items:center;font-size:24px;margin-bottom:18px}
.service-card h3{margin:0 0 10px;font-size:20px;color:var(--wd-navy)}
.service-card p{margin:0;color:var(--wd-muted);font-size:15px;line-height:1.6}

/* how */
.how-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:28px;position:relative}
.step{position:relative;text-align:center;padding:10px 10px 0}
.step-num{width:64px;height:64px;border-radius:50%;background:#fff;border:2px solid #dbe8fb;color:var(--wd-blue);display:grid;place-items:center;font-size:24px;font-weight:800;margin:0 auto 20px;box-shadow:0 8px 20px rgba(26,115,232,.1)}
.step h3{margin:0 0 10px;font-size:20px;color:var(--wd-navy)}
.step p{margin:0;color:var(--wd-muted);font-size:15px;max-width:260px;margin-left:auto;margin-right:auto}

/* brands/benefits band */
.band{background:var(--wd-navy);color:#fff;padding:56px 0}
.band-grid{display:grid;grid-template-columns:1.1fr .9fr;gap:40px;align-items:center}
.band h2{margin:0 0 14px;font-size:36px;line-height:1.2;letter-spacing:-.02em}
.band p{margin:0 0 24px;color:#cfe0f5;font-size:17px}
.check-list{list-style:none;padding:0;margin:0;display:grid;grid-template-columns:1fr 1fr;gap:14px 24px}
.check-list li{display:flex;gap:12px;align-items:flex-start;color:#e6effa;font-size:15px}
.check-list i{color:#4be3c2;margin-top:3px}
.stat-cards{display:grid;grid-template-columns:1fr 1fr;gap:18px}
.stat-card{background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.12);border-radius:16px;padding:26px}
.stat-card .num{font-size:34px;font-weight:800;color:#fff;display:block;margin-bottom:6px}
.stat-card .label{color:#c7d8ee;font-size:14px;line-height:1.5}

/* request form */
.request-wrap{display:grid;grid-template-columns:.9fr 1.1fr;gap:36px;align-items:start}
.request-info h2{margin:0 0 14px;font-size:38px;color:var(--wd-navy);line-height:1.15;letter-spacing:-.02em}
.request-info p{color:var(--wd-muted);font-size:17px;margin:0 0 24px}
.contact-points{list-style:none;padding:0;margin:0 0 28px;display:flex;flex-direction:column;gap:16px}
.contact-points li{display:flex;gap:14px;align-items:flex-start}
.contact-points .ic{width:46px;height:46px;border-radius:12px;background:#eef5ff;color:var(--wd-blue);display:grid;place-items:center;flex:0 0 auto}
.contact-points strong{display:block;color:var(--wd-navy);margin-bottom:2px}
.contact-points span,.contact-points a{color:var(--wd-muted);text-decoration:none;font-size:15px}
.notice{background:#f0f7ff;border:1px solid #d7e8ff;border-radius:12px;padding:16px 18px;color:#3f5f86;font-size:14px;display:flex;gap:12px}
.notice i{color:var(--wd-blue);margin-top:2px}
.map-card{margin-top:18px;background:#fff;border:1px solid var(--wd-line);border-radius:16px;overflow:hidden;box-shadow:0 8px 24px rgba(20,40,80,.05)}
.map-card-head{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:12px 16px;border-bottom:1px solid var(--wd-line);font-size:14px;font-weight:700;color:var(--wd-navy);flex-wrap:wrap}
.map-card-head span{display:inline-flex;align-items:center;gap:8px}
.map-card-head i{color:var(--wd-blue)}
.map-card-head a{font-size:13px;font-weight:600;color:var(--wd-blue);text-decoration:none}
.map-card-head a:hover{text-decoration:underline}
.map-frame{display:block;width:100%;height:260px;border:0}
.form-card{background:#fff;border:1px solid var(--wd-line);border-radius:20px;padding:32px;box-shadow:0 16px 40px rgba(20,40,80,.06)}
.form-card h3{margin:0 0 6px;font-size:24px;color:var(--wd-navy)}
.form-card .sub{margin:0 0 22px;color:var(--wd-muted);font-size:15px}
.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px}
.form-group{display:flex;flex-direction:column;gap:6px}
.form-group.full{grid-column:1/-1}
.form-group label{font-size:13px;font-weight:700;color:#3f5268}
.form-group input,.form-group select,.form-group textarea{width:100%;padding:13px 14px;border:1px solid #d6deea;border-radius:10px;font:inherit;font-size:15px;background:#fbfcfe;color:var(--wd-ink);min-width:0}
.form-group input:focus,.form-group select:focus,.form-group textarea:focus{outline:none;border-color:#8ab4f5;box-shadow:0 0 0 4px rgba(26,115,232,.08);background:#fff}
.form-group textarea{resize:vertical;min-height:110px}
.form-divider{grid-column:1/-1;margin:8px 0 2px;padding-top:14px;border-top:1px solid #edf1f6;font-size:13px;font-weight:800;color:var(--wd-navy);text-transform:uppercase;letter-spacing:.06em}
.form-actions{grid-column:1/-1;display:flex;gap:14px;align-items:center;margin-top:8px;flex-wrap:wrap}
.form-actions .btn{min-width:220px;justify-content:center}
.form-actions .safe{font-size:13px;color:#74859a;display:flex;align-items:center;gap:8px}
.alert{padding:14px 16px;border-radius:10px;margin-bottom:18px;font-size:14px}
.alert-danger{background:#fff5f5;border:1px solid #f2caca;color:#a33232}
.alert-success-box{background:#f0fbf6;border:1px solid #bfe7d2;color:#1f6a45;padding:28px;border-radius:16px;text-align:center}
.alert-success-box h3{margin:0 0 8px;color:#1a5c3d;font-size:26px}
.alert-success-box p{margin:0;color:#35644f;font-size:16px}
.alert-success-box .proto{display:inline-block;margin-top:14px;background:#fff;border:1px dashed #8dc9a8;padding:12px 20px;border-radius:10px;font-size:20px;font-weight:800;color:var(--wd-navy);letter-spacing:.04em}

/* track */
.track-box{background:#fff;border:1px solid var(--wd-line);border-radius:16px;padding:28px;display:flex;gap:18px;align-items:end;flex-wrap:wrap;box-shadow:0 8px 24px rgba(20,40,80,.04)}
.track-box .fg{flex:1 1 220px}
.track-box label{display:block;font-size:13px;font-weight:700;color:#3f5268;margin-bottom:6px}
.track-box input{width:100%;padding:13px 14px;border:1px solid #d6deea;border-radius:10px;font:inherit;font-size:15px}
.track-box .btn{padding:14px 24px}

/* faq */
.faq-list{max-width:860px;margin:0 auto;display:flex;flex-direction:column;gap:12px}
.faq-item{background:#fff;border:1px solid var(--wd-line);border-radius:12px;overflow:hidden}
.faq-q{width:100%;text-align:left;padding:20px 22px;background:#fff;border:0;font:inherit;font-size:16px;font-weight:700;color:var(--wd-navy);cursor:pointer;display:flex;justify-content:space-between;gap:16px;align-items:center}
.faq-q i{color:var(--wd-blue);transition:.2s}
.faq-a{display:none;padding:0 22px 20px;color:var(--wd-muted);font-size:15px;line-height:1.7}
.faq-item.open .faq-a{display:block}
.faq-item.open .faq-q i{transform:rotate(180deg)}

/* cta/footer */
.cta-band{background:linear-gradient(135deg,var(--wd-blue),#155fc0);color:#fff;padding:56px 0}
.cta-row{display:flex;align-items:center;justify-content:space-between;gap:24px;flex-wrap:wrap}
.cta-row h2{margin:0 0 8px;font-size:34px;letter-spacing:-.02em}
.cta-row p{margin:0;color:#dcebff;font-size:17px}
.footer{background:#0a182b;color:#c3d2e6;padding:56px 0 0}
.footer-grid{display:grid;grid-template-columns:1.2fr .7fr .8fr 1fr;gap:36px;padding-bottom:36px;border-bottom:1px solid rgba(255,255,255,.1)}
.footer .brand{color:#fff;margin-bottom:16px;display:inline-flex}
.footer p{color:#9fb2ca;font-size:15px;line-height:1.7;margin:0 0 16px}
.footer h4{color:#fff;margin:0 0 16px;font-size:16px}
.footer ul{list-style:none;padding:0;margin:0;display:flex;flex-direction:column;gap:10px}
.footer a{color:#b9cbe0;text-decoration:none;font-size:15px}
.footer a:hover{color:#fff}
.footer-contact li{display:flex;gap:10px;align-items:flex-start}
.footer-contact i{color:var(--wd-cyan);margin-top:4px;width:16px}
.footer-bottom{padding:22px 0;color:#8ea3bd;font-size:14px;display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap}
.footer-bottom-right{display:flex;align-items:center;gap:14px;flex-wrap:wrap}
.footer-top-link{display:inline-flex;align-items:center;gap:6px;padding:6px 12px;border-radius:999px;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.16);color:#fff !important;font-size:13px !important;font-weight:600;transition:.2s ease}
.footer-top-link:hover{background:var(--wd-blue);border-color:var(--wd-blue);transform:translateY(-1px)}
@media (max-width: 1320px){.footer-bottom{padding-right:72px}}
.wa-float{position:fixed;right:22px;bottom:22px;width:58px;height:58px;border-radius:50%;background:#25d366;color:#fff;display:grid;place-items:center;font-size:30px;box-shadow:0 12px 28px rgba(37,211,102,.35);text-decoration:none;z-index:60}
.wa-float:hover{transform:scale(1.04)}

@media (max-width: 1024px){
  .hero-grid,.band-grid,.request-wrap{grid-template-columns:1fr}
  .hero-card{max-width:100%;margin:0}
  .services-grid,.how-grid,.trustbar-grid{grid-template-columns:repeat(2,1fr)}
  .footer-grid{grid-template-columns:1fr 1fr}
}
@media (max-width: 720px){
  .container{width:min(1160px,calc(100% - 32px))}
  .topbar .items span.hide-m{display:none}
  .mobile-toggle{display:inline-block}
  .nav-links,.nav-cta .btn-outline{display:none}
  .nav.open .nav-links{display:flex;flex-direction:column;position:absolute;top:100%;left:0;right:0;background:#fff;border-bottom:1px solid var(--wd-line);padding:18px 24px;align-items:flex-start}
  .hero{padding:44px 0 36px}
  .hero h1{font-size:36px}
  .hero p{font-size:16px}
  .section{padding:56px 0}
  .section-head h2,.request-info h2,.band h2{font-size:30px}
  .services-grid,.how-grid,.trustbar-grid,.form-grid,.check-list,.stat-cards,.footer-grid{grid-template-columns:1fr}
  .form-card{padding:22px}
  .cta-row h2{font-size:28px}
}
</style>


