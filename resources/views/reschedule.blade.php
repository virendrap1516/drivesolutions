<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reschedule Test Drive – Drive Solutions</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
*{margin:0;padding:0;box-sizing:border-box}
:root{
  --blue:#3B82F6;--blue-dark:#2563EB;--navy:#0F172A;--green:#10B981;
  --gray-900:#0F172A;--gray-700:#334155;--gray-600:#475569;--gray-400:#94A3B8;--gray-200:#E2E8F0;--gray-100:#F1F5F9;
}
body{font-family:'Inter',sans-serif;background:#F8FAFC;color:var(--gray-900);margin:0}

/* ─── TOPBAR ─── */
.topbar{background:#fff;border-bottom:1px solid var(--gray-200);padding:.75rem 1.5rem;display:flex;justify-content:space-between;align-items:center;position:sticky;top:0;z-index:100}
.topbar-left{display:flex;align-items:center;gap:1.5rem}
.logo{display:flex;align-items:center;gap:.45rem;text-decoration:none;color:var(--gray-900);font-weight:800;font-size:1rem}
.logo-icon{width:32px;height:32px;background:linear-gradient(135deg,var(--blue),var(--blue-dark));border-radius:8px;display:flex;align-items:center;justify-content:center}
.back-btn{display:flex;align-items:center;gap:.4rem;padding:.45rem .85rem;border:1px solid var(--gray-200);border-radius:8px;background:#fff;color:var(--gray-700);font-size:.82rem;font-weight:600;cursor:pointer;font-family:inherit;transition:.2s;text-decoration:none}
.back-btn:hover{border-color:var(--gray-300);background:var(--gray-50)}

/* ─── MAIN ─── */
.main{max-width:800px;margin:0 auto;padding:2rem 1.5rem}
.page-header{margin-bottom:2rem}
.page-header h1{font-size:1.75rem;font-weight:800;margin-bottom:.4rem}
.page-header p{font-size:.9rem;color:var(--gray-600)}

/* current booking */
.current-booking{background:#fff;border:1px solid var(--gray-200);border-radius:14px;padding:1.5rem;margin-bottom:2rem}
.current-booking h3{font-size:.85rem;font-weight:700;color:var(--gray-400);text-transform:uppercase;letter-spacing:.06em;margin-bottom:1rem}
.booking-info{display:flex;align-items:flex-start;gap:1rem;margin-bottom:1rem}
.car-icon{width:60px;height:60px;background:var(--gray-100);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.8rem}
.booking-details h2{font-size:1.15rem;font-weight:700;margin-bottom:.3rem}
.booking-details .dealer{color:var(--gray-600);font-size:.85rem;margin-bottom:.15rem}
.booking-details .datetime{color:var(--blue);font-size:.85rem;font-weight:600}
.booking-id{font-size:.72rem;color:var(--gray-400);font-family:monospace;margin-top:.5rem}

/* form section */
.section{background:#fff;border:1px solid var(--gray-200);border-radius:14px;padding:1.75rem;margin-bottom:1.5rem}
.section h3{font-size:1.05rem;font-weight:700;margin-bottom:1.25rem}

/* calendar */
.calendar-grid{display:grid;grid-template-columns:repeat(7,1fr);gap:.5rem;margin-bottom:1.5rem}
.calendar-header{display:grid;grid-template-columns:repeat(7,1fr);gap:.5rem;margin-bottom:.75rem}
.calendar-header div{text-align:center;font-size:.75rem;font-weight:600;color:var(--gray-600);padding:.4rem 0}
.day{aspect-ratio:1;display:flex;align-items:center;justify-content:center;border-radius:10px;font-size:.85rem;font-weight:600;cursor:pointer;border:1.5px solid transparent;transition:.2s}
.day:not(.disabled):hover{background:var(--gray-100);border-color:var(--gray-200)}
.day.selected{background:var(--blue);color:#fff;border-color:var(--blue)}
.day.disabled{color:var(--gray-300);cursor:not-allowed}
.day.today{border-color:var(--blue)}

/* time slots */
.time-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(110px,1fr));gap:.75rem}
.time-slot{padding:.7rem;border:1.5px solid var(--gray-200);border-radius:10px;text-align:center;font-size:.85rem;font-weight:600;cursor:pointer;transition:.2s;background:#fff}
.time-slot:hover{border-color:var(--blue);background:rgba(59,130,246,0.05)}
.time-slot.selected{background:var(--blue);color:#fff;border-color:var(--blue)}
.time-slot.unavailable{color:var(--gray-300);cursor:not-allowed;text-decoration:line-through}

/* reason */
textarea{width:100%;padding:.85rem;border:1.5px solid var(--gray-200);border-radius:10px;font-size:.88rem;font-family:inherit;resize:vertical;min-height:100px}
textarea:focus{outline:none;border-color:var(--blue);box-shadow:0 0 0 4px rgba(59,130,246,0.1)}
.hint{font-size:.78rem;color:var(--gray-600);margin-top:.5rem}

/* buttons */
.btn-group{display:flex;gap:.85rem;margin-top:1.5rem}
.btn{flex:1;padding:.85rem;border-radius:11px;font-size:.9rem;font-weight:700;cursor:pointer;font-family:inherit;border:none;transition:.2s}
.btn-primary{background:var(--blue);color:#fff}
.btn-primary:hover{background:var(--blue-dark)}
.btn-primary:disabled{opacity:.5;cursor:not-allowed}
.btn-secondary{background:var(--gray-100);color:var(--gray-700);border:1px solid var(--gray-200)}
.btn-secondary:hover{background:var(--gray-200)}

/* success modal */
.modal-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,0.5);z-index:2000;align-items:center;justify-content:center;padding:1rem}
.modal-overlay.show{display:flex}
.modal{background:#fff;border-radius:18px;padding:2.5rem 2rem;max-width:420px;width:100%;text-align:center}
.modal .icon{font-size:3.5rem;margin-bottom:1rem}
.modal h3{font-size:1.3rem;font-weight:800;margin-bottom:.5rem}
.modal p{font-size:.9rem;color:var(--gray-600);margin-bottom:1.5rem}
.modal .btn{width:100%}

@media(max-width:640px){
  .calendar-grid{gap:.3rem}
  .time-grid{grid-template-columns:repeat(2,1fr)}
  .btn-group{flex-direction:column}
}
</style>
</head>
<body>

<!-- TOPBAR -->
<div class="topbar">
  <div class="topbar-left">
    <a href="index.html" class="logo">
      <div class="logo-icon">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <path d="M12 2L2 7v10c0 5.55 4.45 10 10 10s10-4.45 10-10V7L12 2z" fill="#fff" fill-opacity="0.15"/>
          <path d="M12 8v8M8 12h8"/>
        </svg>
      </div>
      <span>Drive Solutions</span>
    </a>
  </div>
  
  <a href="dashboard.html" class="back-btn">
    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
      <path d="M19 12H5"/><path d="m12 19-7-7 7-7"/>
    </svg>
    Back to Dashboard
  </a>
</div>

<!-- MAIN -->
<div class="main">
  <!-- Page Header -->
  <div class="page-header">
    <h1>Reschedule Test Drive</h1>
    <p>Choose a new date and time for your appointment</p>
  </div>

  <!-- Current Booking -->
  <div class="current-booking">
    <h3>Current Booking</h3>
    <div class="booking-info">
      <div class="car-icon">🚗</div>
      <div class="booking-details">
        <h2 id="vehicleName">Tata Safari</h2>
        <div class="dealer" id="dealerName">AutoMax Motors, Andheri West</div>
        <div class="datetime" id="currentDateTime">Saturday, 8 Feb 2026 at 2:00 PM</div>
      </div>
    </div>
    <div class="booking-id" id="bookingId">#DT-20260208-4821</div>
  </div>

  <!-- Select New Date -->
  <div class="section">
    <h3>📅 Select New Date</h3>
    <div class="calendar-header">
      <div>Sun</div><div>Mon</div><div>Tue</div><div>Wed</div><div>Thu</div><div>Fri</div><div>Sat</div>
    </div>
    <div class="calendar-grid" id="calendar"></div>
  </div>

  <!-- Select Time -->
  <div class="section">
    <h3>🕐 Select Time</h3>
    <div class="time-grid" id="timeSlots">
      <div class="time-slot unavailable">9:00 AM</div>
      <div class="time-slot unavailable">10:00 AM</div>
      <div class="time-slot" onclick="selectTime(this)">11:00 AM</div>
      <div class="time-slot" onclick="selectTime(this)">12:00 PM</div>
      <div class="time-slot" onclick="selectTime(this)">2:00 PM</div>
      <div class="time-slot" onclick="selectTime(this)">3:00 PM</div>
      <div class="time-slot" onclick="selectTime(this)">4:00 PM</div>
      <div class="time-slot" onclick="selectTime(this)">5:00 PM</div>
    </div>
  </div>

  <!-- Reason (Optional) -->
  <div class="section">
    <h3>Reason for Rescheduling (Optional)</h3>
    <textarea id="reason" placeholder="Let us know why you're rescheduling..."></textarea>
    <div class="hint">This helps us improve our service</div>
  </div>

  <!-- Call Confirmation Notice -->
  <div style="background:rgba(59,130,246,0.05);border:1px solid rgba(59,130,246,0.15);border-radius:10px;padding:.85rem 1rem;margin-bottom:1rem">
    <div style="display:flex;align-items:start;gap:.6rem">
      <div style="font-size:1.3rem">📞</div>
      <div>
        <h4 style="font-size:.82rem;font-weight:700;color:var(--blue);margin-bottom:.25rem">Call Confirmation Required</h4>
        <p style="font-size:.75rem;color:var(--gray-700);line-height:1.5;margin:0">
          After submitting your reschedule request, the dealer will call you within 24 hours to confirm the new appointment time and availability.
        </p>
      </div>
    </div>
  </div>

  <!-- Actions -->
  <div class="btn-group">
    <button class="btn btn-secondary" onclick="cancelReschedule()">Cancel</button>
    <button class="btn btn-primary" id="confirmBtn" onclick="confirmReschedule()" disabled>Submit Reschedule Request</button>
  </div>
</div>

<!-- Success Modal -->
<div class="modal-overlay" id="successModal">
  <div class="modal">
    <div class="icon">📞</div>
    <h3>Reschedule Request Sent!</h3>
    <p>Your reschedule request has been received. The dealer will call you within 24 hours to confirm the new date and time.</p>
    <div style="margin:.75rem 0;padding:.6rem;background:rgba(59,130,246,0.08);border-radius:8px;font-size:.75rem;color:var(--gray-700)">
      <strong>Status:</strong> Awaiting Call Confirmation
    </div>
    <button class="btn btn-primary" onclick="goToDashboard()">Back to Dashboard</button>
  </div>
</div>

<script>
let selectedDate = null;
let selectedTime = null;

// Get booking ID from URL
const params = new URLSearchParams(window.location.search);
const bookingId = params.get('id') || 'DT-20260208-4821';

// Load booking details (in real app, fetch from API)
window.onload = function() {
  const user = JSON.parse(localStorage.getItem('user') || '{}');
  if (!user.loggedIn) {
    window.location.href = 'login.html';
    return;
  }
  
  generateCalendar();
};

// Generate calendar
function generateCalendar() {
  const calendar = document.getElementById('calendar');
  const today = new Date();
  const currentMonth = today.getMonth();
  const currentYear = today.getFullYear();
  
  // Get first day of month
  const firstDay = new Date(currentYear, currentMonth, 1);
  const lastDay = new Date(currentYear, currentMonth + 1, 0);
  
  // Add empty cells for days before month starts
  const startPadding = firstDay.getDay();
  for (let i = 0; i < startPadding; i++) {
    const empty = document.createElement('div');
    calendar.appendChild(empty);
  }
  
  // Add days
  for (let day = 1; day <= lastDay.getDate(); day++) {
    const dayEl = document.createElement('div');
    dayEl.className = 'day';
    dayEl.textContent = day;
    
    const date = new Date(currentYear, currentMonth, day);
    const isPast = date < today.setHours(0, 0, 0, 0);
    const isToday = date.toDateString() === new Date().toDateString();
    
    if (isPast) {
      dayEl.classList.add('disabled');
    } else {
      if (isToday) dayEl.classList.add('today');
      dayEl.onclick = function() { selectDate(this, date); };
    }
    
    calendar.appendChild(dayEl);
  }
}

// Select date
function selectDate(element, date) {
  // Remove previous selection
  document.querySelectorAll('.day.selected').forEach(el => el.classList.remove('selected'));
  
  // Select new date
  element.classList.add('selected');
  selectedDate = date;
  
  checkFormComplete();
}

// Select time
function selectTime(element) {
  if (element.classList.contains('unavailable')) return;
  
  // Remove previous selection
  document.querySelectorAll('.time-slot.selected').forEach(el => el.classList.remove('selected'));
  
  // Select new time
  element.classList.add('selected');
  selectedTime = element.textContent;
  
  checkFormComplete();
}

// Check if form is complete
function checkFormComplete() {
  const confirmBtn = document.getElementById('confirmBtn');
  confirmBtn.disabled = !(selectedDate && selectedTime);
}

// Confirm reschedule
function confirmReschedule() {
  if (!selectedDate || !selectedTime) {
    alert('Please select a date and time');
    return;
  }
  
  const reason = document.getElementById('reason').value;
  
  // In real app: API call to reschedule
  console.log('Rescheduling to:', selectedDate, selectedTime, 'Reason:', reason);
  
  // Show success modal
  document.getElementById('successModal').classList.add('show');
}

// Cancel reschedule
function cancelReschedule() {
  if (confirm('Cancel rescheduling? Your current booking will remain unchanged.')) {
    window.location.href = 'dashboard.html';
  }
}

// Go to dashboard
function goToDashboard() {
  window.location.href = 'dashboard.html';
}
</script>
</body>
</html>
