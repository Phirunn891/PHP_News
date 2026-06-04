<?php
// ── CARD COMPONENT ──────────────────────────────────────────
// Required vars: $card (article array), $type (string)
// Types: 'featured' | 'news-item' | 'intl-card' | 'intl-row' | 'sidebar-item'

if (!isset($card) || !isset($type)) return;

// First image or fallback
$thumb = is_array($card['image']) ? $card['image'][0] : $card['image'];
$kdate = khmerDate($card['date']);
$url   = "?page=detail&id={$card['id']}";

switch ($type):

  case 'featured': ?>
    <div class="featured">
      <a href="<?= $url ?>">
        <img src="<?= $thumb ?>" alt="<?= htmlspecialchars($card['title']) ?>">
      </a>
      <div class="featured-body">
        <?= badge($card['category']) ?>
        <h2><a href="<?= $url ?>"><?= htmlspecialchars($card['title']) ?></a></h2>
        <p><?= htmlspecialchars(excerpt($card['content'], 180)) ?></p>
        <p class="byline"><?= $kdate ?></p>
      </div>
    </div>
    <?php break;

  case 'news-item': ?>
    <div class="news-item">
      <a href="<?= $url ?>"><img src="<?= $thumb ?>" alt=""></a>
      <div>
        <?= badge($card['category']) ?>
        <h3><a href="<?= $url ?>"><?= htmlspecialchars($card['title']) ?></a></h3>
        <p><?= htmlspecialchars(excerpt($card['content'], 110)) ?></p>
        <p class="byline" style="margin-top:4px"><?= $kdate ?></p>
      </div>
    </div>
    <?php break;

  case 'intl-card': ?>
    <div class="intl-card">
      <a href="<?= $url ?>"><img src="<?= $thumb ?>" alt=""></a>
      <?= badge($card['category']) ?>
      <h3><a href="<?= $url ?>"><?= htmlspecialchars($card['title']) ?></a></h3>
      <p><?= htmlspecialchars(excerpt($card['content'], 100)) ?></p>
      <p class="byline" style="margin-top:6px;font-size:11px;"><?= $kdate ?></p>
    </div>
    <?php break;

  case 'intl-row': ?>
    <div class="intl-row-item">
      <a href="<?= $url ?>"><img src="<?= $thumb ?>" alt=""></a>
      <div>
        <?= badge($card['category']) ?>
        <h4><a href="<?= $url ?>"><?= htmlspecialchars($card['title']) ?></a></h4>
        <p><?= htmlspecialchars(excerpt($card['content'], 80)) ?></p>
        <p class="byline" style="margin-top:4px;font-size:10px;"><?= $kdate ?></p>
      </div>
    </div>
    <?php break;

  case 'sidebar-item': ?>
    <div class="sidebar-item">
      <a href="<?= $url ?>"><img src="<?= $thumb ?>" alt=""></a>
      <div>
        <h4><a href="<?= $url ?>"><?= htmlspecialchars($card['title']) ?></a></h4>
        <span><?= $kdate ?></span>
      </div>
    </div>
    <?php break;

endswitch;
