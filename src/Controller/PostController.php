<?php

declare(strict_types=1);

namespace Esalnikov\Abelo\Controller;

class PostController extends BasicController
{
    public function show(int $id): void
    {
        $post = $this->postRepo->find($id);

        if (!$post) {
            http_response_code(404);
            $this->render('errors/404');
            exit;
        }

        $this->postRepo->incViews($id);
        $post->setViews($post->getViews() + 1);

        $data = [
            'post'         => $post,
            'similarPosts' => $this->postRepo->findSimilar($id, 3),
        ];

        $this->render('post/show', $data);
    }

}
