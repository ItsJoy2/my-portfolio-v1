<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Services\BlogHtmlSanitizer;
use App\Services\PortfolioContentCache;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        return view('admin.blogs.index', [
            'blogs' => Blog::query()->with('author')->latest()->paginate(12),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.blogs.form', ['blog' => new Blog]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(
        Request $request,
        BlogHtmlSanitizer $sanitizer,
        PortfolioContentCache $contentCache,
    ): RedirectResponse {
        $data = $this->validatedData($request);
        $data['slug'] = $this->slug($data['slug'] ?? null, $data['title']);
        $data['content'] = $sanitizer->sanitize($data['content']);
        $data['content_bn'] = $this->sanitizeOptionalContent($data['content_bn'] ?? null, $sanitizer);
        $data['user_id'] = $request->user()->id;
        $data['thumbnail'] = $this->storeThumbnail($request);

        Blog::query()->create($data);
        $contentCache->invalidate();

        return to_route('admin.blogs.index')->with('status', 'Blog post created.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Blog $blog): RedirectResponse
    {
        return to_route('admin.blogs.edit', $blog);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Blog $blog): View
    {
        return view('admin.blogs.form', compact('blog'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(
        Request $request,
        Blog $blog,
        BlogHtmlSanitizer $sanitizer,
        PortfolioContentCache $contentCache,
    ): RedirectResponse {
        $data = $this->validatedData($request, $blog);
        $data['slug'] = $this->slug($data['slug'] ?? null, $data['title']);
        $data['content'] = $sanitizer->sanitize($data['content']);
        $data['content_bn'] = $this->sanitizeOptionalContent($data['content_bn'] ?? null, $sanitizer);
        $newThumbnail = $this->storeThumbnail($request);
        unset($data['thumbnail']);

        if ($newThumbnail !== null) {
            $data['thumbnail'] = $newThumbnail;
        }

        $oldThumbnail = $blog->thumbnail;
        $blog->update($data);
        $contentCache->invalidate();

        if ($newThumbnail !== null) {
            $this->deleteStoredFile($oldThumbnail);
        }

        return to_route('admin.blogs.index')->with('status', 'Blog post updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Blog $blog, PortfolioContentCache $contentCache): RedirectResponse
    {
        $thumbnail = $blog->thumbnail;
        $blog->delete();
        $contentCache->invalidate();
        $this->deleteStoredFile($thumbnail);

        return to_route('admin.blogs.index')->with('status', 'Blog post deleted.');
    }

    /**
     * @return array{title: string, slug?: ?string, content: string, title_bn?: ?string, content_bn?: ?string, status: string, thumbnail?: UploadedFile|null}
     */
    private function validatedData(Request $request, ?Blog $blog = null): array
    {
        $requestedSlug = $request->input('slug');

        if (is_string($requestedSlug)) {
            $normalizedSlug = Str::slug($requestedSlug);
            $request->merge(['slug' => $normalizedSlug !== '' ? $normalizedSlug : null]);
        }

        return $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'title_bn' => ['nullable', 'string', 'max:180'],
            'slug' => ['nullable', 'string', 'max:200', Rule::unique('blogs', 'slug')->ignore($blog?->getKey())],
            'content' => ['required', 'string', 'max:200000'],
            'content_bn' => ['nullable', 'string', 'max:200000'],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);
    }

    private function slug(?string $slug, string $title): string
    {
        return Str::slug($slug ?: $title) ?: 'post-'.Str::random(12);
    }

    private function sanitizeOptionalContent(?string $content, BlogHtmlSanitizer $sanitizer): ?string
    {
        if (blank($content) || blank(trim(strip_tags($content)))) {
            return null;
        }

        return $sanitizer->sanitize($content);
    }

    private function storeThumbnail(Request $request): ?string
    {
        if (! $request->hasFile('thumbnail')) {
            return null;
        }

        $path = $request->file('thumbnail')->storePublicly('blog-thumbnails', 'public');

        if (! is_string($path)) {
            throw new RuntimeException('The blog thumbnail could not be stored.');
        }

        return $path;
    }

    private function deleteStoredFile(?string $path): void
    {
        if ($path !== null && Storage::disk('public')->exists($path)) {
            if (! Storage::disk('public')->delete($path)) {
                throw new RuntimeException('The blog thumbnail could not be deleted.');
            }
        }
    }
}
