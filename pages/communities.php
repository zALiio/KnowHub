<section class="community-directory-intro">
  <div>
    <p class="eyebrow">FIND YOUR PEOPLE</p>
    <h1>Communities for every curiosity.</h1>
    <p>Join a place to learn together, share projects, and keep conversations focused on what you love.</p>
  </div>
  <a class="button button-primary" href="<?= e(url("start-community")) ?>"><span>＋</span> Start community</a>
</section>
<div class="community-directory-heading"><div><span class="eyebrow">DISCOVER</span><h2>Explore communities</h2></div><span><?= count($communities) ?> <?= count($communities) === 1 ? "community" : "communities" ?></span></div>
<?php if ($communities): ?>
  <section class="community-grid">
    <?php foreach ($communities as $item): ?>
      <article class="community-card">
        <a class="community-card-main" href="<?= e(url("community", ["id" => (int) $item["id"]])) ?>">
          <span class="community-card-mark" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($item["name"], 0, 1))) ?></span>
          <span class="community-card-arrow" aria-hidden="true">↗</span>
          <?php if ($item["category_name"]): ?><span class="community-topic"><?= e($item["category_name"]) ?></span><?php endif; ?>
          <h2><?= e($item["name"]) ?></h2>
          <p><?= e($item["description"]) ?></p>
        </a>
        <div class="community-card-bottom">
          <span><?= (int) $item["member_count"] ?> <?= (int) $item["member_count"] === 1 ? "member" : "members" ?> · <?= (int) $item["question_count"] ?> <?= (int) $item["question_count"] === 1 ? "post" : "posts" ?></span>
          <?php if (current_user()): ?>
            <?php if ((int) $item["is_member"]): ?><a class="community-member-link" href="<?= e(url("community", ["id" => (int) $item["id"]])) ?>">Open community</a><?php else: ?>
              <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="community_toggle"><input type="hidden" name="community_id" value="<?= (int) $item["id"] ?>"><button class="community-join">Join</button></form>
            <?php endif; ?>
          <?php else: ?><a class="community-member-link" href="<?= e(url("login", ["return" => url("community", ["id" => (int) $item["id"]])])) ?>">Join</a><?php endif; ?>
        </div>
      </article>
    <?php endforeach; ?>
  </section>
<?php else: ?>
  <section class="community-empty"><span class="empty-icon">✳</span><h2>Your next favorite community starts here.</h2><p>Be the first to bring people together around an idea.</p><a class="button button-primary" href="<?= e(url("start-community")) ?>">Start community <span>↗</span></a></section>
<?php endif; ?>
