<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Traits\JsonResponsable;

abstract class Controller
{
    use JsonResponsable;
}
