<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Services\PortfolioContentCache;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        return view('admin.projects.index', [
            'projects' => Project::query()->latest()->paginate(12),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.projects.form', ['project' => new Project]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, PortfolioContentCache $contentCache): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['tech_stack'] = $this->parseTechStack($data['tech_stack'] ?? '');
        $data['thumbnail'] = $this->storeThumbnail($request);

        Project::query()->create($data);
        $contentCache->invalidate();

        return to_route('admin.projects.index')->with('status', 'Project created.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project): View
    {
        return view('admin.projects.form', compact('project'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Project $project, PortfolioContentCache $contentCache): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['tech_stack'] = $this->parseTechStack($data['tech_stack'] ?? '');
        $newThumbnail = $this->storeThumbnail($request);
        unset($data['thumbnail']);

        if ($newThumbnail !== null) {
            $data['thumbnail'] = $newThumbnail;
        }

        $oldThumbnail = $project->thumbnail;
        $project->update($data);
        $contentCache->invalidate();

        if ($newThumbnail !== null) {
            $this->deleteStoredFile($oldThumbnail);
        }

        return to_route('admin.projects.index')->with('status', 'Project updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project, PortfolioContentCache $contentCache): RedirectResponse
    {
        $thumbnail = $project->thumbnail;
        $project->delete();
        $contentCache->invalidate();
        $this->deleteStoredFile($thumbnail);

        return to_route('admin.projects.index')->with('status', 'Project deleted.');
    }

    /**
     * @return array{title: string, description: string, title_bn?: ?string, description_bn?: ?string, tech_stack?: ?string, github_url: ?string, live_url: ?string, thumbnail?: UploadedFile|null}
     */
    private function validatedData(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['required', 'string', 'max:20000'],
            'title_bn' => ['nullable', 'string', 'max:180'],
            'description_bn' => ['nullable', 'string', 'max:20000'],
            'tech_stack' => ['nullable', 'string', 'max:1000'],
            'github_url' => ['nullable', 'url', 'regex:/^https?:\/\//i', 'max:2048'],
            'live_url' => ['nullable', 'url', 'regex:/^https?:\/\//i', 'max:2048'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);
    }

    /**
     * @return list<string>
     */
    private function parseTechStack(string $techStack): array
    {
        return collect(explode(',', $techStack))
            ->map(fn (string $technology): string => trim($technology))
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    private function storeThumbnail(Request $request): ?string
    {
        if (! $request->hasFile('thumbnail')) {
            return null;
        }

        $path = $request->file('thumbnail')->storePublicly('projects', 'public');

        if (! is_string($path)) {
            throw new RuntimeException('The project thumbnail could not be stored.');
        }

        return $path;
    }

    private function deleteStoredFile(?string $path): void
    {
        if ($path !== null && Storage::disk('public')->exists($path)) {
            if (! Storage::disk('public')->delete($path)) {
                throw new RuntimeException('The project thumbnail could not be deleted.');
            }
        }
    }
}
