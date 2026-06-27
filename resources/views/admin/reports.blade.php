@extends('layouts.admin')
@section('title','Reports')
@section('page-title','Reports & Analytics')
@section('breadcrumb')<li class="breadcrumb-item active">Reports</li>@endsection
@section('content')
<div class="d-flex gap-2 mb-4">
  @foreach(['today'=>'Today','week'=>'This Week','month'=>'This Month','year'=>'This Year'] as $k=>$v)
  <a href="{{ route('admin.reports',['period'=>$k]) }}" class="btn-action {{ $period===$k?'btn-action-approve':'btn-action-view' }}" style="font-size:.85rem;">{{ $v }}</a>
  @endforeach
</div>

<div class="row g-4 mb-4">
  @php
    $totalBookings=$bookings->count();
    $confirmedBookings=$bookings->where('status','confirmed')->count();
    $cancelledBookings=$bookings->where('status','cancelled')->count();
    $avgBookingValue=$totalBookings>0?$bookings->avg('total_amount'):0;
  @endphp
  @foreach([['Total Revenue','₹'.number_format($revenue),'fa-rupee-sign','gold'],['Total Bookings',$totalBookings,'fa-calendar-check','red'],['Confirmed',$confirmedBookings,'fa-check-circle','green'],['Avg Booking','₹'.number_format($avgBookingValue),'fa-chart-line','blue']] as $w)
  <div class="col-xl-3 col-md-6"><div class="stat-widget {{$w[3]}}"><div class="stat-widget-icon"><i class="fas {{$w[2]}}"></i></div><div class="stat-widget-value">{{$w[1]}}</div><div class="stat-widget-label">{{$w[0]}}</div></div></div>
  @endforeach
</div>

<div class="row g-4">
  <div class="col-xl-7">
    <div class="admin-table-card">
      <div class="admin-table-header"><h6 class="admin-table-title"><i class="fas fa-trophy me-2" style="color:var(--gold-dark);"></i>Most Booked Rooms</h6></div>
      <div class="table-responsive">
        <table class="admin-table">
          <thead><tr><th>#</th><th>Room</th><th>Type</th><th>Bookings</th><th>Popularity</th></tr></thead>
          <tbody>
            @forelse($mostBookedRooms as $i=>$r)
            <tr>
              <td><strong style="color:var(--gold-dark);">{{ $i+1 }}</strong></td>
              <td><strong>Room {{ $r->room_number }}</strong></td>
              <td>{{ $r->roomType->name ?? '-' }}</td>
              <td><span style="background:rgba(139,26,26,.1);color:var(--red-dark);padding:3px 10px;border-radius:12px;font-weight:700;font-size:.82rem;">{{ $r->bookings_count }}</span></td>
              <td>
                <div style="background:var(--cream-bg);border-radius:20px;height:8px;overflow:hidden;">
                  <div style="height:100%;background:linear-gradient(90deg,var(--red-primary),var(--red-light));border-radius:20px;width:{{ $mostBookedRooms->first()->bookings_count>0?round($r->bookings_count/$mostBookedRooms->first()->bookings_count*100):0 }}%;"></div>
                </div>
              </td>
            </tr>
            @empty
            <tr><td colspan="5" class="text-center py-3 text-muted">No data available</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <div class="col-xl-5">
    <div class="admin-table-card">
      <div class="admin-table-header"><h6 class="admin-table-title"><i class="fas fa-chart-pie me-2" style="color:var(--red-primary);"></i>Booking Status Breakdown</h6></div>
      <div style="padding:20px;">
        @php
          $statusCounts=$bookings->groupBy('status')->map->count();
          $colors=['confirmed'=>'#2ecc71','pending'=>'#f1c40f','cancelled'=>'#e74c3c','checked_in'=>'#3498db','checked_out'=>'#95a5a6','no_show'=>'#34495e'];
        @endphp
        @foreach($statusCounts as $status=>$count)
        <div style="margin-bottom:14px;">
          <div style="display:flex;justify-content:space-between;font-size:.85rem;margin-bottom:5px;">
            <span style="font-weight:600;">{{ ucfirst(str_replace('_',' ',$status)) }}</span>
            <span style="font-weight:700;color:{{ $colors[$status]??'#aaa' }};">{{ $count }}</span>
          </div>
          <div style="background:var(--cream-bg);border-radius:20px;height:8px;overflow:hidden;">
            <div style="height:100%;background:{{ $colors[$status]??'#aaa' }};border-radius:20px;width:{{ $totalBookings>0?round($count/$totalBookings*100):0 }}%;transition:width .6s ease;"></div>
          </div>
        </div>
        @endforeach
      </div>
    </div>
  </div>
</div>
@endsection
