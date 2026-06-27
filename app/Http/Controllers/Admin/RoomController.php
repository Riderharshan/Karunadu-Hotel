<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Room, RoomType, RoomImage};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RoomController extends Controller
{
    public function index(Request $request)
    {
        $query = Room::with(['roomType', 'images']);

        if ($request->filled('status')) $query->where('status', $request->status);
        if ($request->filled('type')) $query->where('room_type_id', $request->type);
        if ($request->filled('search')) {
            $query->where('room_number', 'like', '%'.$request->search.'%');
        }

        $rooms = $query->paginate(15);
        $roomTypes = RoomType::all();

        return view('admin.rooms.index', compact('rooms', 'roomTypes'));
    }

    public function create()
    {
        $roomTypes = RoomType::where('is_active', true)->get();
        return view('admin.rooms.create', compact('roomTypes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'room_number' => 'required|string|unique:rooms,room_number',
            'room_type_id' => 'required|exists:room_types,id',
            'floor_number' => 'required|integer|min:1',
            'ac_type' => 'required|in:ac,non_ac',
            'price_per_night' => 'required|numeric|min:0',
            'status' => 'required|in:available,occupied,maintenance,reserved',
            'description' => 'nullable|string',
            'features' => 'nullable|array',
            'size_sqft' => 'nullable|integer',
            'is_featured' => 'boolean',
            'images.*' => 'nullable|image|max:5120',
        ]);

        $room = Room::create($request->except(['images', '_token']));

        // Handle image uploads
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('rooms/' . $room->id, 'public');
                RoomImage::create([
                    'room_id' => $room->id,
                    'image_path' => $path,
                    'is_primary' => $index === 0,
                    'sort_order' => $index,
                ]);
            }
        }

        return redirect()->route('admin.rooms.index')->with('success', 'Room created successfully.');
    }

    public function edit(Room $room)
    {
        $room->load('images');
        $roomTypes = RoomType::where('is_active', true)->get();
        return view('admin.rooms.edit', compact('room', 'roomTypes'));
    }

    public function update(Request $request, Room $room)
    {
        $request->validate([
            'room_number' => 'required|string|unique:rooms,room_number,'.$room->id,
            'room_type_id' => 'required|exists:room_types,id',
            'floor_number' => 'required|integer|min:1',
            'ac_type' => 'required|in:ac,non_ac',
            'price_per_night' => 'required|numeric|min:0',
            'status' => 'required|in:available,occupied,maintenance,reserved',
            'images.*' => 'nullable|image|max:5120',
        ]);

        $room->update($request->except(['images', '_token', '_method']));

        if ($request->hasFile('images')) {
            $currentCount = $room->images()->count();
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('rooms/' . $room->id, 'public');
                RoomImage::create([
                    'room_id' => $room->id,
                    'image_path' => $path,
                    'is_primary' => $currentCount === 0 && $index === 0,
                    'sort_order' => $currentCount + $index,
                ]);
            }
        }

        return redirect()->route('admin.rooms.index')->with('success', 'Room updated successfully.');
    }

    public function destroy(Room $room)
    {
        // Delete images from storage
        foreach ($room->images as $image) {
            Storage::disk('public')->delete($image->image_path);
        }
        $room->delete();
        return back()->with('success', 'Room deleted successfully.');
    }

    public function deleteImage(RoomImage $image)
    {
        Storage::disk('public')->delete($image->image_path);
        $image->delete();
        return response()->json(['success' => true]);
    }

    public function setPrimaryImage(RoomImage $image)
    {
        RoomImage::where('room_id', $image->room_id)->update(['is_primary' => false]);
        $image->update(['is_primary' => true]);
        return response()->json(['success' => true]);
    }

    // Room Types CRUD
    public function types()
    {
        $roomTypes = RoomType::withCount('rooms')->paginate(10);
        return view('admin.rooms.types', compact('roomTypes'));
    }

    public function storeType(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'base_price' => 'required|numeric',
            'max_occupancy' => 'required|integer',
            'description' => 'nullable|string',
        ]);

        $data = $request->all();
        $data['slug'] = \Str::slug($request->name);

        RoomType::create($data);
        return back()->with('success', 'Room type created.');
    }
}
