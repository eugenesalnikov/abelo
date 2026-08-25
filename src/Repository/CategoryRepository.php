<?php

declare(strict_types=1);

namespace Esalnikov\Abelo\Repository;

use DateTimeImmutable;
use Esalnikov\Abelo\Database;
use Esalnikov\Abelo\Model\Category;
use PDO;

class CategoryRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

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

    /**
     * @return Category[]
     */
    public function findAll(): array
    {
        $stmt = $this->pdo->query("SELECT * FROM categories");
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
