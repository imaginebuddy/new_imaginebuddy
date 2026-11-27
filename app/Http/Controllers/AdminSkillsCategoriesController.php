<?php

namespace App\Http\Controllers;

use App\Models\SkillCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminSkillsCategoriesController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    protected function checkAdminAccess()
    {
        if (auth()->user()->isSuperAdmin() || auth()->user()->hasPermission('skills') || auth()->user()->hasPermission('full_access')) {
            return;
        }
        abort(403, 'Unauthorized access.');
    }

    public function index()
    {
        $this->checkAdminAccess();
        $categories = SkillCategory::withCount('skills')->orderBy('sort_order', 'asc')->get();
        return view('admin.skills.categories', compact('categories'));
    }

    public function store(Request $request)
    {
        $this->checkAdminAccess();

        $request->validate([
            'name' => 'required|string|max:100',
            'slug' => 'nullable|string|max:100|unique:skill_categories,slug',
            'type' => 'required|in:image,video,both',
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:100',
            'sort_order' => 'nullable|integer',
            'status' => 'required|in:0,1',
        ]);

        $slug = !empty($request->slug) ? Str::slug($request->slug) : Str::slug($request->name);

        SkillCategory::create([
            'name' => $request->name,
            'slug' => $slug,
            'type' => $request->type,
            'description' => $request->description,
            'icon' => $request->icon,
            'sort_order' => $request->sort_order ?: 0,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.skills.categories.index')->withSuccess('Category added successfully.');
    }

    public function update(Request $request, $id)
    {
        $this->checkAdminAccess();
        $category = SkillCategory::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:100',
            'slug' => 'nullable|string|max:100|unique:skill_categories,slug,' . $id,
            'type' => 'required|in:image,video,both',
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:100',
            'sort_order' => 'nullable|integer',
            'status' => 'required|in:0,1',
        ]);

        $slug = !empty($request->slug) ? Str::slug($request->slug) : Str::slug($request->name);

        $category->update([
            'name' => $request->name,
            'slug' => $slug,
            'type' => $request->type,
            'description' => $request->description,
            'icon' => $request->icon,
            'sort_order' => $request->sort_order ?: 0,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.skills.categories.index')->withSuccess('Category updated successfully.');
    }

    public function destroy($id)
    {
        $this->checkAdminAccess();
        $category = SkillCategory::findOrFail($id);
        if ($category->skills()->count() > 0) {
            return back()->withError('Cannot delete category with associated skills. Please reassign them first.');
        }
        $category->delete();
        return redirect()->route('admin.skills.categories.index')->withSuccess('Category deleted successfully.');
    }
}
