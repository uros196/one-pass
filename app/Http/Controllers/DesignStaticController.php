<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class DesignStaticController extends Controller
{
    /**
     * Render design static React components.
     */
    public function __invoke(string $page): Response
    {
        return Inertia::render('DesignStatic/'. ucfirst(Str::camel($page)));
    }
}
