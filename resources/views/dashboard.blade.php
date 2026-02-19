@php
if (!session()->has('phone')) {
    header('Location: /login');
    exit;
}

$phone = session('phone');
$lastTwo = substr($phone, -2);
$initials = strtoupper(substr($phone, -2));

$totalBookings = $bookings->count();
$upcomingBookings = $bookings->whereIn('status', ['pending','awaiting-call'])->count();
$completedBookings = $bookings->whereIn('status', ['confirmed','completed'])->count();
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Dashboard – Drive Solutions</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:'Inter',sans-serif;background:#F8FAFC;color:#0F172A}
.topbar{background:#fff;border-bottom:1px solid #E2E8F0;padding:.75rem 1.5rem;display:flex;justify-content:space-between;align-items:center}
.topbar-left{display:flex;align-items:center;gap:1.5rem}
.logo{text-decoration:none;color:#0F172A;font-weight:800}
.nav-link{color:#475569;text-decoration:none;font-size:.85rem;font-weight:600}
.nav-link.active{color:#3B82F6}
.user-menu{position:relative}
.user-btn{display:flex;align-items:center;gap:.5rem;padding:.4rem .7rem;border:1px solid #E2E8F0;border-radius:10px;background:#fff;cursor:pointer;font-size:.82rem}
.user-avatar{width:28px;height:28px;border-radius:50%;background:linear-gradient(135deg,#3B82F6,#2563EB);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.75rem}
.dropdown{display:none;position:absolute;top:100%;right:0;background:#fff;border:1px solid #E2E8F0;border-radius:10px;min-width:180px;padding:.5rem}
.dropdown.show{display:block}
.dropdown-item{padding:.5rem .75rem;border-radius:7px;font-size:.8rem;color:#334155;text-decoration:none;display:block}
.dropdown-item:hover{background:#F1F5F9}
.main{max-width:1200px;margin:0 auto;padding:2rem 1.5rem}
.page-header{margin-bottom:2rem}
.page-header h1{font-size:1.75rem;font-weight:800;margin-bottom:.4rem}
.page-header p{font-size:.9rem;color:#475569}

/* STATS */
.stats-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:1rem;margin-bottom:2rem}
.stat-card{background:#fff;border:1px solid #E2E8F0;border-radius:14px;padding:1.25rem;cursor:pointer;display:flex;align-items:center;justify-content:space-between;transition:.2s}
.stat-card:hover{transform:translateY(-2px);box-shadow:0 3px 6px rgba(0,0,0,0.05);}
.stat-left{display:flex;flex-direction:column;gap:.25rem}
.stat-value{font-size:1.8rem;font-weight:800}
.stat-label{font-size:.78rem;color:#475569}
.stat-icon{width:32px;height:32px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1.2rem;color:#fff}

/* TABS */
.tabs{display:flex;gap:.5rem;border-bottom:2px solid #E2E8F0;margin-bottom:1.5rem}
.tab{padding:.6rem 1.1rem;background:none;border:none;font-size:.85rem;font-weight:600;color:#475569;cursor:pointer;border-bottom:2px solid transparent;margin-bottom:-2px;transition:.2s}
.tab.active{color:#3B82F6;border-bottom-color:#3B82F6}
.tab:hover{color:#0F172A}

/* BOOKINGS */
.bookings-list{display:flex;flex-direction:column;gap:.85rem;min-height:200px;transition:all .2s}
.booking-card{background:#fff;border:1px solid #E2E8F0;border-radius:14px;padding:1.25rem;transition:all .2s ease}
.booking-header{display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:.85rem}
.booking-title{font-size:1.05rem;font-weight:700}
.booking-id{font-size:.72rem;color:#94A3B8;font-family:monospace}
.booking-status{padding:.35rem .75rem;border-radius:100px;font-size:.72rem;font-weight:700}
.booking-status.confirmed{background:rgba(16,185,129,0.1);color:#10B981}
.booking-status.pending{background:rgba(245,158,11,0.1);color:#F59E0B}
.booking-status.awaiting-call{background:rgba(59,130,246,0.1);color:#3B82F6}
.booking-status.completed{background:rgba(99,102,241,0.1);color:#6366F1}
.booking-status.cancelled{background:rgba(239,68,68,0.1);color:#DC2626}

/* BOOKING DETAILS - vertical value under label */
.booking-details{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(140px,1fr));
    gap:0.75rem;
    margin-bottom:1rem;
}

.detail-item{
    display:flex;
    flex-direction:column;
    align-items:flex-start;
    gap:0.15rem;
}

.detail-item .label{
    font-size:0.75rem;
    font-weight:600;
    color:#94A3B8;
}

.detail-item .value{
    font-size:0.8rem;
    font-weight:600;
}

/* BOOKING ACTIONS */
.booking-actions{display:flex;gap:.65rem;flex-wrap:wrap}
.btn{padding:.5rem 1rem;border-radius:8px;font-size:.78rem;font-weight:600;cursor:pointer;border:none}
.btn-primary{background:#3B82F6;color:#fff}
.btn-secondary{background:#F1F5F9;border:1px solid #E2E8F0}
.btn-danger{background:rgba(239,68,68,0.1);color:#DC2626;border:1px solid rgba(239,68,68,0.2)}

.empty-state{text-align:center;padding:3rem 1.5rem;background:#fff;border:1px solid #E2E8F0;border-radius:14px}
.empty-state .icon{font-size:3rem;margin-bottom:.75rem;opacity:.4}
.hidden{display:none !important;}
</style>
</head>
<body>

<!-- TOPBAR -->
<div class="topbar">
  <div class="topbar-left">
    <a href="/" class="logo">🚗 Drive Solutions</a>
    <a href="/" class="nav-link">Search Vehicles</a>
    <a href="/dashboard" class="nav-link active">My Bookings</a>
  </div>
  <div class="user-menu">
    <button class="user-btn" onclick="toggleDropdown()">
      <div class="user-avatar">{{ $initials }}</div>
      <span>+91 ••{{ $lastTwo }}</span>
    </button>
    <div class="dropdown" id="dropdown">
    <a href="/profile" class="dropdown-item">👤 My Profile</a>
    <a href="/settings" class="dropdown-item">⚙️ Settings</a>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="dropdown-item" style="width:100%; text-align:left; background:none; border:none; cursor:pointer;">
            🚪 Logout
        </button>
    </form>
</div>
</div>
</div>

<!-- MAIN -->
<div class="main">
  <div class="page-header">
    <h1>My Dashboard</h1>
    <p>Manage your test drives and bookings</p>
  </div>

  <!-- STATS -->
  <div class="stats-grid">
    <div class="stat-card" onclick="filterBookings('all')">
      <div class="stat-left">
        <div class="stat-value">{{ $totalBookings }}</div>
        <div class="stat-label">Total Bookings</div>
      </div>
      <div class="stat-icon" style="background:rgba(59,130,246,0.1)">📅</div>
    </div>
    <div class="stat-card" onclick="filterBookings('upcoming')">
      <div class="stat-left">
        <div class="stat-value">{{ $upcomingBookings }}</div>
        <div class="stat-label">Upcoming</div>
      </div>
      <div class="stat-icon" style="background:rgba(59,130,246,0.1)">🚗</div>
    </div>
    <div class="stat-card" onclick="filterBookings('completed')">
      <div class="stat-left">
        <div class="stat-value">{{ $completedBookings }}</div>
        <div class="stat-label">Completed</div>
      </div>
      <div class="stat-icon" style="background:rgba(16,185,129,0.1)">✅</div>
    </div>
    <div class="stat-card" onclick="filterBookings('saved')">
      <div class="stat-left">
        <div class="stat-value">0</div>
        <div class="stat-label">Saved Vehicles</div>
      </div>
      <div class="stat-icon" style="background:rgba(245,158,11,0.1)">⭐</div>
    </div>
  </div>

  <!-- TABS -->
  <div class="tabs">
    <button class="tab active" onclick="filterBookings('all')">All Bookings</button>
    <button class="tab" onclick="filterBookings('upcoming')">Upcoming</button>
    <button class="tab" onclick="filterBookings('completed')">Completed</button>
    <button class="tab" onclick="filterBookings('saved')">Saved Vehicles</button>
  </div>

  <!-- BOOKINGS -->
  <div class="bookings-list" id="allList">
    @forelse($bookings as $booking)
    <div class="booking-card" data-status="{{ $booking->status }}">
      <div class="booking-header">
        <div>
          <div class="booking-title">{{ $booking->vehicle_name }}</div>
          <div class="booking-id">#DT-{{ $booking->id }}</div>
        </div>
        <div class="booking-status {{ $booking->status }}">
          {{ ucfirst(str_replace('-',' ',$booking->status)) }}
        </div>
      </div>

      <div class="booking-details">
        <div class="detail-item">
          <span class="label">📍 Dealer</span>
          <span class="value">{{ $booking->dealer_name ?? 'N/A' }}</span>
        </div>
        <div class="detail-item">
          <span class="label">📅 Date & Time</span>
          <span class="value">{{ \Carbon\Carbon::parse($booking->booking_date)->format('D, d M Y') }} at {{ $booking->booking_time }}</span>
        </div>
        <div class="detail-item">
          <span class="label">💰 Price Range</span>
          <span class="value">₹{{ $booking->price ?? 'N/A' }}</span>
        </div>

        {{-- Keep space for Confirmation Status --}}
        <div class="detail-item">
          @if(in_array($booking->status, ['pending','awaiting-call']))
          <span class="label" style="color:#3B82F6;">📞 Confirmation Status</span>
          <span class="value" style="color:#3B82F6;">{{ $booking->confirmation_status ?? 'Dealer will call within 24 hours' }}</span>
          @else
          <span class="label">&nbsp;</span>
          <span class="value">&nbsp;</span>
          @endif
        </div>
      </div>

      <div class="booking-actions">
        {{-- Upcoming rides --}}
        @if(in_array($booking->status, ['pending','awaiting-call']))
        <a href="/confirmation?id={{ $booking->id }}" class="btn btn-primary">View Details</a>
        <a href="/reschedule?id={{ $booking->id }}" class="btn btn-secondary">Reschedule</a>
        <form action="{{ route('booking.cancel') }}" method="POST" style="display:inline">
            @csrf
        <input type="hidden" name="booking_id" value="{{ $booking->id }}">
        <button type="submit" class="btn btn-danger">Cancel</button>
        </form>
        @endif

        {{-- Cancelled rides --}}
        @if($booking->status=='cancelled')
        <a href="/book-again?id={{ $booking->id }}" class="btn btn-primary">🔄 Book Again</a>
        <a href="/download?id={{ $booking->id }}" class="btn btn-secondary">📄 Download Details</a>
        <a href="/report?id={{ $booking->id }}" class="btn btn-danger">⚠️ Report Issue</a>
        @endif
      </div>
    </div>
    @empty
    <div class="empty-state">
      <div class="icon">📄</div>
      <h3>No Bookings Found</h3>
    </div>
    @endforelse
  </div>
</div>

<script>
function toggleDropdown(){
  document.getElementById('dropdown').classList.toggle('show');
}
document.addEventListener('click',function(e){
  if(!e.target.closest('.user-menu')){
    document.getElementById('dropdown').classList.remove('show');
  }
});

function filterBookings(tab){
  document.querySelectorAll('.tab').forEach(t=>t.classList.remove('active'));
  document.querySelectorAll('.tab').forEach(t=>{
    if((tab==='all' && t.textContent==='All Bookings')||
       (tab==='upcoming' && t.textContent==='Upcoming')||
       (tab==='completed' && t.textContent==='Completed')||
       (tab==='saved' && t.textContent==='Saved Vehicles')) t.classList.add('active');
  });

  document.querySelectorAll('#allList .booking-card').forEach(card=>{
    const status = card.getAttribute('data-status');
    if(tab==='all'){ card.classList.remove('hidden'); }
    else if(tab==='upcoming'){ card.classList.toggle('hidden', !(status==='pending'||status==='awaiting-call')); }
    else if(tab==='completed'){ card.classList.toggle('hidden', !(status==='confirmed'||status==='completed')); }
    else{ card.classList.add('hidden'); }
  });
}
</script>
</body>
</html>
