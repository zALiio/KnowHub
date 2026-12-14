<section class="page-intro search-intro"><p class="eyebrow">SEARCH KNOWHUB</p><h1>Find an answer<br><span>or ask a better question.</span></h1><form class="large-search" method="get"><input type="hidden" name="page" value="search"><label class="sr-only" for="search-query">Search questions</label><span>⌕</span><input id="search-query" name="q" type="search" placeholder="Try “feature scaling” or “PHP validation”" value="<?= e(
    $_GET["q"] ?? "",
) ?>"><button class="button button-primary">Search</button></form></section><?php if (
    !empty($_GET["q"])
): ?><div class="section-heading search-results-heading"><h2>Results for “<?= e(
    $_GET["q"],
) ?>”</h2><span><?= $total ?> found</span></div><div class="feed-column search-feed"><?php if (
     $questions
 ):
     foreach ($questions as $q) {
         include __DIR__ . "/../includes/question_card.php";
     }
 else:
      ?><div class="empty-state"><span class="empty-icon">⌕</span><h3>No matches yet</h3><p>Try another phrase or browse a topic to explore related questions.</p><a class="button button-outline" href="<?= e(
    url("categories"),
) ?>">Browse topics</a></div><?php
 endif; ?><?php include __DIR__ . "/../includes/pagination.php"; ?></div><?php endif; ?>
