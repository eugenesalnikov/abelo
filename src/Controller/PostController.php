<?php

declare(strict_types=1);

namespace Esalnikov\Abelo\Controller;

use Esalnikov\Abelo\Repository\PostRepository;

class PostController
{
    public function show(int $id): void
    {
        $postRepo = new PostRepository();
        $post = $postRepo->find($id);

        if (!$post) {
            http_response_code(404);
            echo 'Post not found';
            exit;
        }

        $data = [
            'post'         => $post,
            'similarPosts' => $postRepo->findSimilar($id, 3),
        ];

        echo '<pre>';
        var_dump($data);
        echo '</pre>';
    }

}
