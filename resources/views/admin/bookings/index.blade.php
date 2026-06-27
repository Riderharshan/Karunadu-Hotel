@extends('layouts.admin')
@section('title','Bookings')
@section('page-title','Bookings Management')
@section('breadcrumb')<li class="breadcrumb-item active">Bookings</li>@endsection
@section('content')

<!-- Status Filter Pills -->


<div class="d-flex justify-content-between align-items-center mb-3">
    <form action="{{ route('admin.bookings.index') }}" method="GET" class="d-flex gap-2">
        <input type="hidden" name="status" value="{{ request('status') }}">
        <input type="text" name="search" class="form-control form-control-sm" placeholder="Search booking # or guest..." value="{{ request('search') }}" style="width:220px;">
        <input type="date" name="date" class="form-control form-control-sm" value="{{ request('date') }}" style="width:160px;">
        <button type="submit" class="btn btn-sm btn-primary">Search</button>
        <a href="{{ route('admin.bookings.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
    </form>
    <a href="{{ route('admin.bookings.create') }}" class="btn-admin-primary">
        <i class="fas fa-plus me-2"></i>New Booking
    </a>
</div>

<div class="admin-table-card">
    <div class="table-responsive">
        <table class="table admin-table align-middle">
            <thead>
                <tr>
                    <th>Booking #</th>
                    <th>Guest</th>
                    <th>Room</th>
                    <th>Check-in</th>
                    <th>Check-out</th>
                    <th>Nights</th>
                    <th>Amount</th>
                    <th>Payment</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $booking)
                <tr>
                    <td>
                        <a href="{{ route('admin.bookings.show', $booking) }}" class="booking-num-link">
                            {{ $booking->booking_number }}
                        </a>
                    </td>
                    <td>
                        <div style="display:flex;align-items:center;gap:10px;min-width:160px;">
                            {{-- Fixed-size avatar --}}
                            <div style="flex-shrink:0;width:38px;height:38px;border-radius:50%;overflow:hidden;border:2px solid #e5e7eb;background:#f3f4f6;">
                                <img
                                    src="{{ $booking->user->profile_photo_url }}"
                                    alt="{{ substr($booking->user->name,0,1) }}"
                                    style="width:38px;height:38px;object-fit:cover;display:block;"
                                    onerror="this.style.display='none';this.nextElementSibling.style.display='flex';"
                                >
                                <div style="display:none;width:38px;height:38px;align-items:center;justify-content:center;background:#8B1A1A;color:#F5E6C8;font-weight:700;font-size:.9rem;border-radius:50%;">
                                    {{ strtoupper(substr($booking->user->name,0,1)) }}
                                </div>
                            </div>
                            {{-- Name & phone --}}
                            <div style="min-width:0;">
                                <div style="font-weight:600;font-size:.875rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:140px;" title="{{ $booking->user->name }}">{{ $booking->user->name }}</div>
                                <div style="font-size:.75rem;color:#6b7280;white-space:nowrap;">{{ $booking->user->phone ?? '—' }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <strong>{{ $booking->room->room_number }}</strong>
                        <small class="d-block text-muted">{{ $booking->room->roomType->name ?? '' }}</small>
                    </td>
                    <td>{{ $booking->check_in->format('d M Y') }}</td>
                    <td>{{ $booking->check_out->format('d M Y') }}</td>
                    <td>{{ $booking->total_nights }}</td>
                    <td><strong>₹{{ number_format($booking->total_amount) }}</strong></td>
                    <td>
                        <span class="payment-badge payment-{{ $booking->payment_status }}">
                            {{ ucfirst($booking->payment_status) }}
                        </span>
                    </td>
                    <td>
                        <span class="status-badge status-{{ $booking->status }}">
                            {{ ucfirst(str_replace('_',' ',$booking->status)) }}
                        </span>
                    </td>
                    <td style="min-width:190px;">
                        {{-- Row 1: View + PDF + Contextual action --}}
                        <div style="display:flex;align-items:center;gap:5px;margin-bottom:5px;">

                            {{-- View --}}
                            <a href="{{ route('admin.bookings.show', $booking) }}"
                               title="View Details"
                               style="display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;border-radius:6px;background:#eff6ff;color:#3b82f6;border:1px solid #bfdbfe;text-decoration:none;font-size:.8rem;flex-shrink:0;">
                                <i class="fas fa-eye"></i>
                            </a>

                            {{-- PDF --}}
                            <a href="{{ route('admin.bookings.invoice-pdf', $booking) }}"
                               target="_blank" title="Invoice PDF"
                               style="display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;border-radius:6px;background:#fef2f2;color:#ef4444;border:1px solid #fecaca;text-decoration:none;font-size:.8rem;flex-shrink:0;">
                                <i class="fas fa-file-pdf"></i>
                            </a>

                            {{-- Contextual quick-action pill --}}
                            @if($booking->status === 'pending')
                                <form method="POST" action="{{ route('admin.bookings.status', $booking) }}" style="margin:0;">
                                    @csrf
                                    <input type="hidden" name="status" value="confirmed">
                                    <button type="submit" title="Confirm Booking"
                                        style="display:inline-flex;align-items:center;gap:4px;height:30px;padding:0 10px;border:none;border-radius:6px;background:#3b82f6;color:#fff;font-size:.75rem;font-weight:600;cursor:pointer;white-space:nowrap;letter-spacing:.02em;"
                                        onclick="return confirm('Confirm this booking?')">
                                        <i class="fas fa-check" style="font-size:.65rem;"></i> Confirm
                                    </button>
                                </form>
                            @elseif($booking->status === 'confirmed')
                                <form method="POST" action="{{ route('admin.bookings.status', $booking) }}" style="margin:0;">
                                    @csrf
                                    <input type="hidden" name="status" value="checked_in">
                                    <button type="submit" title="Check In Guest"
                                        style="display:inline-flex;align-items:center;gap:4px;height:30px;padding:0 10px;border:none;border-radius:6px;background:#10b981;color:#fff;font-size:.75rem;font-weight:600;cursor:pointer;white-space:nowrap;letter-spacing:.02em;"
                                        onclick="return confirm('Check in {{ addslashes($booking->user->name) }} — Room {{ $booking->room->room_number }}?')">
                                        <i class="fas fa-sign-in-alt" style="font-size:.65rem;"></i> Check In
                                    </button>
                                </form>
                            @elseif($booking->status === 'checked_in')
                                <form method="POST" action="{{ route('admin.bookings.status', $booking) }}" style="margin:0;">
                                    @csrf
                                    <input type="hidden" name="status" value="checked_out">
                                    <button type="submit" title="Check Out Guest"
                                        style="display:inline-flex;align-items:center;gap:4px;height:30px;padding:0 10px;border:none;border-radius:6px;background:#f59e0b;color:#fff;font-size:.75rem;font-weight:600;cursor:pointer;white-space:nowrap;letter-spacing:.02em;"
                                        onclick="return confirm('Check out {{ addslashes($booking->user->name) }} from Room {{ $booking->room->room_number }}?')">
                                        <i class="fas fa-sign-out-alt" style="font-size:.65rem;"></i> Check Out
                                    </button>
                                </form>
                            @endif
                        </div>

                        {{-- Row 2: Status dropdown + Delete --}}
                        <div style="display:flex;align-items:center;gap:5px;">

                            {{-- Full status dropdown --}}
                            <div class="dropdown">
                                <button
                                    title="Change Status"
                                    data-bs-toggle="dropdown"
                                    aria-expanded="false"
                                    style="display:inline-flex;align-items:center;gap:5px;height:30px;padding:0 10px;border:1px solid #d1d5db;border-radius:6px;background:#fff;color:#374151;font-size:.75rem;font-weight:500;cursor:pointer;white-space:nowrap;">
                                    <i class="fas fa-exchange-alt" style="font-size:.7rem;"></i> Status
                                    <i class="fas fa-chevron-down" style="font-size:.6rem;opacity:.6;"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow-sm" style="min-width:175px;font-size:.83rem;border-radius:10px;overflow:hidden;padding:4px 0;">
                                    <li><span class="dropdown-header" style="font-size:.68rem;font-weight:700;letter-spacing:.08em;color:#9ca3af;padding:6px 14px 4px;">CHANGE STATUS</span></li>
                                    @foreach([
                                        'pending'     => ['⏳', 'Pending',    '#f59e0b'],
                                        'confirmed'   => ['✅', 'Confirmed',  '#3b82f6'],
                                        'checked_in'  => ['🏨', 'Checked In', '#10b981'],
                                        'checked_out' => ['🚪', 'Checked Out','#6b7280'],
                                        'cancelled'   => ['❌', 'Cancelled',  '#ef4444'],
                                        'no_show'     => ['👻', 'No Show',    '#8b5cf6'],
                                    ] as $val => [$icon, $lbl, $color])
                                    <li>
                                        <form method="POST" action="{{ route('admin.bookings.status', $booking) }}" style="margin:0;">
                                            @csrf
                                            <input type="hidden" name="status" value="{{ $val }}">
                                            <button type="submit"
                                                style="width:100%;text-align:left;background:{{ $booking->status === $val ? 'rgba(0,0,0,.04)' : 'transparent' }};border:none;padding:7px 14px;cursor:pointer;font-size:.83rem;color:{{ $booking->status === $val ? $color : '#374151' }};font-weight:{{ $booking->status === $val ? '700' : '400' }};display:flex;align-items:center;gap:8px;"
                                                onclick="return confirm('Set status to {{ $lbl }}?')"
                                                onmouseover="this.style.background='rgba(0,0,0,.04)'"
                                                onmouseout="this.style.background='{{ $booking->status === $val ? 'rgba(0,0,0,.04)' : 'transparent' }}'">
                                                <span>{{ $icon }}</span>
                                                <span>{{ $lbl }}</span>
                                                @if($booking->status === $val)
                                                    <i class="fas fa-check ms-auto" style="font-size:.65rem;color:{{ $color }};"></i>
                                                @endif
                                            </button>
                                        </form>
                                    </li>
                                    @endforeach
                                </ul>
                            </div>

                            {{-- Delete --}}
                            <form method="POST" action="{{ route('admin.bookings.destroy', $booking) }}" style="margin:0;"
                                onsubmit="return confirm('Delete booking {{ $booking->booking_number }} permanently?')">
                                @csrf @method('DELETE')
                                <button type="submit"
                                    title="Delete Booking"
                                    style="display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;border-radius:6px;background:#fef2f2;color:#ef4444;border:1px solid #fecaca;cursor:pointer;font-size:.8rem;">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>

                        </div>
                    </td>

                </tr>
                @empty
                <tr><td colspan="10" class="text-center py-4 text-muted">No bookings found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-3">{{ $bookings->links() }}</div>
</div>
@endsection
