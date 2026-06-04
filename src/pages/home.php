<?php
// ── HOME PAGE ──────────────────────────────────────────────────
// Uses: $news, $categories — from db.php
$featured      = $news[0];
$recent        = array_slice($news, 1, 4);
$sports_news   = newsByCategory('sports');
$national_news = newsByCategory('national');
?>

<!-- MAIN CONTENT -->
<div class="container">
  <div class="main-grid">

    <!-- LEFT: FEATURED + RECENT -->
    <main>
      <div class="section-label">ព័ត៌មានថ្មី</div>

      <!-- Featured Article -->
      <?php $card = $featured; $type = 'featured'; include __DIR__ . '/../components/card.php'; ?>

      <!-- Recent Articles -->
      <?php foreach($recent as $article):
        $card = $article; $type = 'news-item'; include __DIR__ . '/../components/card.php';
      endforeach; ?>
    </main>

    <!-- RIGHT: SIDEBAR -->
    <aside class="sidebar">

      <!-- Search Box -->
      <div class="morning-archive">
        <h3>ស្វែងរកព័ត៌មាន</h3>
        <p>ស្វែងរកអត្ថបទព័ត៌មានដែលអ្នកចង់ដឹង</p>
        <form method="GET" action="">
          <input type="hidden" name="page" value="search">
          <input type="text" name="q" placeholder="ស្វែងរក…">
          <button type="submit">ស្វែងរក</button>
        </form>
      </div>

      <!-- Category Links -->
      <div class="sidebar-section">
        <div class="section-label">ប្រភេទព័ត៌មាន</div>
        <?php foreach($categories as $slug => $label): ?>
        <a href="?page=all&cat=<?= $slug ?>"
           style="display:flex;align-items:center;gap:8px;padding:10px 0;border-bottom:1px solid var(--border);color:var(--ink);font-size:13px;">
          <i class="<?= $icons[$slug] ?>"></i>
          <span><?= $label ?></span>
          <span style="margin-left:auto;font-size:10px;color:var(--muted);"><?= count(newsByCategory($slug)) ?> អត្ថបទ</span>
        </a>
        <?php endforeach; ?>
      </div>

      <!-- Latest Sports -->
      <?php if ($sports_news): ?>
      <div class="sidebar-section" style="margin-top:24px;">
        <div class="section-label">កីឡា</div>
        <?php foreach(array_slice($sports_news, 0, 3) as $art):
          $card = $art; $type = 'sidebar-item'; include __DIR__ . '/../components/card.php';
        endforeach; ?>
      </div>
      <?php endif; ?>

    </aside>
  </div><!-- /main-grid -->

  <!-- NATIONAL NEWS SECTION -->
  <?php if ($national_news): ?>
  <div class="intl-section">
    <div class="section-label">ព័ត៌មានជាតិ</div>
    <div class="intl-grid">
      <?php foreach(array_slice($national_news, 0, 3) as $art):
        $card = $art; $type = 'intl-card'; include __DIR__ . '/../components/card.php';
      endforeach; ?>
    </div>
    <?php $nat_row = array_slice($national_news, 3, 2); ?>
    <?php if ($nat_row): ?>
    <div class="intl-row">
      <?php foreach($nat_row as $art):
        $card = $art; $type = 'intl-row'; include __DIR__ . '/../components/card.php';
      endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
  <?php endif; ?>

</div><!-- /container -->
