<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

class SystemController extends Controller
{
    public function versionInfo(): JsonResponse
    {
        return response()->json([
            'php'     => PHP_VERSION,
            'laravel' => app()->version(),
            'env'     => app()->environment(),
        ]);
    }
}
