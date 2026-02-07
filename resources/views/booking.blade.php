<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Book Test Drive – Drive Solutions</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
*{margin:0;padding:0;box-sizing:border-box}
:root{--blue:#3B82F6;--blue-dark:#2563EB;--navy:#0F172A;--green:#10B981;--amber:#F59E0B;--gray-900:#0F172A;--gray-700:#334155;--gray-600:#475569;--gray-400:#94A3B8;--gray-200:#E2E8F0;--gray-100:#F1F5F9}
body{font-family:'Inter',sans-serif;background:#F8FAFC;color:var(--gray-900);min-height:100vh}

/* ─── TOP NAV ─── */
.topnav{background:#fff;border-bottom:1px solid var(--gray-200);padding:.7rem 1.25rem;display:flex;align-items:center;justify-content:space-between}
.back-btn{display:flex;align-items:center;gap:.3rem;color:var(--gray-600);font-size:.82rem;font-weight:600;background:none;border:none;cursor:pointer;font-family:inherit}
.back-btn:hover{color:var(--blue)}
.logo-sm{display:flex;align-items:center;gap:.4rem;text-decoration:none;color:var(--gray-900);font-weight:800;font-size:.95rem}
.logo-sm .lb{width:28px;height:28px;background:linear-gradient(135deg,var(--blue),var(--blue-dark));border-radius:7px;display:flex;align-items:center;justify-content:center}

/* ─── STEPPER ─── */
.stepper{display:flex;justify-content:center;align-items:center;padding:1rem 1.25rem;background:#fff;border-bottom:1px solid var(--gray-200);gap:0}
.step-pill{display:flex;align-items:center;gap:.25rem;font-size:.7rem;font-weight:600;color:var(--gray-400);white-space:nowrap}
.step-pill .dot{width:20px;height:20px;border-radius:50%;border:2px solid var(--gray-200);background:#fff;display:flex;align-items:center;justify-content:center;font-size:.6rem;font-weight:800;color:var(--gray-400);flex-shrink:0}
.step-pill.active{color:var(--blue)}.step-pill.active .dot{border-color:var(--blue);color:var(--blue);background:rgba(59,130,246,0.08)}
.step-pill.done{color:var(--green)}.step-pill.done .dot{border-color:var(--green);background:var(--green);color:#fff}
.step-line{width:28px;height:2px;background:var(--gray-200);flex-shrink:0}
.step-line.done{background:var(--green)}

/* ─── MAIN ─── */
.main{max-width:520px;margin:1.5rem auto;padding:0 1.25rem 2.5rem}

/* ─── VEHICLE MINI ─── */
.vehicle-mini{background:#fff;border:1px solid var(--gray-200);border-radius:12px;padding:.85rem 1rem;display:flex;justify-content:space-between;align-items:center;margin-bottom:1.25rem}
.vehicle-mini .vm-brand{font-size:.67rem;font-weight:700;color:var(--blue);text-transform:uppercase;letter-spacing:.05em}
.vehicle-mini .vm-name{font-size:.92rem;font-weight:800;color:var(--gray-900);margin-top:.06rem}
.vehicle-mini .vm-price{font-size:.82rem;font-weight:700;color:var(--gray-900)}

/* ─── PANEL ─── */
.panel{display:none;animation:fadeIn .22s ease}
.panel.show{display:block}
@keyframes fadeIn{from{opacity:0;transform:translateY(6px)}to{opacity:1;transform:translateY(0)}}
.panel-title{font-size:1.05rem;font-weight:800;color:var(--gray-900);margin-bottom:.2rem}
.panel-sub{font-size:.76rem;color:var(--gray-600);margin-bottom:1.1rem;line-height:1.5}

/* ─── FORM ─── */
.fg{margin-bottom:.8rem}
.fg label{display:block;font-size:.74rem;font-weight:600;color:var(--gray-600);margin-bottom:.28rem}
.fg input,.fg textarea,.fg select{width:100%;padding:.6rem .75rem;border:1px solid var(--gray-200);border-radius:8px;font-size:.85rem;font-family:inherit;color:var(--gray-900);background:#fff;transition:.2s}
.fg input:focus,.fg textarea:focus{outline:none;border-color:var(--blue);box-shadow:0 0 0 3px rgba(59,130,246,0.1)}
.fg textarea{resize:vertical;min-height:65px}

/* phone row */
.phone-row{display:flex;align-items:stretch;gap:.5rem}
.phone-prefix{background:var(--gray-100);border:1px solid var(--gray-200);border-right:none;border-radius:8px 0 0 8px;padding:.6rem .65rem;font-size:.82rem;color:var(--gray-600);font-weight:600;display:flex;align-items:center}
.phone-row input{border-radius:0 8px 8px 0;border-left:none;flex:1}
.send-otp-btn{padding:.6rem .85rem;background:var(--gray-200);border:none;border-radius:8px;font-size:.78rem;font-weight:700;color:var(--gray-600);cursor:not-allowed;font-family:inherit;transition:.2s;flex-shrink:0}
.send-otp-btn.enabled{background:var(--blue);color:#fff;cursor:pointer}
.send-otp-btn.enabled:hover{background:var(--blue-dark)}

/* otp boxes */
.otp-section{display:none;margin-top:.75rem}
.otp-section.show{display:block}
.otp-row{display:flex;gap:.4rem;margin-top:.3rem}
.otp-box{width:40px;height:42px;border:1px solid var(--gray-200);border-radius:7px;text-align:center;font-size:1.05rem;font-weight:700;color:var(--gray-900);font-family:inherit;transition:.2s}
.otp-box:focus{outline:none;border-color:var(--blue);box-shadow:0 0 0 3px rgba(59,130,246,0.1)}
.otp-meta{display:flex;justify-content:space-between;align-items:center;margin-top:.4rem}
.otp-meta span{font-size:.7rem;color:var(--gray-400)}
.otp-meta button{background:none;border:none;color:var(--blue);font-size:.7rem;font-weight:600;cursor:pointer;font-family:inherit}

/* location section */
.loc-section{margin-bottom:.8rem}
.loc-section label{display:block;font-size:.74rem;font-weight:600;color:var(--gray-600);margin-bottom:.28rem}
.loc-input-row{display:flex;gap:.4rem;align-items:stretch}
.loc-input-row input{flex:1}
.gps-btn{padding:.6rem .7rem;border:1px solid var(--gray-200);border-radius:8px;background:#fff;cursor:pointer;display:flex;align-items:center;gap:.3rem;font-size:.72rem;color:var(--gray-600);font-family:inherit;transition:.2s;flex-shrink:0;white-space:nowrap}
.gps-btn:hover{border-color:var(--blue);color:var(--blue)}
.map-pick-btn{margin-top:.4rem;width:100%;padding:.5rem;border:1px solid var(--gray-200);border-radius:8px;background:#fff;font-size:.78rem;color:var(--gray-600);cursor:pointer;font-family:inherit;display:flex;align-items:center;justify-content:center;gap:.4rem;transition:.2s}
.map-pick-btn:hover{border-color:var(--blue);color:var(--blue)}
.loc-coords{font-size:.67rem;color:var(--gray-400);margin-top:.3rem}
/* green confirmed badge */
.loc-confirmed{display:none;align-items:center;gap:.35rem;background:rgba(16,185,129,0.08);border:1px solid rgba(16,185,129,0.2);border-radius:7px;padding:.35rem .6rem;margin-top:.4rem;font-size:.72rem;color:var(--green);font-weight:600}
.loc-confirmed.show{display:flex}

/* ─── DEALERS ─── */
.dealer-card{background:#fff;border:2px solid var(--gray-200);border-radius:12px;padding:.9rem;margin-bottom:.55rem;cursor:pointer;transition:.2s;position:relative}
.dealer-card:hover{border-color:#CBD5E1}
.dealer-card.selected{border-color:var(--blue);background:rgba(59,130,246,0.02)}

/* Recommended highlight */
.dealer-card.recommended{border-color:rgba(59,130,246,0.35);background:linear-gradient(135deg,rgba(59,130,246,0.04),rgba(99,102,241,0.02))}
.dealer-card.recommended.selected{border-color:var(--blue);background:linear-gradient(135deg,rgba(59,130,246,0.08),rgba(99,102,241,0.04))}
.rec-badge{display:inline-flex;align-items:center;gap:.3rem;font-size:.65rem;font-weight:700;color:var(--blue);background:rgba(59,130,246,0.1);padding:.2rem .5rem;border-radius:5px;margin-bottom:.35rem}

.dealer-top{display:flex;justify-content:space-between;align-items:flex-start}
.dealer-name{font-size:.85rem;font-weight:700;color:var(--gray-900)}
.dealer-area{font-size:.7rem;color:var(--gray-400);margin-top:.06rem}
.dealer-dist{font-size:.72rem;color:var(--blue);font-weight:600}
.dealer-meta{display:flex;gap:.75rem;margin-top:.35rem;font-size:.7rem;color:var(--gray-600)}
.parking-badge{display:inline-flex;align-items:center;gap:.25rem;margin-top:.3rem;font-size:.67rem;font-weight:600;padding:.2rem .45rem;border-radius:5px}
.parking-badge.avail{background:rgba(16,185,129,0.08);color:var(--green)}
.parking-badge.valet{background:rgba(59,130,246,0.08);color:var(--blue)}
.parking-badge.none{background:rgba(245,158,11,0.1);color:var(--amber)}

/* ─── TIME SLOTS ─── */
.time-chips{display:flex;gap:.4rem;flex-wrap:wrap;margin-top:.4rem}
.time-chip{padding:.4rem .7rem;border:1px solid var(--gray-200);border-radius:7px;font-size:.76rem;font-weight:600;cursor:pointer;font-family:inherit;background:#fff;color:var(--gray-700);transition:.2s}
.time-chip:hover{border-color:var(--blue)}
.time-chip.sel{background:var(--blue);color:#fff;border-color:var(--blue)}

/* ─── ALMOST THERE / CALL PENDING ─── */
.call-card{background:#fff;border:1px solid var(--gray-200);border-radius:14px;overflow:hidden}
.call-card-hero{background:linear-gradient(135deg,#FEF3C7,#FDE68A);padding:1.5rem;text-align:center}
.call-card-hero .icon{font-size:2.6rem;margin-bottom:.4rem}
.call-card-hero h3{font-size:1.05rem;font-weight:800;color:#92400E;margin-bottom:.2rem}
.call-card-hero p{font-size:.76rem;color:#78350F;max-width:320px;margin:0 auto;line-height:1.6}
.call-card-body{padding:1.25rem}
.detail-box{background:var(--gray-100);border-radius:9px;padding:.75rem .85rem}
.dl{display:flex;justify-content:space-between;font-size:.74rem;padding:.22rem 0;border-bottom:1px solid var(--gray-200)}
.dl:last-child{border:none}
.dl span:first-child{color:var(--gray-400)}
.dl span:last-child{color:var(--gray-900);font-weight:600}

/* call status bubble */
.call-status{display:flex;align-items:center;gap:.7rem;background:rgba(245,158,11,0.07);border:1px solid rgba(245,158,11,0.2);border-radius:10px;padding:.65rem .8rem;margin-top:1rem}
.call-status-icon{width:36px;height:36px;border-radius:50%;background:rgba(245,158,11,0.15);display:flex;align-items:center;justify-content:center;flex-shrink:0;animation:ringPulse 2s ease-in-out infinite}
@keyframes ringPulse{0%,100%{box-shadow:0 0 0 0 rgba(245,158,11,0.3)}50%{box-shadow:0 0 0 6px rgba(245,158,11,0)}}
.call-status-text h4{font-size:.76rem;font-weight:700;color:#92400E}
.call-status-text p{font-size:.68rem;color:#78350F;margin-top:.05rem}

.call-note{font-size:.72rem;color:var(--gray-600);text-align:center;margin-top:.9rem;line-height:1.55}
.call-note strong{color:var(--gray-900)}

/* confirmation link (test only) */
.test-link{display:block;text-align:center;margin-top:1rem;font-size:.72rem;color:var(--blue);text-decoration:none;font-weight:600}
.test-link:hover{text-decoration:underline}

/* ─── NAV BUTTONS ─── */
.nav-btns{display:flex;justify-content:space-between;margin-top:1.1rem}
.btn-back{background:none;border:1px solid var(--gray-200);color:var(--gray-600);padding:.5rem .9rem;border-radius:8px;font-size:.78rem;font-weight:600;cursor:pointer;font-family:inherit;transition:.2s}
.btn-back:hover{border-color:var(--gray-400)}
.btn-next{background:var(--blue);color:#fff;border:none;padding:.55rem 1.3rem;border-radius:8px;font-size:.82rem;font-weight:700;cursor:pointer;font-family:inherit;transition:.2s}
.btn-next:hover{background:var(--blue-dark)}
.btn-next:disabled{background:var(--gray-200);color:var(--gray-400);cursor:not-allowed}

@media(max-width:480px){.otp-row{gap:.25rem}.otp-box{width:36px;height:40px}}
</style>
</head>
<body>

<!-- TOP NAV -->
<div class="topnav">
  <button class="back-btn" onclick="history.back()"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg>Back</button>
  <a href="/" class="logo-sm"><div class="lb"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2L2 7v10c0 5.55 4.45 10 10 10s10-4.45 10-10V7L12 2z" fill="#fff" fill-opacity="0.15"/><path d="M12 8v8M8 12h8"/></svg></div>Drive Solutions</a>
</div>

<!-- STEPPER -->
<div class="stepper" id="stepper"></div>

<!-- MAIN -->
<div class="main">
  <!-- Vehicle mini card -->
  <div class="vehicle-mini" id="vehicleMini">
    <div><div class="vm-brand">Tata</div><div class="vm-name">Safari</div></div>
    <div class="vm-price">₹14.99L+</div>
  </div>

  <!-- STEP 1: Your Details -->
  <div class="panel show" id="p1">
    <div class="panel-title">Your Details</div>
    <div class="panel-sub">Phone verification, your info, and location</div>

    <!-- Phone + OTP -->
    <div class="fg">
      <label>Mobile Number</label>
      <div class="phone-row">
        <div class="phone-prefix">+91</div>
        <input type="tel" id="phoneInput" placeholder="10-digit number" maxlength="10" oninput="onPhone()">
        <button class="send-otp-btn" id="sendOtpBtn" onclick="sendOTP()" disabled>Send OTP</button>
      </div>
    </div>
    <div class="otp-section" id="otpSection">
      <label>Enter OTP</label>
      <div class="otp-row">
        <input class="otp-box" id="o1" maxlength="1" oninput="otp(this,1)"><input class="otp-box" id="o2" maxlength="1" oninput="otp(this,2)">
        <input class="otp-box" id="o3" maxlength="1" oninput="otp(this,3)"><input class="otp-box" id="o4" maxlength="1" oninput="otp(this,4)">
        <input class="otp-box" id="o5" maxlength="1" oninput="otp(this,5)"><input class="otp-box" id="o6" maxlength="1" oninput="otp(this,6)">
      </div>
      <div class="otp-meta"><span>Sent to +91 <strong id="phoneMask"></strong></span><button onclick="sendOTP()">Resend</button></div>
    </div>

    <!-- Name & Email -->
    <div style="display:flex;gap:.5rem;margin-top:.75rem">
      <div class="fg" style="flex:1"><label>Full Name</label><input type="text" id="nameInput" placeholder="e.g. Rahul Sharma"></div>
      <div class="fg" style="flex:1"><label>Email (optional)</label><input type="email" id="emailInput" placeholder="rahul@email.com"></div>
    </div>

    <!-- Location — pre-filled from URL -->
    <div class="loc-section">
      <label>📍 Your Location</label>
      <div class="loc-input-row">
        <input type="text" id="locPincode" placeholder="Pincode" maxlength="6" oninput="onLocPin()">
        <button class="gps-btn" onclick="detectGPS()">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="3"/></svg>GPS
        </button>
      </div>
      <button class="map-pick-btn" onclick="openMapPicker()">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
        Pick on Google Maps
      </button>
      <!-- Shows confirmed location from URL -->
      <div class="loc-confirmed" id="locConfirmed">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
        <span id="locConfText">Mumbai, 400053</span>
      </div>
      <div class="loc-coords" id="locCoords"></div>
    </div>

    <!-- Requirements -->
    <div class="fg">
      <label>Any Special Requirements? (optional)</label>
      <textarea id="reqInput" placeholder="e.g. Need automatic transmission, want to test on highway, interested in financing…"></textarea>
    </div>

    <div class="nav-btns"><span></span><button class="btn-next" id="nextBtn1" onclick="goNext()" disabled>Continue →</button></div>
  </div>

  <!-- STEP 2: Pick a Dealer -->
  <div class="panel" id="p2">
    <div class="panel-title">Pick a Dealer</div>
    <div class="panel-sub">Choose a dealer near you for your test drive</div>
    <div id="dealerList"></div>
    <div class="nav-btns"><button class="btn-back" onclick="goBack()">← Back</button><button class="btn-next" id="nextBtn2" onclick="goNext()" disabled>Continue →</button></div>
  </div>

  <!-- STEP 3: Date & Time -->
  <div class="panel" id="p3">
    <div class="panel-title">Pick Date & Time</div>
    <div class="panel-sub">When would you like your test drive?</div>
    <div class="fg"><label>Date</label><input type="date" id="dateInput" oninput="onDate()"></div>
    <div class="fg">
      <label>Time Slot</label>
      <div class="time-chips" id="timeChips"></div>
    </div>
    <div class="nav-btns"><button class="btn-back" onclick="goBack()">← Back</button><button class="btn-next" id="nextBtn3" onclick="goNext()" disabled>Continue →</button></div>
  </div>

  <!-- STEP 4: We Will Call You -->
  <div class="panel" id="p4">
    <div class="call-card">
      <div class="call-card-hero">
        <div class="icon">📞</div>
        <h3>Almost There!</h3>
        <p>We're about to call you to confirm your booking. Please keep your phone handy and answer the call.</p>
      </div>
      <div class="call-card-body">
        <div class="detail-box">
          <div class="dl"><span>Vehicle</span><span id="sumVehicle">Tata Safari</span></div>
          <div class="dl"><span>Dealer</span><span id="sumDealer">AutoMax Motors</span></div>
          <div class="dl"><span>Date</span><span id="sumDate">—</span></div>
          <div class="dl"><span>Time</span><span id="sumTime">—</span></div>
          <div class="dl"><span>Your Number</span><span id="sumPhone">—</span></div>
        </div>

        <div class="call-status">
          <div class="call-status-icon">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#F59E0B" stroke-width="2.5"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
          </div>
          <div class="call-status-text">
            <h4>Calling you shortly…</h4>
            <p>Our team will call +91 <strong id="callPhone">XXXXXXXXXX</strong> to confirm</p>
          </div>
        </div>

        <p class="call-note">
          Once you <strong>answer and confirm on the call</strong>, we'll send you a confirmation with dealer address, directions, and reminders. The partner records this call to verify your booking.
        </p>

        <!-- Test link to confirmation page -->
        <!-- <a href="confirmation.html" class="test-link">→ Preview Confirmation Page (test)</a> -->
         <a href="{{ route('confirmation') }}" class="test-link"> → Preview Confirmation Page (test)</a>
        </div>
    </div>
  </div>
</div>

<script>
// ─── STATE ──────────────────────────────────
const P = new URLSearchParams(window.location.search);
let state = {
  vehicle: P.get('vehicle')||'Tata Safari',
  vehicleId: P.get('vehicleId')||'tata-safari',
  price: P.get('price')||'₹14.99L+',
  lat: P.get('lat')||null, lng: P.get('lng')||null,
  city: P.get('city')||'Mumbai', pincode: P.get('pincode')||'',
  phone:'', otpVerified:false, name:'', email:'', requirements:'',
  dealer:null, date:'', time:''
};
let step = 1;
const STEPS = ['Details','Dealer','Date & Time','Confirm'];

// ─── MOCK DEALERS ───────────────────────────
const DEALERS = [
  { id:'d1', name:'AutoMax Motors', area:'Andheri West', rating:4.8, dist:'2.3 km', parking:'avail', phone:'+91 98765 43210', recommended:true },
  { id:'d2', name:'City Drive Showroom', area:'Bandra West', rating:4.5, dist:'3.1 km', parking:'valet', phone:'+91 87654 32109', recommended:false },
  { id:'d3', name:'Premium Wheels', area:'Powai', rating:4.2, dist:'5.7 km', parking:'none', phone:'+91 76543 21098', recommended:false },
  { id:'d4', name:'Elite Motors', area:'Goregaon West', rating:4.6, dist:'6.2 km', parking:'avail', phone:'+91 65432 10987', recommended:false }
];
const TIMES = ['10:00 AM','11:00 AM','12:00 PM','1:00 PM','2:00 PM','3:00 PM','4:00 PM','5:00 PM'];
const PARKING_LABELS = { avail:'✓ Parking Available', valet:'🚗 Valet Available', none:'⚠️ No Parking' };

// ─── INIT ───────────────────────────────────
(function(){
  // Vehicle mini
  const parts = state.vehicle.split(' ');
  document.querySelector('.vm-brand').textContent = parts[0];
  document.querySelector('.vm-name').textContent = parts.slice(1).join(' ');
  document.querySelector('.vm-price').textContent = state.price;

  // Pre-fill location from URL params
  if(state.pincode){
    document.getElementById('locPincode').value = state.pincode;
  }
  // Show confirmed location badge if we have data
  if(state.city || state.pincode){
    const txt = state.city ? (state.pincode ? state.city + ', ' + state.pincode : state.city) : state.pincode;
    document.getElementById('locConfText').textContent = txt;
    document.getElementById('locConfirmed').classList.add('show');
  }
  updateLocCoords();

  // Date: min = tomorrow (not today, so user picks a future date)
  const d = document.getElementById('dateInput');
  const tomorrow = new Date();
  tomorrow.setDate(tomorrow.getDate() + 1);
  d.min = tomorrow.toISOString().split('T')[0];
  d.value = d.min; // default to tomorrow
  state.date = d.value; // sync state so validation doesn't fail

  renderStepper();
  renderDealers();
  renderTimeChips();
})();

// ─── STEPPER ────────────────────────────────
function renderStepper(){
  const el = document.getElementById('stepper');
  el.innerHTML = STEPS.map((lbl,i)=>{
    const n=i+1, cls = n<step?'done':n===step?'active':'';
    const lineClass = n<step?'done':'';
    const line = i<STEPS.length-1 ? `<div class="step-line ${lineClass}"></div>` : '';
    return `<div class="step-pill ${cls}"><div class="dot">${n<step?'✓':n}</div>${lbl}${line}</div>`;
  }).join('');
}

// ─── NAVIGATION ─────────────────────────────
function showPanel(n,on){ document.getElementById('p'+n).classList.toggle('show',on) }
function goNext(){
  if(!validateStep()) return;
  if(step<4){ showPanel(step,false); step++; showPanel(step,true); renderStepper(); onEnter(step); }
}
function goBack(){
  if(step>1){ showPanel(step,false); step--; showPanel(step,true); renderStepper(); }
}
// function onEnter(n){
//   if(n===4) fillSummary();
// }

function onEnter(n){
  if(n === 4){
    fillSummary();
    saveBookingToDB(); 
  }
}

// ─── VALIDATION ─────────────────────────────
function validateStep(){
  if(step===1){
    if(!state.otpVerified){ alert('Please verify your phone number first.'); return false; }
    if(!document.getElementById('nameInput').value.trim()){ alert('Please enter your name.'); return false; }
    state.name = document.getElementById('nameInput').value.trim();
    state.email = document.getElementById('emailInput').value.trim();
    state.pincode = document.getElementById('locPincode').value.trim();
    state.requirements = document.getElementById('reqInput').value.trim();
    return true;
  }
  if(step===2){ if(!state.dealer){ alert('Please select a dealer.'); return false; } return true; }
  if(step===3){
    if(!state.date){ alert('Please pick a date.'); return false; }
    if(!state.time){ alert('Please pick a time slot.'); return false; }
    return true;
  }
  return true;
}

// ─── PHONE + OTP ────────────────────────────
function onPhone(){
  const v = document.getElementById('phoneInput').value;
  const btn = document.getElementById('sendOtpBtn');
  if(v.length===10){ btn.disabled=false; btn.classList.add('enabled'); }
  else { btn.disabled=true; btn.classList.remove('enabled'); }
}
function sendOTP(){
  const ph = document.getElementById('phoneInput').value;
  if(ph.length!==10) return;
  state.phone = ph;
  document.getElementById('otpSection').classList.add('show');
  document.getElementById('phoneMask').textContent = ph.slice(0,3)+'***'+ph.slice(7);
  document.getElementById('o1').focus();
  alert('OTP sent! (Demo: enter 1 2 3 4 5 6)');
}
function otp(el,pos){
  if(el.value && pos<6) document.getElementById('o'+(pos+1)).focus();
  if(!el.value && pos>1){ document.getElementById('o'+(pos-1)).focus(); return; }
  let code=''; for(let i=1;i<=6;i++) code+=document.getElementById('o'+i).value;
  if(code.length===6){
    if(code==='123456'){
      state.otpVerified = true;
      document.getElementById('nextBtn1').disabled = false;
      for(let i=1;i<=6;i++) document.getElementById('o'+i).style.borderColor='var(--green)';
    } else { alert('Invalid OTP. Demo code: 123456'); }
  }
}

// ─── LOCATION ───────────────────────────────
function onLocPin(){
  const v = document.getElementById('locPincode').value.trim();
  const map={'400001':'Mumbai','400050':'Mumbai','400053':'Mumbai','110001':'Delhi','560001':'Bangalore','411001':'Pune','500001':'Hyderabad','600001':'Chennai'};
  if(v.length===6){ state.pincode=v; if(map[v]) state.city=map[v]; }
  // Update confirmed badge
  if(state.city || state.pincode){
    const txt = state.city ? (state.pincode ? state.city+', '+state.pincode : state.city) : state.pincode;
    document.getElementById('locConfText').textContent = txt;
    document.getElementById('locConfirmed').classList.add('show');
  }
  updateLocCoords();
}
function updateLocCoords(){
  let t='';
  if(state.lat&&state.lng) t='Lat: '+parseFloat(state.lat).toFixed(4)+', Lng: '+parseFloat(state.lng).toFixed(4);
  document.getElementById('locCoords').textContent=t;
}
function detectGPS(){
  if(!navigator.geolocation){alert('Not supported.');return}
  navigator.geolocation.getCurrentPosition(pos=>{
    state.lat=pos.coords.latitude; state.lng=pos.coords.longitude;
    fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${state.lat}&lon=${state.lng}`)
      .then(r=>r.json()).then(d=>{
        state.city=d.address.city||d.address.town||'';
        state.pincode=d.address.postcode||'';
        document.getElementById('locPincode').value=state.pincode;
        const txt = state.city ? (state.pincode ? state.city+', '+state.pincode : state.city) : state.pincode;
        document.getElementById('locConfText').textContent = txt;
        document.getElementById('locConfirmed').classList.add('show');
        updateLocCoords();
      }).catch(()=>{ updateLocCoords(); });
  },()=>{alert('Location access denied.')});
}
function openMapPicker(){
  window.open('https://maps.google.com','_blank');
  alert('Find your location on Google Maps, copy the pincode, and paste it in the field.');
}

// ─── DEALERS ────────────────────────────────
function renderDealers(){
  // Sort: recommended first, then by distance
  const sorted = [...DEALERS].sort((a,b)=> (b.recommended?1:0)-(a.recommended?1:0) || parseFloat(a.dist)-parseFloat(b.dist));
  document.getElementById('dealerList').innerHTML = sorted.map(d => `
    <div class="dealer-card ${d.recommended?'recommended':''}" id="dc_${d.id}" onclick="selectDealer('${d.id}')">
      ${d.recommended ? '<div class="rec-badge">⭐ Recommended – Nearest dealer</div>' : ''}
      <div class="dealer-top">
        <div><div class="dealer-name">${d.name}</div><div class="dealer-area">${d.area}</div></div>
        <div class="dealer-dist">${d.dist} away</div>
      </div>
      <div class="dealer-meta">
        <span>⭐ ${d.rating}</span>
        <span>📞 ${d.phone}</span>
      </div>
      <div><span class="parking-badge ${d.parking}">${PARKING_LABELS[d.parking]}</span></div>
    </div>
  `).join('');
}
function selectDealer(id){
  document.querySelectorAll('.dealer-card').forEach(c=>c.classList.remove('selected'));
  document.getElementById('dc_'+id).classList.add('selected');
  state.dealer = DEALERS.find(d=>d.id===id);
  document.getElementById('nextBtn2').disabled = false;
}

// ─── TIME CHIPS ─────────────────────────────
function renderTimeChips(){
  document.getElementById('timeChips').innerHTML = TIMES.map(t=>`
    <button class="time-chip" onclick="selectTime(this,'${t}')">${t}</button>
  `).join('');
}
function selectTime(el,t){
  document.querySelectorAll('.time-chip').forEach(c=>c.classList.remove('sel'));
  el.classList.add('sel'); state.time=t;
  document.getElementById('nextBtn3').disabled = !(state.date && state.time);
}
function onDate(){
  state.date = document.getElementById('dateInput').value;
  document.getElementById('nextBtn3').disabled = !(state.date && state.time);
}

// ─── SUMMARY (Step 4) ───────────────────────
function fillSummary(){
  document.getElementById('sumVehicle').textContent = state.vehicle;
  document.getElementById('sumDealer').textContent = state.dealer ? state.dealer.name + ', ' + state.dealer.area : '—';
  if(state.date){
    const d = new Date(state.date+'T12:00:00');
    document.getElementById('sumDate').textContent = d.toLocaleDateString('en-IN',{weekday:'short',day:'numeric',month:'short',year:'numeric'});
  }
  document.getElementById('sumTime').textContent = state.time || '—';
  document.getElementById('sumPhone').textContent = state.phone ? '+91 '+state.phone : '—';
  document.getElementById('callPhone').textContent = state.phone || 'XXXXXXXXXX';
}

function saveBookingToDB() {
  fetch("{{ route('testdrive.store') }}", {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
      "X-CSRF-TOKEN": "{{ csrf_token() }}"
    },
    body: JSON.stringify({
      vehicle_name: state.vehicle,
      vehicle_id: state.vehicleId,
      price: state.price,

      customer_name: state.name,
      customer_email: state.email,
      customer_phone: state.phone,

      city: state.city,
      pincode: state.pincode,
      latitude: state.lat,
      longitude: state.lng,

      dealer_name: state.dealer.name,
      dealer_area: state.dealer.area,
      dealer_address: "",

      booking_date: state.date,
      booking_time: state.time,

      requirements: state.requirements
    })
  })
  .then(res => res.json())
  .then(data => {
    if (data.success) {
      window.location.href = "{{ route('confirmation') }}?booking_id=" + data.booking_id;
    } else {
      alert("Something went wrong!");
    }
  });
}

</script>
</body>
</html>
