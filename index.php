<?php

require_once __DIR__ . '/Router.php';
require_once __DIR__ . '/src/data/db.php';

// ── Register routes ──────────────────────────────────────────
$router = new Router();
$router->setDefault('home');
$router->register('home',   __DIR__ . '/src/pages/home.php');
$router->register('all',    __DIR__ . '/src/pages/all.php');
$router->register('detail', __DIR__ . '/src/pages/detail.php');
$router->register('search', __DIR__ . '/src/pages/search.php');

// Resolve the page file before output starts
$page_file   = $router->dispatch();
$active_page = $_GET['page'] ?? 'home';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>អង្គរ​ញូ — ព័ត៌មានកម្ពុជា</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:ital,wght@0,100..700;1,100..700&family=Playfair+Display:wght@400;700;900&family=Source+Serif+4:ital,wght@0,300;0,400;0,600;1,400&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<style>

  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  :root {
    --red:    #c0392b;
    --navy:   #1a2744;
    --ink:    #1c1c1c;
    --muted:  #666;
    --light:  #f5f3ee;
    --border: #ddd8cf;
    --white:  #ffffff;
    --col:    860px;
  }

  body {
    font-family: 'Kantumruy Pro', 'DM Sans', sans-serif;
    background: var(--light);
    color: var(--ink);
    font-size: 15px;
    line-height: 1.6;
  }

  a { text-decoration: none; color: inherit; }

  /* ── TOP BAR ── */
  .topbar {
    background: var(--red);
    color: #fff;
    font-size: 11px;
    font-weight: 500;
    letter-spacing: .05em;
    text-align: center;
    padding: 5px 20px;
    text-transform: uppercase;
  }

  /* ── MASTHEAD ── */
  .masthead {
    background: var(--white);
    border-bottom: 3px solid var(--ink);
    padding: 18px 20px 14px;
    text-align: center;
  }
  .masthead h1 {
    font-family: 'Playfair Display', 'Kantumruy Pro', serif;
    font-size: clamp(32px, 6vw, 64px);
    font-weight: 900;
    letter-spacing: -.02em;
    line-height: 1;
    color: var(--ink);
  }
  .masthead-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    max-width: var(--col);
    margin: 8px auto 0;
    font-size: 11px;
    color: var(--muted);
    border-top: 1px solid var(--border);
    padding-top: 8px;
  }

  /* ── NAV ── */
  nav {
    background: var(--ink);
    display: flex;
    justify-content: center;
    gap: 0;
    overflow-x: auto;
  }
  nav a {
    color: #ccc;
    font-size: 11px;
    font-weight: 500;
    letter-spacing: .08em;
    text-transform: uppercase;
    padding: 11px 18px;
    transition: color .2s, background .2s;
    white-space: nowrap;
  }
  nav a:hover, nav a.active { color: #fff; background: var(--red); }

  /* ── TICKER ── */
  .ticker {
    background: var(--navy);
    color: #fff;
    font-size: 12px;
    display: flex;
    align-items: center;
    overflow: hidden;
    height: 32px;
  }
  .ticker-label {
    background: var(--red);
    font-weight: 700;
    font-size: 10px;
    letter-spacing: .1em;
    text-transform: uppercase;
    padding: 0 14px;
    height: 100%;
    display: flex;
    align-items: center;
    flex-shrink: 0;
  }
  .ticker-track {
    display: flex;
    animation: ticker 28s linear infinite;
    white-space: nowrap;
  }
  .ticker-track span { padding: 0 40px; opacity: .85; }
  .ticker-track span::before { content: '◆'; margin-right: 14px; opacity: .4; font-size: 8px; }
  @keyframes ticker { from { transform: translateX(0); } to { transform: translateX(-50%); } }

  /* ── LAYOUT ── */
  .container { max-width: var(--col); margin: 0 auto; padding: 0 20px; }
  .main-grid { display: grid; grid-template-columns: 1fr 280px; gap: 28px; padding: 28px 0; }
  .section-label {
    font-size: 10px;
    font-weight: 700;
    letter-spacing: .12em;
    text-transform: uppercase;
    color: var(--red);
    border-bottom: 2px solid var(--red);
    padding-bottom: 6px;
    margin-bottom: 18px;
  }

  /* ── FEATURED ── */
  .featured { margin-bottom: 28px; }
  .featured img {
    width: 100%;
    height: 340px;
    object-fit: cover;
    display: block;
    filter: brightness(.95);
  }
  .featured-body { padding: 16px 0 0; border-bottom: 1px solid var(--border); padding-bottom: 20px; }
  .featured-body h2 {
    font-family: 'Playfair Display', 'Kantumruy Pro', serif;
    font-size: 28px;
    font-weight: 700;
    line-height: 1.25;
    margin: 8px 0 10px;
    color: var(--ink);
  }
  .featured-body h2 a:hover { color: var(--red); }
  .featured-body p { font-family: 'Source Serif 4', 'Kantumruy Pro', serif; font-size: 15px; color: #444; line-height: 1.7; }
  .byline { font-size: 11px; color: var(--muted); margin-top: 10px; }
  .byline strong { color: var(--ink); }

  /* ── NEWS LIST ── */
  .news-item {
    display: grid;
    grid-template-columns: 88px 1fr;
    gap: 12px;
    padding: 14px 0;
    border-bottom: 1px solid var(--border);
    transition: background .15s;
  }
  .news-item:last-child { border-bottom: none; }
  .news-item img { width: 88px; height: 66px; object-fit: cover; border-radius: 2px; }
  .news-item h3 {
    font-family: 'Playfair Display', 'Kantumruy Pro', serif;
    font-size: 14px;
    font-weight: 700;
    line-height: 1.35;
    color: var(--ink);
    margin: 4px 0 5px;
  }
  .news-item h3 a:hover { color: var(--red); }
  .news-item p { font-size: 12px; color: var(--muted); line-height: 1.5; }

  /* ── SIDEBAR ── */
  .sidebar {}
  .sidebar-section { margin-bottom: 28px; }
  .morning-archive {
    background: var(--navy);
    color: #fff;
    padding: 18px 16px;
    border-radius: 2px;
    margin-bottom: 24px;
  }
  .morning-archive h3 {
    font-family: 'Playfair Display', 'Kantumruy Pro', serif;
    font-size: 18px;
    font-weight: 700;
    margin-bottom: 6px;
  }
  .morning-archive p { font-size: 12px; opacity: .75; line-height: 1.5; margin-bottom: 12px; }
  .morning-archive input {
    width: 100%;
    padding: 8px 10px;
    font-size: 12px;
    border: none;
    border-radius: 2px;
    margin-bottom: 8px;
    font-family: inherit;
  }
  .morning-archive button {
    width: 100%;
    background: var(--red);
    color: #fff;
    border: none;
    padding: 9px;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .08em;
    text-transform: uppercase;
    cursor: pointer;
    border-radius: 2px;
  }
  .sidebar-item {
    display: grid;
    grid-template-columns: 64px 1fr;
    gap: 10px;
    padding: 10px 0;
    border-bottom: 1px solid var(--border);
  }
  .sidebar-item img { width: 64px; height: 48px; object-fit: cover; border-radius: 2px; }
  .sidebar-item h4 {
    font-family: 'Playfair Display', 'Kantumruy Pro', serif;
    font-size: 12px;
    font-weight: 700;
    line-height: 1.3;
    color: var(--ink);
  }
  .sidebar-item h4 a:hover { color: var(--red); }
  .sidebar-item span { font-size: 10px; color: var(--muted); display: block; margin-top: 4px; }

  /* ── INTERNATIONAL SECTION ── */
  .intl-section { padding: 28px 0; border-top: 3px solid var(--ink); }
  .intl-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 22px; margin-bottom: 22px; }
  .intl-card img { width: 100%; height: 150px; object-fit: cover; display: block; border-radius: 2px; }
  .intl-card h3 {
    font-family: 'Playfair Display', 'Kantumruy Pro', serif;
    font-size: 14px;
    font-weight: 700;
    line-height: 1.35;
    margin: 10px 0 6px;
    color: var(--ink);
  }
  .intl-card h3 a:hover { color: var(--red); }
  .intl-card p { font-size: 12px; color: var(--muted); line-height: 1.5; }
  .intl-row { display: grid; grid-template-columns: 1fr 1fr; gap: 22px; border-top: 1px solid var(--border); padding-top: 20px; }
  .intl-row-item { display: grid; grid-template-columns: 80px 1fr; gap: 12px; }
  .intl-row-item img { width: 80px; height: 60px; object-fit: cover; border-radius: 2px; }
  .intl-row-item h4 {
    font-family: 'Playfair Display', 'Kantumruy Pro', serif;
    font-size: 13px;
    font-weight: 700;
    line-height: 1.35;
    color: var(--ink);
  }
  .intl-row-item h4 a:hover { color: var(--red); }
  .intl-row-item p { font-size: 11px; color: var(--muted); margin-top: 4px; }

  /* ── FOOTER ── */
  footer {
    background: var(--ink);
    color: #aaa;
    padding: 32px 20px 20px;
    margin-top: 20px;
  }
  .footer-inner {
    max-width: var(--col);
    margin: 0 auto;
    display: grid;
    grid-template-columns: 1fr 1fr 1fr 1fr;
    gap: 24px;
    padding-bottom: 20px;
    border-bottom: 1px solid #333;
  }
  footer h4 {
    font-family: 'Playfair Display', 'Kantumruy Pro', serif;
    color: #fff;
    font-size: 14px;
    margin-bottom: 10px;
  }
  footer ul { list-style: none; }
  footer ul li { margin-bottom: 6px; }
  footer ul li a { font-size: 12px; color: #888; }
  footer ul li a:hover { color: #fff; }
  .footer-copy { max-width: var(--col); margin: 14px auto 0; font-size: 11px; color: #555; text-align: center; }

  /* ── HOVER ANIMATIONS ── */
  .news-item, .intl-card, .sidebar-item { transition: opacity .2s; }
  .news-item:hover, .intl-card:hover, .sidebar-item:hover { opacity: .85; }
  .intl-card img, .featured img { transition: transform .4s; overflow: hidden; }
  .intl-card:hover img, .featured:hover img { transform: scale(1.02); }

  @media (max-width: 680px) {
    .main-grid { grid-template-columns: 1fr; }
    .intl-grid { grid-template-columns: 1fr; }
    .intl-row { grid-template-columns: 1fr; }
    .footer-inner { grid-template-columns: 1fr 1fr; }
  }
</style>
</head>
<body>

<?php include __DIR__ . '/src/components/navbar.php'; ?>

<?php include $page_file; ?>

<?php include __DIR__ . '/src/components/footer.php'; ?>

</body>
</html>
