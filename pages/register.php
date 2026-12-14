<?php
$old = $_SESSION["old"] ?? [];
unset($_SESSION["old"]);
?>
<section class="auth-layout">
  <div class="auth-art">
    <span class="auth-orbit orbit-a"></span><span class="auth-orbit orbit-b"></span>
    <div class="auth-symbol">✳</div>
    <p class="eyebrow">A COMMUNITY FOR CURIOUS MINDS</p>
    <h2>Learn more<br>by sharing more.</h2>
    <p>Ask the question. Write the explanation. Find your next idea in the conversations around you.</p>
  </div>
  <div class="auth-form-wrap">
    <div class="auth-form-heading">
      <span class="auth-mobile-mark">K</span>
      <p class="eyebrow">JOIN KNOWHUB</p>
      <h1>Your seat is waiting.</h1>
      <p>Create your free student account.</p>
    </div>
    <form class="auth-form" method="post" data-validate>
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="register">
      <label for="full_name">Full name</label>
      <input id="full_name" name="full_name" autocomplete="name" maxlength="100" required value="<?= e($old["full_name"] ?? "") ?>" placeholder="How should we call you?">
      <label for="username">Username</label>
      <input id="username" name="username" autocomplete="username" pattern="[A-Za-z0-9_]{3,30}" maxlength="30" required value="<?= e($old["username"] ?? "") ?>" placeholder="e.g. mariam_codes">
      <small class="field-hint">3–30 letters, numbers, or underscores.</small>
      <label for="email">Email address</label>
      <input id="email" name="email" type="email" autocomplete="email" maxlength="190" required value="<?= e($old["email"] ?? "") ?>" placeholder="you@example.com">
      <label for="reg-password">Password</label>
      <div class="password-field">
        <input id="reg-password" name="password" type="password" autocomplete="new-password" minlength="8" required placeholder="At least 8 characters">
        <button type="button" data-password="reg-password" aria-label="Show password">Show</button>
      </div>
      <label for="password_confirm">Confirm password</label>
      <div class="password-field">
        <input id="password_confirm" name="password_confirm" type="password" autocomplete="new-password" minlength="8" required placeholder="Type your password again">
        <button type="button" data-password="password_confirm" aria-label="Show password">Show</button>
      </div>
      <button class="button button-primary auth-submit">Create my account <span>↗</span></button>
    </form>
    <p class="auth-switch">Already a member? <a href="<?= e(url("login")) ?>">Sign in</a></p>
  </div>
</section>
