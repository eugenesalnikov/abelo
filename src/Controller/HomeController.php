<?php

declare(strict_types=1);

namespace Esalnikov\Abelo\Controller;

class HomeController extends BasicController
{
    public function index(): void
    {
        $categories = $this->categoryRepo->findAllWithPosts();

        $data = [];
        foreach ($categories as $category) {
            $data[] = [
                'category' => $category,
                'posts'    => $this->postRepo->findLatestByCategory($category->getId(), 3)
            ];
        }

        $this->render('home/index', ['data' => $data]);
    }

}
