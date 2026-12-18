<?php
declare(strict_types=1);

final class QuestionRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    public static function baseSelect(bool $moderator): string
    {
        $answerVisible = $moderator ? "1=1" : "a.is_hidden=0";
        return "SELECT q.*,u.full_name,u.username,u.avatar_path,c.name category_name,c.slug category_slug,cm.name community_name,(SELECT COUNT(*) FROM answers a WHERE a.question_id=q.id AND {$answerVisible}) answer_count,(SELECT COALESCE(SUM(v.vote_value),0) FROM question_votes v WHERE v.question_id=q.id) vote_score";
    }

    /** @return array{questions: array, total: int, category: ?array} */
    public function listPage(string $page, array $options): array
    {
        $moderator = !empty($options["moderator"]);
        $sort = (string) ($options["sort"] ?? "newest");
        $orderBy = [
            "newest" => "q.created_at DESC",
            "following" => "q.created_at DESC",
            "popular" => "vote_score DESC, q.created_at DESC",
            "answered" => "answer_count DESC, q.created_at DESC",
        ][$sort] ?? "q.created_at DESC";
        $perPage = max(1, (int) ($options["per_page"] ?? 8));
        $pageNumber = max(1, (int) ($options["page_number"] ?? 1));
        $offset = ($pageNumber - 1) * $perPage;
        $answerVisible = $moderator ? "1=1" : "a.is_hidden=0";
        $baseSelect = self::baseSelect($moderator);
        $where = [];
        $params = [];
        $category = null;

        if ($page === "home") {
            if ($sort === "following" && !empty($options["user_id"])) {
                $where[] = "q.user_id IN (SELECT followed_id FROM follows WHERE follower_id=?)";
                $params[] = (int) $options["user_id"];
            }
            if (($options["topic"] ?? "") !== "") {
                $where[] = "c.slug=?";
                $params[] = (string) $options["topic"];
            }
            $answers = (string) ($options["answers"] ?? "");
            if ($answers === "answered") {
                $where[] = "EXISTS (SELECT 1 FROM answers a WHERE a.question_id=q.id AND {$answerVisible})";
            } elseif ($answers === "unanswered") {
                $where[] = "NOT EXISTS (SELECT 1 FROM answers a WHERE a.question_id=q.id AND {$answerVisible})";
            }
            return $this->queryList($baseSelect, $where, $params, $orderBy, $perPage, $offset, $moderator);
        }

        if ($page === "category") {
            $categoryQuery = $this->pdo->prepare("SELECT * FROM categories WHERE slug=?");
            $categoryQuery->execute([(string) ($options["slug"] ?? "")]);
            $category = $categoryQuery->fetch() ?: null;
            if (!$category) {
                return ["questions" => [], "total" => 0, "category" => null];
            }
            $where[] = "q.category_id=?";
            $params[] = (int) $category["id"];
            return $this->queryList($baseSelect, $where, $params, $orderBy, $perPage, $offset, $moderator, $category);
        }

        if ($page === "community") {
            $communityId = (int) ($options["community_id"] ?? 0);
            if ($communityId < 1) {
                return ["questions" => [], "total" => 0, "category" => null];
            }
            $where[] = "q.community_id=?";
            $params[] = $communityId;
            return $this->queryList($baseSelect, $where, $params, $orderBy, $perPage, $offset, $moderator);
        }

        if ($page === "search") {
            $term = trim((string) ($options["term"] ?? ""));
            if ($term === "") {
                return ["questions" => [], "total" => 0, "category" => null];
            }
            $like = "%" . addcslashes($term, "%_\\") . "%";
            $where[] = "(q.title LIKE ? OR q.body LIKE ? OR c.name LIKE ? OR EXISTS(SELECT 1 FROM question_tags qt JOIN tags t ON t.id=qt.tag_id WHERE qt.question_id=q.id AND t.name LIKE ?))";
            array_push($params, $like, $like, $like, $like);
            return $this->queryList($baseSelect, $where, $params, $orderBy, $perPage, $offset, $moderator);
        }

        return ["questions" => [], "total" => 0, "category" => null];
    }

    private function queryList(
        string $baseSelect,
        array $filters,
        array $params,
        string $orderBy,
        int $perPage,
        int $offset,
        bool $moderator,
        ?array $category = null,
    ): array {
        $where = $moderator ? $filters : array_merge(["q.is_hidden=0"], $filters);
        $whereSql = $where ? " WHERE " . implode(" AND ", $where) : "";
        $count = $this->pdo->prepare(
            "SELECT COUNT(*) FROM questions q JOIN categories c ON c.id=q.category_id" . $whereSql,
        );
        $count->execute($params);
        $total = (int) $count->fetchColumn();

        $query = $this->pdo->prepare(
            $baseSelect .
                " FROM questions q JOIN users u ON u.id=q.user_id JOIN categories c ON c.id=q.category_id LEFT JOIN communities cm ON cm.id=q.community_id" .
                $whereSql .
                " ORDER BY {$orderBy} LIMIT {$perPage} OFFSET {$offset}",
        );
        $query->execute($params);

        return ["questions" => $query->fetchAll(), "total" => $total, "category" => $category];
    }
}
