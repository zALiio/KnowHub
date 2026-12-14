<?php if ($total > $perPage): ?>
  <nav class="pagination" aria-label="Result pages">
    <?php if ($pageNum > 1): ?>
      <a href="<?= e(url($page, $paginationParams + ["p" => $pageNum - 1])) ?>">← Previous</a>
    <?php endif; ?>
    <span>Page <?= $pageNum ?> of <?= (int) ceil($total / $perPage) ?></span>
    <?php if ($pageNum < (int) ceil($total / $perPage)): ?>
      <a href="<?= e(url($page, $paginationParams + ["p" => $pageNum + 1])) ?>">Next →</a>
    <?php endif; ?>
  </nav>
<?php endif; ?>
