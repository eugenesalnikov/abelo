<?php

declare(strict_types=1);

namespace Esalnikov\Abelo\Controller;

use Esalnikov\Abelo\Infrastructure\Container;
use Esalnikov\Abelo\Infrastructure\View;
use Esalnikov\Abelo\Repository\CategoryRepository;
use Esalnikov\Abelo\Repository\PostRepository;

class BasicController
{
    protected CategoryRepository $categoryRepo;
    protected PostRepository     $postRepo;
    private View                 $view;

    public function __construct()
    {
        $this->categoryRepo = Container::get('categories');
        $this->postRepo = Container::get('posts');
        $this->view = Container::get('view');
    }

    protected function render(string $template, array $data = []): void
    {
        $this->view->render($template, $data);
    }

}
