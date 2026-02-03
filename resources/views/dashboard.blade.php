<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Dashboard – Drive Solutions</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
*{margin:0;padding:0;box-sizing:border-box}
:root{
  --blue:#3B82F6;--blue-dark:#2563EB;--navy:#0F172A;--green:#10B981;--amber:#F59E0B;
  --gray-900:#0F172A;--gray-700:#334155;--gray-600:#475569;--gray-400:#94A3B8;--gray-200:#E2E8F0;--gray-100:#F1F5F9;
}
body{font-family:'Inter',sans-serif;background:#F8FAFC;color:var(--gray-900);margin:0}

/* ─── TOPBAR ─── */
.topbar{background:#fff;border-bottom:1px solid var(--gray-200);padding:.75rem 1.5rem;display:flex;justify-content:space-between;align-items:center;position:sticky;top:0;z-index:100}
.topbar-left{display:flex;align-items:center;gap:1.5rem}
.logo{display:flex;align-items:center;gap:.45rem;text-decoration:none;color:var(--gray-900);font-weight:800;font-size:1rem}
.logo-icon{width:32px;height:32px;background:linear-gradient(135deg,var(--blue),var(--blue-dark));border-radius:8px;display:flex;align-items:center;justify-content:center}
.nav-link{color:var(--gray-600);text-decoration:none;font-size:.85rem;font-weight:600;transition:.2s}
.nav-link:hover{color:var(--blue)}
.nav-link.active{color:var(--blue)}

.topbar-right{display:flex;align-items:center;gap:1rem}
.user-menu{position:relative}
.user-btn{display:flex;align-items:center;gap:.5rem;padding:.4rem .7rem;border:1px solid var(--gray-200);border-radius:10px;background:#fff;cursor:pointer;font-family:inherit;font-size:.82rem;color:var(--gray-700);transition:.2s}
.user-btn:hover{border-color:var(--gray-300)}
.user-avatar{width:28px;height:28px;border-radius:50%;background:linear-gradient(135deg,var(--blue),var(--blue-dark));color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.75rem}

.dropdown{display:none;position:absolute;top:calc(100% + .5rem);right:0;background:#fff;border:1px solid var(--gray-200);border-radius:10px;box-shadow:0 8px 24px rgba(0,0,0,0.1);min-width:180px;padding:.5rem;z-index:200}
.dropdown.show{display:block}
.dropdown-item{padding:.5rem .75rem;border-radius:7px;font-size:.8rem;color:var(--gray-700);text-decoration:none;display:block;transition:.2s}
.dropdown-item:hover{background:var(--gray-100)}
.dropdown-divider{height:1px;background:var(--gray-200);margin:.4rem 0}

/* ─── MAIN ─── */
.main{max-width:1200px;margin:0 auto;padding:2rem 1.5rem}

/* header */
.page-header{margin-bottom:2rem}
.page-header h1{font-size:1.75rem;font-weight:800;margin-bottom:.4rem}
.page-header p{font-size:.9rem;color:var(--gray-600)}

/* stats */
.stats-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:1rem;margin-bottom:2rem}
.stat-card{background:#fff;border:1px solid var(--gray-200);border-radius:14px;padding:1.25rem;transition:.2s;cursor:pointer}
.stat-card:hover{border-color:var(--blue);box-shadow:0 4px 12px rgba(59,130,246,0.08);transform:translateY(-2px)}
.stat-header{display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:.75rem}
.stat-icon{width:42px;height:42px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1.2rem}
.stat-value{font-size:1.8rem;font-weight:800;color:var(--gray-900);margin-bottom:.15rem}
.stat-label{font-size:.78rem;color:var(--gray-600)}

/* tabs */
.tabs{display:flex;gap:.5rem;border-bottom:2px solid var(--gray-200);margin-bottom:1.5rem}
.tab{padding:.6rem 1.1rem;background:none;border:none;font-size:.85rem;font-weight:600;color:var(--gray-600);cursor:pointer;font-family:inherit;border-bottom:2px solid transparent;margin-bottom:-2px;transition:.2s}
.tab.active{color:var(--blue);border-bottom-color:var(--blue)}
.tab:hover{color:var(--gray-900)}

/* bookings list */
.bookings-list{display:flex;flex-direction:column;gap:.85rem}
.booking-card{background:#fff;border:1px solid var(--gray-200);border-radius:14px;padding:1.25rem;transition:.2s}
.booking-card:hover{border-color:var(--blue);box-shadow:0 4px 12px rgba(59,130,246,0.08)}

.booking-header{display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:.85rem;flex-wrap:wrap;gap:.5rem}
.booking-title{font-size:1.05rem;font-weight:700;color:var(--gray-900);margin-bottom:.2rem}
.booking-id{font-size:.72rem;color:var(--gray-400);font-family:monospace}
.booking-status{padding:.35rem .75rem;border-radius:100px;font-size:.72rem;font-weight:700;white-space:nowrap}
.booking-status.confirmed{background:rgba(16,185,129,0.1);color:var(--green)}
.booking-status.pending{background:rgba(245,158,11,0.1);color:var(--amber)}
.booking-status.completed{background:rgba(99,102,241,0.1);color:#6366F1}
.booking-status.awaiting-call{background:rgba(59,130,246,0.1);color:var(--blue);display:flex;align-items:center;gap:.35rem}
.booking-status.cancelled{background:rgba(239,68,68,0.1);color:#DC2626}
.booking-status.missed{background:rgba(245,158,11,0.1);color:var(--amber);display:flex;align-items:center;gap:.35rem}

/* complaint/issue buttons */
.btn-issue{background:rgba(239,68,68,0.05);color:#DC2626;border:1.5px solid rgba(239,68,68,0.2)}
.btn-issue:hover{background:rgba(239,68,68,0.1);border-color:rgba(239,68,68,0.3)}

.booking-details{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:.75rem;margin-bottom:1rem}
.detail-item{display:flex;align-items:flex-start;gap:.5rem}
.detail-item .icon{color:var(--gray-400);margin-top:.05rem}
.detail-item .text{font-size:.8rem}
.detail-item .text .label{color:var(--gray-400);display:block;font-size:.7rem;margin-bottom:.05rem}
.detail-item .text .value{color:var(--gray-900);font-weight:600}

.booking-actions{display:flex;gap:.65rem;flex-wrap:wrap}
.btn{padding:.5rem 1rem;border-radius:8px;font-size:.78rem;font-weight:600;cursor:pointer;font-family:inherit;border:none;transition:.2s;display:inline-flex;align-items:center;gap:.35rem}
.btn-primary{background:var(--blue);color:#fff}
.btn-primary:hover{background:var(--blue-dark)}
.btn-secondary{background:var(--gray-100);color:var(--gray-700);border:1px solid var(--gray-200)}
.btn-secondary:hover{background:var(--gray-200)}
.btn-danger{background:rgba(239,68,68,0.1);color:#DC2626;border:1px solid rgba(239,68,68,0.2)}
.btn-danger:hover{background:rgba(239,68,68,0.15)}

/* empty state */
.empty-state{text-align:center;padding:3rem 1.5rem;background:#fff;border:1px solid var(--gray-200);border-radius:14px}
.empty-state .icon{font-size:3rem;margin-bottom:.75rem;opacity:.4}
.empty-state h3{font-size:1.1rem;font-weight:700;margin-bottom:.4rem}
.empty-state p{font-size:.85rem;color:var(--gray-600);margin-bottom:1.25rem}

@media(max-width:768px){
  .topbar-left .nav-link{display:none}
  .stats-grid{grid-template-columns:1fr}
  .booking-details{grid-template-columns:1fr}
}
</style>
</head>
<body>

<!-- TOPBAR -->
<div class="topbar">
  <div class="topbar-left">
    <!-- <a href="index.html" class="logo"> -->
      <a href="/" class="logo">
      <div class="logo-icon">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <path d="M12 2L2 7v10c0 5.55 4.45 10 10 10s10-4.45 10-10V7L12 2z" fill="#fff" fill-opacity="0.15"/>
          <path d="M12 8v8M8 12h8"/>
        </svg>
      </div>
      <span>Drive Solutions</span>
    </a>
    <!-- <a href="index.html" class="nav-link">Search Vehicles</a>
    <a href="dashboard.html" class="nav-link active">My Bookings</a> -->
    <a href="/" class="nav-link">Search Vehicles</a>
    <a href="/dashboard" class="nav-link active">My Bookings</a>
  </div>
  
  <div class="topbar-right">
    <div class="user-menu">
      <button class="user-btn" onclick="toggleDropdown()">
        <div class="user-avatar" id="userAvatar">RS</div>
        <span id="userName">Rahul Sharma</span>
      </button>
      <div class="dropdown" id="userDropdown">
        <a href="#" class="dropdown-item" onclick="viewProfile(); return false;">👤 My Profile</a>
        <a href="#" class="dropdown-item" onclick="viewSettings(); return false;">⚙️ Settings</a>
        <div class="dropdown-divider"></div>
        <a href="#" class="dropdown-item" onclick="logout(); return false;">🚪 Logout</a>
      </div>
    </div>
  </div>
</div>

<!-- MAIN -->
<div class="main">
  <!-- Page Header -->
  <div class="page-header">
    <h1>My Dashboard</h1>
    <p>Manage your test drives and bookings</p>
  </div>

  <!-- Stats -->
  <div class="stats-grid">
    <div class="stat-card" onclick="showAllBookings()">
      <div class="stat-header">
        <div>
          <div class="stat-value" id="totalBookings">3</div>
          <div class="stat-label">Total Bookings</div>
        </div>
        <div class="stat-icon" style="background:rgba(59,130,246,0.1)">📅</div>
      </div>
    </div>
    
    <div class="stat-card" onclick="showTab('upcoming')">
      <div class="stat-header">
        <div>
          <div class="stat-value" id="upcomingBookings">1</div>
          <div class="stat-label">Upcoming</div>
        </div>
        <div class="stat-icon" style="background:rgba(16,185,129,0.1)">🚗</div>
      </div>
    </div>
    
    <div class="stat-card" onclick="showTab('completed')">
      <div class="stat-header">
        <div>
          <div class="stat-value" id="completedBookings">2</div>
          <div class="stat-label">Completed</div>
        </div>
        <div class="stat-icon" style="background:rgba(99,102,241,0.1)">✅</div>
      </div>
    </div>
    
    <div class="stat-card" onclick="showTab('saved')">
      <div class="stat-header">
        <div>
          <div class="stat-value" id="savedVehicles">0</div>
          <div class="stat-label">Saved Vehicles</div>
        </div>
        <div class="stat-icon" style="background:rgba(245,158,11,0.1)">⭐</div>
      </div>
    </div>
  </div>

  <!-- Tabs -->
  <div class="tabs">
    <button class="tab" onclick="showTab('all')">All Bookings</button>
    <button class="tab active" onclick="showTab('upcoming')">Upcoming</button>
    <button class="tab" onclick="showTab('completed')">Completed</button>
    <button class="tab" onclick="showTab('saved')">Saved Vehicles</button>
  </div>

  <!-- All Bookings -->
  <div class="bookings-list" id="allList" style="display:none">
    <div class="booking-card">
      <div class="booking-header">
        <div>
          <div class="booking-title">Tata Safari</div>
          <div class="booking-id">#DT-20260208-4821</div>
        </div>
        <div class="booking-status awaiting-call">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
          Awaiting Call Confirmation
        </div>
      </div>
      
      <div class="booking-details">
        <div class="detail-item">
          <div class="icon">📍</div>
          <div class="text">
            <span class="label">Dealer</span>
            <span class="value">AutoMax Motors, Andheri</span>
          </div>
        </div>
        <div class="detail-item">
          <div class="icon">📅</div>
          <div class="text">
            <span class="label">Date & Time</span>
            <span class="value">Sat, 8 Feb 2026 at 2:00 PM</span>
          </div>
        </div>
        <div class="detail-item">
          <div class="icon">💰</div>
          <div class="text">
            <span class="label">Price Range</span>
            <span class="value">₹15-18 Lakhs</span>
          </div>
        </div>
        <div class="detail-item">
          <div class="icon">📞</div>
          <div class="text">
            <span class="label">Confirmation Status</span>
            <span class="value" style="color:var(--blue)">Dealer will call within 24 hours</span>
          </div>
        </div>
      </div>
      
      <div class="booking-actions">
        <button class="btn btn-primary" onclick="viewDetails('DT-20260208-4821')">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>
          View Details
        </button>
        <button class="btn btn-secondary" onclick="reschedule('DT-20260208-4821')">
          📅 Reschedule
        </button>
        <button class="btn btn-danger" onclick="cancelBooking('DT-20260208-4821')">
          ❌ Cancel
        </button>
      </div>
    </div>

    <div class="booking-card">
      <div class="booking-header">
        <div>
          <div class="booking-title">Mahindra XUV700</div>
          <div class="booking-id">#DT-20260125-3912</div>
        </div>
        <div class="booking-status completed">Completed</div>
      </div>
      
      <div class="booking-details">
        <div class="detail-item">
          <div class="icon">📍</div>
          <div class="text">
            <span class="label">Dealer</span>
            <span class="value">Elite Motors, Mumbai</span>
          </div>
        </div>
        <div class="detail-item">
          <div class="icon">📅</div>
          <div class="text">
            <span class="label">Date & Time</span>
            <span class="value">Thu, 25 Jan 2026 at 11:00 AM</span>
          </div>
        </div>
      </div>
      
      <div class="booking-actions">
        <button class="btn btn-secondary" onclick="bookAgain('Mahindra XUV700')">
          🔄 Book Again
        </button>
        <button class="btn btn-secondary" onclick="downloadInvoice('DT-20260125-3912')">
          📄 Download Details
        </button>
        <button class="btn btn-issue" onclick="reportIssue('DT-20260125-3912')">
          ⚠️ Report Issue
        </button>
      </div>
    </div>

    <div class="booking-card">
      <div class="booking-header">
        <div>
          <div class="booking-title">Hyundai Creta</div>
          <div class="booking-id">#DT-20260115-2801</div>
        </div>
        <div class="booking-status completed">Completed</div>
      </div>
      
      <div class="booking-details">
        <div class="detail-item">
          <div class="icon">📍</div>
          <div class="text">
            <span class="label">Dealer</span>
            <span class="value">Prestige Hyundai, Powai</span>
          </div>
        </div>
        <div class="detail-item">
          <div class="icon">📅</div>
          <div class="text">
            <span class="label">Date & Time</span>
            <span class="value">Mon, 15 Jan 2026 at 3:30 PM</span>
          </div>
        </div>
      </div>
      
      <div class="booking-actions">
        <button class="btn btn-secondary" onclick="bookAgain('Hyundai Creta')">
          🔄 Book Again
        </button>
        <button class="btn btn-issue" onclick="reportIssue('DT-20260115-2801')">
          ⚠️ Report Issue
        </button>
      </div>
    </div>

    <!-- Missed Test Drive Example -->
    <div class="booking-card" style="border-color:rgba(245,158,11,0.3)">
      <div class="booking-header">
        <div>
          <div class="booking-title">Maruti Suzuki Ertiga</div>
          <div class="booking-id">#DT-20260128-5623</div>
        </div>
        <div class="booking-status missed">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/>
          </svg>
          Missed
        </div>
      </div>
      
      <div class="booking-details">
        <div class="detail-item">
          <div class="icon">📍</div>
          <div class="text">
            <span class="label">Dealer</span>
            <span class="value">Metro Motors, Bandra</span>
          </div>
        </div>
        <div class="detail-item">
          <div class="icon">📅</div>
          <div class="text">
            <span class="label">Scheduled Date</span>
            <span class="value">Mon, 28 Jan 2026 at 4:00 PM</span>
          </div>
        </div>
        <div class="detail-item">
          <div class="icon">⚠️</div>
          <div class="text">
            <span class="label">Status</span>
            <span class="value" style="color:var(--amber)">You missed this appointment</span>
          </div>
        </div>
      </div>
      
      <div class="booking-actions">
        <button class="btn btn-primary" onclick="reschedule('DT-20260128-5623')">
          📅 Reschedule Appointment
        </button>
        <button class="btn btn-secondary" onclick="bookAgain('Maruti Suzuki Ertiga')">
          🔄 Book Again
        </button>
        <button class="btn btn-danger" onclick="cancelBooking('DT-20260128-5623')">
          ❌ Close Booking
        </button>
      </div>
    </div>
  </div>

  <!-- Upcoming Bookings -->
  <div class="bookings-list" id="upcomingList">
    <div class="booking-card">
      <div class="booking-header">
        <div>
          <div class="booking-title">Tata Safari</div>
          <div class="booking-id">#DT-20260208-4821</div>
        </div>
        <div class="booking-status awaiting-call">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
          </svg>
          Awaiting Call Confirmation
        </div>
      </div>
      
      <div class="booking-details">
        <div class="detail-item">
          <div class="icon">📍</div>
          <div class="text">
            <span class="label">Dealer</span>
            <span class="value">AutoMax Motors, Andheri</span>
          </div>
        </div>
        <div class="detail-item">
          <div class="icon">📅</div>
          <div class="text">
            <span class="label">Requested Date & Time</span>
            <span class="value">Sat, 8 Feb 2026 at 2:00 PM</span>
          </div>
        </div>
        <div class="detail-item">
          <div class="icon">📞</div>
          <div class="text">
            <span class="label">Confirmation Status</span>
            <span class="value" style="color:var(--blue);font-weight:600">Dealer will call within 24 hours</span>
          </div>
        </div>
        <div class="detail-item">
          <div class="icon">💰</div>
          <div class="text">
            <span class="label">Price Range</span>
            <span class="value">₹15-18 Lakhs</span>
          </div>
        </div>
      </div>
      
      <div class="booking-actions">
        <button class="btn btn-primary" onclick="viewDetails('DT-20260208-4821')">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>
          View Details
        </button>
        <button class="btn btn-secondary" onclick="reschedule('DT-20260208-4821')">
          📅 Reschedule
        </button>
        <button class="btn btn-danger" onclick="cancelBooking('DT-20260208-4821')">
          ❌ Cancel
        </button>
      </div>
    </div>
  </div>

  <!-- Completed Bookings (Hidden by default) -->
  <div class="bookings-list" id="completedList" style="display:none">
    <div class="booking-card">
      <div class="booking-header">
        <div>
          <div class="booking-title">Mahindra XUV700</div>
          <div class="booking-id">#DT-20260125-3912</div>
        </div>
        <div class="booking-status completed">Completed</div>
      </div>
      
      <div class="booking-details">
        <div class="detail-item">
          <div class="icon">📍</div>
          <div class="text">
            <span class="label">Dealer</span>
            <span class="value">Elite Motors, Mumbai</span>
          </div>
        </div>
        <div class="detail-item">
          <div class="icon">📅</div>
          <div class="text">
            <span class="label">Date & Time</span>
            <span class="value">Thu, 25 Jan 2026 at 11:00 AM</span>
          </div>
        </div>
      </div>
      
      <div class="booking-actions">
        <button class="btn btn-secondary" onclick="bookAgain('Mahindra XUV700')">
          🔄 Book Again
        </button>
        <button class="btn btn-secondary" onclick="downloadInvoice('DT-20260125-3912')">
          📄 Download Details
        </button>
        <button class="btn btn-issue" onclick="reportIssue('DT-20260125-3912')">
          ⚠️ Report Issue
        </button>
      </div>
    </div>

    <div class="booking-card">
      <div class="booking-header">
        <div>
          <div class="booking-title">Hyundai Creta</div>
          <div class="booking-id">#DT-20260115-2801</div>
        </div>
        <div class="booking-status completed">Completed</div>
      </div>
      
      <div class="booking-details">
        <div class="detail-item">
          <div class="icon">📍</div>
          <div class="text">
            <span class="label">Dealer</span>
            <span class="value">Prestige Hyundai, Powai</span>
          </div>
        </div>
        <div class="detail-item">
          <div class="icon">📅</div>
          <div class="text">
            <span class="label">Date & Time</span>
            <span class="value">Mon, 15 Jan 2026 at 3:30 PM</span>
          </div>
        </div>
      </div>
      
      <div class="booking-actions">
        <button class="btn btn-secondary" onclick="bookAgain('Hyundai Creta')">
          🔄 Book Again
        </button>
        <button class="btn btn-issue" onclick="reportIssue('DT-20260115-2801')">
          ⚠️ Report Issue
        </button>
      </div>
    </div>

    <!-- Missed Test Drive Example -->
    <div class="booking-card" style="border-color:rgba(245,158,11,0.3)">
      <div class="booking-header">
        <div>
          <div class="booking-title">Maruti Suzuki Ertiga</div>
          <div class="booking-id">#DT-20260128-5623</div>
        </div>
        <div class="booking-status missed">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/>
          </svg>
          Missed
        </div>
      </div>
      
      <div class="booking-details">
        <div class="detail-item">
          <div class="icon">📍</div>
          <div class="text">
            <span class="label">Dealer</span>
            <span class="value">Metro Motors, Bandra</span>
          </div>
        </div>
        <div class="detail-item">
          <div class="icon">📅</div>
          <div class="text">
            <span class="label">Scheduled Date</span>
            <span class="value">Mon, 28 Jan 2026 at 4:00 PM</span>
          </div>
        </div>
        <div class="detail-item">
          <div class="icon">⚠️</div>
          <div class="text">
            <span class="label">Status</span>
            <span class="value" style="color:var(--amber)">You missed this appointment</span>
          </div>
        </div>
      </div>
      
      <div class="booking-actions">
        <button class="btn btn-primary" onclick="reschedule('DT-20260128-5623')">
          📅 Reschedule Appointment
        </button>
        <button class="btn btn-secondary" onclick="bookAgain('Maruti Suzuki Ertiga')">
          🔄 Book Again
        </button>
        <button class="btn btn-danger" onclick="cancelBooking('DT-20260128-5623')">
          ❌ Close Booking
        </button>
      </div>
    </div>
  </div>

  <!-- Saved Vehicles (Hidden by default) -->
  <div class="bookings-list" id="savedList" style="display:none">
    <div class="empty-state">
      <div class="icon">⭐</div>
      <h3>No Saved Vehicles</h3>
      <p>Save vehicles while browsing to quickly access them later</p>
      <!-- <button class="btn btn-primary" onclick="window.location.href='index.html'"> -->
            <button class="btn btn-primary" onclick="window.location.href='/'">

        🔍 Search Vehicles
      </button>
    </div>
  </div>
</div>

<script>
// Load user data
window.onload = function() {
  const user = JSON.parse(localStorage.getItem('user') || '{}');
  
  if (!user.loggedIn) {
    // Redirect to login if not logged in
    window.location.href = 'login.html';
    return;
  }
  
  // Set user name and avatar
  document.getElementById('userName').textContent = user.name || 'User';
  const initials = (user.name || 'U').split(' ').map(n => n[0]).join('').toUpperCase().substring(0, 2);
  document.getElementById('userAvatar').textContent = initials;
};

// Toggle user dropdown
function toggleDropdown() {
  document.getElementById('userDropdown').classList.toggle('show');
}

// Close dropdown when clicking outside
document.addEventListener('click', function(e) {
  if (!e.target.closest('.user-menu')) {
    document.getElementById('userDropdown').classList.remove('show');
  }
});

// Show tab
function showTab(tab) {
  // Update tab buttons
  document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
  document.querySelectorAll('.tab').forEach(t => {
    if ((tab === 'all' && t.textContent === 'All Bookings') ||
        (tab === 'upcoming' && t.textContent === 'Upcoming') ||
        (tab === 'completed' && t.textContent === 'Completed') ||
        (tab === 'saved' && t.textContent === 'Saved Vehicles')) {
      t.classList.add('active');
    }
  });
  
  // Show/hide lists
  document.getElementById('allList').style.display = tab === 'all' ? 'flex' : 'none';
  document.getElementById('upcomingList').style.display = tab === 'upcoming' ? 'flex' : 'none';
  document.getElementById('completedList').style.display = tab === 'completed' ? 'flex' : 'none';
  document.getElementById('savedList').style.display = tab === 'saved' ? 'flex' : 'none';
}

// Show all bookings
function showAllBookings() {
  showTab('all');
}

// Actions
// function viewDetails(bookingId) {
//   window.location.href = 'confirmation.html?id=' + bookingId;
// }

function viewDetails(bookingId) {
  window.location.href = '/confirmation?id=' + bookingId;
}


function reschedule(bookingId) {
  // window.location.href = 'reschedule.html?id=' + bookingId;
  window.location.href = '/reschedule?id=' + bookingId;
}

function cancelBooking(bookingId) {
  if (confirm('Are you sure you want to cancel this booking? This action cannot be undone.')) {
    alert('Booking ' + bookingId + ' has been cancelled.');
    // In real app: API call to cancel + remove from list
  }
}

function bookAgain(vehicle) {
  if (confirm('Book another test drive for ' + vehicle + '?')) {
    // window.location.href = 'index.html?q=' + encodeURIComponent(vehicle);
    window.location.href = '/?q=' + encodeURIComponent(vehicle);
  }
}

function downloadInvoice(bookingId) {
  alert('Downloading booking details for ' + bookingId);
  // In real app: Generate and download PDF
}

function viewProfile() {
  // window.location.href = 'profile.html';
  window.location.href = '/profile';
}

function viewSettings() {
  // window.location.href = 'settings.html';
  window.location.href = '/settings';
}

function logout() {
  if (confirm('Are you sure you want to logout?')) {
    localStorage.removeItem('user');
    // window.location.href = 'login.html';
    window.location.href = '/login';

  }
}

// Report Issue / Complaint - Redirect to complaint page
function reportIssue(bookingId) {
  // window.location.href = 'complaint.html?id=' + bookingId;
  window.location.href = '/complaint?id=' + bookingId;
}
</script>
</body>
</html>
