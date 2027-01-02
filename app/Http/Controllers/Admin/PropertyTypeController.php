<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PropertyType;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PropertyTypeController extends Controller
{
    public function index()
    {
        $sellEnabled = \App\Models\Setting::isSellEnabled();
        $types = PropertyType::withCount('rooms')->orderBy('id')->get();

        $sellOnly = $types->filter(fn ($t) => $t->isSellOnly())->values();
        $activeTypes = $types->reject(fn ($t) => $t->isSellOnly());

        $groupedSections = PropertyType::groupedForCurrentModules($activeTypes);
        $groupedIds = collect($groupedSections)->flatMap(fn ($g) => $g['types']->pluck('id'))->all();
        $other = $activeTypes->reject(fn ($t) => in_array($t->id, $groupedIds, true))->values();

        return view('admin.property-types.index', compact('types', 'groupedSections', 'sellOnly', 'other', 'sellEnabled'));
    }

    public function create()
    {
        $mainCategories = \App\Models\PropertyMainCategory::cachedActive();
        return view('admin.property-types.create', compact('mainCategories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'slug' => ['required', 'string', 'max:100', 'unique:property_types,slug'],
            'group_type' => ['required', 'in:residential,commercial,land'],
            'module_scope' => ['required', 'in:rent,sell,both'],
            'main_category' => ['nullable', 'string', 'max:60', 'exists:property_main_categories,key'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:4096'],
            'status' => ['required', 'boolean'],
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('property-types', 'public');
        } else {
            unset($data['image']);
        }

        PropertyType::create($data);

        return redirect()->route('admin.property-types.index')->with('success', 'Property type added successfully.');
    }

    public function edit(PropertyType $propertyType)
    {
        $mainCategories = \App\Models\PropertyMainCategory::cachedActive();
        return view('admin.property-types.edit', compact('propertyType', 'mainCategories'));
    }

    public function update(Request $request, PropertyType $propertyType)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'slug' => ['required', 'string', 'max:100', 'unique:property_types,slug,' . $propertyType->id],
            'group_type' => ['required', 'in:residential,commercial,land'],
            'module_scope' => ['required', 'in:rent,sell,both'],
            'main_category' => ['nullable', 'string', 'max:60', 'exists:property_main_categories,key'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:4096'],
            'remove_image' => ['nullable', 'boolean'],
            'status' => ['required', 'boolean'],
        ]);

        unset($data['remove_image']);

        if ($request->boolean('remove_image') && !$request->hasFile('image')) {
            $this->deleteStoredImage($propertyType->image);
            $data['image'] = null;
        } elseif ($request->hasFile('image')) {
            $this->deleteStoredImage($propertyType->image);
            $data['image'] = $request->file('image')->store('property-types', 'public');
        } else {
            unset($data['image']);
        }

        if ($propertyType->isSellOnly() && $data['status'] && !\App\Models\Setting::isSellEnabled()) {
            return redirect()->back()->with('error', 'Plot / Land belongs to the Sell Module and cannot be activated while Sell is OFF.');
        }

        $propertyType->update($data);

        return redirect()->route('admin.property-types.index')->with('success', 'Property type updated successfully.');
    }

    public function destroy(PropertyType $propertyType)
    {
        if ($propertyType->categories()->exists() || Room::where('property_type_id', $propertyType->id)->exists()) {
            return redirect()->back()->with('error', 'This property type is in use. Deactivate it instead of deleting it.');
        }

        $this->deleteStoredImage($propertyType->image);
        $propertyType->delete();

        return redirect()->route('admin.property-types.index')->with('success', 'Property type deleted successfully.');
    }

    public function toggleStatus(PropertyType $propertyType)
    {
        if ($propertyType->isSellOnly() && !$propertyType->status && !\App\Models\Setting::isSellEnabled()) {
            return redirect()->route('admin.property-types.index')->with('error', 'Plot / Land belongs to the Sell Module and cannot be activated while Sell is OFF.');
        }

        $propertyType->update(['status' => !$propertyType->status]);

        return redirect()->route('admin.property-types.index')->with('success', 'Property type status updated successfully.');
    }

    protected function deleteStoredImage(?string $path): void
    {
        if (empty($path) || preg_match('/^https?:\/\//i', $path)) {
            return;
        }

        $normalized = ltrim($path, '/');
        if (str_starts_with($normalized, 'storage/')) {
            $normalized = substr($normalized, strlen('storage/'));
        }

        if (Storage::disk('public')->exists($normalized)) {
            Storage::disk('public')->delete($normalized);
        }
    }
}
