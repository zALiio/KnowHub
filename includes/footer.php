  </main>
<footer class="site-footer">
  <div class="footer-glow" aria-hidden="true"></div>
  <div class="footer-main">
    <div class="footer-about">
      <a class="brand footer-brand" href="<?= e(url()) ?>"><span class="brand-mark">K</span><span>know<span class="brand-blue">hub</span><small>LEARN TOGETHER</small></span></a>
      <p>Good questions deserve great answers. Find your people, share what you know, and figure it out together.</p>
      <a class="footer-cta" href="<?= e(url("ask")) ?>">Start a conversation <span>↗</span></a>
    </div>
    <nav class="footer-column" aria-label="Explore KnowHub"><h2>Explore</h2><a href="<?= e(url()) ?>">Discover</a><a href="<?= e(url("categories")) ?>">Browse topics</a><a href="<?= e(url("communities")) ?>">Communities</a><a href="<?= e(url("home", ["answers" => "unanswered"])) ?>">Unanswered questions</a><a href="<?= e(url("ask")) ?>">Ask the community</a></nav>
    <nav class="footer-column" aria-label="KnowHub support"><h2>Community</h2><a href="<?= e(url("start-community")) ?>">Start community</a><a href="<?= e(url("help")) ?>">Help center</a><a href="<?= e(url("contact")) ?>">Contact us</a><a href="<?= e(url("register")) ?>">Join KnowHub</a></nav>
    <div class="footer-newsletter"><span class="footer-spark">✳</span><h2>Curiosity looks good on you.</h2><p>Drop into the feed and leave a little smarter than you arrived.</p><a class="button button-primary" href="<?= e(url()) ?>">Explore the feed <span>→</span></a></div>
  </div>
  <div class="footer-bottom">
    <span>© <?= date("Y") ?> KnowHub</span><span>Built for curious minds <b>✦</b></span>
    <nav class="footer-legal" aria-label="More information"><a href="<?= e(url("help")) ?>">Guidelines &amp; help</a><a href="<?= e(url("contact")) ?>">Contact</a><button type="button" data-back-to-top>Back to top ↑</button></nav>
  </div>
</footer>
<script src="assets/js/app.js?v=20261219-community-invite" defer></script>
</body>
</html>
