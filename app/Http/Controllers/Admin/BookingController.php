<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Booking, Room, User, Payment, Invoice, Notification};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::with(['user', 'room.roomType'])->latest();

        if ($request->filled('status')) $query->where('status', $request->status);
        if ($request->filled('date')) $query->whereDate('check_in', $request->date);
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('booking_number', 'like', '%'.$request->search.'%')
                  ->orWhereHas('user', fn($u) => $u->where('name', 'like', '%'.$request->search.'%'));
            });
        }

        $bookings = $query->paginate(15);

        $statusCounts = Booking::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')->pluck('count', 'status');

        return view('admin.bookings.index', compact('bookings', 'statusCounts'));
    }

    public function show(Booking $booking)
    {
        $booking->load(['user', 'room.roomType', 'room.images', 'payments', 'invoice', 'serviceRequests.service']);
        return view('admin.bookings.show', compact('booking'));
    }

    public function create()
    {
        $rooms = Room::with('roomType')->where('status', 'available')->get();
        $customers = User::where('role', 'customer')->get();
        return view('admin.bookings.create', compact('rooms', 'customers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'room_id' => 'required|exists:rooms,id',
            'check_in' => 'required|date',
            'check_out' => 'required|date|after:check_in',
            'adults' => 'required|integer|min:1',
            'children' => 'integer|min:0',
        ]);

        $room = Room::findOrFail($request->room_id);
        $nights = \Carbon\Carbon::parse($request->check_in)->diffInDays($request->check_out);
        $roomPrice = $room->price_per_night * $nights;
        $tax = $roomPrice * 0.18;
        $total = $roomPrice + $tax;

        $booking = Booking::create(array_merge($request->all(), [
            'total_nights' => $nights,
            'room_price' => $roomPrice,
            'tax_amount' => $tax,
            'total_amount' => $total,
            'balance_amount' => $total,
            'status' => $request->status ?? 'confirmed',
            'source' => 'walk-in',
        ]));

        return redirect()->route('admin.bookings.show', $booking->id)->with('success', 'Booking created.');
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        $request->validate(['status' => 'required|in:pending,confirmed,checked_in,checked_out,cancelled,no_show']);

        $booking->update(['status' => $request->status]);

        // Notify customer
        $messages = [
            'confirmed' => 'Your booking has been confirmed!',
            'checked_in' => 'You have been checked in. Welcome to Karunadu Hotel!',
            'checked_out' => 'Thank you for staying with us. We hope to see you again!',
            'cancelled' => 'Your booking has been cancelled. Please contact us for assistance.',
        ];

        if (isset($messages[$request->status])) {
            Notification::create([
                'user_id' => $booking->user_id,
                'title' => 'Booking Status Updated',
                'message' => $messages[$request->status],
                'type' => 'booking',
            ]);
        }

        return back()->with('success', 'Booking status updated.');
    }

    public function addPayment(Request $request, Booking $booking)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
            'payment_method' => 'required|in:cash,upi,card,net_banking',
            'payment_type' => 'required|in:advance,full,partial',
        ]);

        Payment::create([
            'booking_id' => $booking->id,
            'user_id' => $booking->user_id,
            'amount' => $request->amount,
            'payment_method' => $request->payment_method,
            'payment_type' => $request->payment_type,
            'status' => 'success',
            'paid_at' => now(),
            'notes' => $request->notes,
        ]);

        $booking->paid_amount += $request->amount;
        $booking->balance_amount = $booking->total_amount - $booking->paid_amount;
        $booking->payment_status = $booking->balance_amount <= 0 ? 'paid' : 'partial';
        $booking->save();

        return back()->with('success', 'Payment recorded.');
    }

    public function generateInvoicePdf(Booking $booking)
    {
        $booking->load(['user', 'room.roomType', 'payments', 'invoice']);
        $pdf = Pdf::loadView('admin.bookings.invoice', compact('booking'));
        return $pdf->download('invoice-'.$booking->booking_number.'.pdf');
    }

    public function destroy(Booking $booking)
    {
        $booking->delete();
        return redirect()->route('admin.bookings.index')->with('success', 'Booking deleted.');
    }
}
