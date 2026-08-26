<?php

declare(strict_types=1);

namespace Esalnikov\Abelo\Controller;

use Esalnikov\Abelo\Repository\PostRepository;
use Esalnikov\Abelo\View;

class PostController
{
    public function show(int $id): void
    {
        $postRepo = new PostRepository();
        $post = $postRepo->find($id);
        $view = new View();

        if (!$post) {
            http_response_code(404);
            echo 'Post not found';
            exit;
        }

        $postRepo->incViews($id);
        $post->setViews($post->getViews() + 1);

        $data = [
            'post'         => $post,
            'similarPosts' => $postRepo->findSimilar($id, 3),
        ];

        $view->render('post/show.tpl', $data);
    }

}
