<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;

class PortfolioController extends Controller
{
    /**
     * The one-page portfolio. All content comes from config/portfolio.php
     * and reaches the Vue page (resources/js/Pages/Home.vue) as props.
     */
    public function index(): Response
    {
        return Inertia::render('Home', config('portfolio'));
    }
}
