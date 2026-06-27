<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{User, Room, Booking, Payment, Review, StaffCallRequest, FoodOrder, ServiceRequest};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Stats
        $stats = [
            'total_bookings' => Booking::count(),
            'today_bookings' => Booking::whereDate('created_at', today())->count(),
            'total_revenue' => Payment::where('status', 'success')->sum('amount'),
            'today_revenue' => Payment::where('status', 'success')->whereDate('paid_at', today())->sum('amount'),
            'total_customers' => User::where('role', 'customer')->count(),
            'available_rooms' => Room::where('status', 'available')->count(),
            'occupied_rooms' => Room::where('status', 'occupied')->count(),
            'pending_requests' => StaffCallRequest::where('status', 'pending')->count(),
            'pending_reviews' => Review::where('status', 'pending')->count(),
            'checked_in_today' => Booking::whereDate('check_in', today())->count(),
            'checking_out_today' => Booking::whereDate('check_out', today())->count(),
        ];

        // Monthly revenue for chart (last 12 months)
        $monthlyRevenue = Payment::where('status', 'success')
            ->where('paid_at', '>=', Carbon::now()->subMonths(12))
            ->selectRaw('MONTH(paid_at) as month, YEAR(paid_at) as year, SUM(amount) as total')
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        // Recent bookings
        $recentBookings = Booking::with(['user', 'room.roomType'])
            ->latest()
            ->limit(10)
            ->get();

        // Booking status distribution
        $bookingStats = Booking::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        // Room type popularity
        $roomTypeStats = Booking::with('room.roomType')
            ->selectRaw('rooms.room_type_id, COUNT(*) as count')
            ->join('rooms', 'bookings.room_id', '=', 'rooms.id')
            ->groupBy('rooms.room_type_id')
            ->orderByDesc('count')
            ->limit(5)
            ->get();

        // Recent staff call requests
        $staffCalls = StaffCallRequest::with('user')
            ->where('status', 'pending')
            ->latest()
            ->limit(10)
            ->get();

        // Top spending customers
        $topCustomers = User::where('role', 'customer')
            ->withSum(['bookings as total_spent' => function($q) {
                $q->whereHas('payments', fn($p) => $p->where('status', 'success'));
            }], 'total_amount')
            ->orderByDesc('total_spent')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'stats', 'monthlyRevenue', 'recentBookings', 'bookingStats',
            'roomTypeStats', 'staffCalls', 'topCustomers'
        ));
    }

    public function staffCalls()
    {
        $calls = StaffCallRequest::with(['user', 'booking'])
            ->latest()
            ->paginate(20);

        return view('admin.staff-calls', compact('calls'));
    }

    public function acknowledgeCall(StaffCallRequest $call)
    {
        $call->update([
            'status' => 'acknowledged',
            'handled_by' => auth()->id(),
            'acknowledged_at' => now(),
        ]);

        return response()->json(['success' => true, 'message' => 'Call acknowledged.']);
    }

    public function completeCall(StaffCallRequest $call)
    {
        $call->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);

        // Notify guest
        \App\Models\Notification::create([
            'user_id' => $call->user_id,
            'title' => 'Request Completed',
            'message' => "Your {$call->request_type} request for Room {$call->room_number} has been completed.",
            'type' => 'success',
        ]);

        return response()->json(['success' => true, 'message' => 'Request marked as completed.']);
    }

    public function getRecentNotifications()
    {
        $calls = StaffCallRequest::with('user')
            ->where('status', 'pending')
            ->latest()
            ->limit(5)
            ->get();

        return response()->json(['success' => true, 'data' => $calls]);
    }

    public function reports()
    {
        $period = request('period', 'month');

        $startDate = match($period) {
            'today' => Carbon::today(),
            'week' => Carbon::now()->startOfWeek(),
            'month' => Carbon::now()->startOfMonth(),
            'year' => Carbon::now()->startOfYear(),
            default => Carbon::now()->startOfMonth(),
        };

        $revenue = Payment::where('status', 'success')
            ->where('paid_at', '>=', $startDate)
            ->sum('amount');

        $bookings = Booking::where('created_at', '>=', $startDate)->get();

        $mostBookedRooms = Room::withCount(['bookings as bookings_count' => function($q) use ($startDate) {
            $q->where('created_at', '>=', $startDate);
        }])->with('roomType')->orderByDesc('bookings_count')->limit(5)->get();

        return view('admin.reports', compact('revenue', 'bookings', 'mostBookedRooms', 'period'));
    }
}
