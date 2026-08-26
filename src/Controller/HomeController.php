<?php

declare(strict_types=1);

namespace Esalnikov\Abelo\Controller;

use Esalnikov\Abelo\Repository\CategoryRepository;
use Esalnikov\Abelo\Repository\PostRepository;
use Esalnikov\Abelo\View;

class HomeController
{
    public function index(): void
    {
        $categoryRepo = new CategoryRepository();
        $postRepo = new PostRepository();
        $categories = $categoryRepo->findAllWithPosts();
        $view = new View();

        $data = [];
        foreach ($categories as $category) {
            $data[] = [
                'category' => $category,
                'posts'    => $postRepo->findLatestByCategory($category->getId(), 3)
            ];
        }

        $view->render('home/index.tpl', ['data' => $data]);
    }

}
