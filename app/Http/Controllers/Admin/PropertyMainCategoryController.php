<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PropertyMainCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PropertyMainCategoryController extends Controller
{
    public function index()
    {
        $categories = PropertyMainCategory::withCount('propertyTypes')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('admin.property-main-categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'label' => ['required', 'string', 'max:120'],
            'key' => ['nullable', 'string', 'max:60', 'unique:property_main_categories,key'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'icon' => ['nullable', 'string', 'max:60'],
            'group_type' => ['required', 'in:residential,commercial,land'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['key'] = !empty($data['key']) ? Str::slug($data['key'], '_') : Str::slug($data['label'], '_');
        $data['icon'] = !empty($data['icon']) ? $data['icon'] : 'fa-house';
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['is_active'] = $request->boolean('is_active', true);

        PropertyMainCategory::create($data);

        return redirect()->route('admin.property-main-categories.index')->with('success', 'Main category added successfully.');
    }

    public function update(Request $request, PropertyMainCategory $propertyMainCategory)
    {
        $data = $request->validate([
            'label' => ['required', 'string', 'max:120'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'icon' => ['nullable', 'string', 'max:60'],
            'group_type' => ['required', 'in:residential,commercial,land'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['icon'] = !empty($data['icon']) ? $data['icon'] : 'fa-house';
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['is_active'] = $request->boolean('is_active', true);

        $propertyMainCategory->update($data);

        return redirect()->route('admin.property-main-categories.index')->with('success', 'Main category updated successfully.');
    }

    public function toggleStatus(PropertyMainCategory $propertyMainCategory)
    {
        $propertyMainCategory->update(['is_active' => !$propertyMainCategory->is_active]);

        return redirect()->route('admin.property-main-categories.index')->with('success', 'Main category status updated.');
    }

    public function destroy(PropertyMainCategory $propertyMainCategory)
    {
        if ($propertyMainCategory->propertyTypes()->exists()) {
            return redirect()->back()->with('error', 'Cannot delete a main category that has property types linked to it.');
        }

        $propertyMainCategory->delete();

        return redirect()->route('admin.property-main-categories.index')->with('success', 'Main category deleted.');
    }
}
