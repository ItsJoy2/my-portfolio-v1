<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Artisan;
use RuntimeException;

class CacheController extends Controller
{
    public function clear(): RedirectResponse
    {
        foreach (['cache:clear', 'route:clear', 'view:clear', 'config:clear'] as $command) {
            if (Artisan::call($command) !== 0) {
                throw new RuntimeException("The {$command} command failed.");
            }
        }

        return back()->with('status', 'Application, route, view, and configuration caches cleared.');
    }
}
