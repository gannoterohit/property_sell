<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PropertyCategory;
use App\Models\PropertyType;
use App\Models\Room;
use Illuminate\Http\Request;

class PropertyCategoryController extends Controller
{
    public function index(Request $request)
    {
        $propertyTypes = PropertyType::forCurrentModules()->orderBy('id')->get();
        $allowedTypeIds = $propertyTypes->pluck('id')->all();

        $query = PropertyCategory::with('propertyType')
            ->when(!empty($allowedTypeIds), fn ($q) => $q->whereIn('property_type_id', $allowedTypeIds));

        if ($request->filled('property_type_id')) {
            $query->where('property_type_id', (int) $request->input('property_type_id'));
        }
        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        $categories = $query->orderBy('property_type_id')->orderBy('name')->paginate(15)->withQueryString();

        return view('admin.property-categories.index', compact('categories', 'propertyTypes'));
    }

    public function create()
    {
        $propertyTypes = PropertyType::cachedActive();

        return view('admin.property-categories.create', compact('propertyTypes'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'property_type_id' => ['required', 'integer', 'exists:property_types,id'],
            'name' => ['required', 'string', 'max:100'],
            'slug' => ['required', 'string', 'max:100', 'unique:property_categories,slug'],
            'status' => ['required', 'boolean'],
        ]);

        PropertyCategory::create($data);

        return redirect()->route('admin.property-categories.index')->with('success', 'Property category added successfully.');
    }

    public function edit(PropertyCategory $propertyCategory)
    {
        $propertyTypes = PropertyType::cachedActive();

        return view('admin.property-categories.edit', compact('propertyCategory', 'propertyTypes'));
    }

    public function update(Request $request, PropertyCategory $propertyCategory)
    {
        $data = $request->validate([
            'property_type_id' => ['required', 'integer', 'exists:property_types,id'],
            'name' => ['required', 'string', 'max:100'],
            'slug' => ['required', 'string', 'max:100', 'unique:property_categories,slug,' . $propertyCategory->id],
            'status' => ['required', 'boolean'],
        ]);

        $propertyCategory->update($data);

        return redirect()->route('admin.property-categories.index')->with('success', 'Property category updated successfully.');
    }

    public function destroy(PropertyCategory $propertyCategory)
    {
        if (Room::where('property_category_id', $propertyCategory->id)->exists()) {
            return redirect()->back()->with('error', 'This property category is in use. Deactivate it instead of deleting it.');
        }

        $propertyCategory->delete();

        return redirect()->route('admin.property-categories.index')->with('success', 'Property category deleted successfully.');
    }

    public function toggleStatus(PropertyCategory $propertyCategory)
    {
        $propertyCategory->update(['status' => !$propertyCategory->status]);

        return redirect()->route('admin.property-categories.index')->with('success', 'Property category status updated successfully.');
    }
}
