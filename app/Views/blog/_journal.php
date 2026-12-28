<?php
/**
 * Blog archive (journal) layout, shared by blog/index.php and blog/category.php.
 *
 * Expects:
 *   $iht_categories  array   all categories from _data.php
 *   $iht_posts       array   all posts from _data.php
 *   $j_active        ?string active category slug, or null for "All"
 *   $j_heading       string  H1 text (may contain entities)
 *   $j_sub           string  intro paragraph
 *   $j_eyebrow       string  small label above the H1
 */

$j_active   = $j_active ?? null;
$per_page   = 12;
$all_count  = count($iht_posts);
$list       = iht_latest_posts($j_active ? iht_posts_by_category($j_active, $iht_posts) : $iht_posts, PHP_INT_MAX);
$total      = count($list);
$pages      = max(1, (int) ceil($total / $per_page));
$page       = max(1, min($pages, (int) (service('request')->getGet('page') ?? 1)));
$offset     = ($page - 1) * $per_page;
$page_posts = array_slice($list, $offset, $per_page);
$page_base  = $j_active ? base_url('blog/' . $j_active) . '/' : base_url('blog') . '/';

$counts = [];
foreach ($iht_posts as $p) {
    $counts[$p['category_slug']] = ($counts[$p['category_slug']] ?? 0) + 1;
}
?>
<main class="jr" id="top">

  <section class="jr-hero" aria-labelledby="jrHeading">
    <div class="jr-wrap">
      <?php if ($j_active): ?>
      <nav class="jr-crumbs" aria-label="Breadcrumb">
        <a href="<?= base_url() ?>">Home</a><span aria-hidden="true">/</span>
        <a href="<?= base_url('blog') ?>/">Blog</a><span aria-hidden="true">/</span>
        <span aria-current="page"><?= $iht_categories[$j_active]['label'] ?></span>
      </nav>
      <?php endif; ?>
      <p class="jr-eyebrow">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2l1.8 5.5H19l-4.2 3.1 1.6 5.4L12 12.8 7.6 16l1.6-5.4L5 7.5h5.2z"/></svg>
        <?= $j_eyebrow ?>
      </p>
      <h1 id="jrHeading"><?= $j_heading ?></h1>
      <p class="jr-sub"><?= $j_sub ?></p>
    </div>
  </section>

  <section class="jr-filters" aria-label="Browse articles">
    <div class="jr-wrap jr-filter-row">
      <nav class="jr-chips" aria-label="Blog categories">
        <a class="jr-chip<?= $j_active ? '' : ' is-active' ?>" href="<?= base_url('blog') ?>/"<?= $j_active ? '' : ' aria-current="page"' ?>>
          All <span class="jr-count"><?= $all_count ?></span>
        </a>
        <?php foreach ($iht_categories as $s => $c):
          $n = $counts[$s] ?? 0;
          if ($n === 0 && $s !== $j_active) continue; ?>
        <a class="jr-chip<?= $s === $j_active ? ' is-active' : '' ?>" href="<?= base_url('blog') ?>/<?= $s ?>/"<?= $s === $j_active ? ' aria-current="page"' : '' ?>>
          <?= $c['label'] ?> <span class="jr-count"><?= $n ?></span>
        </a>
        <?php endforeach; ?>
      </nav>
      <div class="jr-search" role="search">
        <label class="jr-sr" for="jrSearch">Search articles</label>
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 18a8 8 0 1 1 0-16 8 8 0 0 1 0 16Zm11.7 2.3-5.1-5.1a10 10 0 1 0-1.4 1.4l5.1 5.1a1 1 0 0 0 1.4-1.4Z"/></svg>
        <input id="jrSearch" type="search" placeholder="Search articles, e.g. FUE, recovery, cost" autocomplete="off">
      </div>
    </div>
  </section>

  <section class="jr-list" aria-label="Articles">
    <div class="jr-wrap">
      <p class="jr-showing" id="jrShowing">
        <?php if ($total): ?>
          Showing <?= $offset + 1 ?>&ndash;<?= $offset + count($page_posts) ?> of <?= $total ?> article<?= $total === 1 ? '' : 's' ?>
        <?php else: ?>
          No articles in this category yet.
        <?php endif; ?>
      </p>

      <div class="jr-grid" id="jrGrid">
        <?php foreach ($page_posts as $p): ?>
        <?= iht_render_card($p, '', $iht_categories[$p['category_slug']]['label'] ?? '') ?>
        <?php endforeach; ?>
      </div>

      <div class="jr-empty" id="jrEmpty" hidden>
        <h2>No articles match your search</h2>
        <p>Try another word, such as <strong>PRP</strong>, <strong>FUE</strong> or <strong>recovery</strong>.</p>
        <button type="button" class="jr-btn-ghost" id="jrClear">Clear search</button>
      </div>

      <?php if ($pages > 1): ?>
      <nav class="jr-pager" aria-label="Pagination">
        <span class="jr-pager-info">Page <?= $page ?> of <?= $pages ?> (<?= $total ?> articles)</span>
        <div class="jr-pager-nums">
          <?php if ($page > 1): ?>
          <a class="jr-pg" href="<?= $page_base ?>?page=<?= $page - 1 ?>" aria-label="Previous page">&#8249;</a>
          <?php endif; ?>
          <?php
          $prev = null;
          for ($i = 1; $i <= $pages; $i++):
            if (! ($i === 1 || $i === $pages || abs($i - $page) <= 1)) continue;
            if ($prev && $i - $prev > 1): ?><span class="jr-pg-gap">&hellip;</span><?php endif;
            if ($i === $page): ?>
              <span class="jr-pg is-current" aria-current="page"><?= $i ?></span>
            <?php else: ?>
              <a class="jr-pg" href="<?= $page_base ?>?page=<?= $i ?>"><?= $i ?></a>
            <?php endif;
            $prev = $i;
          endfor; ?>
          <?php if ($page < $pages): ?>
          <a class="jr-pg" href="<?= $page_base ?>?page=<?= $page + 1 ?>" aria-label="Next page">&#8250;</a>
          <?php endif; ?>
        </div>
      </nav>
      <?php endif; ?>
    </div>
  </section>

</main>

<script>
(function () {
  var input = document.getElementById('jrSearch');
  var grid = document.getElementById('jrGrid');
  var empty = document.getElementById('jrEmpty');
  var showing = document.getElementById('jrShowing');
  var clear = document.getElementById('jrClear');
  if (!input || !grid) return;
  var cards = Array.prototype.slice.call(grid.querySelectorAll('.jr-card'));
  var original = showing ? showing.innerHTML : '';
  function run() {
    var q = input.value.trim().toLowerCase();
    var shown = 0;
    cards.forEach(function (c) {
      var hit = !q || (c.getAttribute('data-title') || '').indexOf(q) !== -1;
      c.hidden = !hit;
      if (hit) shown++;
    });
    if (empty) empty.hidden = !(q && shown === 0);
    if (showing) showing.innerHTML = q ? (shown + ' matching article' + (shown === 1 ? '' : 's') + ' on this page') : original;
  }
  input.addEventListener('input', run);
  input.addEventListener('keydown', function (e) { if (e.key === 'Escape') { input.value = ''; run(); } });
  if (clear) clear.addEventListener('click', function () { input.value = ''; run(); input.focus(); });
})();
</script>
