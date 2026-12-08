<?php

namespace App\Http\Controllers\Training;

use App\Http\Controllers\Controller;

class InfoController extends Controller
{
    public function info() {
        return response()->json([
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
            'environment' => app()->environment(),
        ]);
    }
}
