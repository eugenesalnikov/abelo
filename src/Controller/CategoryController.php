<?php

declare(strict_types=1);

namespace Esalnikov\Abelo\Controller;

class CategoryController extends BasicController
{
    private const POSTS_PER_PAGE = 5;

    public function show(int $categoryId): void
    {
        $category = $this->categoryRepo->find($categoryId);

        if (!$category) {
            http_response_code(404);
            $this->render('errors/404');
            exit;
        }

        $sort = (string)($_GET['sort'] ?? 'date');
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = static::POSTS_PER_PAGE;

        $posts = $this->postRepo->findByCategory(
            categoryId: $categoryId,
            sort: $sort,
            page: $page,
            perPage: $perPage,
        );

        $totalPosts = $this->postRepo->countByCategory($categoryId);
        $totalPages = (int)ceil($totalPosts / $perPage);

        if ($page > $totalPages) {
            http_response_code(404);
            $this->render('errors/404');
            exit;
        }

        $data = [
            'category'    => $category,
            'posts'       => $posts,
            'sort'        => $sort,
            'currentPage' => $page,
            'totalPages'  => $totalPages,
        ];

        $this->render('category/show', $data);
    }

}
