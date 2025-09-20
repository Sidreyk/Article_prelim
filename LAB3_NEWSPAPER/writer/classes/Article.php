<?php  

require_once 'Database.php';
require_once 'User.php';
/**
 * Class for handling Article-related operations.
 * Inherits CRUD methods from the Database class.
 */
class Article extends Database {
    /**
     * Creates a new article.
     * @param string $title The article title.
     * @param string $content The article content.
     * @param int $author_id The ID of the author.
     * @param string|null $image_url The image URL.
     * @param int|null $category_id The category ID.
     * @return int The ID of the newly created article.
     */
    public function createArticle($title, $content, $author_id, $image_url = null, $category_id = null) {
        $sql = "INSERT INTO articles (title, content, image_url, author_id, category_id, is_active) VALUES (?, ?, ?, ?, ?, 0)";
        return $this->executeNonQuery($sql, [$title, $content, $image_url, $author_id, $category_id]);
    }

    /**
     * Retrieves articles from the database.
     * @param int|null $id The article ID to retrieve, or null for all articles.
     * @return array
     */
    public function getArticles($id = null) {
        if ($id) {
            $sql = "SELECT a.*, u.username, u.is_admin, c.category_name 
                    FROM articles a
                    LEFT JOIN school_publication_users u ON a.author_id = u.user_id
                    LEFT JOIN categories c ON a.category_id = c.category_id
                    WHERE a.article_id = ?";
            return $this->executeQuerySingle($sql, [$id]);
        }
        $sql = "SELECT a.*, u.username, u.is_admin, c.category_name 
                FROM articles a
                JOIN school_publication_users u ON a.author_id = u.user_id
                LEFT JOIN categories c ON a.category_id = c.category_id
                ORDER BY a.created_at DESC";
        return $this->executeQuery($sql);
    }

    public function getActiveArticles($id = null) {
        if ($id) {
            $sql = "SELECT a.*, u.username, u.is_admin, c.category_name 
                    FROM articles a
                    LEFT JOIN school_publication_users u ON a.author_id = u.user_id
                    LEFT JOIN categories c ON a.category_id = c.category_id
                    WHERE a.article_id = ? AND a.is_active = 1";
            return $this->executeQuerySingle($sql, [$id]);
        }
        $sql = "SELECT a.*, u.username, u.is_admin, c.category_name 
                FROM articles a
                JOIN school_publication_users u ON a.author_id = u.user_id
                LEFT JOIN categories c ON a.category_id = c.category_id
                WHERE a.is_active = 1 ORDER BY a.created_at DESC";
                
        return $this->executeQuery($sql);
    }

    public function getArticlesByUserID($user_id) {
        $sql = "SELECT a.*, u.username, u.is_admin, c.category_name 
                FROM articles a
                JOIN school_publication_users u ON a.author_id = u.user_id
                LEFT JOIN categories c ON a.category_id = c.category_id
                WHERE a.author_id = ? ORDER BY a.created_at DESC";
        return $this->executeQuery($sql, [$user_id]);
    }

    /**
     * Updates an article.
     * @param int $id The article ID to update.
     * @param string $title The new title.
     * @param string $content The new content.
     * @param string|null $image_url The new image URL.
     * @param int|null $category_id The new category ID.
     * @return int The number of affected rows.
     */
    public function updateArticle($id, $title, $content, $image_url = null, $category_id = null) {
        if ($image_url !== null && $category_id !== null) {
            $sql = "UPDATE articles SET title = ?, content = ?, image_url = ?, category_id = ? WHERE article_id = ?";
            return $this->executeNonQuery($sql, [$title, $content, $image_url, $category_id, $id]);
        } elseif ($image_url !== null) {
            $sql = "UPDATE articles SET title = ?, content = ?, image_url = ? WHERE article_id = ?";
            return $this->executeNonQuery($sql, [$title, $content, $image_url, $id]);
        } elseif ($category_id !== null) {
            $sql = "UPDATE articles SET title = ?, content = ?, category_id = ? WHERE article_id = ?";
            return $this->executeNonQuery($sql, [$title, $content, $category_id, $id]);
        }
        $sql = "UPDATE articles SET title = ?, content = ? WHERE article_id = ?";
        return $this->executeNonQuery($sql, [$title, $content, $id]);
    }
    
    /**
     * Toggles the visibility (is_active status) of an article.
     * This operation is restricted to admin users only.
     * @param int $id The article ID to update.
     * @param bool $is_active The new visibility status.
     * @return int The number of affected rows.
     */
    public function updateArticleVisibility($id, $is_active) {
        $userModel = new User();
        if (!$userModel->isAdmin()) {
            return 0;
        }
        $sql = "UPDATE articles SET is_active = ? WHERE article_id = ?";
        return $this->executeNonQuery($sql, [(int)$is_active, $id]);
    }


    /**
     * Deletes an article.
     * @param int $id The article ID to delete.
     * @return int The number of affected rows.
     */
    public function deleteArticle($id) {
        $sql = "DELETE FROM articles WHERE article_id = ?";
        return $this->executeNonQuery($sql, [$id]);
    }

    public function notifyUser($user_id, $message) {
        $sql = "INSERT INTO notifications (user_id, message) VALUES (?, ?)";
        return $this->executeNonQuery($sql, [$user_id, $message]);
    }

    public function requestEditAccess($article_id, $requester_id) {
        $existing = $this->executeQuerySingle("SELECT request_id FROM edit_requests WHERE article_id = ? AND requester_id = ? AND status = 'pending'", [$article_id, $requester_id]);
        if ($existing) { return true; }
        $sql = "INSERT INTO edit_requests (article_id, requester_id) VALUES (?, ?)";
        return $this->executeNonQuery($sql, [$article_id, $requester_id]);
    }

    public function getEditRequestsForAuthor($author_id) {
        $sql = "SELECT er.request_id, er.article_id, er.requester_id, er.status, a.title, u.username AS requester_name
                FROM edit_requests er
                JOIN articles a ON a.article_id = er.article_id
                JOIN school_publication_users u ON u.user_id = er.requester_id
                WHERE a.author_id = ? AND er.status = 'pending' ORDER BY er.created_at DESC";
        return $this->executeQuery($sql, [$author_id]);
    }

    public function decideEditRequest($request_id, $accept) {
        $req = $this->executeQuerySingle("SELECT * FROM edit_requests WHERE request_id = ?", [$request_id]);
        if (!$req) { return false; }
        $status = $accept ? 'accepted' : 'rejected';
        $this->executeNonQuery("UPDATE edit_requests SET status = ? WHERE request_id = ?", [$status, $request_id]);
        if ($accept) {
            $this->executeNonQuery("INSERT IGNORE INTO shared_articles (article_id, shared_with_user_id) VALUES (?, ?)", [$req['article_id'], $req['requester_id']]);
        }
        return true;
    }

    public function getSharedArticlesForUser($user_id) {
        $sql = "SELECT a.*, u.username AS author_name, c.category_name
                FROM shared_articles s
                JOIN articles a ON a.article_id = s.article_id
                JOIN school_publication_users u ON u.user_id = a.author_id
                LEFT JOIN categories c ON a.category_id = c.category_id
                WHERE s.shared_with_user_id = ?
                ORDER BY a.created_at DESC";
        return $this->executeQuery($sql, [$user_id]);
    }

    public function userCanEdit($user_id, $article_id) {
        // Author can edit
        $own = $this->executeQuerySingle("SELECT article_id FROM articles WHERE article_id = ? AND author_id = ?", [$article_id, $user_id]);
        if ($own) { return true; }
        // Shared access
        $shared = $this->executeQuerySingle("SELECT id FROM shared_articles WHERE article_id = ? AND shared_with_user_id = ?", [$article_id, $user_id]);
        return (bool)$shared;
    }

    public function getNotificationsByUser($user_id) {
        $sql = "SELECT notification_id, message, is_read, created_at
                FROM notifications
                WHERE user_id = ?
                ORDER BY created_at DESC";
        return $this->executeQuery($sql, [$user_id]);
    }
}
?>