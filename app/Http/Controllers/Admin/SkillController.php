<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Skill;
use App\Services\PortfolioContentCache;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SkillController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        return view('admin.skills.index', [
            'skills' => Skill::query()->orderBy('category')->orderBy('name')->paginate(20),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.skills.form', ['skill' => new Skill]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, PortfolioContentCache $contentCache): RedirectResponse
    {
        Skill::query()->create($this->validatedData($request));
        $contentCache->invalidate();

        return to_route('admin.skills.index')->with('status', 'Skill created.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Skill $skill): RedirectResponse
    {
        return to_route('admin.skills.edit', $skill);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Skill $skill): View
    {
        return view('admin.skills.form', compact('skill'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Skill $skill, PortfolioContentCache $contentCache): RedirectResponse
    {
        $skill->update($this->validatedData($request));
        $contentCache->invalidate();

        return to_route('admin.skills.index')->with('status', 'Skill updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Skill $skill, PortfolioContentCache $contentCache): RedirectResponse
    {
        $skill->delete();
        $contentCache->invalidate();

        return to_route('admin.skills.index')->with('status', 'Skill deleted.');
    }

    /**
     * @return array{name: string, category: string, description: ?string, name_bn?: ?string, category_bn?: ?string, description_bn?: ?string, icon: ?string}
     */
    private function validatedData(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'category' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:2000'],
            'name_bn' => ['nullable', 'string', 'max:100'],
            'category_bn' => ['nullable', 'string', 'max:100'],
            'description_bn' => ['nullable', 'string', 'max:2000'],
            'icon' => ['nullable', 'string', 'max:80'],
        ]);
    }
}
