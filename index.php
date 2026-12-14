<?php
declare(strict_types=1);
require __DIR__ . "/includes/bootstrap.php";
define("KNOWHUB_FRONT_CONTROLLER", true);

$page = (string) ($_GET["page"] ?? "home");
$allowedPages = [
    "home",
    "ask",
    "question",
    "login",
    "register",
    "categories",
    "category",
    "search",
    "profile",
    "edit-profile",
    "bookmarks",
    "notifications",
    "moderation",
];
if (!in_array($page, $allowedPages, true)) {
    $page = "home";
}
try {
    $pdo = db();
    $pdo->query("SELECT 1 FROM categories LIMIT 0");
    $pdo->query("SELECT avatar_path FROM users LIMIT 0");
    $pdo->query("SELECT follower_id FROM follows LIMIT 0");
    $pdo->query("SELECT recipient_id FROM notifications LIMIT 0");
    $pdo->query("SELECT id FROM reports LIMIT 0");
    $pdo->query("SELECT role FROM users LIMIT 0");
    $pdo->query("SELECT is_hidden FROM questions LIMIT 0");
} catch (Throwable) {
    http_response_code(503);
    require __DIR__ . "/pages/setup.php";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    require __DIR__ . "/actions/handle.php";
}
$categories = $pdo
    ->query(
        "SELECT c.*, (SELECT COUNT(*) FROM questions q WHERE q.category_id=c.id AND q.is_hidden=0) question_count FROM categories c ORDER BY c.name",
    )
    ->fetchAll();
$unreadNotifications = 0;
if (current_user()) {
    $unread = $pdo->prepare(
        "SELECT COUNT(*) FROM notifications WHERE recipient_id=? AND read_at IS NULL",
    );
    $unread->execute([current_user()["id"]]);
    $unreadNotifications = (int) $unread->fetchColumn();
}
$sort = (string) ($_GET["sort"] ?? "newest");
$isModerator = is_moderator();
$topicFilter = (string) ($_GET["topic"] ?? "");
$answerFilter = in_array((string) ($_GET["answers"] ?? ""), ["answered", "unanswered"], true)
    ? (string) $_GET["answers"]
    : "";
$order =
    [
        "newest" => "q.created_at DESC",
        "following" => "q.created_at DESC",
        "popular" => "vote_score DESC, q.created_at DESC",
        "answered" => "answer_count DESC, q.created_at DESC",
    ][$sort] ?? "q.created_at DESC";
$questions = [];
$total = 0;
$paginationParams = [];
$perPage = 8;
$pageNum = max(1, (int) ($_GET["p"] ?? 1));
$offset = ($pageNum - 1) * $perPage;
$baseSelect =
    "SELECT q.*,u.full_name,u.username,u.avatar_path,c.name category_name,c.slug category_slug,(SELECT COUNT(*) FROM answers a WHERE a.question_id=q.id AND (a.is_hidden=0 OR " . ($isModerator ? "1" : "0") . ")) answer_count,(SELECT COALESCE(SUM(v.vote_value),0) FROM question_votes v WHERE v.question_id=q.id) vote_score";
if ($page === "home") {
    $followingOnly = $sort === "following" && current_user();
    $filters = [];
    $filterParams = [];
    if (!$isModerator) {
        $filters[] = "q.is_hidden=0";
    }
    if ($followingOnly) {
        $filters[] = "q.user_id IN (SELECT followed_id FROM follows WHERE follower_id=?)";
        $filterParams[] = (int) current_user()["id"];
    }
    if ($topicFilter !== "") {
        $filters[] = "c.slug=?";
        $filterParams[] = $topicFilter;
    }
    if ($answerFilter === "answered") {
        $filters[] = "EXISTS (SELECT 1 FROM answers a WHERE a.question_id=q.id AND (a.is_hidden=0 OR " . ($isModerator ? "1" : "0") . "))";
    } elseif ($answerFilter === "unanswered") {
        $filters[] = "NOT EXISTS (SELECT 1 FROM answers a WHERE a.question_id=q.id AND (a.is_hidden=0 OR " . ($isModerator ? "1" : "0") . "))";
    }
    $feedWhere = $filters ? " WHERE " . implode(" AND ", $filters) : "";
    $count = $pdo->prepare(
        "SELECT COUNT(*) FROM questions q JOIN categories c ON c.id=q.category_id" . $feedWhere,
    );
    $count->execute($filterParams);
    $total = (int) $count->fetchColumn();
    $feed = $pdo->prepare(
        $baseSelect .
            " FROM questions q JOIN users u ON u.id=q.user_id JOIN categories c ON c.id=q.category_id" .
            $feedWhere .
            " ORDER BY " .
            $order .
            " LIMIT " .
            (int) $perPage .
            " OFFSET " .
            (int) $offset,
    );
    $feed->execute($filterParams);
    $questions = $feed->fetchAll();
} elseif ($page === "category") {
    $slug = (string) ($_GET["slug"] ?? "");
    $paginationParams = ["slug" => $slug, "sort" => $sort];
    $cat = $pdo->prepare("SELECT * FROM categories WHERE slug=?");
    $cat->execute([$slug]);
    $activeCategory = $cat->fetch();
    if ($activeCategory) {
        $s = $pdo->prepare(
            "SELECT COUNT(*) FROM questions WHERE category_id=? AND (is_hidden=0 OR " . ($isModerator ? "1" : "0") . ")",
        );
        $s->execute([$activeCategory["id"]]);
        $total = (int) $s->fetchColumn();
        $s = $pdo->prepare(
            $baseSelect .
                " FROM questions q JOIN users u ON u.id=q.user_id JOIN categories c ON c.id=q.category_id WHERE c.id=? AND (q.is_hidden=0 OR " . ($isModerator ? "1" : "0") . ") ORDER BY " .
                str_replace("q.created_at DESC", "q.created_at DESC", $order) .
                " LIMIT " .
                (int) $perPage .
                " OFFSET " .
                (int) $offset,
        );
        $s->execute([$activeCategory["id"]]);
        $questions = $s->fetchAll();
    }
} elseif ($page === "search") {
    $term = trim((string) ($_GET["q"] ?? ""));
    $paginationParams = ["q" => $term, "sort" => $sort];
    if ($term !== "") {
        $like = "%" . addcslashes($term, "%_\\") . "%";
        $where =
            "(q.title LIKE ? OR q.body LIKE ? OR c.name LIKE ? OR EXISTS(SELECT 1 FROM question_tags qt JOIN tags t ON t.id=qt.tag_id WHERE qt.question_id=q.id AND t.name LIKE ?))";
        $s = $pdo->prepare(
        "SELECT COUNT(*) FROM questions q JOIN categories c ON c.id=q.category_id WHERE (q.is_hidden=0 OR " . ($isModerator ? "1" : "0") . ") AND " .
                $where,
        );
        $s->execute([$like, $like, $like, $like]);
        $total = (int) $s->fetchColumn();
        $s = $pdo->prepare(
            $baseSelect .
                " FROM questions q JOIN users u ON u.id=q.user_id JOIN categories c ON c.id=q.category_id WHERE (q.is_hidden=0 OR " . ($isModerator ? "1" : "0") . ") AND " .
                $where .
                " ORDER BY " .
                $order .
                " LIMIT " .
                (int) $perPage .
                " OFFSET " .
                (int) $offset,
        );
        $s->execute([$like, $like, $like, $like]);
        $questions = $s->fetchAll();
    }
}
if ($page === "moderation") {
    $title = "Moderation queue";
    require_moderator();
    $s = $pdo->query(
        "SELECT r.*,reporter.username reporter_username,reporter.full_name reporter_name,q.id qid,q.title question_title,q.body question_body,q.is_hidden question_hidden,a.id aid,a.body answer_body,a.is_hidden answer_hidden,author.username author_username,author.full_name author_name FROM reports r JOIN users reporter ON reporter.id=r.reporter_id LEFT JOIN questions q ON q.id=COALESCE(r.question_id,(SELECT question_id FROM answers WHERE id=r.answer_id)) LEFT JOIN answers a ON a.id=r.answer_id LEFT JOIN users author ON author.id=COALESCE((SELECT user_id FROM questions WHERE id=r.question_id),(SELECT user_id FROM answers WHERE id=r.answer_id)) ORDER BY (r.status='open') DESC,r.created_at DESC LIMIT 100",
    );
    $reports = $s->fetchAll();
}

$title = ucfirst($page);
$contentFile = __DIR__ . "/pages/" . $page . ".php";
if ($page === "question") {
    $s = $pdo->prepare(
        $baseSelect .
            ",qv.vote_value my_vote FROM questions q JOIN users u ON u.id=q.user_id JOIN categories c ON c.id=q.category_id LEFT JOIN question_votes qv ON qv.question_id=q.id AND qv.user_id=? WHERE q.id=? AND (q.is_hidden=0 OR ?=1)",
    );
    $s->execute([current_user()["id"] ?? 0, (int) ($_GET["id"] ?? 0), $isModerator ? 1 : 0]);
    $question = $s->fetch();
    if (!$question) {
        http_response_code(404);
        $title = "Question not found";
    } else {
        $title = $question["title"];
        $a = $pdo->prepare(
            "SELECT a.*,u.full_name,u.username,u.avatar_path,av.vote_value my_vote,(SELECT COALESCE(SUM(v.vote_value),0) FROM answer_votes v WHERE v.answer_id=a.id) vote_score FROM answers a JOIN users u ON u.id=a.user_id LEFT JOIN answer_votes av ON av.answer_id=a.id AND av.user_id=? WHERE a.question_id=? AND (a.is_hidden=0 OR ?=1) ORDER BY (a.id=?) DESC,a.created_at ASC",
        );
        $a->execute([
            current_user()["id"] ?? 0,
            $question["id"],
            $isModerator ? 1 : 0,
            $question["accepted_answer_id"] ?? 0,
        ]);
        $answers = $a->fetchAll();
        $tags = question_tags((int) $question["id"]);
        $isBookmarked = false;
        if (current_user()) {
            $b = $pdo->prepare(
                "SELECT 1 FROM bookmarks WHERE user_id=? AND question_id=?",
            );
            $b->execute([current_user()["id"], $question["id"]]);
            $isBookmarked = (bool) $b->fetchColumn();
        }
    }
}
if ($page === "profile") {
    $s = $pdo->prepare("SELECT * FROM users WHERE username=?");
    $s->execute([
        (string) ($_GET["username"] ?? (current_user()["username"] ?? "")),
    ]);
    $profile = $s->fetch();
    if ($profile) {
        $profile["reputation"] = reputation_for((int) $profile["id"]);
        $s = $pdo->prepare("SELECT COUNT(*) FROM questions WHERE user_id=? AND (is_hidden=0 OR " . ($isModerator ? "1" : "0") . ")");
        $s->execute([$profile["id"]]);
        $profile["question_count"] = (int) $s->fetchColumn();
        $s = $pdo->prepare("SELECT COUNT(*) FROM answers a JOIN questions q ON q.id=a.question_id WHERE a.user_id=? AND (a.is_hidden=0 OR " . ($isModerator ? "1" : "0") . ") AND (q.is_hidden=0 OR " . ($isModerator ? "1" : "0") . ")");
        $s->execute([$profile["id"]]);
        $profile["answer_count"] = (int) $s->fetchColumn();
        $s = $pdo->prepare("SELECT COUNT(*) FROM follows WHERE followed_id=?");
        $s->execute([$profile["id"]]);
        $profile["followers_count"] = (int) $s->fetchColumn();
        $s = $pdo->prepare("SELECT COUNT(*) FROM follows WHERE follower_id=?");
        $s->execute([$profile["id"]]);
        $profile["following_count"] = (int) $s->fetchColumn();
        $isFollowing = false;
        if (current_user() && (int) current_user()["id"] !== (int) $profile["id"]) {
            $s = $pdo->prepare("SELECT 1 FROM follows WHERE follower_id=? AND followed_id=?");
            $s->execute([current_user()["id"], $profile["id"]]);
            $isFollowing = (bool) $s->fetchColumn();
        }
        $s = $pdo->prepare(
            $baseSelect .
                " FROM questions q JOIN users u ON u.id=q.user_id JOIN categories c ON c.id=q.category_id WHERE q.user_id=? AND (q.is_hidden=0 OR " . ($isModerator ? "1" : "0") . ") ORDER BY q.created_at DESC LIMIT 6",
        );
        $s->execute([$profile["id"]]);
        $profileQuestions = $s->fetchAll();
        $s = $pdo->prepare(
            "SELECT a.*,q.title question_title,q.id question_id FROM answers a JOIN questions q ON q.id=a.question_id WHERE a.user_id=? AND a.is_hidden=0 AND q.is_hidden=0 ORDER BY a.created_at DESC LIMIT 6",
        );
        $s->execute([$profile["id"]]);
        $profileAnswers = $s->fetchAll();
    } else {
        $title = "Profile not found";
        http_response_code(404);
    }
}
if ($page === "ask") {
    $title = "Ask a question";
}
if ($page === "login") {
    $title = "Welcome back";
}
if ($page === "register") {
    $title = "Join KnowHub";
}
if ($page === "categories") {
    $title = "Explore categories";
}
if ($page === "edit-profile") {
    $title = "Edit your profile";
}
if (in_array($page, ["ask", "edit-profile"], true)) {
    require_login();
}
if ($page === "bookmarks") {
    $title = "Saved questions";
    require_login();
    $s = $pdo->prepare(
        $baseSelect .
        " FROM bookmarks b JOIN questions q ON q.id=b.question_id JOIN users u ON u.id=q.user_id JOIN categories c ON c.id=q.category_id WHERE b.user_id=? AND (q.is_hidden=0 OR " . ($isModerator ? "1" : "0") . ") ORDER BY b.created_at DESC",
    );
    $s->execute([current_user()["id"]]);
    $questions = $s->fetchAll();
}
if ($page === "notifications") {
    $title = "Notifications";
    require_login();
    $s = $pdo->prepare(
        "SELECT n.*,actor.full_name actor_name,actor.username actor_username,actor.avatar_path actor_avatar,q.title question_title FROM notifications n JOIN users actor ON actor.id=n.actor_id LEFT JOIN questions q ON q.id=n.question_id WHERE n.recipient_id=? ORDER BY n.created_at DESC LIMIT 60",
    );
    $s->execute([current_user()["id"]]);
    $notifications = $s->fetchAll();
}
include __DIR__ . "/includes/header.php";
if (is_file($contentFile)) {
    include $contentFile;
} else {
    include __DIR__ . "/pages/not-found.php";
}
include __DIR__ . "/includes/footer.php";
