<?php

declare(strict_types=1);

namespace Esalnikov\Abelo\Controller;

use Esalnikov\Abelo\Repository\CategoryRepository;
use Esalnikov\Abelo\Repository\PostRepository;

class HomeController
{
    public function index(): void
    {
        $categoryRepo = new CategoryRepository();
        $postRepo = new PostRepository();
        $categories = $categoryRepo->findAllWithPosts();

        $data = [];
        foreach ($categories as $category) {
            $data[] = [
                'category' => $category,
                'posts'    => $postRepo->findLatestByCategory($category->getId(), 3)
            ];
        }

        echo '<pre>';
        var_dump($data);
        echo '</pre>';
    }

}
