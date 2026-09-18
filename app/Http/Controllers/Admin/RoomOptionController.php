<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\RoomOption;
use Illuminate\Http\Request;

class RoomOptionController extends Controller
{
    private const GROUPS = [
        'room_type' => 'Room Type',
        'furnishing_type' => 'Furnishing',
        'tenant_type' => 'Preferred Tenant',
        'amenity' => 'Facilities',
        'colony_amenity' => 'Colony & Township Amenities',
    ];

    public function index()
    {
        $groups = self::GROUPS;
        $options = RoomOption::orderBy('group')->orderBy('sort_order')->orderBy('label')->get()->groupBy('group');

        return view('admin.room-options.index', compact('options', 'groups'));
    }

    public function create()
    {
        $groups = self::GROUPS;

        return view('admin.room-options.create', compact('groups'));
    }

    public function edit(RoomOption $roomOption)
    {
        $groups = self::GROUPS;

        return view('admin.room-options.edit', compact('roomOption', 'groups'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'group' => 'required|in:room_type,furnishing_type,tenant_type,amenity,colony_amenity',
            'key' => 'required|string|max:100|regex:/^[a-z0-9_\-]+$/|unique:room_options,key',
            'label' => 'required|string|max:100',
            'icon' => 'nullable|string|max:100',
            'sort_order' => 'nullable|integer',
            'is_active' => 'required|boolean',
        ]);

        RoomOption::create($data);

        return redirect()->route('admin.room-options.index')->with('success', 'Property option added successfully.');
    }

    public function update(Request $request, RoomOption $roomOption)
    {
        $data = $request->validate([
            'group' => 'required|in:room_type,furnishing_type,tenant_type,amenity,colony_amenity',
            'key' => 'required|string|max:100|regex:/^[a-z0-9_\-]+$/|unique:room_options,key,' . $roomOption->id,
            'label' => 'required|string|max:100',
            'icon' => 'nullable|string|max:100',
            'sort_order' => 'nullable|integer',
            'is_active' => 'required|boolean',
        ]);

        $roomOption->update($data);

        return redirect()->route('admin.room-options.index')->with('success', 'Room option updated successfully.');
    }

    public function destroy(RoomOption $roomOption)
    {
        $label = $roomOption->label;

        $isUsed = match ($roomOption->group) {
            'room_type' => Room::where('room_type_option_id', $roomOption->id)->exists(),
            'furnishing_type' => Room::where('furnishing_option_id', $roomOption->id)->exists(),
            'tenant_type' => Room::where('tenant_option_id', $roomOption->id)->exists(),
            'amenity' => Room::whereJsonContains('amenities', $roomOption->label)->exists(),
            'colony_amenity' => \App\Models\Colony::whereJsonContains('amenities', $roomOption->label)->exists(),
            default => false,
        };

        if ($isUsed) {
            $roomOption->update(['is_active' => false]);

            return redirect()->route('admin.room-options.index')->with('success', "{$label} is used in listings, so it was deactivated instead of deleted.");
        }

        $roomOption->delete();

        return redirect()->route('admin.room-options.index')->with('success', "{$label} deleted permanently.");
    }

    public function toggleStatus(RoomOption $roomOption)
    {
        $roomOption->update(['is_active' => !$roomOption->is_active]);

        $message = $roomOption->is_active ? 'Room option activated successfully.' : 'Room option deactivated successfully.';

        return redirect()->route('admin.room-options.index')->with('success', $message);
    }
}
