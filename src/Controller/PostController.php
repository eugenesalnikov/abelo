<?php

declare(strict_types=1);

namespace Esalnikov\Abelo\Controller;

class PostController extends BasicController
{
    public function show(int $postId): void
    {
        $post = $this->postRepo->find($postId);

        if (!$post) {
            http_response_code(404);
            $this->render('errors/404');
            exit;
        }

        $this->postRepo->incViews($postId);
        $post->setViews($post->getViews() + 1);

        $data = [
            'post'         => $post,
            'categories'   => $this->categoryRepo->findAllByPostId($postId),
            'similarPosts' => $this->postRepo->findSimilar($postId, 3),
        ];

        $this->render('post/show', $data);
    }

}
