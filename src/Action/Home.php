<?php

namespace App\Action;

use Base\Attributes\Attribute\Route;
use Base\Screen\Template;

/**
 * The home page. An action is a plain class: its route is an attribute, and what it returns
 * (a Template here) is rendered by the host - Symfony through omnibridge/symfony, Laravel
 * through omnibridge/laravel - so the same class serves under either.
 */
#[Route('/', name: 'app_index')]
final class Home
{
    public function __invoke(): Template
    {
        return new Template('home.html.twig');
    }
}
