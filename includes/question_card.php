<?php
$cardVote = current_user()
    ? user_vote("question", (int) $q["id"], (int) current_user()["id"])
    : 0;
$ajaxVoteAttribute = current_user() ? "data-ajax-vote" : "";
?>
<article class="question-card">
  <div class="vote-rail">
    <form method="post" action="<?= e(url($page, $_GET)) ?>" <?= $ajaxVoteAttribute ?>>
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="vote">
      <input type="hidden" name="kind" value="question">
      <input type="hidden" name="id" value="<?= (int) $q["id"] ?>">
      <input type="hidden" name="question_id" value="<?= (int) $q["id"] ?>">
      <button class="vote-button <?= $cardVote === 1 ? "voted" : "" ?>" name="value" value="1" aria-label="Upvote">↑</button>
    </form>
    <strong data-vote-score aria-live="polite"><?= (int) $q["vote_score"] ?></strong>
    <form method="post" action="<?= e(url($page, $_GET)) ?>" <?= $ajaxVoteAttribute ?>>
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="vote">
      <input type="hidden" name="kind" value="question">
      <input type="hidden" name="id" value="<?= (int) $q["id"] ?>">
      <input type="hidden" name="question_id" value="<?= (int) $q["id"] ?>">
      <button class="vote-button down <?= $cardVote === -1 ? "voted" : "" ?>" name="value" value="-1" aria-label="Downvote">↓</button>
    </form>
    <span class="sr-only" data-vote-feedback aria-live="polite"></span>
  </div>
  <div class="question-main">
    <div class="card-meta">
      <a class="category-pill" href="<?= e(url("category", ["slug" => $q["category_slug"]])) ?>"><?= e($q["category_name"]) ?></a>
      <?php if (!empty($q["community_id"]) && !empty($q["community_name"])): ?><a class="community-pill" href="<?= e(url("community", ["id" => (int) $q["community_id"]])) ?>">✳ <?= e($q["community_name"]) ?></a><?php endif; ?>
      <span class="meta-dot">·</span>
      <span><?= e(time_ago($q["created_at"])) ?></span>
      <?php if ($isModerator && (int) ($q["is_hidden"] ?? 0) === 1): ?><span class="report-status status-actioned">Hidden</span><?php endif; ?>
      <?php if ((int) $q["answer_count"] > 0): ?><span class="answered-label">✓ Answered</span><?php endif; ?>
    </div>
    <h3 dir="auto"><a href="<?= e(url("question", ["id" => $q["id"]])) ?>"><?= e($q["title"]) ?></a></h3>
    <p class="question-excerpt" dir="auto"><?= e(excerpt($q["body"])) ?></p>
    <?php $cardTags = question_tags((int) $q["id"]); if ($cardTags): ?>
      <div class="tag-row">
        <?php foreach (array_slice($cardTags, 0, 3) as $tag): ?><span class="tag">#<?= e($tag["name"]) ?></span><?php endforeach; ?>
      </div>
    <?php endif; ?>
    <div class="card-footer">
      <a class="author-mini" href="<?= e(url("profile", ["username" => $q["username"]])) ?>">
        <?= avatar_markup($q["avatar_path"] ?? null, $q["full_name"], "avatar avatar-sm") ?>
        <span><?= e($q["full_name"]) ?></span>
      </a>
      <a class="answer-count" href="<?= e(url("question", ["id" => $q["id"]])) ?>"><span>▤</span><?= (int) $q["answer_count"] ?> answers <span class="arrow">→</span></a>
      <button class="share-button" type="button" data-share-url="<?= e(url("question", ["id" => $q["id"]])) ?>" data-share-title="<?= e($q["title"]) ?>">↗ Share</button>
    </div>
  </div>
</article>
