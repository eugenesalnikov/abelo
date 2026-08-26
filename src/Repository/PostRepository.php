<?php

namespace Esalnikov\Abelo\Repository;

use DateTimeImmutable;
use Esalnikov\Abelo\Database;
use Esalnikov\Abelo\Model\Post;
use PDO;

class PostRepository
{
    private PDO $pdo;

    public const PER_PAGE = 1;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    public function find(int $id): ?Post
    {
        $sql = "SELECT * FROM posts WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        if (!$row) {
            return null;
        }

        return $this->mapToPost($row);
    }

    public function findByCategory(int $categoryId, string $sort, int $page, int $perPage): array
    {
        $orderBy = match ($sort) {
            'views' => 'p.views DESC',
            default => 'p.published_at DESC',
        };

        $offset = ($page - 1) * $perPage;

        $sql = "
            SELECT p.*
            FROM posts p
            INNER JOIN post_category pc ON p.id = pc.post_id
            WHERE pc.category_id = :category_id
            ORDER BY {$orderBy}
            LIMIT :limit OFFSET :offset
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->bindValue('category_id', $categoryId, PDO::PARAM_INT);
        $stmt->bindValue('limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue('offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        $posts = [];
        foreach ($stmt->fetchAll() as $row) {
            $posts[] = $this->mapToPost($row);
        }

        return $posts;
    }

    public function countByCategory(int $categoryId): int
    {
        $sql = "
            SELECT COUNT(DISTINCT p.id)
            FROM posts p
            INNER JOIN post_category pc ON p.id = pc.post_id
            WHERE pc.category_id = :category_id
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'category_id' => $categoryId
        ]);

        return (int)$stmt->fetchColumn();
    }

    public function findLatestByCategory(int $categoryId, int $limit = 3): array
    {
        $sql = "
            SELECT p.*
            FROM posts p
            INNER JOIN post_category pc ON pc.post_id = p.id
            WHERE pc.category_id = :category_id
            ORDER BY p.published_at DESC
            LIMIT :limit
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'category_id' => $categoryId,
            'limit'       => $limit
        ]);
        $posts = [];
        foreach ($stmt->fetchAll() as $row) {
            $posts[] = $this->mapToPost($row);
        }

        return $posts;
    }

    public function findSimilar(int $id, $limit = 3): array
    {
        $sql = "
            SELECT DISTINCT p.*
            FROM posts p
            INNER JOIN post_category pc ON pc.post_id = p.id
            WHERE pc.category_id IN (
                SELECT category_id
                FROM post_category
                WHERE post_id = :post_id1
            )
            AND p.id != :post_id2
            ORDER BY p.published_at DESC
            LIMIT :limit
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'post_id1' => $id,
            'post_id2' => $id,
            'limit'   => $limit
        ]);
        $posts = [];
        foreach ($stmt->fetchAll() as $row) {
            $posts[] = $this->mapToPost($row);
        }

        return $posts;
    }

    public function incViews(int $id): void
    {
        $sql = "UPDATE posts SET views = views + 1 WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
    }

    private function mapToPost(array $row): Post
    {
        return (new Post())
            ->setId($row['id'])
            ->setTitle($row['title'])
            ->setDescription($row['description'])
            ->setContent($row['content'])
            ->setImage($row['image'])
            ->setViews($row['views'])
            ->setPublishedAt(new DateTimeImmutable($row['published_at']))
            ->setCreatedAt(new DateTimeImmutable($row['created_at']))
            ->setUpdatedAt(new DateTimeImmutable($row['updated_at']));
    }

}
