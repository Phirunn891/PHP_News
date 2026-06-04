<?php
// ── DETAIL / ARTICLE PAGE ──────────────────────────────────────
// Uses: $news, findNewsById(), newsByCategory(), khmerDate(), badge(), excerpt()
$id      = (int)($_GET['id'] ?? 0);
$article = findNewsById($id);

if (!$article):
?>
<div class="container" style="padding:80px 20px;text-align:center;">
  <h2 style="font-family:'Playfair Display','Kantumruy Pro',serif;font-size:28px;margin-bottom:12px;">
    រកមិនឃើញអត្ថបទ
  </h2>
  <p style="color:var(--muted);margin-bottom:20px;">
    អត្ថបទដែលអ្នកស្វែងរកមិនមានទេ ឬត្រូវបានលប់ចោល។
  </p>
  <a href="?" style="background:var(--red);color:#fff;padding:10px 22px;
     font-size:12px;font-weight:700;letter-spacing:.08em;
     text-transform:uppercase;border-radius:3px;">← ត្រឡប់ទំព័រដើម</a>
</div>
<?php else:

  $images  = is_array($article['image']) ? $article['image'] : [$article['image']];
  $hero    = $images[0];
  $gallery = array_slice($images, 1);
  $kdate   = khmerDate($article['date']);
  $related = array_filter(newsByCategory($article['category']), fn($a) => $a['id'] !== $article['id']);
  $related = array_slice(array_values($related), 0, 3);
?>

<div class="container" style="padding:36px 20px;">

  <!-- Breadcrumb -->
  <nav style="font-size:11px;color:var(--muted);margin-bottom:20px;" aria-label="breadcrumb">
    <a href="?" style="color:var(--muted);">ទំព័រដើម</a> &nbsp;/&nbsp;
    <a href="?page=all&cat=<?php
      global $categories;
      $slug = array_search($article['category'], $categories) ?: '';
      echo htmlspecialchars($slug);
    ?>" style="color:var(--muted);"><?= htmlspecialchars($article['category']) ?></a>
    &nbsp;/&nbsp;
    <span style="color:var(--ink);"><?= htmlspecialchars(mb_substr($article['title'], 0, 40)) ?>…</span>
  </nav>

  <div style="max-width:720px;margin:0 auto;">

    <!-- Article header -->
    <?= badge($article['category']) ?>
    <h1 style="font-family:'Playfair Display','Kantumruy Pro',serif;font-size:clamp(22px,4vw,34px);
               font-weight:900;line-height:1.3;margin:14px 0 10px;color:var(--ink);">
      <?= htmlspecialchars($article['title']) ?>
    </h1>
    <p class="byline" style="font-size:12px;margin-bottom:22px;">
      <?= $kdate ?>
    </p>

    <!-- Hero image -->
    <img src="<?= $hero ?>" alt="<?= htmlspecialchars($article['title']) ?>"
         style="width:100%;height:380px;object-fit:cover;border-radius:3px;
                display:block;margin-bottom:24px;">

    <!-- Article body -->
    <div style="font-family:'Source Serif 4','Kantumruy Pro',serif;font-size:16px;
                line-height:2;color:#333;">
      <?php
        $paragraphs = preg_split('/\n{2,}/', trim($article['content']));
        foreach ($paragraphs as $p) {
            $p = trim($p);
            if ($p !== '') echo '<p style="margin-bottom:18px;">' . nl2br(htmlspecialchars($p)) . '</p>';
        }
      ?>
    </div>

    <!-- Extra gallery images -->
    <?php if ($gallery): ?>
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));
                gap:10px;margin-top:28px;">
      <?php foreach($gallery as $img): ?>
      <img src="<?= $img ?>" alt="" loading="lazy"
           style="width:100%;height:160px;object-fit:cover;border-radius:3px;">
      <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <!-- Back link -->
    <div style="margin-top:36px;padding-top:20px;border-top:1px solid var(--border);">
      <a href="javascript:history.back()"
         style="font-size:12px;font-weight:700;color:var(--muted);
                letter-spacing:.06em;text-transform:uppercase;">← ត្រឡប់ក្រោយ</a>
    </div>
  </div>

  <!-- Related Articles -->
  <?php if ($related): ?>
  <div style="margin-top:48px;border-top:3px solid var(--ink);padding-top:24px;">
    <div class="section-label">ព័ត៌មានពាក់ព័ន្ធ — <?= htmlspecialchars($article['category']) ?></div>
    <div class="intl-grid">
      <?php foreach($related as $art):
        $card = $art; $type = 'intl-card'; include __DIR__ . '/../components/card.php';
      endforeach; ?>
    </div>
  </div>
  <?php endif; ?>

</div>
<?php endif; ?>
