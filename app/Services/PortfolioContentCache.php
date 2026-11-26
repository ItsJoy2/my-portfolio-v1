<?php

namespace App\Services;

use App\Models\Blog;
use App\Models\Project;
use App\Models\Setting;
use App\Models\Skill;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator as Paginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class PortfolioContentCache
{
    private const int CACHE_SCHEMA_VERSION = 5;

    private const int TTL_MINUTES = 10;

    public function settings(): ?Setting
    {
        $attributes = $this->remember('settings', fn (): ?array => Setting::query()
            ->select([
                'id',
                'site_title',
                'logo_path',
                'favicon_path',
                'meta_description',
                'hero_kicker',
                'hero_heading',
                'hero_role',
                'hero_subheading',
                'about_heading',
                'about_content',
                'contact_email',
                'contact_phone',
                'contact_location',
                'github_url',
                'linkedin_url',
                'facebook_url',
                'instagram_url',
                'telegram_url',
                'whatsapp_url',
                'site_title_bn',
                'meta_description_bn',
                'hero_kicker_bn',
                'hero_heading_bn',
                'hero_role_bn',
                'hero_subheading_bn',
                'about_heading_bn',
                'about_content_bn',
                'created_at',
                'updated_at',
            ])
            ->first()
            ?->getAttributes());

        return $attributes === null ? null : Setting::hydrate([$attributes])->first();
    }

    /**
     * @return Collection<int, Project>
     */
    public function projects(): Collection
    {
        $attributes = $this->remember('projects', fn (): array => Project::query()
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get()
            ->map(fn (Project $project): array => $project->getAttributes())
            ->all());

        return Project::hydrate($attributes);
    }

    /**
     * @return Collection<int, Skill>
     */
    public function skills(): Collection
    {
        $attributes = $this->remember('skills', fn (): array => Skill::query()
            ->orderBy('category')
            ->orderBy('name')
            ->get()
            ->map(fn (Skill $skill): array => $skill->getAttributes())
            ->all());

        return Skill::hydrate($attributes);
    }

    /**
     * @return Collection<int, Blog>
     */
    public function homeBlogs(): Collection
    {
        $attributes = $this->remember('blogs:home', fn (): array => Blog::query()
            ->where('status', 'published')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit(3)
            ->get()
            ->map(fn (Blog $blog): array => $blog->getAttributes())
            ->all());

        return Blog::hydrate($attributes);
    }

    public function blogIndex(int $page): LengthAwarePaginator
    {
        $page = max(1, $page);
        $pagination = $this->remember("blogs:index:{$page}", fn (): array => [
            'items' => Blog::query()
                ->where('status', 'published')
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->offset(($page - 1) * 9)
                ->limit(9)
                ->get()
                ->map(fn (Blog $blog): array => $blog->getAttributes())
                ->all(),
            'total' => Blog::query()->where('status', 'published')->count(),
        ]);

        return new Paginator(
            Blog::hydrate($pagination['items']),
            $pagination['total'],
            9,
            $page,
            [
                'path' => Paginator::resolveCurrentPath(),
                'pageName' => 'page',
                'query' => request()->query(),
            ],
        );
    }

    public function blog(string $slug): ?Blog
    {
        if (Str::length($slug) > 200) {
            return null;
        }

        $attributes = $this->remember("blogs:slug:{$slug}", fn (): ?array => Blog::query()
            ->where('status', 'published')
            ->where('slug', $slug)
            ->first()
            ?->getAttributes());

        return $attributes === null ? null : Blog::hydrate([$attributes])->first();
    }

    public function invalidate(): void
    {
        Cache::add($this->versionKey(), 1, now()->addYear());
        Cache::increment($this->versionKey());
    }

    private function remember(string $key, callable $callback): mixed
    {
        $version = Cache::remember(
            $this->versionKey(),
            now()->addYear(),
            fn (): int => 1,
        );

        return Cache::remember(
            'portfolio:v'.self::CACHE_SCHEMA_VERSION.":{$version}:{$key}",
            now()->addMinutes(self::TTL_MINUTES),
            $callback,
        );
    }

    private function versionKey(): string
    {
        return 'portfolio:content:version:v'.self::CACHE_SCHEMA_VERSION;
    }
}
