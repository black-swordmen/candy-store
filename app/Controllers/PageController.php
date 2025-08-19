<?php

namespace App\Controllers;

use App\Repositories\ModelRepository;
use App\Views\ViewRenderer;

class PageController
{
    private ModelRepository $modelRepository;
    private ViewRenderer $viewRenderer;

    public function __construct(ModelRepository $modelRepository, ViewRenderer $viewRenderer)
    {
        $this->modelRepository = $modelRepository;
        $this->viewRenderer = $viewRenderer;
    }

    public function showPage(): void
    {
        $models = $this->modelRepository->getModels(5);

        $this->viewRenderer->render('header.php', []);
        $this->viewRenderer->render('cards.php', ['models' => $models]);
        $this->viewRenderer->render('footer.php', []);
    }
}
