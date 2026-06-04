<?php
?>
<!-- FOOTER -->
<footer>
  <div class="footer-inner">
    <div>
      <h4>អង្គរ​ញ្យូស</h4>
      <p style="font-size:12px;line-height:1.8;">
        ព័ត៌មានកម្ពុជា ជាតិ អន្តរជាតិ កីឡា និងបច្ចេកវិទ្យា។
        ទុកចិត្តបាន · ឯករាជ្យ · ត្រឹមត្រូវ
      </p>
    </div>
    <div>
      <h4>ប្រភេទព័ត៌មាន</h4>
      <ul>
        <?php foreach($categories as $slug => $label): ?>
          <li>
            <a href="?page=all&cat=<?= $slug ?>">
              <i class="<?= $icons[$slug] ?>" style="margin-right:5px;font-size:11px;"></i>
              <?= $label ?>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div>
      <h4>ទំព័រ</h4>
      <ul>
        <li><a href="?">ទំព័រដើម</a></li>
        <li><a href="?page=all">ព័ត៌មានទាំងអស់</a></li>
        <li><a href="?page=search">ស្វែងរក</a></li>
      </ul>
    </div>
    <div>
      <h4>ទំនាក់ទំនង</h4>
      <ul>
        <?php foreach(['Facebook','Telegram','YouTube','Twitter / X'] as $s): ?>
          <li><a href="#"><?= $s ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
  <p class="footer-copy">
    &copy; <?= date('Y') ?> អង្គរ​ញ្យូស · រក្សាសិទ្ធិគ្រប់យ៉ាង
  </p>
</footer>
