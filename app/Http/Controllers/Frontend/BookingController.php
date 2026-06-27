<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\{Booking, Room, Payment, Invoice, Notification};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class BookingController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function create(Request $request, Room $room)
    {
        $checkIn = $request->check_in ?? now()->addDay()->format('Y-m-d');
        $checkOut = $request->check_out ?? now()->addDays(2)->format('Y-m-d');

        if (!$room->isAvailable($checkIn, $checkOut)) {
            return redirect()->route('rooms')->with('error', 'Room not available for selected dates.');
        }

        return view('frontend.bookings.create', compact('room', 'checkIn', 'checkOut'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
            'adults' => 'required|integer|min:1|max:10',
            'children' => 'required|integer|min:0|max:5',
            'special_requests' => 'nullable|string|max:1000',
        ]);

        $room = Room::findOrFail($request->room_id);
        $checkIn = $request->check_in;
        $checkOut = $request->check_out;

        if (!$room->isAvailable($checkIn, $checkOut)) {
            return back()->with('error', 'Room is no longer available for selected dates.');
        }

        $totalNights = \Carbon\Carbon::parse($checkIn)->diffInDays($checkOut);
        $roomPrice = $room->price_per_night * $totalNights;
        $serviceCharges = 0;
        $taxAmount = ($roomPrice + $serviceCharges) * 0.18;
        $totalAmount = $roomPrice + $serviceCharges + $taxAmount;

        DB::beginTransaction();
        try {
            $booking = Booking::create([
                'user_id' => Auth::id(),
                'room_id' => $room->id,
                'check_in' => $checkIn,
                'check_out' => $checkOut,
                'total_nights' => $totalNights,
                'adults' => $request->adults,
                'children' => $request->children,
                'room_price' => $roomPrice,
                'service_charges' => $serviceCharges,
                'tax_amount' => $taxAmount,
                'total_amount' => $totalAmount,
                'paid_amount' => 0,
                'balance_amount' => $totalAmount,
                'status' => 'pending',
                'payment_status' => 'unpaid',
                'special_requests' => $request->special_requests,
            ]);

            // Create invoice
            Invoice::create([
                'booking_id' => $booking->id,
                'user_id' => Auth::id(),
                'subtotal' => $roomPrice,
                'tax_percentage' => 18,
                'tax_amount' => $taxAmount,
                'service_charge' => $serviceCharges,
                'total' => $totalAmount,
                'paid' => 0,
                'balance' => $totalAmount,
                'status' => 'draft',
                'due_date' => $checkIn,
            ]);

            // Notify user
            Notification::create([
                'user_id' => Auth::id(),
                'title' => 'Booking Received',
                'message' => "Your booking #{$booking->booking_number} has been received and is pending confirmation.",
                'type' => 'booking',
                'action_url' => route('bookings.show', $booking->id),
            ]);

            DB::commit();
            return redirect()->route('bookings.payment', $booking->id)
                ->with('success', 'Booking created! Please complete payment.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Booking failed. Please try again.');
        }
    }

    public function show(Booking $booking)
    {
        if ($booking->user_id !== Auth::id() && !Auth::user()->isAdmin()) {
            abort(403);
        }
        $booking->load(['room.roomType', 'room.images', 'payments', 'invoice']);
        return view('frontend.bookings.show', compact('booking'));
    }

    public function payment(Booking $booking)
    {
        if ($booking->user_id !== Auth::id()) abort(403);
        $booking->load(['room', 'invoice']);
        return view('frontend.bookings.payment', compact('booking'));
    }

    public function processPayment(Request $request, Booking $booking)
    {
        if ($booking->user_id !== Auth::id()) abort(403);

        $request->validate([
            'payment_method' => 'required|in:cash,upi,card,net_banking',
            'amount' => 'required|numeric|min:1',
            'payment_type' => 'required|in:advance,full,partial',
            'upi_id' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            $payment = Payment::create([
                'booking_id' => $booking->id,
                'user_id' => Auth::id(),
                'amount' => $request->amount,
                'payment_method' => $request->payment_method,
                'payment_type' => $request->payment_type,
                'status' => 'success', // Simulate success
                'upi_id' => $request->upi_id,
                'paid_at' => now(),
            ]);

            $booking->paid_amount += $request->amount;
            $booking->balance_amount = $booking->total_amount - $booking->paid_amount;

            if ($booking->balance_amount <= 0) {
                $booking->payment_status = 'paid';
                $booking->status = 'confirmed';
            } else {
                $booking->payment_status = 'partial';
                $booking->status = 'confirmed';
            }
            $booking->save();

            // Update invoice
            if ($booking->invoice) {
                $booking->invoice->update([
                    'paid' => $booking->paid_amount,
                    'balance' => $booking->balance_amount,
                    'status' => $booking->payment_status === 'paid' ? 'paid' : 'sent',
                ]);
            }

            Notification::create([
                'user_id' => Auth::id(),
                'title' => 'Payment Successful',
                'message' => "Payment of ₹{$request->amount} received for booking #{$booking->booking_number}.",
                'type' => 'payment',
            ]);

            DB::commit();
            return redirect()->route('bookings.show', $booking->id)
                ->with('success', 'Payment processed successfully! Your booking is confirmed.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Payment processing failed. Please try again.');
        }
    }

    public function cancel(Request $request, Booking $booking)
    {
        if ($booking->user_id !== Auth::id()) abort(403);

        $request->validate(['cancellation_reason' => 'required|string|max:500']);

        if (!in_array($booking->status, ['pending', 'confirmed'])) {
            return back()->with('error', 'This booking cannot be cancelled.');
        }

        $booking->update([
            'status' => 'cancelled',
            'cancellation_reason' => $request->cancellation_reason,
            'cancelled_at' => now(),
            'cancelled_by' => Auth::id(),
        ]);

        Notification::create([
            'user_id' => Auth::id(),
            'title' => 'Booking Cancelled',
            'message' => "Your booking #{$booking->booking_number} has been cancelled.",
            'type' => 'booking',
        ]);

        return redirect()->route('profile')->with('success', 'Booking cancelled successfully.');
    }

    public function history()
    {
        $bookings = Auth::user()->bookings()
            ->with(['room.roomType', 'room.images'])
            ->latest()
            ->paginate(10);

        return view('frontend.bookings.history', compact('bookings'));
    }

    public function callStaff(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['success' => false, 'message' => 'Please login first.'], 401);
        }

        $request->validate([
            'booking_id' => 'nullable|integer|exists:bookings,id',
            'room_number' => 'required|string|max:20',
            'request_type' => 'required|string|in:general,food,maintenance,emergency',
            'message' => 'nullable|string|max:500',
        ]);

        // Verify the booking belongs to the authenticated user
        if ($request->booking_id) {
            $booking = \App\Models\Booking::find($request->booking_id);
            if (!$booking || $booking->user_id !== Auth::id()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized request.'], 403);
            }
            if ($booking->status !== 'checked_in') {
                return response()->json(['success' => false, 'message' => 'Staff call is only available for checked-in guests.'], 422);
            }
        }

        try {
            $callRequest = \App\Models\StaffCallRequest::create([
                'user_id' => Auth::id(),
                'booking_id' => $request->booking_id,
                'room_number' => $request->room_number,
                'request_type' => $request->request_type,
                'message' => $request->message,
                'status' => 'pending',
            ]);

            // Notify all receptionists/admins
            $admins = \App\Models\User::whereIn('role', ['admin', 'staff'])->get();
            foreach ($admins as $admin) {
                Notification::create([
                    'user_id' => $admin->id,
                    'title' => 'Staff Call Request',
                    'message' => "Room {$request->room_number} is requesting assistance: {$request->request_type}",
                    'type' => 'warning',
                    'data' => ['call_request_id' => $callRequest->id],
                    'action_url' => route('admin.staff-calls.index'),
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Staff has been notified. They will be with you shortly.',
                'request_id' => $callRequest->id,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to notify staff. Please call reception directly.',
            ], 500);
        }
    }

    public function downloadInvoice(Booking $booking)
    {
        // Ensure the booking belongs to the logged-in user
        if ($booking->user_id !== Auth::id()) {
            abort(403, 'You are not authorized to download this invoice.');
        }

        $booking->load(['user', 'room.roomType', 'payments', 'invoice']);

        $pdf = Pdf::loadView('admin.bookings.invoice', compact('booking'));
        return $pdf->download('invoice-' . $booking->booking_number . '.pdf');
    }

    public function recentNotifications()
    {
        $notifications = Auth::user()->notifications()
            ->latest()
            ->take(5)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $notifications,
            'unread_count' => Auth::user()->unread_notifications_count,
        ]);
    }

    public function markNotificationRead(Notification $notification)
    {
        if ($notification->user_id !== Auth::id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $notification->update([
            'is_read' => true,
            'read_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'unread_count' => Auth::user()->unread_notifications_count,
        ]);
    }

    public function markAllNotificationsRead()
    {
        Auth::user()->notifications()
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);

        return response()->json([
            'success' => true,
            'unread_count' => 0,
        ]);
    }

    public function storeReview(Request $request, Booking $booking)
    {
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        if ($booking->status !== 'checked_out') {
            return back()->with('error', 'You can only review bookings that have checked out.');
        }

        if ($booking->review) {
            return back()->with('error', 'You have already submitted a review for this booking.');
        }

        $request->validate([
            'overall_rating' => 'required|integer|min:1|max:5',
            'cleanliness_rating' => 'required|integer|min:1|max:5',
            'service_rating' => 'required|integer|min:1|max:5',
            'food_rating' => 'required|integer|min:1|max:5',
            'value_rating' => 'required|integer|min:1|max:5',
            'title' => 'required|string|max:255',
            'review_text' => 'required|string|max:2000',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $uploadedImages = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('reviews', 'public');
                $uploadedImages[] = '/storage/' . $path;
            }
        }

        \App\Models\Review::create([
            'user_id' => Auth::id(),
            'booking_id' => $booking->id,
            'room_id' => $booking->room_id,
            'overall_rating' => $request->overall_rating,
            'cleanliness_rating' => $request->cleanliness_rating,
            'service_rating' => $request->service_rating,
            'food_rating' => $request->food_rating,
            'value_rating' => $request->value_rating,
            'title' => $request->title,
            'review_text' => $request->review_text,
            'images' => $uploadedImages,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Thank you! Your review has been submitted for approval.');
    }
}
