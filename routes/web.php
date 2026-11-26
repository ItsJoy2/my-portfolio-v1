<?php

use App\Http\Controllers\Admin\BlogAssetController;
use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use App\Http\Controllers\Admin\CacheController;
use App\Http\Controllers\Admin\ChatController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SkillController;
use App\Http\Controllers\AiChatController;
use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\HomeController;
use App\Http\Middleware\SetLocale;
use Illuminate\Support\Facades\Route;

Route::middleware(SetLocale::class)->group(function (): void {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::post('/contact', [HomeController::class, 'storeMessage'])
        ->middleware('throttle:5,1')
        ->name('contact.store');

    Route::get('/blogs', [BlogController::class, 'index'])->name('blogs.index');
    Route::get('/blogs/{slug}', [BlogController::class, 'show'])->name('blogs.show');
});

Route::get('/chat/conversation', [AiChatController::class, 'show'])
    ->middleware('throttle:120,1')
    ->name('chat.conversation');
Route::post('/chat/messages', [AiChatController::class, 'storeMessage'])
    ->middleware('throttle:60,1')
    ->name('chat.messages.store');
Route::post('/chat/handoff', [AiChatController::class, 'handoff'])
    ->middleware('throttle:10,1')
    ->name('chat.handoff');

Route::get('/admin/login', [AdminLoginController::class, 'create'])->name('admin.login');
Route::post('/admin/login', [AdminLoginController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('admin.login.store');
Route::post('/admin/logout', [AdminLoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('admin.logout');

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function (): void {
        Route::get('/', DashboardController::class)->name('dashboard');
        Route::resource('projects', ProjectController::class)->except('show');
        Route::resource('skills', SkillController::class)->except('show');
        Route::resource('blogs', AdminBlogController::class);
        Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
        Route::get('/messages/{message}', [MessageController::class, 'show'])->name('messages.show');
        Route::post('/messages/{message}/reply', [MessageController::class, 'reply'])->name('messages.reply');
        Route::delete('/messages/{message}', [MessageController::class, 'destroy'])->name('messages.destroy');
        Route::get('/chats', [ChatController::class, 'index'])->name('chats.index');
        Route::get('/chats/updates', [ChatController::class, 'updates'])->name('chats.updates');
        Route::get('/chats/{conversation}', [ChatController::class, 'show'])->name('chats.show');
        Route::get('/chats/{conversation}/messages', [ChatController::class, 'messages'])->name('chats.messages');
        Route::post('/chats/{conversation}/reply', [ChatController::class, 'reply'])->name('chats.reply');
        Route::post('/chats/{conversation}/mode', [ChatController::class, 'setMode'])->name('chats.mode');
        Route::post('/chats/{conversation}/resolve', [ChatController::class, 'resolve'])->name('chats.resolve');
        Route::post('/cache/clear', [CacheController::class, 'clear'])->name('cache.clear');
        Route::get('/settings', [SettingController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
        Route::post('/blog-assets/images', [BlogAssetController::class, 'image'])->name('blog-assets.image');
        Route::post('/blog-assets/pdfs', [BlogAssetController::class, 'pdf'])->name('blog-assets.pdf');
    });
