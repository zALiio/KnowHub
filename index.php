<?php
declare(strict_types=1);
require __DIR__ . "/includes/bootstrap.php";
require_once __DIR__ . "/models/QuestionRepository.php";
define("KNOWHUB_FRONT_CONTROLLER", true);

$page = (string) ($_GET["page"] ?? "home");
$allowedPages = [
    "home",
    "ask",
    "question",
    "login",
    "register",
    "categories",
    "communities",
    "community",
    "start-community",
    "category",
    "search",
    "profile",
    "edit-profile",
    "bookmarks",
    "notifications",
    "moderation",
    "help",
    "contact",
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
    $pdo->query("SELECT community_id FROM questions LIMIT 0");
    $pdo->query("SELECT id FROM communities LIMIT 0");
    $pdo->query("SELECT community_id FROM community_members LIMIT 0");
    $pdo->query("SELECT community_id,community_invite_id FROM notifications LIMIT 0");
    $pdo->query("SELECT id,status FROM community_invites LIMIT 0");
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
$baseSelect = QuestionRepository::baseSelect($isModerator);
$topicFilter = (string) ($_GET["topic"] ?? "");
$answerFilter = in_array((string) ($_GET["answers"] ?? ""), ["answered", "unanswered"], true)
    ? (string) $_GET["answers"]
    : "";
$paginationParams = [];
$perPage = 8;
$pageNum = max(1, (int) ($_GET["p"] ?? 1));
$term = trim((string) ($_GET["q"] ?? ""));
$slug = (string) ($_GET["slug"] ?? "");
if ($page === "category") {
    $paginationParams = ["slug" => $slug, "sort" => $sort];
} elseif ($page === "community") {
    $paginationParams = ["id" => (int) ($_GET["id"] ?? 0), "sort" => $sort];
} elseif ($page === "search") {
    $paginationParams = ["q" => $term, "sort" => $sort];
}
$listing = (new QuestionRepository($pdo))->listPage($page, [
    "moderator" => $isModerator,
    "sort" => $sort,
    "topic" => $topicFilter,
    "answers" => $answerFilter,
    "user_id" => current_user()["id"] ?? null,
    "slug" => $slug,
    "community_id" => (int) ($_GET["id"] ?? 0),
    "term" => $term,
    "page_number" => $pageNum,
    "per_page" => $perPage,
]);
$questions = $listing["questions"];
$total = $listing["total"];
$activeCategory = $listing["category"];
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
            ",qv.vote_value my_vote FROM questions q JOIN users u ON u.id=q.user_id JOIN categories c ON c.id=q.category_id LEFT JOIN communities cm ON cm.id=q.community_id LEFT JOIN question_votes qv ON qv.question_id=q.id AND qv.user_id=? WHERE q.id=? AND (q.is_hidden=0 OR ?=1)",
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
                " FROM questions q JOIN users u ON u.id=q.user_id JOIN categories c ON c.id=q.category_id LEFT JOIN communities cm ON cm.id=q.community_id WHERE q.user_id=? AND (q.is_hidden=0 OR " . ($isModerator ? "1" : "0") . ") ORDER BY q.created_at DESC LIMIT 6",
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
if ($page === "communities") {
    $memberSelect = current_user()
        ? ",(SELECT COUNT(*) FROM community_members mine WHERE mine.community_id=cm.id AND mine.user_id=" . (int) current_user()["id"] . ") is_member"
        : ",0 is_member";
    $communities = $pdo->query(
        "SELECT cm.*,u.username creator_username,u.full_name creator_name,c.name category_name,(SELECT COUNT(*) FROM community_members m WHERE m.community_id=cm.id) member_count,(SELECT COUNT(*) FROM questions q WHERE q.community_id=cm.id AND q.is_hidden=0) question_count" . $memberSelect .
        " FROM communities cm JOIN users u ON u.id=cm.creator_id LEFT JOIN categories c ON c.id=cm.category_id ORDER BY member_count DESC,cm.created_at DESC",
    )->fetchAll();
    $title = "Communities";
}
if ($page === "community") {
    $memberSelect = current_user()
        ? ",(SELECT COUNT(*) FROM community_members mine WHERE mine.community_id=cm.id AND mine.user_id=" . (int) current_user()["id"] . ") is_member"
        : ",0 is_member";
    $s = $pdo->prepare(
        "SELECT cm.*,u.full_name creator_name,u.username creator_username,c.name category_name,(SELECT COUNT(*) FROM community_members m WHERE m.community_id=cm.id) member_count" . $memberSelect .
        " FROM communities cm JOIN users u ON u.id=cm.creator_id LEFT JOIN categories c ON c.id=cm.category_id WHERE cm.id=?",
    );
    $s->execute([(int) ($_GET["id"] ?? 0)]);
    $community = $s->fetch();
    if (!$community) {
        http_response_code(404);
        $title = "Community not found";
    } else {
        $title = $community["name"];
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
if (in_array($page, ["ask", "edit-profile", "start-community"], true)) {
    require_login();
}
if ($page === "ask") {
    $s = $pdo->prepare("SELECT c.id,c.name FROM communities c JOIN community_members m ON m.community_id=c.id WHERE m.user_id=? ORDER BY c.name");
    $s->execute([current_user()["id"]]);
    $joinedCommunities = $s->fetchAll();
    $selectedCommunityId = (int) ($_GET["community_id"] ?? 0);
    if (!array_filter($joinedCommunities, fn($item) => (int) $item["id"] === $selectedCommunityId)) {
        $selectedCommunityId = 0;
    }
}
if ($page === "start-community") {
    $title = "Start community";
}
if ($page === "bookmarks") {
    $title = "Saved questions";
    require_login();
    $s = $pdo->prepare(
        $baseSelect .
        " FROM bookmarks b JOIN questions q ON q.id=b.question_id JOIN users u ON u.id=q.user_id JOIN categories c ON c.id=q.category_id LEFT JOIN communities cm ON cm.id=q.community_id WHERE b.user_id=? AND (q.is_hidden=0 OR " . ($isModerator ? "1" : "0") . ") ORDER BY b.created_at DESC",
    );
    $s->execute([current_user()["id"]]);
    $questions = $s->fetchAll();
}
if ($page === "notifications") {
    $title = "Notifications";
    require_login();
    $s = $pdo->prepare(
        "SELECT n.*,actor.full_name actor_name,actor.username actor_username,actor.avatar_path actor_avatar,q.title question_title,cm.name community_name,ci.status invitation_status FROM notifications n JOIN users actor ON actor.id=n.actor_id LEFT JOIN questions q ON q.id=n.question_id LEFT JOIN communities cm ON cm.id=n.community_id LEFT JOIN community_invites ci ON ci.id=n.community_invite_id WHERE n.recipient_id=? ORDER BY n.created_at DESC LIMIT 60",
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
