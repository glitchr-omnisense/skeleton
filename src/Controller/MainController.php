<?php

namespace App\Controller;

use Base\Attributes\Attribute\Route;
use Base\Screen\Template;

/**
 * The site's pages. A method's route is an attribute and what it returns (a Template here) is rendered by the
 * host - Symfony through omnibridge/symfony, Laravel through omnibridge/laravel - so the class names Base\
 * classes only and serves under either.
 */
final class MainController
{
    #[Route('/', name: 'app_index')]
    public function index(): Template
    {
        return new Template('home.html.twig');
    }
}
