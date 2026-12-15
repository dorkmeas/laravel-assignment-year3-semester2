<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::orderBy('sort_order')->get();

        return view('superadmin.categories.index', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name_en' => ['required', 'string', 'max:120'],
            'name_km' => ['required', 'string', 'max:120'],
            'description_en' => ['nullable', 'string'],
            'description_km' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        Category::create([
            'slug' => Str::slug($data['name_en']).'-'.Str::random(4),
            'name_en' => $data['name_en'],
            'name_km' => $data['name_km'],
            'description_en' => $data['description_en'] ?? null,
            'description_km' => $data['description_km'] ?? null,
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => true,
        ]);

        return back()->with('success', __('categories.messages.created'));
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $data = $request->validate([
            'name_en' => ['required', 'string', 'max:120'],
            'name_km' => ['required', 'string', 'max:120'],
            'description_en' => ['nullable', 'string'],
            'description_km' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $category->update([
            'name_en' => $data['name_en'],
            'name_km' => $data['name_km'],
            'description_en' => $data['description_en'] ?? null,
            'description_km' => $data['description_km'] ?? null,
            'sort_order' => $data['sort_order'] ?? $category->sort_order,
            'is_active' => $request->boolean('is_active', $category->is_active),
        ]);

        return back()->with('success', __('categories.messages.updated'));
    }
}
