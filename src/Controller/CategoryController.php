<?php

declare(strict_types=1);

namespace Esalnikov\Abelo\Controller;

use Esalnikov\Abelo\Repository\CategoryRepository;
use Esalnikov\Abelo\Repository\PostRepository;

class CategoryController
{
    public function show(int $categoryId): void
    {
        $categoryRepo = new CategoryRepository();
        $postRepo = new PostRepository();
        $category = $categoryRepo->find($categoryId);

        if (!$category) {
            http_response_code(404);
            echo 'Category not found';
            exit;
        }

        $sort = (string)($_GET['sort'] ?? 'date');
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 10;

        $posts = $postRepo->findByCategory(
            categoryId: $categoryId,
            sort: $sort,
            page: $page,
            perPage: $perPage,
        );

        $totalPosts = $postRepo->countByCategory($categoryId);
        $totalPages = (int)ceil($totalPosts / $perPage);

        $data = [
            'category'    => $category,
            'posts'       => $posts,
            'sort'        => $sort,
            'currentPage' => $page,
            'totalPages'  => $totalPages,
        ];

        echo '<pre>';
        var_dump($data);
        echo '</pre>';
    }

}
