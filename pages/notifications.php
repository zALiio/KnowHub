<section class="page-intro notification-intro">
  <div>
    <p class="eyebrow">YOUR COMMUNITY</p>
    <h1>Notifications</h1>
    <p>Updates on the questions, answers, and students you care about.</p>
  </div>
  <?php if ($unreadNotifications): ?>
    <form method="post">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="notifications_read_all">
      <button class="button button-outline">Mark all as read</button>
    </form>
  <?php endif; ?>
</section>
<section class="notification-list" aria-label="Recent notifications">
  <?php if (!$notifications): ?>
    <div class="empty-state">
      <span class="empty-icon">♢</span>
      <h2>You’re all caught up</h2>
      <p>When someone follows you, answers your question, or votes on your post, you’ll see it here.</p>
    </div>
  <?php else: foreach ($notifications as $notification):
      $isFollow = $notification["type"] === "follow";
      $isCommunityInvite = $notification["type"] === "community_invite";
      $voteWord = (int) $notification["vote_value"] === 1 ? "upvoted" : "downvoted";
      $message = match ($notification["type"]) {
          "follow" => "started following you.",
          "answer" => "answered your question:",
          "accepted" => "marked your answer as accepted:",
          "question_vote" => $voteWord . " your question:",
          "answer_vote" => $voteWord . " an answer on:",
          "community_invite" => "invited you to join this community:",
          default => "interacted with your post.",
      };
  ?>
    <?php if ($isCommunityInvite): ?>
      <article class="notification-row notification-invitation <?= $notification["read_at"] === null ? "unread" : "" ?>">
        <?= avatar_markup($notification["actor_avatar"] ?? null, $notification["actor_name"], "notification-avatar") ?>
        <div class="notification-copy"><span><b><?= e($notification["actor_name"]) ?></b> <?= e($message) ?></span><strong><?= e($notification["community_name"] ?? "Community") ?></strong><small><?= e(time_ago($notification["created_at"])) ?></small></div>
        <?php if (($notification["invitation_status"] ?? "") === "pending"): ?>
          <div class="notification-invitation-actions">
            <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="community_invitation_respond"><input type="hidden" name="invite_id" value="<?= (int) $notification["community_invite_id"] ?>"><input type="hidden" name="decision" value="accepted"><button class="button button-primary" type="submit">Accept invitation</button></form>
            <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="community_invitation_respond"><input type="hidden" name="invite_id" value="<?= (int) $notification["community_invite_id"] ?>"><input type="hidden" name="decision" value="declined"><button class="button button-outline" type="submit">Decline</button></form>
          </div>
        <?php else: ?><span class="community-invitation-status"><?= ($notification["invitation_status"] ?? "") === "accepted" ? "Accepted" : "Declined" ?></span><?php endif; ?>
      </article>
    <?php else: ?>
    <form class="notification-row <?= $notification["read_at"] === null ? "unread" : "" ?>" method="post">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="notification_open">
      <input type="hidden" name="notification_id" value="<?= (int) $notification["id"] ?>">
      <button class="notification-row-button" type="submit">
        <?= avatar_markup($notification["actor_avatar"] ?? null, $notification["actor_name"], "notification-avatar") ?>
        <span class="notification-copy">
          <span><b><?= e($notification["actor_name"]) ?></b> <?= e($message) ?></span>
          <?php if (!$isFollow): ?><strong><?= e($notification["question_title"] ?? "your question") ?></strong><?php endif; ?>
          <small><?= e(time_ago($notification["created_at"])) ?></small>
        </span>
        <?php if ($notification["read_at"] === null): ?><span class="unread-dot" aria-label="Unread"></span><?php endif; ?>
      </button>
    </form>
    <?php endif; ?>
  <?php endforeach; endif; ?>
</section>
