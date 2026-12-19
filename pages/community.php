<?php if (empty($community)): ?>
  <section class="empty-state"><span class="empty-icon">✳</span><h1>Community not found</h1><p>This community may have been removed. Explore other communities to find your people.</p><a class="button button-primary" href="<?= e(url("communities")) ?>">Explore communities</a></section>
<?php else: ?>
  <section class="community-hero">
    <div class="community-hero-main"><span class="community-hero-mark" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($community["name"], 0, 1))) ?></span><div><?php if ($community["category_name"]): ?><a class="community-topic" href="<?= e(url("categories")) ?>"><?= e($community["category_name"]) ?></a><?php endif; ?><h1><?= e($community["name"]) ?></h1><p><?= e($community["description"]) ?></p><span class="community-creator">Started by <a href="<?= e(url("profile", ["username" => $community["creator_username"]])) ?>"><?= e($community["creator_name"]) ?></a> · <?= (int) $community["member_count"] ?> <?= (int) $community["member_count"] === 1 ? "member" : "members" ?></span></div></div>
    <div class="community-hero-actions">
      <?php if (current_user() && (int) $community["is_member"]): ?><form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="community_toggle"><input type="hidden" name="community_id" value="<?= (int) $community["id"] ?>"><button class="button button-outline">✓ Joined</button></form><?php elseif (current_user()): ?><form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="community_toggle"><input type="hidden" name="community_id" value="<?= (int) $community["id"] ?>"><button class="button button-primary">＋ Join community</button></form><?php else: ?><a class="button button-primary" href="<?= e(url("login", ["return" => url("community", ["id" => (int) $community["id"]])])) ?>">Sign in to join</a><?php endif; ?>
      <?php if (current_user() && (int) $community["is_member"]): ?><a class="button button-primary" href="<?= e(url("ask", ["community_id" => (int) $community["id"]])) ?>">＋ Post to community</a><?php endif; ?>
    </div>
    <?php if (current_user() && (int) $community["creator_id"] === (int) current_user()["id"]): ?>
      <form class="community-invite-form" method="post">
        <?= csrf_field() ?><input type="hidden" name="action" value="community_invite_create"><input type="hidden" name="community_id" value="<?= (int) $community["id"] ?>">
        <label for="community-invitee">Add members</label>
        <div><input id="community-invitee" name="invitee" type="text" maxlength="190" autocomplete="off" placeholder="Username or email" required><button class="button button-primary" type="submit">＋ Send invitation</button></div>
      </form>
    <?php endif; ?>
  </section>
  <section class="community-feed-section"><div class="section-heading"><div><p class="eyebrow">THE CONVERSATION</p><h2>Latest posts</h2></div><a class="text-link" href="<?= e(url("communities")) ?>">← All communities</a></div>
    <?php if ($questions): foreach ($questions as $q) { include __DIR__ . "/../includes/question_card.php"; } else: ?>
      <div class="community-empty compact"><span class="empty-icon">✦</span><h2>Start the first conversation.</h2><p>Share a thoughtful question and help this community get going.</p><?php if (current_user() && (int) $community["is_member"]): ?><a class="button button-primary" href="<?= e(url("ask", ["community_id" => (int) $community["id"]])) ?>">Post to community <span>↗</span></a><?php endif; ?></div>
    <?php endif; ?>
  </section>
<?php endif; ?>
