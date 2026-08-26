<?php

declare(strict_types=1);

namespace Esalnikov\Abelo\Repository;

use DateTimeImmutable;
use Esalnikov\Abelo\Model\Category;

class CategoryRepository extends BasicRepository
{
    public function find(int $d): ?Category
    {
        $stmt = $this->pdo->prepare("SELECT * FROM categories WHERE id = :id");
        $stmt->execute(['id' => $d]);
        $row = $stmt->fetch();
        if (!$row) {
            return null;
        }

        return $this->mapToCategory($row);
    }

    public function findAllWithPosts(): array
    {
        $stmt = $this->pdo->query("
            SELECT DISTINCT c.* FROM categories c 
            INNER JOIN post_category pc ON pc.category_id = c.id
            ORDER BY c.name
        ");
        $categories = [];
        foreach ($stmt->fetchAll() as $row) {
            $categories[] = $this->mapToCategory($row);
        }

        return $categories;
    }

    public function findAllByPostId(int $id): array
    {
        $sql = "
            SELECT DISTINCT c.* FROM categories c
            INNER JOIN post_category pc ON pc.category_id = c.id
            WHERE pc.post_id = :id
            ORDER BY c.name
        ";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        $categories = [];
        foreach ($stmt->fetchAll() as $row) {
            $categories[] = $this->mapToCategory($row);
        }

        return $categories;
    }

    private function mapToCategory(array $row): Category
    {
        return (new Category())
            ->setId($row['id'])
            ->setName($row['name'])
            ->setDescription($row['description'] ?? '')
            ->setCreatedAt(new DateTimeImmutable($row['created_at']));
    }

}
