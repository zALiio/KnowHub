<details class="report-details">
  <summary>Report</summary>
  <form method="post" class="report-form">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="report_submit">
    <input type="hidden" name="kind" value="<?= e($reportKind) ?>">
    <input type="hidden" name="id" value="<?= (int) $reportTargetId ?>">
    <label class="sr-only" for="report-reason-<?= e($reportKind) ?>-<?= (int) $reportTargetId ?>">Reason for report</label>
    <select id="report-reason-<?= e($reportKind) ?>-<?= (int) $reportTargetId ?>" name="reason" required>
      <option value="">Choose a reason</option>
      <option value="spam">Spam or promotion</option>
      <option value="harassment">Harassment or disrespect</option>
      <option value="wrong_topic">Unrelated to education</option>
      <option value="unsafe">Unsafe or harmful advice</option>
      <option value="other">Other concern</option>
    </select>
    <label class="sr-only" for="report-details-<?= e($reportKind) ?>-<?= (int) $reportTargetId ?>">Additional context</label>
    <textarea id="report-details-<?= e($reportKind) ?>-<?= (int) $reportTargetId ?>" name="details" maxlength="500" rows="2" placeholder="Add context for the moderator (optional)"></textarea>
    <button class="button button-outline" type="submit">Send report</button>
  </form>
</details>
