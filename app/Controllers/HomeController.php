<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/Models/DemoListings.php';

/** Prepara los datos temporales y renderiza la portada pública. */
final class HomeController
{
    public function index(): void
    {
        $categories = demoCategories();
        $listings = demoListings();

        require dirname(__DIR__) . '/Views/home.php';
    }
}
