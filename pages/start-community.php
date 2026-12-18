<?php $old = $_SESSION["old"] ?? []; unset($_SESSION["old"]); ?>
<section class="community-create-layout">
  <div class="community-create-aside"><span class="community-create-icon">✳</span><p class="eyebrow">MAKE ROOM FOR GOOD IDEAS</p><h1>Start community.</h1><p>Give people with a shared interest a welcoming place to ask, learn, and build something together.</p><div class="community-create-orbit" aria-hidden="true"><span>AI</span><b>{ }</b><i>CS</i></div></div>
  <form class="surface-form community-create-form" method="post" data-validate>
    <?= csrf_field() ?><input type="hidden" name="action" value="community_create">
    <div class="form-heading"><span class="eyebrow">YOUR COMMUNITY, YOUR RULES</span><h2>Set the foundation</h2><p>Choose a clear name and tell people what belongs here.</p></div>
    <label for="community-name">Community name <span class="required">*</span></label>
    <input id="community-name" name="name" maxlength="80" minlength="3" required placeholder="e.g. AI Builders Egypt" value="<?= e($old["name"] ?? "") ?>">
    <small class="field-hint">Pick something people can recognize and search for.</small>
    <label for="community-description">About this community <span class="required">*</span></label>
    <textarea id="community-description" name="description" rows="5" maxlength="500" minlength="20" required placeholder="What will members discuss, share, or learn together?"><?= e($old["description"] ?? "") ?></textarea>
    <div class="field-bottom"><small>Keep it welcoming and specific.</small><small data-count="community-description">0 / 500</small></div>
    <label for="community-topic">Related topic <span class="optional">Optional</span></label>
    <select id="community-topic" name="category_id"><option value="0">Choose a topic (optional)</option><?php foreach ($categories as $category): ?><option value="<?= (int) $category["id"] ?>" <?= (int) ($old["category_id"] ?? 0) === (int) $category["id"] ? "selected" : "" ?>><?= e($category["name"]) ?></option><?php endforeach; ?></select>
    <div class="community-create-note"><span>✦</span><p>You’ll become the first member and can invite others by sharing your community link.</p></div>
    <div class="form-actions"><a class="text-link" href="<?= e(url("communities")) ?>">Cancel</a><button class="button button-primary">Create community <span>↗</span></button></div>
  </form>
</section>
