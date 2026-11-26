<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BlogAssetController extends Controller
{
    public function image(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'file' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $path = $validated['file']->storePublicly('blog-content', 'public');

        if (! is_string($path)) {
            abort(500, 'The image could not be stored.');
        }

        return response()->json(['url' => '/storage/'.$path]);
    }

    public function pdf(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'file' => ['required', 'mimes:pdf', 'extensions:pdf', 'max:10240'],
        ]);

        $path = $validated['file']->storePublicly('blog-files', 'public');

        if (! is_string($path)) {
            abort(500, 'The PDF could not be stored.');
        }

        return response()->json(['url' => '/storage/'.$path]);
    }
}
