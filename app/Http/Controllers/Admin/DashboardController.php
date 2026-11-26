<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'projectCount' => Project::query()->count(),
            'skillCount' => Skill::query()->count(),
            'blogCount' => Blog::query()->count(),
            'unreadMessageCount' => Message::query()->where('is_read', false)->count(),
            'pendingHandoffCount' => Conversation::query()->where('status', 'human_requested')->count(),
            'recentMessages' => Message::query()->latest()->limit(5)->get(),
            'recentConversations' => Conversation::query()
                ->with(['latestMessage', 'user'])
                ->latest('updated_at')
                ->limit(5)
                ->get(),
        ]);
    }
}
