<?php if (empty($profile)): ?>
  <section class="empty-state">
    <h1>Profile not found</h1>
    <p>We couldn’t find that student profile.</p>
    <a class="button button-primary" href="<?= e(url()) ?>">Back to KnowHub</a>
  </section>
<?php else: ?>
  <section class="profile-hero">
    <?= avatar_markup($profile["avatar_path"] ?? null, $profile["full_name"], "profile-avatar") ?>
    <div class="profile-info">
      <p class="eyebrow">KNOWHUB MEMBER</p>
      <h1><?= e($profile["full_name"]) ?></h1>
      <p class="profile-handle">@<?= e($profile["username"]) ?> <span>·</span> Joined <?= e(nice_date($profile["created_at"])) ?></p>
      <?php if ($profile["bio"]): ?>
        <p class="profile-bio"><?= e($profile["bio"]) ?></p>
      <?php else: ?>
        <p class="profile-bio muted">This student hasn’t added a bio yet.</p>
      <?php endif; ?>
    </div>
    <?php if (current_user() && (int) current_user()["id"] === (int) $profile["id"]): ?>
      <a class="button button-outline profile-edit" href="<?= e(url("edit-profile")) ?>">Edit profile</a>
    <?php elseif (current_user()): ?>
      <form class="profile-follow" method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="follow_toggle">
        <input type="hidden" name="user_id" value="<?= (int) $profile["id"] ?>">
        <button class="button <?= $isFollowing ? "button-outline" : "button-primary" ?>">
          <?= $isFollowing ? "✓ Following" : "＋ Follow" ?>
        </button>
      </form>
    <?php else: ?>
      <a class="button button-primary profile-follow profile-signin" href="<?= e(url(
          "login",
          ["return" => url("profile", ["username" => $profile["username"]])],
      )) ?>">＋ Sign in to follow</a>
    <?php endif; ?>
  </section>
  <section class="stats-row">
    <div><strong><?= (int) $profile["reputation"] ?></strong><span>Reputation</span></div>
    <div><strong><?= (int) $profile["question_count"] ?></strong><span>Questions</span></div>
    <div><strong><?= (int) $profile["answer_count"] ?></strong><span>Answers</span></div>
    <div><strong><?= (int) $profile["followers_count"] ?></strong><span>Followers</span></div>
    <div><strong><?= (int) $profile["following_count"] ?></strong><span>Following</span></div>
  </section>
  <section class="profile-content">
    <div>
      <div class="section-heading"><h2>Questions</h2></div>
      <?php if ($profileQuestions): foreach ($profileQuestions as $q) { include __DIR__ . "/../includes/question_card.php"; } ?>
      <?php else: ?>
        <div class="empty-state compact-empty"><p>No questions from <?= e($profile["full_name"]) ?> yet.</p></div>
      <?php endif; ?>
    </div>
    <aside class="profile-answers">
      <div class="section-heading"><h2>Recent answers</h2></div>
      <?php foreach ($profileAnswers as $a): ?>
        <a class="profile-answer" href="<?= e(url("question", ["id" => $a["question_id"]])) ?>">
          <span class="answer-label">ANSWERED</span>
          <b><?= e($a["question_title"]) ?></b>
          <small><?= e(time_ago($a["created_at"])) ?></small>
        </a>
      <?php endforeach; ?>
      <?php if (!$profileAnswers): ?><p class="muted">No answers shared yet.</p><?php endif; ?>
    </aside>
  </section>
<?php endif; ?>
