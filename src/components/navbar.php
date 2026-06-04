<?php
$current_page = $_GET['page'] ?? 'home';
$current_cat  = $_GET['cat']  ?? '';
?>
<div class="topbar">ព័ត៌មានថ្មីៗ — ខ្លឹម · ទាន់ហេតុការណ៍ · ពេញនិយម</div>
<div class="masthead">
  <a href="?" style="text-decoration:none;">
    <h1 class="kantumruy-pro-regular">អង្គរញូ</h1>
  </a>
  <div class="masthead-meta">
    <span><?= khmerDate(date('Y-m-d')) ?></span>
    <span>ព័ត៌មានជាតិ · អន្តរជាតិ · កីឡា · បច្ចេកវិទ្យា</span>
    <form method="GET" action="" style="display:flex;gap:0;margin:0;">
      <input type="hidden" name="page" value="search">
      <input type="text" name="q" placeholder="ស្វែងរក…"
             style="padding:4px 8px;font-size:11px;border:1px solid var(--border);
                    border-right:none;border-radius:2px 0 0 2px;outline:none;
                    font-family:inherit;width:130px;">
      <button type="submit"
              style="background:var(--red);color:#fff;border:none;
                     padding:4px 10px;font-size:10px;font-weight:700;
                     cursor:pointer;border-radius:0 2px 2px 0;">ស្វែង</button>
    </form>
  </div>
</div>

<!-- NAV -->
<nav>
  <a href="?" class="<?= $current_page === 'home' ? 'active' : '' ?>">ទំព័រដើម</a>
  <?php foreach($categories as $slug => $label): ?>
    <a href="?page=all&cat=<?= $slug ?>"
       class="<?= ($current_page === 'all' && $current_cat === $slug) ? 'active' : '' ?>">
      <?= $label ?>
    </a>
  <?php endforeach; ?>
  <a href="?page=all" class="<?= ($current_page === 'all' && !$current_cat) ? 'active' : '' ?>">
    ទាំងអស់
  </a>
</nav>

<!-- TICKER -->
<div class="ticker">
  <div class="ticker-label">ថ្មី</div>
  <div style="overflow:hidden;flex:1;">
    <div class="ticker-track">
      <?php
        global $news;
        // Duplicate for seamless loop
        $ticker_items = array_merge($news, $news);
        foreach ($ticker_items as $t) {
            echo '<span>' . htmlspecialchars(mb_substr($t['title'], 0, 60)) . '</span>';
        }
      ?>
    </div>
  </div>
</div>
