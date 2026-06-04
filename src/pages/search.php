<?php
// ── SEARCH PAGE ────────────────────────────────────────────────
// Uses: $news — from db.php
$query   = trim($_GET['q'] ?? '');
$results = [];

if ($query !== '') {
    $results = array_values(array_filter($news, function($a) use ($query) {
        return mb_stripos($a['title'],   $query) !== false
            || mb_stripos($a['content'], $query) !== false
            || mb_stripos($a['category'],$query) !== false;
    }));
}
?>

<div class="container" style="padding:36px 20px 48px;">

  <!-- Search Box -->
  <div style="max-width:560px;margin:0 auto 32px;">
    <div class="section-label" style="margin-bottom:14px;">ស្វែងរកព័ត៌មាន</div>
    <form method="GET" action="" style="display:flex;gap:0;">
      <input type="hidden" name="page" value="search">
      <input type="text" name="q" value="<?= htmlspecialchars($query) ?>"
             placeholder="ស្វែងរកចំណងជើង ឬប្រភេទ…"
             style="flex:1;padding:11px 14px;font-size:14px;font-family:inherit;
                    border:1px solid var(--border);border-right:none;
                    border-radius:3px 0 0 3px;outline:none;background:#fff;">
      <button type="submit"
              style="background:var(--ink);color:#fff;border:none;
                     padding:11px 20px;font-size:11px;font-weight:700;
                     letter-spacing:.08em;text-transform:uppercase;
                     cursor:pointer;border-radius:0 3px 3px 0;">
        ស្វែងរក
      </button>
    </form>
  </div>

  <!-- Results -->
  <?php if ($query === ''): ?>
    <p style="text-align:center;color:var(--muted);font-size:14px;">
      បញ្ចូលពាក្យគន្លឹះដើម្បីស្វែងរក
    </p>

  <?php elseif (empty($results)): ?>
    <p style="text-align:center;color:var(--muted);font-size:14px;">
      រកមិនឃើញអត្ថបទ "<strong><?= htmlspecialchars($query) ?></strong>"
    </p>

  <?php else: ?>
    <div style="max-width:680px;margin:0 auto;">
      <p style="font-size:12px;color:var(--muted);margin-bottom:16px;">
        រកឃើញ <strong><?= count($results) ?></strong> អត្ថបទ
        សម្រាប់ "<strong><?= htmlspecialchars($query) ?></strong>"
      </p>
      <div style="display:flex;flex-direction:column;">
        <?php foreach($results as $art):
          $card = $art; $type = 'news-item'; include __DIR__ . '/../components/card.php';
        endforeach; ?>
      </div>
    </div>
  <?php endif; ?>

</div>
