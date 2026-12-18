<?php if (empty($profile)): ?>
  <section class="empty-state">
    <h1>Profile not found</h1>
    <p>We couldn’t find that student profile.</p>
    <a class="button button-primary" href="<?= e(url()) ?>">Back to KnowHub</a>
  </section>
<?php else: ?>
  <?php $profileAskUrl = current_user()
      ? url("ask")
      : url("login", ["return" => url("ask")]); ?>
  <section class="profile-hero">
    <?= avatar_markup($profile["avatar_path"] ?? null, $profile["full_name"], "profile-avatar") ?>
    <div class="profile-info">
      <p class="eyebrow">KNOWHUB MEMBER</p>
      <h1 dir="auto"><?= e($profile["full_name"]) ?></h1>
      <p class="profile-handle">@<?= e($profile["username"]) ?></p>
      <?php if ($profile["bio"]): ?>
        <p class="profile-bio" dir="auto"><?= e($profile["bio"]) ?></p>
      <?php else: ?>
        <p class="profile-bio muted">This student hasn’t added a bio yet.</p>
      <?php endif; ?>
    </div>
    <div class="profile-actions">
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
        <a class="button button-primary profile-signin" href="<?= e(url(
            "login",
            ["return" => url("profile", ["username" => $profile["username"]])],
        )) ?>">＋ Sign in to follow</a>
      <?php endif; ?>
      <a class="button button-outline profile-message" href="<?= e($profileAskUrl) ?>">Ask</a>
    </div>
  </section>

  <nav class="profile-tabs" aria-label="Profile sections">
    <a class="selected" href="#profile-questions">Questions <span><?= (int) $profile["question_count"] ?></span></a>
    <a href="#profile-answers">Answers <span><?= (int) $profile["answer_count"] ?></span></a>
    <a href="#profile-about">About</a>
  </nav>

  <section class="profile-content profile-quora-layout">
    <aside class="profile-sidebar" id="profile-about">
      <section class="profile-about-card">
        <h2>About</h2>
        <p dir="auto"><?= $profile["bio"] ? e($profile["bio"]) : "This student hasn’t added a bio yet." ?></p>
        <div class="profile-joined"><span aria-hidden="true">◷</span> Joined <?= e(nice_date($profile["created_at"])) ?></div>
      </section>
      <section class="profile-stats-card" aria-label="Member statistics">
        <div><strong><?= (int) $profile["reputation"] ?></strong><span>Reputation</span></div>
        <div><strong><?= (int) $profile["followers_count"] ?></strong><span>Followers</span></div>
        <div><strong><?= (int) $profile["following_count"] ?></strong><span>Following</span></div>
        <div><strong><?= (int) $profile["question_count"] ?></strong><span>Questions</span></div>
        <div><strong><?= (int) $profile["answer_count"] ?></strong><span>Answers</span></div>
      </section>
    </aside>

    <div class="profile-main">
      <section id="profile-questions" class="profile-section">
        <div class="section-heading"><h2>Questions</h2><span><?= (int) $profile["question_count"] ?> posts</span></div>
        <?php if ($profileQuestions): foreach ($profileQuestions as $q) { include __DIR__ . "/../includes/question_card.php"; } ?>
        <?php else: ?>
          <div class="empty-state compact-empty"><p>No questions from <?= e($profile["full_name"]) ?> yet.</p></div>
        <?php endif; ?>
      </section>

      <section id="profile-answers" class="profile-answers profile-section">
        <div class="section-heading"><h2>Recent answers</h2><span><?= (int) $profile["answer_count"] ?> answers</span></div>
        <?php foreach ($profileAnswers as $a): ?>
          <a class="profile-answer" href="<?= e(url("question", ["id" => $a["question_id"]])) ?>">
            <span class="answer-label">ANSWERED</span>
            <b><?= e($a["question_title"]) ?></b>
            <small><?= e(time_ago($a["created_at"])) ?></small>
          </a>
        <?php endforeach; ?>
        <?php if (!$profileAnswers): ?><p class="muted">No answers shared yet.</p><?php endif; ?>
      </section>
    </div>
  </section>
<?php endif; ?>
