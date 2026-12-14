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
      $voteWord = (int) $notification["vote_value"] === 1 ? "upvoted" : "downvoted";
      $message = match ($notification["type"]) {
          "follow" => "started following you.",
          "answer" => "answered your question:",
          "accepted" => "marked your answer as accepted:",
          "question_vote" => $voteWord . " your question:",
          "answer_vote" => $voteWord . " an answer on:",
          default => "interacted with your post.",
      };
  ?>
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
  <?php endforeach; endif; ?>
</section>
