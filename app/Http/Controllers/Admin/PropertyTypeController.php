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
        $types = PropertyType::orderBy('name')->get();

        return view('admin.property-types.index', compact('types'));
    }

    public function create()
    {
        return view('admin.property-types.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'slug' => ['required', 'string', 'max:100', 'unique:property_types,slug'],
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
        return view('admin.property-types.edit', compact('propertyType'));
    }

    public function update(Request $request, PropertyType $propertyType)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'slug' => ['required', 'string', 'max:100', 'unique:property_types,slug,' . $propertyType->id],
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
