<?php

namespace App\Http\Controllers;

use App\Services\PortfolioContentCache;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(Request $request, PortfolioContentCache $contentCache): View
    {
        return view('blogs.index', [
            'settings' => $contentCache->settings(),
            'blogs' => $contentCache->blogIndex($request->integer('page', 1)),
        ]);
    }

    public function show(string $slug, PortfolioContentCache $contentCache): View
    {
        $blog = $contentCache->blog($slug);

        abort_if($blog === null, 404);

        return view('blogs.show', [
            'blog' => $blog,
            'settings' => $contentCache->settings(),
        ]);
    }
}
