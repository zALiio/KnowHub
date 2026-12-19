<?php if (
    empty($question)
): ?><section class="empty-state"><span class="empty-icon">?</span><h1>Question not found</h1><p>This question may have been deleted or the link may be incorrect.</p><a class="button button-primary" href="<?= e(
    url(),
) ?>">Back to the feed</a></section><?php else:$editing =
        isset($_GET["edit"]) &&
        current_user() &&
        (int) current_user()["id"] ===
            (int) $question[
                "user_id"
            ]; ?><div class="detail-layout"><article class="detail-main"><a class="back-link" href="<?= e(
    url(),
) ?>">← Back to questions</a><?php if (
    $editing
): ?><section class="form-page inline-edit"><p class="eyebrow">YOUR QUESTION</p><h1>Edit question</h1><form class="surface-form" method="post"><?= csrf_field() ?><input type="hidden" name="action" value="question_update"><input type="hidden" name="id" value="<?= (int) $question[
    "id"
] ?>"><label>Question title</label><input name="title" maxlength="180" minlength="12" required value="<?= e(
    $question["title"],
) ?>"><label>Details</label><textarea name="body" rows="9" minlength="20" required><?= e(
    $question["body"],
) ?></textarea><label>Topic</label><select name="category_id" required><?php foreach (
    $categories
    as $c
): ?><option value="<?= (int) $c["id"] ?>" <?= (int) $c["id"] ===
(int) $question["category_id"]
    ? "selected"
    : "" ?>><?= e(
    $c["name"],
) ?></option><?php endforeach; ?></select><label>Tags</label><input name="tags" value="<?= e(
    implode(", ", array_column($tags, "name")),
) ?>"><div class="form-actions"><a class="text-link" href="<?= e(
    url("question", ["id" => $question["id"]]),
) ?>">Cancel</a><button class="button button-primary">Save changes</button></div></form></section><?php else: ?>
<article class="question-detail"><?php if ($isModerator && (int) $question["is_hidden"] === 1): ?><p class="moderation-notice">This question is hidden from public feeds.</p><?php endif; ?><div class="detail-meta"><a class="category-pill" href="<?= e(
    url("category", ["slug" => $question["category_slug"]]),
) ?>"><?= e($question["category_name"]) ?></a><?php if (!empty($question["community_id"]) && !empty($question["community_name"])): ?><a class="community-pill" href="<?= e(url("community", ["id" => (int) $question["community_id"]])) ?>">✳ <?= e($question["community_name"]) ?></a><?php endif; ?><span><?= e(
    time_ago($question["created_at"]),
) ?></span><?php if (
    $question["updated_at"] !== $question["created_at"]
): ?><span>· Edited <?= e(
    time_ago($question["updated_at"]),
) ?></span><?php endif; ?></div><h1><?= e(
    $question["title"],
) ?></h1><div class="detail-author"><a class="author-mini" href="<?= e(
    url("profile", ["username" => $question["username"]]),
) ?>"><?= avatar_markup(
    $question["avatar_path"] ?? null,
    $question["full_name"],
    "avatar",
) ?><span><b><?= e($question["full_name"]) ?></b><small>@<?= e(
    $question["username"],
) ?> · <?= reputation_for(
     (int) $question["user_id"],
 ) ?> reputation</small></span></a><?php if (
     current_user() &&
     (int) current_user()["id"] === (int) $question["user_id"]
 ): ?><div class="owner-actions"><a class="text-link" href="<?= e(
    url("question", ["id" => $question["id"], "edit" => 1]),
) ?>">Edit</a><form method="post" data-confirm="Delete this question and all its answers?"><?= csrf_field() ?><input type="hidden" name="action" value="question_delete"><input type="hidden" name="id" value="<?= (int) $question[
    "id"
] ?>"><button class="text-link danger-link">Delete</button></form></div><?php endif; ?></div><div class="detail-body"><?= nl2br(
    e($question["body"]),
) ?></div><?php if ($tags): ?><div class="tag-row detail-tags"><?php foreach (
    $tags
    as $tag
): ?><span class="tag">#<?= e(
    $tag["name"],
) ?></span><?php endforeach; ?></div><?php endif; ?><div class="detail-actions"><div class="vote-inline"><form method="post" action="<?= e(url("question", ["id" => (int) $question["id"]])) ?>" <?= current_user() ? "data-ajax-vote" : "" ?>><?= csrf_field() ?><input type="hidden" name="action" value="vote"><input type="hidden" name="kind" value="question"><input type="hidden" name="id" value="<?= (int) $question[
    "id"
] ?>"><input type="hidden" name="question_id" value="<?= (int) $question[
    "id"
] ?>"><button class="vote-button <?= (int) $question["my_vote"] === 1
    ? "voted"
    : "" ?>" name="value" value="1" aria-label="Upvote question">↑</button></form><b data-vote-score aria-live="polite"><?= (int) $question[
    "vote_score"
] ?> votes</b><form method="post" action="<?= e(url("question", ["id" => (int) $question["id"]])) ?>" <?= current_user() ? "data-ajax-vote" : "" ?>><?= csrf_field() ?><input type="hidden" name="action" value="vote"><input type="hidden" name="kind" value="question"><input type="hidden" name="id" value="<?= (int) $question[
    "id"
] ?>"><input type="hidden" name="question_id" value="<?= (int) $question[
    "id"
] ?>"><button class="vote-button down <?= (int) $question["my_vote"] === -1
    ? "voted"
    : "" ?>" name="value" value="-1" aria-label="Downvote question">↓</button></form></div><?php if (
    current_user()
): ?><form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="bookmark"><input type="hidden" name="question_id" value="<?= (int) $question[
    "id"
] ?>"><button class="save-button <?= $isBookmarked
    ? "saved"
    : "" ?>"><?= $isBookmarked
    ? "◆ Saved"
    : "◇ Save question" ?></button></form><?php else: ?><a class="save-button" href="<?= e(
    url("login"),
) ?>">◇ Save question</a><?php endif; ?><button class="share-button" type="button" data-share-url="<?= e(
    url("question", ["id" => $question["id"]]),
) ?>" data-share-title="<?= e($question["title"]) ?>">↗ Share</button></div><?php if (current_user() && (int) current_user()["id"] !== (int) $question["user_id"]): $reportKind = "question"; $reportTargetId = (int) $question["id"]; include __DIR__ . "/../includes/report_form.php"; endif; ?></article>
<section class="answers-section"><div class="section-heading"><h2><?= count(
    $answers,
) ?> <?= count($answers) === 1
     ? "answer"
     : "answers" ?></h2><span>Helpful ideas live here</span></div><?php if (
    $answers
):
    foreach ($answers as $answer):
        $answerEditing =
            isset($_GET["edit_answer"]) &&
            (int) $_GET["edit_answer"] === (int) $answer["id"] &&
            current_user() &&
            (int) current_user()["id"] ===
                (int) $answer[
                    "user_id"
                ]; ?><article class="answer-card <?= (int) $question[
    "accepted_answer_id"
] === (int) $answer["id"]
    ? "accepted"
    : "" ?>"><div class="answer-topline"><?php
if (
    (int) $question["accepted_answer_id"] === (int) $answer["id"]
): ?><span class="accepted-badge">✓ Accepted answer</span><?php else: ?><span class="answer-label">COMMUNITY ANSWER</span><?php endif;
if (
    current_user() &&
    (int) current_user()["id"] === (int) $answer["user_id"]
): ?><div class="owner-actions"><a class="text-link" href="<?= e(
    url("question", ["id" => $question["id"], "edit_answer" => $answer["id"]]),
) ?>">Edit</a><form method="post" data-confirm="Delete this answer?"><?= csrf_field() ?><input type="hidden" name="action" value="answer_delete"><input type="hidden" name="id" value="<?= (int) $answer[
    "id"
] ?>"><input type="hidden" name="question_id" value="<?= (int) $question[
    "id"
] ?>"><button class="text-link danger-link">Delete</button></form></div><?php endif;
?></div><?php if (
    $answerEditing
): ?><form method="post" class="answer-edit-form"><?= csrf_field() ?><input type="hidden" name="action" value="answer_update"><input type="hidden" name="id" value="<?= (int) $answer[
    "id"
] ?>"><input type="hidden" name="question_id" value="<?= (int) $question[
    "id"
] ?>"><textarea name="body" minlength="10" required rows="6"><?= e(
    $answer["body"],
) ?></textarea><button class="button button-primary">Save answer</button></form><?php else: ?><div class="answer-body"><?= nl2br(
    e($answer["body"]),
) ?></div><?php endif; ?><div class="answer-footer"><div class="vote-inline compact"><form method="post" action="<?= e(url("question", ["id" => (int) $question["id"]])) ?>" <?= current_user() ? "data-ajax-vote" : "" ?>><?= csrf_field() ?><input type="hidden" name="action" value="vote"><input type="hidden" name="kind" value="answer"><input type="hidden" name="id" value="<?= (int) $answer[
    "id"
] ?>"><input type="hidden" name="question_id" value="<?= (int) $question[
    "id"
] ?>"><button class="vote-button <?= (int) $answer["my_vote"] === 1
    ? "voted"
    : "" ?>" name="value" value="1" aria-label="Upvote answer">↑</button></form><b data-vote-score aria-live="polite"><?= (int) $answer[
    "vote_score"
] ?></b><form method="post" action="<?= e(url("question", ["id" => (int) $question["id"]])) ?>" <?= current_user() ? "data-ajax-vote" : "" ?>><?= csrf_field() ?><input type="hidden" name="action" value="vote"><input type="hidden" name="kind" value="answer"><input type="hidden" name="id" value="<?= (int) $answer[
    "id"
] ?>"><input type="hidden" name="question_id" value="<?= (int) $question[
    "id"
] ?>"><button class="vote-button down <?= (int) $answer["my_vote"] === -1
    ? "voted"
    : "" ?>" name="value" value="-1" aria-label="Downvote answer">↓</button></form></div><a class="author-mini" href="<?= e(
    url("profile", ["username" => $answer["username"]]),
) ?>"><?= avatar_markup(
    $answer["avatar_path"] ?? null,
    $answer["full_name"],
    "avatar avatar-sm",
) ?><span><?= e($answer["full_name"]) ?></span><small><?= reputation_for(
    (int) $answer["user_id"],
) ?> rep</small></a><?php if (
     current_user() &&
     (int) current_user()["id"] === (int) $question["user_id"]
 ): ?><form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="accept_answer"><input type="hidden" name="question_id" value="<?= (int) $question[
    "id"
] ?>"><input type="hidden" name="answer_id" value="<?= (int) $answer[
    "id"
] ?>"><button class="accept-button"><?= (int) $question[
    "accepted_answer_id"
] === (int) $answer["id"]
    ? "Remove accepted"
    : "✓ Accept answer" ?></button></form><?php endif; ?><?php if (current_user() && (int) current_user()["id"] !== (int) $answer["user_id"]): $reportKind = "answer"; $reportTargetId = (int) $answer["id"]; include __DIR__ . "/../includes/report_form.php"; endif; ?></div></article><?php
    endforeach;
else:
     ?><div class="empty-answer"><span>✦</span><h3>No answers yet</h3><p>Share a helpful explanation and be the first to answer.</p></div><?php
endif; ?></section>
<section class="answer-composer"><p class="eyebrow">ADD TO THE CONVERSATION</p><h2>Your answer</h2><?php if (
    current_user()
): ?><form method="post" class="surface-form"><?= csrf_field() ?><input type="hidden" name="action" value="answer_create"><input type="hidden" name="question_id" value="<?= (int) $question[
    "id"
] ?>"><textarea name="body" rows="7" minlength="10" maxlength="12000" required placeholder="Share your explanation, experience, or a useful resource…"></textarea><div class="form-actions"><small>Be kind, clear, and constructive.</small><button class="button button-primary">Post answer <span>↗</span></button></div></form><?php else: ?><div class="sign-in-prompt"><p>Have an idea to share? Sign in to join the conversation.</p><a class="button button-primary" href="<?= e(
    url("login"),
) ?>">Sign in to answer</a><a class="text-link" href="<?= e(
    url("register"),
) ?>">Create an account</a></div><?php endif; ?></section><?php endif; ?></article>
<aside class="detail-sidebar"><div class="side-card question-stats"><p class="eyebrow">AT A GLANCE</p><div><strong><?= (int) $question[
    "vote_score"
] ?></strong><span>community votes</span></div><div><strong><?= count(
    $answers,
) ?></strong><span><?= count($answers) === 1
    ? "answer"
    : "answers" ?></span></div><div><strong><?= e(
    nice_date($question["created_at"]),
) ?></strong><span>asked</span></div><?php if (
    $question["accepted_answer_id"]
): ?><div class="stat-accepted">✓ An answer was accepted</div><?php endif; ?></div><div class="side-card"><p class="eyebrow">KEEP EXPLORING</p><h3>Questions grow the community.</h3><p>Have a different question? Share it with students who are learning alongside you.</p><a class="button button-outline full-width" href="<?= e(
    url("ask"),
) ?>">＋ Ask a question</a></div></aside></div><?php endif; ?>
