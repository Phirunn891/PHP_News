<?php
// ── ALL NEWS PAGE ──────────────────────────────────────────────
// Uses: $news, $categories, $icons — from db.php
$filter_slug = $_GET['cat'] ?? '';
$filter_label = $categories[$filter_slug] ?? '';

$articles = $filter_slug
    ? newsByCategory($filter_slug)
    : $news;
?>

<div class="container" style="padding-top:28px;padding-bottom:40px;">

  <div class="section-label">
    <?= $filter_label ?: 'ព័ត៌មានទាំងអស់' ?>
  </div>

  <!-- Category filter tabs -->
  <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:24px;">
    <a href="?page=all"
       style="display:inline-flex;align-items:center;gap:5px;font-size:11px;font-weight:700;
              padding:6px 14px;border:1px solid var(--border);border-radius:3px;
              <?= !$filter_slug ? 'background:var(--ink);color:#fff;border-color:var(--ink);' : 'color:var(--muted);' ?>">
      ទាំងអស់
    </a>
    <?php foreach($categories as $slug => $label): ?>
    <a href="?page=all&cat=<?= $slug ?>"
       style="display:inline-flex;align-items:center;gap:5px;font-size:11px;font-weight:700;
              padding:6px 14px;border:1px solid var(--border);border-radius:3px;
              <?= $filter_slug === $slug ? 'background:var(--ink);color:#fff;border-color:var(--ink);' : 'color:var(--muted);' ?>">
      <i class="<?= $icons[$slug] ?>"></i> <?= $label ?>
    </a>
    <?php endforeach; ?>
  </div>

  <!-- Article count -->
  <p style="font-size:12px;color:var(--muted);margin-bottom:18px;">
    <?= count($articles) ?> អត្ថបទ<?= $filter_label ? ' ក្នុង ' . $filter_label : '' ?>
  </p>

  <!-- Articles grid -->
  <?php if ($articles): ?>
  <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:24px;">
    <?php foreach($articles as $art):
      $card = $art; $type = 'intl-card'; include __DIR__ . '/../components/card.php';
    endforeach; ?>
  </div>
  <?php else: ?>
  <div style="text-align:center;padding:60px 0;color:var(--muted);">
    <p style="font-size:16px;">មិនមានអត្ថបទនៅក្នុងប្រភេទនេះទេ</p>
    <a href="?page=all" style="display:inline-block;margin-top:14px;font-size:12px;font-weight:700;
       color:var(--red);letter-spacing:.06em;text-transform:uppercase;">← មើលទាំងអស់</a>
  </div>
  <?php endif; ?>

</div>
