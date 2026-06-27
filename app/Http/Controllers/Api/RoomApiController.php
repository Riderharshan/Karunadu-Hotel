<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\{Room, RoomType};
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class RoomApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Room::with(['roomType', 'images'])
            ->where('status', 'available');

        if ($request->filled('type')) {
            $query->whereHas('roomType', fn($q) => $q->where('slug', $request->type));
        }
        if ($request->filled('ac_type')) {
            $query->where('ac_type', $request->ac_type);
        }
        if ($request->filled('min_price')) {
            $query->where('price_per_night', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price_per_night', '<=', $request->max_price);
        }
        if ($request->filled('check_in') && $request->filled('check_out')) {
            $query->whereDoesntHave('bookings', function ($q) use ($request) {
                $q->whereIn('status', ['confirmed', 'checked_in'])
                  ->where(function ($q) use ($request) {
                      $q->whereBetween('check_in', [$request->check_in, $request->check_out])
                        ->orWhereBetween('check_out', [$request->check_in, $request->check_out]);
                  });
            });
        }

        $rooms = $query->paginate($request->get('per_page', 10));

        return response()->json([
            'success' => true,
            'data' => $rooms,
        ]);
    }

    public function show(Room $room): JsonResponse
    {
        $room->load(['roomType', 'images', 'reviews' => function($q) {
            $q->where('status', 'approved')->with('user:id,name,profile_photo');
        }]);

        return response()->json([
            'success' => true,
            'data' => $room,
        ]);
    }

    public function types(): JsonResponse
    {
        $types = RoomType::where('is_active', true)
            ->withCount('rooms')
            ->get();

        return response()->json(['success' => true, 'data' => $types]);
    }

    public function checkAvailability(Request $request): JsonResponse
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
        ]);

        $room = Room::findOrFail($request->room_id);
        $available = $room->isAvailable($request->check_in, $request->check_out);

        $nights = \Carbon\Carbon::parse($request->check_in)->diffInDays($request->check_out);
        $totalPrice = $room->price_per_night * $nights;
        $tax = $totalPrice * 0.18;

        return response()->json([
            'success' => true,
            'available' => $available,
            'data' => [
                'room' => $room->load('roomType'),
                'nights' => $nights,
                'room_price' => $totalPrice,
                'tax' => $tax,
                'total' => $totalPrice + $tax,
            ],
        ]);
    }

    public function featured(): JsonResponse
    {
        $rooms = Room::with(['roomType', 'images'])
            ->where('is_featured', true)
            ->where('status', 'available')
            ->get();

        return response()->json(['success' => true, 'data' => $rooms]);
    }
}
