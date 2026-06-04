<?php
$all_articles = [
  1  => ["id"=>1,"title"=>"The Architectural Legacy of the Republic: Decades of Reform and Resilience","excerpt"=>"A sweeping look at how national infrastructure shaped civic identity across three generations of lawmakers and urban planners fighting for change.","author"=>"Margaret Collins","date"=>"May 12, 2026","category"=>"National","image"=>"https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=600&q=80"],
  2  => ["id"=>2,"title"=>"Aviation Safety Standards Reached New Global Milestones in 2025","excerpt"=>"Regulators confirm the lowest accident rate in recorded history as new AI-assisted cockpit systems roll out across major carriers nationwide.","author"=>"David Park","date"=>"May 11, 2026","category"=>"National","image"=>"https://images.unsplash.com/photo-1436491865332-7a61a109cc05?w=600&q=80"],
  3  => ["id"=>3,"title"=>"Education Reform: The Shift Pre and Post-Interdisciplinary Studies","excerpt"=>"Universities are scrapping century-old departmental walls as students demand curricula that reflect the complex, cross-disciplinary world they are entering.","author"=>"Priya Menon","date"=>"May 10, 2026","category"=>"National","image"=>"https://images.unsplash.com/photo-1523050854058-8df90110c9f1?w=600&q=80"],
  4  => ["id"=>4,"title"=>"Public Infrastructure Project Receives Final Approval for Capital Link","excerpt"=>"The long-debated high-speed rail corridor connecting four metropolitan centres has cleared its final legislative hurdle after eleven years of planning.","author"=>"Thomas Reyes","date"=>"May 9, 2026","category"=>"National","image"=>"https://images.unsplash.com/photo-1474487548417-781cb71495f3?w=600&q=80"],
  5  => ["id"=>5,"title"=>"Urban Poverty: Why Portland Offers Hints and Warnings for the Digital Age","excerpt"=>"A ground-level investigation reveals how one city's bold housing experiment became both a model success and a cautionary tale for planners everywhere.","author"=>"Sandra Lee","date"=>"May 8, 2026","category"=>"National","image"=>"https://images.unsplash.com/photo-1480714378408-67cf0d13bc1b?w=600&q=80"],
  6  => ["id"=>6,"title"=>"Fiscal Policies Shift as Global Markets Stabilise After Quarter of Volatility","excerpt"=>"Central banks across the G20 signal coordinated easing as inflation finally retreats to pre-pandemic levels, raising hopes for a sustained recovery.","author"=>"Aiko Tanaka","date"=>"May 12, 2026","category"=>"International","image"=>"https://images.unsplash.com/photo-1611974789855-9c2a0a7236a3?w=600&q=80"],
  7  => ["id"=>7,"title"=>"Navigating the First Steps: Diplomatic Renewals of the Pacific Bloc","excerpt"=>"After years of fraught negotiations, Pacific nations have signed a landmark cooperation framework covering trade, climate, and mutual defence obligations.","author"=>"Carlos Mendez","date"=>"May 11, 2026","category"=>"International","image"=>"https://images.unsplash.com/photo-1529107386315-e1a2ed48a620?w=600&q=80"],
  8  => ["id"=>8,"title"=>"Silicon Valley's New Directive on Artificial Intelligence Governance","excerpt"=>"Tech giants have accepted a voluntary code that mandates third-party audits of generative AI systems before any public deployment at scale.","author"=>"Lena Brandt","date"=>"May 10, 2026","category"=>"International","image"=>"https://images.unsplash.com/photo-1677442135703-1787eea5ce01?w=600&q=80"],
  9  => ["id"=>9,"title"=>"The Silent Innovations: Chartered Series in Global Artisan Production","excerpt"=>"A UNESCO-backed programme is digitising traditional craft knowledge from over forty countries, preserving techniques at risk of being lost within a generation.","author"=>"Fatima Al-Rashid","date"=>"May 9, 2026","category"=>"International","image"=>"https://images.unsplash.com/photo-1452860606245-08befc0ff44b?w=600&q=80"],
  10 => ["id"=>10,"title"=>"The Final Mandate: Food Education Data for the Next Generation of Policy","excerpt"=>"New WHO data reveals stark disparities in nutritional literacy between nations, prompting calls for a binding international school-meal standards treaty.","author"=>"James Okafor","date"=>"May 8, 2026","category"=>"International","image"=>"https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?w=600&q=80"],
];

$cat = isset($_GET['cat']) ? ucfirst(strtolower($_GET['cat'])) : 'National';
$valid = ['National','International'];
if (!in_array($cat, $valid)) $cat = 'National';

$filtered = array_filter($all_articles, fn($a) => $a['category'] === $cat);

function badge($cat) {
  $bg = $cat === 'National' ? '#c0392b' : '#1a5276';
  return "<span style='background:{$bg};color:#fff;font-size:10px;font-weight:700;letter-spacing:.06em;padding:3px 8px;border-radius:3px;text-transform:uppercase;'>{$cat}</span>";
}
function excerpt($t, $l=100){ return strlen($t)<=$l?$t:substr($t,0,$l).'…'; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $cat ?> — The Archive Gazette</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Source+Serif+4:wght@300;400&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
  :root { --red:#c0392b; --navy:#1a2744; --ink:#1c1c1c; --muted:#666; --light:#f5f3ee; --border:#ddd8cf; --white:#fff; }
  body { font-family: 'DM Sans', sans-serif; background: var(--light); color: var(--ink); }
  a { text-decoration: none; color: inherit; }
  .topbar { background:var(--red);color:#fff;font-size:11px;font-weight:500;letter-spacing:.05em;text-align:center;padding:5px 20px;text-transform:uppercase; }
  .masthead { background:var(--white);border-bottom:3px solid var(--ink);padding:18px 20px 14px;text-align:center; }
  .masthead h1 { font-family:'Playfair Display',serif;font-size:clamp(28px,5vw,52px);font-weight:900;letter-spacing:-.02em; }
  nav { background:var(--ink);display:flex;justify-content:center;overflow-x:auto; }
  nav a { color:#ccc;font-size:11px;font-weight:500;letter-spacing:.08em;text-transform:uppercase;padding:11px 18px;transition:color .2s,background .2s;white-space:nowrap; }
  nav a:hover, nav a.active { color:#fff;background:var(--red); }
  .container { max-width:860px;margin:0 auto;padding:0 20px; }
  .cat-header { padding:28px 0 18px;border-bottom:3px solid var(--ink);margin-bottom:28px; }
  .cat-header h2 { font-family:'Playfair Display',serif;font-size:36px;font-weight:900;color:var(--ink); }
  .cat-header p { font-size:13px;color:var(--muted);margin-top:4px; }
  .cat-tabs { display:flex;gap:0;margin-bottom:28px;border-bottom:1px solid var(--border); }
  .cat-tabs a { font-size:12px;font-weight:500;padding:10px 20px;color:var(--muted);border-bottom:2px solid transparent;margin-bottom:-1px; }
  .cat-tabs a.active { color:var(--red);border-bottom-color:var(--red); }
  .cat-tabs a:hover { color:var(--ink); }
  .articles-grid { display:grid;grid-template-columns:repeat(2,1fr);gap:24px;padding-bottom:40px; }
  .card { background:var(--white);border:1px solid var(--border);border-radius:3px;overflow:hidden;transition:transform .2s; }
  .card:hover { transform:translateY(-2px); }
  .card img { width:100%;height:180px;object-fit:cover;display:block; }
  .card-body { padding:14px 16px 18px; }
  .card-body h3 { font-family:'Playfair Display',serif;font-size:16px;font-weight:700;line-height:1.35;margin:8px 0 8px;color:var(--ink); }
  .card-body h3 a:hover { color:var(--red); }
  .card-body p { font-family:'Source Serif 4',serif;font-size:13px;color:#555;line-height:1.6; }
  .card-meta { font-size:11px;color:var(--muted);margin-top:10px; }
  footer { background:var(--ink);color:#888;padding:20px;margin-top:20px;text-align:center;font-size:12px; }
  footer a { color:#fff;font-family:'Playfair Display',serif;font-size:20px;font-weight:900;display:block;margin-bottom:8px; }
  @media(max-width:580px){ .articles-grid{grid-template-columns:1fr;} }
</style>
</head>
<body>
<div class="topbar">Breaking: Global Markets — Parliament in Session — Climate Summit Day 3</div>
<div class="masthead"><a href="index.php"><h1>The Archive Gazette</h1></a></div>
<nav>
  <?php foreach(['Home','National','International','Politics','Business','Technology','Culture','Opinion'] as $item): ?>
    <?php $href = in_array($item,['National','International']) ? "category.php?cat=".strtolower($item) : ($item==='Home'?'index.php':'#'); ?>
    <a href="<?= $href ?>" <?= $item===$cat?'class="active"':'' ?>><?= $item ?></a>
  <?php endforeach; ?>
</nav>

<div class="container">
  <div class="cat-header">
    <h2><?= $cat ?> News</h2>
    <p><?= count($filtered) ?> articles · The Archive Gazette</p>
  </div>

  <div class="cat-tabs">
    <a href="category.php?cat=national" <?= $cat==='National'?'class="active"':'' ?>>National</a>
    <a href="category.php?cat=international" <?= $cat==='International'?'class="active"':'' ?>>International</a>
  </div>

  <div class="articles-grid">
    <?php foreach($filtered as $art): ?>
    <div class="card">
      <a href="article.php?id=<?= $art['id'] ?>">
        <img src="<?= $art['image'] ?>" alt="">
      </a>
      <div class="card-body">
        <?= badge($art['category']) ?>
        <h3><a href="article.php?id=<?= $art['id'] ?>"><?= htmlspecialchars($art['title']) ?></a></h3>
        <p><?= excerpt($art['excerpt']) ?></p>
        <p class="card-meta"><strong style="color:var(--ink)"><?= $art['author'] ?></strong> · <?= $art['date'] ?></p>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</div>

<footer>
  <a href="index.php">The Archive Gazette</a>
  &copy; 2026 · Independent Journalism Since 1887
</footer>
</body>
</html>
