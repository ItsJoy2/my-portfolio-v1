<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Services\PortfolioContentCache;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(PortfolioContentCache $contentCache): View
    {
        $projects = $contentCache->projects();
        $skills = $contentCache->skills();
        $skillCounts = $skills->countBy('category');

        return view('index', [
            'settings' => $contentCache->settings(),
            'projects' => $projects,
            'skills' => $skills,
            'blogs' => $contentCache->homeBlogs(),
            'aboutStats' => [
                [
                    'icon' => 'layers',
                    'value' => $projects->whereNotNull('live_url')->count(),
                    'label' => __('Live Platforms'),
                    'description' => __('Projects available online'),
                ],
                [
                    'icon' => 'server',
                    'value' => $skillCounts->get('Backend', 0),
                    'label' => __('Backend skills'),
                    'description' => __('APIs, server logic & architecture'),
                ],
                [
                    'icon' => 'palette',
                    'value' => $skillCounts->get('Frontend', 0),
                    'label' => __('Frontend skills'),
                    'description' => __('Modern, responsive interfaces'),
                ],
                [
                    'icon' => 'database',
                    'value' => $skillCounts->get('Database', 0),
                    'label' => __('Database skills'),
                    'description' => __('Data modeling & persistence'),
                ],
            ],
        ]);
    }

    public function storeMessage(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:254'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:10000'],
        ]);

        Message::query()->create($validated);

        return to_route('home')->with('contact_success', __('Thanks for reaching out. Your message has been received.'));
    }
}
