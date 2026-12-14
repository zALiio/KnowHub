<section class="page-intro moderation-intro">
  <div>
    <p class="eyebrow">COMMUNITY CARE</p>
    <h1>Moderation queue</h1>
    <p>Review reports, hide content that breaks the community rules, or restore content that was flagged by mistake.</p>
  </div>
</section>
<section class="moderation-list" aria-label="Community reports">
  <?php if (!$reports): ?>
    <div class="empty-state"><span class="empty-icon">✓</span><h2>All clear</h2><p>There are no reports to review.</p></div>
  <?php else: foreach ($reports as $report):
      $isQuestion = $report["question_id"] !== null;
      $hidden = (int) ($isQuestion ? $report["question_hidden"] : $report["answer_hidden"]) === 1;
      $content = $isQuestion ? $report["question_body"] : $report["answer_body"];
      $reasonText = ["spam" => "Spam or promotion", "harassment" => "Harassment or disrespect", "wrong_topic" => "Unrelated to education", "unsafe" => "Unsafe or harmful advice", "other" => "Other concern"][$report["reason"]] ?? "Other concern";
  ?>
    <article class="moderation-card">
      <div class="moderation-card-meta"><span class="report-status status-<?= e($report["status"]) ?>"><?= e(ucfirst($report["status"])) ?></span><span><?= e(time_ago($report["created_at"])) ?></span><span>Reported by @<?= e($report["reporter_username"]) ?></span></div>
      <p class="eyebrow"><?= $isQuestion ? "QUESTION" : "ANSWER" ?> · <?= e($reasonText) ?></p>
      <h2><?= e($report["question_title"] ?? "Answer on a question") ?></h2>
      <p class="moderation-author">By <a href="<?= e(url("profile", ["username" => $report["author_username"]])) ?>"><?= e($report["author_name"]) ?> (@<?= e($report["author_username"]) ?>)</a></p>
      <p class="moderation-content"><?= e(excerpt((string) $content, 500)) ?></p>
      <?php if ($report["details"] !== ""): ?><blockquote class="moderation-details"><?= e($report["details"]) ?></blockquote><?php endif; ?>
      <?php if ($report["status"] === "open"): ?>
        <div class="moderation-actions">
          <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="moderation_review"><input type="hidden" name="report_id" value="<?= (int) $report["id"] ?>"><input type="hidden" name="decision" value="dismiss"><button class="button button-outline">Dismiss report</button></form>
          <form method="post" data-confirm="Hide this content from the community? Moderators can still review it."><?= csrf_field() ?><input type="hidden" name="action" value="moderation_review"><input type="hidden" name="report_id" value="<?= (int) $report["id"] ?>"><input type="hidden" name="decision" value="hide"><button class="button button-danger">Hide content</button></form>
        </div>
      <?php elseif ($hidden): ?>
        <form method="post" data-confirm="Restore this content to public feeds?"><?= csrf_field() ?><input type="hidden" name="action" value="moderation_review"><input type="hidden" name="report_id" value="<?= (int) $report["id"] ?>"><input type="hidden" name="decision" value="restore"><button class="button button-outline">Restore content</button></form>
      <?php endif; ?>
    </article>
  <?php endforeach; endif; ?>
</section>
