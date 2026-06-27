<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\{Room, RoomType, Review, Gallery, Service, FoodItem, Booking};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        $featuredRooms = Room::with(['roomType', 'images'])
            ->where('is_featured', true)
            ->where('status', 'available')
            ->limit(6)
            ->get();

        $roomTypes = RoomType::where('is_active', true)->get();

        $reviews = Review::with('user')
            ->where('status', 'approved')
            ->latest()
            ->limit(8)
            ->get();

        $gallery = Gallery::where('is_active', true)
            ->orderBy('sort_order')
            ->limit(12)
            ->get();

        $services = Service::where('is_active', true)->get();

        $stats = [
            'rooms'     => max(Room::count(), 45),           // Total luxury rooms
            'customers' => max(\App\Models\User::where('role', 'customer')->count(), 12500), // Happy guests over the years
            'bookings'  => max(Booking::count(), 28000),     // Total bookings made
            'years'     => 15,                               // Years of legacy
        ];

        return view('frontend.home.index', compact(
            'featuredRooms', 'roomTypes', 'reviews', 'gallery', 'services', 'stats'
        ));
    }

    public function rooms(Request $request)
    {
        $query = Room::with(['roomType', 'images', 'reviews'])
            ->where('status', 'available');

        // Filters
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
            $checkIn = $request->check_in;
            $checkOut = $request->check_out;
            $query->whereDoesntHave('bookings', function ($q) use ($checkIn, $checkOut) {
                $q->whereIn('status', ['confirmed', 'checked_in'])
                  ->where(function ($q) use ($checkIn, $checkOut) {
                      $q->whereBetween('check_in', [$checkIn, $checkOut])
                        ->orWhereBetween('check_out', [$checkIn, $checkOut]);
                  });
            });
        }

        $rooms = $query->paginate(9)->appends($request->query());
        $roomTypes = RoomType::where('is_active', true)->get();

        return view('frontend.rooms.index', compact('rooms', 'roomTypes', 'request'));
    }

    public function roomDetail(Room $room)
    {
        $room->load(['roomType', 'images', 'reviews.user']);
        $similarRooms = Room::where('room_type_id', $room->room_type_id)
            ->where('id', '!=', $room->id)
            ->where('status', 'available')
            ->limit(3)
            ->get();

        return view('frontend.rooms.detail', compact('room', 'similarRooms'));
    }

    public function gallery()
    {
        $gallery = Gallery::where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->groupBy('category');

        return view('frontend.gallery.index', compact('gallery'));
    }

    public function contact()
    {
        return view('frontend.contact.index');
    }

    public function restaurant()
    {
        $categories = \App\Models\FoodCategory::with(['items' => function($q) {
            $q->where('is_available', true);
        }])->where('is_active', true)->get();

        return view('frontend.restaurant.index', compact('categories'));
    }

    public function services()
    {
        $services = Service::where('is_active', true)->get()->groupBy('type');
        return view('frontend.services.index', compact('services'));
    }

    public function submitContact(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:15',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:2000',
        ]);

        $contact = \App\Models\ContactMessage::create($request->only(['name','email','phone','subject','message']));

        try {
            \Illuminate\Support\Facades\Mail::to('harshan.tn46@gmail.com')->send(new \App\Mail\ContactMessageMail($contact));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Failed to send contact message email: ' . $e->getMessage());
        }

        return back()->with('success', 'Thank you! Your message has been received. We\'ll respond within 24 hours.');
    }

    public function subscribeNewsletter(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        \App\Models\NewsletterSubscriber::firstOrCreate(['email' => $request->email]);
        return back()->with('success', 'You have been subscribed to our newsletter!');
    }
}
