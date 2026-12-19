<?php
declare(strict_types=1);

if (!defined("KNOWHUB_FRONT_CONTROLLER")) {
    http_response_code(404);
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    verify_csrf();
    $action = (string) ($_POST["action"] ?? "");
    $pdo = db();
    $createdAvatarFile = null;
    try {
        switch ($action) {
            case "register":
                $name = post_string("full_name", 100);
                $username = post_string("username", 30);
                $email = mb_strtolower(post_string("email", 190));
                $password = (string) ($_POST["password"] ?? "");
                $confirm = (string) ($_POST["password_confirm"] ?? "");
                if (
                    mb_strlen($name) < 2 ||
                    !preg_match('/^[A-Za-z0-9_]{3,30}$/', $username) ||
                    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
                    strlen($password) < 8 ||
                    $password !== $confirm
                ) {
                    flash(
                        "error",
                        "Check your details: use a 3–30 character username, valid email, matching passwords, and a password of at least 8 characters.",
                    );
                    $_SESSION["old"] = $_POST;
                    redirect("register");
                }
                $stmt = $pdo->prepare(
                    "INSERT INTO users(full_name,username,email,password_hash) VALUES(?,?,?,?)",
                );
                $stmt->execute([
                    $name,
                    $username,
                    $email,
                    password_hash($password, PASSWORD_DEFAULT),
                ]);
                session_regenerate_id(true);
                $_SESSION["user"] = [
                    "id" => (int) $pdo->lastInsertId(),
                    "full_name" => $name,
                    "username" => $username,
                    "role" => "member",
                ];
                flash("success", "Welcome to KnowHub! Your account is ready.");
                redirect("home");
            case "login":
                $identity = mb_strtolower(post_string("identity", 190));
                $stmt = $pdo->prepare(
                    "SELECT id,full_name,username,avatar_path,role,password_hash FROM users WHERE email=? OR username=? LIMIT 1",
                );
                $stmt->execute([$identity, $identity]);
                $user = $stmt->fetch();
                if (
                    !$user ||
                    !password_verify(
                        (string) ($_POST["password"] ?? ""),
                        $user["password_hash"],
                    )
                ) {
                    flash(
                        "error",
                        "That sign-in did not match an account. Check your details and try again.",
                    );
                    redirect("login");
                }
                session_regenerate_id(true);
                $_SESSION["user"] = [
                    "id" => (int) $user["id"],
                    "full_name" => $user["full_name"],
                    "username" => $user["username"],
                    "avatar_path" => $user["avatar_path"],
                    "role" => $user["role"],
                ];
                flash("success", "You are signed in.");
                safe_return((string) ($_POST["return"] ?? ""));
            case "logout":
                $_SESSION = [];
                session_regenerate_id(true);
                flash("success", "You have signed out.");
                redirect("home");
            case "question_create":
                require_login();
                $title = post_string("title", 180);
                $body = post_string("body", 12000);
                $category = (int) ($_POST["category_id"] ?? 0);
                $communityId = max(0, (int) ($_POST["community_id"] ?? 0));
                if (
                    mb_strlen($title) < 12 ||
                    mb_strlen($body) < 20 ||
                    !$category
                ) {
                    flash(
                        "error",
                        "Add a clear title (at least 12 characters), details (at least 20 characters), and a category.",
                    );
                    $_SESSION["old"] = $_POST;
                    redirect("ask");
                }
                $c = $pdo->prepare("SELECT id FROM categories WHERE id=?");
                $c->execute([$category]);
                if (!$c->fetchColumn()) {
                    flash("error", "Choose a valid category.");
                    redirect("ask");
                }
                if ($communityId > 0) {
                    $membership = $pdo->prepare("SELECT 1 FROM community_members WHERE community_id=? AND user_id=?");
                    $membership->execute([$communityId, current_user()["id"]]);
                    if (!$membership->fetchColumn()) {
                        flash("error", "Join that community before posting there.");
                        redirect("community", ["id" => $communityId]);
                    }
                }
                $pdo->beginTransaction();
                $pdo->prepare(
                    "INSERT INTO questions(user_id,category_id,community_id,title,body) VALUES(?,?,?,?,?)",
                )->execute([current_user()["id"], $category, $communityId ?: null, $title, $body]);
                $id = (int) $pdo->lastInsertId();
                sync_tags($id, post_string("tags", 200));
                $pdo->commit();
                flash("success", "Your question is live.");
                redirect("question", ["id" => $id]);
            case "question_update":
                require_login();
                $id = (int) ($_POST["id"] ?? 0);
                $s = $pdo->prepare("SELECT user_id FROM questions WHERE id=?");
                $s->execute([$id]);
                $owner = $s->fetchColumn();
                if ((int) $owner !== (int) current_user()["id"]) {
                    http_response_code(403);
                    exit("You cannot edit this question.");
                }
                $title = post_string("title", 180);
                $body = post_string("body", 12000);
                $category = (int) ($_POST["category_id"] ?? 0);
                if (mb_strlen($title) < 12 || mb_strlen($body) < 20) {
                    flash(
                        "error",
                        "The title needs 12 characters and the details need 20.",
                    );
                    redirect("question", ["id" => $id, "edit" => 1]);
                }
                $pdo->beginTransaction();
                $pdo->prepare(
                    "UPDATE questions SET title=?,body=?,category_id=? WHERE id=?",
                )->execute([$title, $body, $category, $id]);
                sync_tags($id, post_string("tags", 200));
                $pdo->commit();
                flash("success", "Question updated.");
                redirect("question", ["id" => $id]);
            case "question_delete":
                require_login();
                $id = (int) ($_POST["id"] ?? 0);
                $s = $pdo->prepare(
                    "DELETE FROM questions WHERE id=? AND user_id=?",
                );
                $s->execute([$id, current_user()["id"]]);
                flash(
                    $s->rowCount() ? "success" : "error",
                    $s->rowCount()
                        ? "Question deleted."
                        : "You can only delete your own question.",
                );
                redirect("home");
            case "answer_create":
                require_login();
                $id = (int) ($_POST["question_id"] ?? 0);
                $body = post_string("body", 12000);
                if (mb_strlen($body) < 10) {
                    flash(
                        "error",
                        "Please write an answer with at least 10 characters.",
                    );
                    redirect("question", ["id" => $id]);
                }
                $pdo->beginTransaction();
                $pdo->prepare(
                    "INSERT INTO answers(question_id,user_id,body) VALUES(?,?,?)",
                )->execute([$id, current_user()["id"], $body]);
                $answerId = (int) $pdo->lastInsertId();
                $owner = $pdo->prepare("SELECT user_id FROM questions WHERE id=?");
                $owner->execute([$id]);
                $questionOwner = (int) $owner->fetchColumn();
                if ($questionOwner && $questionOwner !== (int) current_user()["id"]) {
                    $pdo->prepare(
                        "INSERT INTO notifications(recipient_id,actor_id,type,question_id,answer_id) VALUES(?,?, 'answer', ?, ?)",
                    )->execute([$questionOwner, current_user()["id"], $id, $answerId]);
                }
                $pdo->commit();
                flash("success", "Your answer has been posted.");
                redirect("question", ["id" => $id]);
            case "answer_update":
                require_login();
                $id = (int) ($_POST["id"] ?? 0);
                $body = post_string("body", 12000);
                if (mb_strlen($body) < 10) {
                    flash("error", "An answer needs at least 10 characters.");
                    redirect("question", [
                        "id" => (int) ($_POST["question_id"] ?? 0),
                    ]);
                }
                $s = $pdo->prepare(
                    "UPDATE answers SET body=? WHERE id=? AND user_id=?",
                );
                $s->execute([$body, $id, current_user()["id"]]);
                flash(
                    $s->rowCount() ? "success" : "info",
                    $s->rowCount()
                        ? "Answer updated."
                        : "No changes were needed.",
                );
                redirect("question", ["id" => (int) $_POST["question_id"]]);
            case "answer_delete":
                require_login();
                $id = (int) ($_POST["id"] ?? 0);
                $qid = (int) ($_POST["question_id"] ?? 0);
                $s = $pdo->prepare(
                    "DELETE FROM answers WHERE id=? AND user_id=?",
                );
                $s->execute([$id, current_user()["id"]]);
                flash(
                    $s->rowCount() ? "success" : "error",
                    $s->rowCount()
                        ? "Answer deleted."
                        : "You can only delete your own answer.",
                );
                redirect("question", ["id" => $qid]);
            case "vote":
                require_login();
                $kind = (string) ($_POST["kind"] ?? "question");
                $id = (int) ($_POST["id"] ?? 0);
                $value = (int) ($_POST["value"] ?? 0);
                $rejectVote = static function (string $message, int $status = 422) use ($id): never {
                    if (is_ajax_request()) {
                        json_response(["ok" => false, "error" => $message], $status);
                    }
                    flash("error", $message);
                    redirect("question", ["id" => $id]);
                };
                if (
                    !in_array($kind, ["question", "answer"], true) ||
                    !in_array($value, [-1, 1], true)
                ) {
                    $rejectVote("That vote is not valid.");
                }
                $table = $kind === "answer" ? "answers" : "questions";
                $voteTable =
                    $kind === "answer" ? "answer_votes" : "question_votes";
                $idCol = $kind === "answer" ? "answer_id" : "question_id";
                $owner = $pdo->prepare($kind === "answer"
                    ? "SELECT a.user_id,a.question_id,a.is_hidden,q.is_hidden question_hidden FROM answers a JOIN questions q ON q.id=a.question_id WHERE a.id=?"
                    : "SELECT user_id,id question_id,is_hidden,0 question_hidden FROM questions WHERE id=?");
                $owner->execute([$id]);
                $target = $owner->fetch();
                if (!$target) {
                    $rejectVote("That post is no longer available.", 404);
                }
                if ((int) $target["is_hidden"] === 1 || (int) $target["question_hidden"] === 1) {
                    $rejectVote("Hidden content cannot receive votes.", 409);
                }
                $author = (int) $target["user_id"];
                if ((int) $author === (int) current_user()["id"]) {
                    $rejectVote("You cannot vote on your own post.", 403);
                }
                $pdo->beginTransaction();
                $previous = $pdo->prepare(
                    "SELECT vote_value FROM {$voteTable} WHERE {$idCol}=? AND user_id=? FOR UPDATE",
                );
                $previous->execute([$id, current_user()["id"]]);
                $old = $previous->fetchColumn();
                if ((int) $old === $value) {
                    $pdo->prepare(
                        "DELETE FROM {$voteTable} WHERE {$idCol}=? AND user_id=?",
                    )->execute([$id, current_user()["id"]]);
                } else {
                    $pdo->prepare(
                        "INSERT INTO {$voteTable}({$idCol},user_id,vote_value) VALUES(?,?,?) ON DUPLICATE KEY UPDATE vote_value=VALUES(vote_value)",
                    )->execute([$id, current_user()["id"], $value]);
                    $pdo->prepare(
                        "INSERT INTO notifications(recipient_id,actor_id,type,question_id,answer_id,vote_value) VALUES(?,?,?,?,?,?)",
                    )->execute([
                        $author,
                        current_user()["id"],
                        $kind === "answer" ? "answer_vote" : "question_vote",
                        $target["question_id"],
                        $kind === "answer" ? $id : null,
                        $value,
                    ]);
                }
                $pdo->commit();
                if (is_ajax_request()) {
                    json_response([
                        "ok" => true,
                        "score" => vote_score($kind, $id),
                        "my_vote" => user_vote($kind, $id, (int) current_user()["id"]),
                    ]);
                }
                $returnParams = $_GET;
                unset($returnParams["page"]);
                redirect($page, $returnParams);
            case "accept_answer":
                require_login();
                $qid = (int) ($_POST["question_id"] ?? 0);
                $aid = (int) ($_POST["answer_id"] ?? 0);
                $own = $pdo->prepare(
                    "SELECT user_id FROM questions WHERE id=?",
                );
                $own->execute([$qid]);
                if ((int) $own->fetchColumn() !== (int) current_user()["id"]) {
                    http_response_code(403);
                    exit(
                        "Only the question author can choose the accepted answer."
                    );
                }
                $check = $pdo->prepare(
                    "SELECT id FROM answers WHERE id=? AND question_id=?",
                );
                $check->execute([$aid, $qid]);
                if (!$check->fetchColumn()) {
                    flash(
                        "error",
                        "That answer does not belong to this question.",
                    );
                    redirect("question", ["id" => $qid]);
                }
                $pdo->beginTransaction();
                $previousAccepted = $pdo->prepare(
                    "SELECT accepted_answer_id FROM questions WHERE id=? FOR UPDATE",
                );
                $previousAccepted->execute([$qid]);
                $wasAccepted = (int) $previousAccepted->fetchColumn() === $aid;
                $pdo->prepare(
                    "UPDATE questions SET accepted_answer_id=IF(accepted_answer_id=?,NULL,?) WHERE id=?",
                )->execute([$aid, $aid, $qid]);
                if (!$wasAccepted) {
                    $answerOwner = $pdo->prepare("SELECT user_id FROM answers WHERE id=?");
                    $answerOwner->execute([$aid]);
                    $answerAuthor = (int) $answerOwner->fetchColumn();
                    if ($answerAuthor && $answerAuthor !== (int) current_user()["id"]) {
                        $pdo->prepare(
                            "INSERT INTO notifications(recipient_id,actor_id,type,question_id,answer_id) VALUES(?,?,'accepted',?,?)",
                        )->execute([$answerAuthor, current_user()["id"], $qid, $aid]);
                    }
                }
                $pdo->commit();
                flash("success", "Accepted answer updated.");
                redirect("question", ["id" => $qid]);
            case "bookmark":
                require_login();
                $qid = (int) ($_POST["question_id"] ?? 0);
                $has = $pdo->prepare(
                    "SELECT 1 FROM bookmarks WHERE user_id=? AND question_id=?",
                );
                $has->execute([current_user()["id"], $qid]);
                if ($has->fetchColumn()) {
                    $pdo->prepare(
                        "DELETE FROM bookmarks WHERE user_id=? AND question_id=?",
                    )->execute([current_user()["id"], $qid]);
                    flash("info", "Removed from your saved questions.");
                } else {
                    $pdo->prepare(
                        "INSERT IGNORE INTO bookmarks(user_id,question_id) VALUES(?,?)",
                    )->execute([current_user()["id"], $qid]);
                    flash("success", "Question saved to your bookmarks.");
                }
                redirect("question", ["id" => $qid]);
            case "follow_toggle":
                require_login();
                $followedId = (int) ($_POST["user_id"] ?? 0);
                $meId = (int) current_user()["id"];
                if (!$followedId || $followedId === $meId) {
                    flash("error", "You cannot follow your own profile.");
                    redirect("profile", ["username" => current_user()["username"]]);
                }
                $profileLookup = $pdo->prepare("SELECT username FROM users WHERE id=?");
                $profileLookup->execute([$followedId]);
                $followedUsername = $profileLookup->fetchColumn();
                if (!$followedUsername) {
                    flash("error", "That profile is no longer available.");
                    redirect("home");
                }
                $pdo->beginTransaction();
                $existingFollow = $pdo->prepare(
                    "SELECT 1 FROM follows WHERE follower_id=? AND followed_id=? FOR UPDATE",
                );
                $existingFollow->execute([$meId, $followedId]);
                if ($existingFollow->fetchColumn()) {
                    $pdo->prepare(
                        "DELETE FROM follows WHERE follower_id=? AND followed_id=?",
                    )->execute([$meId, $followedId]);
                    $followMessage = "You unfollowed this student.";
                } else {
                    $pdo->prepare(
                        "INSERT INTO follows(follower_id,followed_id) VALUES(?,?)",
                    )->execute([$meId, $followedId]);
                    $pdo->prepare(
                        "INSERT INTO notifications(recipient_id,actor_id,type) VALUES(?,?,'follow')",
                    )->execute([$followedId, $meId]);
                    $followMessage = "You are now following this student.";
                }
                $pdo->commit();
                flash("success", $followMessage);
                redirect("profile", ["username" => $followedUsername]);
            case "community_create":
                require_login();
                $name = post_string("name", 80);
                $description = post_string("description", 500);
                $categoryId = max(0, (int) ($_POST["category_id"] ?? 0));
                if (mb_strlen($name) < 3 || mb_strlen($description) < 20) {
                    flash("error", "Use a community name of at least 3 characters and a description of at least 20 characters.");
                    $_SESSION["old"] = $_POST;
                    redirect("start-community");
                }
                if ($categoryId > 0) {
                    $categoryCheck = $pdo->prepare("SELECT 1 FROM categories WHERE id=?");
                    $categoryCheck->execute([$categoryId]);
                    if (!$categoryCheck->fetchColumn()) {
                        flash("error", "Choose a valid topic or leave it blank.");
                        redirect("start-community");
                    }
                }
                $pdo->beginTransaction();
                $pdo->prepare("INSERT INTO communities(creator_id,category_id,name,description) VALUES(?,?,?,?)")
                    ->execute([current_user()["id"], $categoryId ?: null, $name, $description]);
                $communityId = (int) $pdo->lastInsertId();
                $pdo->prepare("INSERT INTO community_members(community_id,user_id,role) VALUES(?,?,'owner')")
                    ->execute([$communityId, current_user()["id"]]);
                $pdo->commit();
                flash("success", "Your community is ready. Invite people to join the conversation.");
                redirect("community", ["id" => $communityId]);
            case "community_toggle":
                require_login();
                $communityId = (int) ($_POST["community_id"] ?? 0);
                $communityCheck = $pdo->prepare("SELECT id,creator_id FROM communities WHERE id=?");
                $communityCheck->execute([$communityId]);
                $communityRow = $communityCheck->fetch();
                if (!$communityRow) {
                    flash("error", "That community is no longer available.");
                    redirect("communities");
                }
                if ((int) $communityRow["creator_id"] === (int) current_user()["id"]) {
                    flash("info", "You created this community, so you’re already a member.");
                    redirect("community", ["id" => $communityId]);
                }
                $membership = $pdo->prepare("SELECT 1 FROM community_members WHERE community_id=? AND user_id=?");
                $membership->execute([$communityId, current_user()["id"]]);
                if ($membership->fetchColumn()) {
                    $pdo->prepare("DELETE FROM community_members WHERE community_id=? AND user_id=?")
                        ->execute([$communityId, current_user()["id"]]);
                    flash("info", "You left the community.");
                } else {
                    $pdo->prepare("INSERT IGNORE INTO community_members(community_id,user_id) VALUES(?,?)")
                        ->execute([$communityId, current_user()["id"]]);
                    flash("success", "You joined the community.");
                }
                redirect("community", ["id" => $communityId]);
            case "community_invite_create":
                require_login();
                $communityId = max(0, (int) ($_POST["community_id"] ?? 0));
                $inviteeInput = mb_strtolower(post_string("invitee", 190));
                $communityCheck = $pdo->prepare("SELECT id,creator_id FROM communities WHERE id=?");
                $communityCheck->execute([$communityId]);
                $communityRow = $communityCheck->fetch();
                if (!$communityRow || (int) $communityRow["creator_id"] !== (int) current_user()["id"]) {
                    flash("error", "Only the community creator can invite members.");
                    redirect("community", ["id" => $communityId]);
                }
                if ($inviteeInput === "" || (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $inviteeInput) && !filter_var($inviteeInput, FILTER_VALIDATE_EMAIL))) {
                    flash("error", "Enter a valid username or email address.");
                    redirect("community", ["id" => $communityId]);
                }
                $userCheck = $pdo->prepare("SELECT id FROM users WHERE LOWER(username)=? OR LOWER(email)=? LIMIT 1");
                $userCheck->execute([$inviteeInput, $inviteeInput]);
                $inviteeId = (int) ($userCheck->fetchColumn() ?: 0);
                if (!$inviteeId) {
                    flash("error", "No KnowHub account was found for that username or email.");
                    redirect("community", ["id" => $communityId]);
                }
                if ($inviteeId === (int) current_user()["id"]) {
                    flash("error", "You are already the creator of this community.");
                    redirect("community", ["id" => $communityId]);
                }
                $membership = $pdo->prepare("SELECT 1 FROM community_members WHERE community_id=? AND user_id=?");
                $membership->execute([$communityId, $inviteeId]);
                if ($membership->fetchColumn()) {
                    flash("info", "That person is already a member of this community.");
                    redirect("community", ["id" => $communityId]);
                }
                $pending = $pdo->prepare("SELECT 1 FROM community_invites WHERE community_id=? AND invitee_id=? AND status='pending'");
                $pending->execute([$communityId, $inviteeId]);
                if ($pending->fetchColumn()) {
                    flash("info", "An invitation is already waiting for that person.");
                    redirect("community", ["id" => $communityId]);
                }
                $pdo->beginTransaction();
                $pdo->prepare("INSERT INTO community_invites(community_id,inviter_id,invitee_id) VALUES(?,?,?)")
                    ->execute([$communityId, current_user()["id"], $inviteeId]);
                $inviteId = (int) $pdo->lastInsertId();
                $pdo->prepare("INSERT INTO notifications(recipient_id,actor_id,type,community_id,community_invite_id) VALUES(?,?,'community_invite',?,?)")
                    ->execute([$inviteeId, current_user()["id"], $communityId, $inviteId]);
                $pdo->commit();
                flash("success", "Invitation sent.");
                redirect("community", ["id" => $communityId]);
            case "community_invitation_respond":
                require_login();
                $inviteId = max(0, (int) ($_POST["invite_id"] ?? 0));
                $decision = (string) ($_POST["decision"] ?? "");
                if (!in_array($decision, ["accepted", "declined"], true)) {
                    flash("error", "Choose whether to accept or decline the invitation.");
                    redirect("notifications");
                }
                $pdo->beginTransaction();
                $inviteQuery = $pdo->prepare("SELECT id,community_id,status FROM community_invites WHERE id=? AND invitee_id=? FOR UPDATE");
                $inviteQuery->execute([$inviteId, current_user()["id"]]);
                $invite = $inviteQuery->fetch();
                if (!$invite || $invite["status"] !== "pending") {
                    $pdo->rollBack();
                    flash("info", "This invitation is no longer pending.");
                    redirect("notifications");
                }
                $pdo->prepare("UPDATE community_invites SET status=?,responded_at=CURRENT_TIMESTAMP WHERE id=?")
                    ->execute([$decision, $inviteId]);
                if ($decision === "accepted") {
                    $pdo->prepare("INSERT IGNORE INTO community_members(community_id,user_id,role) VALUES(?,?,'member')")
                        ->execute([$invite["community_id"], current_user()["id"]]);
                }
                $pdo->prepare("UPDATE notifications SET read_at=COALESCE(read_at,CURRENT_TIMESTAMP) WHERE community_invite_id=? AND recipient_id=?")
                    ->execute([$inviteId, current_user()["id"]]);
                $pdo->commit();
                flash("success", $decision === "accepted" ? "You joined the community." : "Invitation declined.");
                redirect($decision === "accepted" ? "community" : "notifications", $decision === "accepted" ? ["id" => (int) $invite["community_id"]] : []);
            case "notifications_read_all":
                require_login();
                $pdo->prepare(
                    "UPDATE notifications SET read_at=CURRENT_TIMESTAMP WHERE recipient_id=? AND read_at IS NULL",
                )->execute([current_user()["id"]]);
                redirect("notifications");
            case "notification_open":
                require_login();
                $notificationId = (int) ($_POST["notification_id"] ?? 0);
                $notificationQuery = $pdo->prepare(
                    "SELECT n.type,n.question_id,actor.username actor_username FROM notifications n JOIN users actor ON actor.id=n.actor_id WHERE n.id=? AND n.recipient_id=?",
                );
                $notificationQuery->execute([
                    $notificationId,
                    current_user()["id"],
                ]);
                $notification = $notificationQuery->fetch();
                if (!$notification) {
                    redirect("notifications");
                }
                $pdo->prepare(
                    "UPDATE notifications SET read_at=COALESCE(read_at,CURRENT_TIMESTAMP) WHERE id=? AND recipient_id=?",
                )->execute([$notificationId, current_user()["id"]]);
                if ($notification["type"] === "follow") {
                    redirect("profile", [
                        "username" => $notification["actor_username"],
                    ]);
                }
                if ($notification["question_id"] !== null) {
                    redirect("question", [
                        "id" => (int) $notification["question_id"],
                    ]);
                }
                redirect("notifications");
            case "report_submit":
                require_login();
                $kind = (string) ($_POST["kind"] ?? "");
                $targetId = (int) ($_POST["id"] ?? 0);
                $reason = (string) ($_POST["reason"] ?? "");
                $details = post_string("details", 500);
                $allowedReasons = ["spam", "harassment", "wrong_topic", "unsafe", "other"];
                if (!in_array($kind, ["question", "answer"], true) || !$targetId || !in_array($reason, $allowedReasons, true)) {
                    flash("error", "Choose a valid post and report reason.");
                    redirect("home");
                }
                $targetQuery = $pdo->prepare($kind === "question"
                    ? "SELECT user_id,id question_id,is_hidden,0 question_hidden FROM questions WHERE id=?"
                    : "SELECT a.user_id,a.question_id,a.is_hidden,q.is_hidden question_hidden FROM answers a JOIN questions q ON q.id=a.question_id WHERE a.id=?");
                $targetQuery->execute([$targetId]);
                $target = $targetQuery->fetch();
                if (!$target || (int) $target["is_hidden"] === 1 || (int) $target["question_hidden"] === 1 || (int) $target["user_id"] === (int) current_user()["id"]) {
                    flash("error", "This content cannot be reported from your account.");
                    redirect($kind === "answer" && $target ? "question" : "home", $kind === "answer" && $target ? ["id" => (int) $target["question_id"]] : []);
                }
                $questionId = $kind === "question" ? $targetId : null;
                $answerId = $kind === "answer" ? $targetId : null;
                $duplicate = $pdo->prepare($kind === "question"
                    ? "SELECT id FROM reports WHERE reporter_id=? AND question_id=? AND status='open'"
                    : "SELECT id FROM reports WHERE reporter_id=? AND answer_id=? AND status='open'");
                $duplicate->execute([current_user()["id"], $targetId]);
                if ($duplicate->fetchColumn()) {
                    flash("info", "Your report is already in the moderation queue.");
                } else {
                    $pdo->prepare("INSERT INTO reports(reporter_id,question_id,answer_id,reason,details) VALUES(?,?,?,?,?)")
                        ->execute([current_user()["id"], $questionId, $answerId, $reason, $details]);
                    flash("success", "Thanks. Your report was sent to the moderation team.");
                }
                redirect("question", ["id" => (int) $target["question_id"]]);
            case "moderation_review":
                require_moderator();
                $reportId = (int) ($_POST["report_id"] ?? 0);
                $decision = (string) ($_POST["decision"] ?? "");
                if (!in_array($decision, ["dismiss", "hide", "restore"], true)) {
                    flash("error", "Choose a valid moderation action.");
                    redirect("moderation");
                }
                $pdo->beginTransaction();
                $reportQuery = $pdo->prepare("SELECT id,question_id,answer_id,status FROM reports WHERE id=? FOR UPDATE");
                $reportQuery->execute([$reportId]);
                $report = $reportQuery->fetch();
                if (!$report) {
                    $pdo->rollBack();
                    flash("error", "That report is no longer available.");
                    redirect("moderation");
                }
                $targetTable = $report["question_id"] !== null ? "questions" : "answers";
                $targetContentId = (int) ($report["question_id"] ?? $report["answer_id"]);
                if ($decision === "hide") {
                    $pdo->prepare("UPDATE {$targetTable} SET is_hidden=1 WHERE id=?")->execute([$targetContentId]);
                    $newStatus = "actioned";
                } elseif ($decision === "restore") {
                    $pdo->prepare("UPDATE {$targetTable} SET is_hidden=0 WHERE id=?")->execute([$targetContentId]);
                    $newStatus = "restored";
                } else {
                    $newStatus = "dismissed";
                }
                $pdo->prepare("UPDATE reports SET status=?,reviewed_by=?,reviewed_at=CURRENT_TIMESTAMP WHERE id=?")
                    ->execute([$newStatus, current_user()["id"], $reportId]);
                $pdo->commit();
                flash("success", "Report reviewed.");
                redirect("moderation");
            case "profile_update":
                require_login();
                $name = post_string("full_name", 100);
                $bio = post_string("bio", 500);
                if (mb_strlen($name) < 2) {
                    flash(
                        "error",
                        "Your name must contain at least 2 characters.",
                    );
                    redirect("edit-profile");
                }
                $avatar = $_FILES["avatar"] ?? null;
                $newAvatarPath = null;
                $oldAvatarPath = null;
                if ($avatar && (int) ($avatar["error"] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
                    if ((int) $avatar["error"] !== UPLOAD_ERR_OK || (int) $avatar["size"] > 2 * 1024 * 1024 || empty($avatar["tmp_name"]) || !is_uploaded_file($avatar["tmp_name"])) {
                        flash("error", "Choose an image smaller than 2 MB and try again.");
                        redirect("edit-profile");
                    }
                    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($avatar["tmp_name"]);
                    $extensions = ["image/jpeg" => "jpg", "image/png" => "png", "image/webp" => "webp"];
                    if (!isset($extensions[$mime]) || @getimagesize($avatar["tmp_name"]) === false) {
                        flash("error", "Use a JPG, PNG, or WebP image for your profile photo.");
                        redirect("edit-profile");
                    }
                    $avatarDir = __DIR__ . "/../assets/uploads/avatars";
                    if (!is_dir($avatarDir) && !@mkdir($avatarDir, 0755, true) && !is_dir($avatarDir)) {
                        error_log("KnowHub avatar upload: could not create directory " . $avatarDir);
                        flash("error", "The server cannot create the profile photo folder. Give Apache write access to assets/uploads/avatars and try again.");
                        redirect("edit-profile");
                    }
                    if (!is_writable($avatarDir)) {
                        error_log("KnowHub avatar upload: directory is not writable: " . $avatarDir);
                        flash("error", "The server cannot save profile photos yet. Give Apache write access to assets/uploads/avatars and try again.");
                        redirect("edit-profile");
                    }
                    $avatarName = bin2hex(random_bytes(16)) . "." . $extensions[$mime];
                    $createdAvatarFile = $avatarDir . "/" . $avatarName;
                    if (!move_uploaded_file($avatar["tmp_name"], $createdAvatarFile)) {
                        $uploadError = error_get_last();
                        error_log("KnowHub avatar upload: move_uploaded_file failed for " . $createdAvatarFile . ($uploadError ? " (" . $uploadError["message"] . ")" : ""));
                        $createdAvatarFile = null;
                        flash("error", "The server could not store that profile photo. Check Apache write access to assets/uploads/avatars and try again.");
                        redirect("edit-profile");
                    }
                    $newAvatarPath = "assets/uploads/avatars/" . $avatarName;
                    $oldAvatar = $pdo->prepare("SELECT avatar_path FROM users WHERE id=?");
                    $oldAvatar->execute([current_user()["id"]]);
                    $oldAvatarPath = (string) $oldAvatar->fetchColumn();
                }
                $pdo->prepare(
                    "UPDATE users SET full_name=?,bio=?,avatar_path=COALESCE(?,avatar_path) WHERE id=?",
                )->execute([$name, $bio, $newAvatarPath, current_user()["id"]]);
                if ($newAvatarPath !== null) {
                    if (str_starts_with($oldAvatarPath ?? "", "assets/uploads/avatars/")) {
                        $oldAvatarFile = __DIR__ . "/../" . $oldAvatarPath;
                        if (is_file($oldAvatarFile)) {
                            unlink($oldAvatarFile);
                        }
                    }
                    $_SESSION["user"]["avatar_path"] = $newAvatarPath;
                    $createdAvatarFile = null;
                }
                $_SESSION["user"]["full_name"] = $name;
                flash("success", "Your profile is updated.");
                redirect("profile", ["username" => current_user()["username"]]);
            default:
                flash("error", "That action is not available.");
                redirect("home");
        }
    } catch (PDOException $ex) {
        if ($createdAvatarFile && is_file($createdAvatarFile)) {
            unlink($createdAvatarFile);
        }
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        if ($action === "register" && (string) $ex->getCode() === "23000") {
            flash("error", "That username or email is already registered.");
            redirect("register");
        }
        error_log("KnowHub database error: " . $ex->getMessage());
        if ($action === "vote" && is_ajax_request()) {
            json_response(["ok" => false, "error" => "The vote could not be saved. Please try again."], 500);
        }
        flash(
            "error",
            "We could not save that just now. Please check your input and try again.",
        );
        redirect($page, isset($_GET["id"]) ? ["id" => (int) $_GET["id"]] : []);
    }
}
