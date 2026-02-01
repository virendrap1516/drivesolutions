<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Results – Drive Solutions</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
*{margin:0;padding:0;box-sizing:border-box}
:root{--blue:#3B82F6;--blue-dark:#2563EB;--navy:#0F172A;--green:#10B981;--amber:#F59E0B;--gray-900:#0F172A;--gray-700:#334155;--gray-600:#475569;--gray-400:#94A3B8;--gray-200:#E2E8F0;--gray-100:#F1F5F9}
body{font-family:'Inter',sans-serif;background:#F8FAFC;color:var(--gray-900);min-height:100vh;padding-bottom:40px}

/* ─── TOP NAV ─── */
.topnav{background:#fff;border-bottom:1px solid var(--gray-200);padding:.75rem 1.25rem;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:100}
.topnav-left{display:flex;align-items:center;gap:.75rem}
.back-btn{display:flex;align-items:center;gap:.3rem;color:var(--gray-600);text-decoration:none;font-size:.82rem;font-weight:600;background:none;border:none;cursor:pointer;font-family:inherit;padding:.35rem 0}
.back-btn:hover{color:var(--blue)}
.logo-sm{display:flex;align-items:center;gap:.4rem;text-decoration:none;color:var(--gray-900);font-weight:800;font-size:.95rem}
.logo-sm .logo-box{width:28px;height:28px;background:linear-gradient(135deg,var(--blue),var(--blue-dark));border-radius:7px;display:flex;align-items:center;justify-content:center}

/* ─── HEADER ─── */
.header{background:#fff;padding:1.25rem 1.5rem;border-bottom:1px solid var(--gray-200)}
.header-inner{max-width:760px;margin:0 auto}
.query-tag{display:inline-flex;align-items:center;gap:.4rem;background:rgba(59,130,246,0.07);border:1px solid rgba(59,130,246,0.18);color:var(--blue);padding:.3rem .7rem;border-radius:6px;font-size:.72rem;font-weight:600;margin-bottom:.5rem}
.header h1{font-size:1.2rem;font-weight:800;color:var(--gray-900);margin-bottom:.4rem}
.loc-row{display:flex;align-items:center;gap:.6rem;flex-wrap:wrap}
.loc-pill{display:flex;align-items:center;gap:.35rem;background:var(--gray-100);border:1px solid var(--gray-200);padding:.3rem .7rem;border-radius:100px;font-size:.74rem;color:var(--gray-700);font-weight:600}
.loc-pill svg{color:var(--blue)}
.loc-edit-btn{background:none;border:1px solid var(--gray-200);color:var(--gray-600);padding:.28rem .6rem;border-radius:100px;font-size:.72rem;font-weight:600;cursor:pointer;font-family:inherit;transition:.2s}
.loc-edit-btn:hover{border-color:var(--blue);color:var(--blue)}

/* ─── AI BOX ─── */
.ai-box{display:flex;gap:.6rem;align-items:flex-start;background:linear-gradient(135deg,rgba(59,130,246,0.06),rgba(99,102,241,0.03));border:1px solid rgba(59,130,246,0.15);border-radius:10px;padding:.85rem 1rem;margin-top:.85rem}
.ai-badge{background:var(--blue);color:#fff;font-size:.58rem;font-weight:800;padding:.18rem .4rem;border-radius:4px;flex-shrink:0;margin-top:.15rem;letter-spacing:.05em}
.ai-box p{font-size:.76rem;color:var(--gray-600);line-height:1.6}

/* ─── RESULTS ─── */
.results-area{max-width:760px;margin:1.25rem auto 0;padding:0 1.25rem}
.count{font-size:.76rem;color:var(--gray-400);font-weight:600;margin-bottom:.85rem}

/* ─── CAR CARD — fully clickable ─── */
.car-card{background:#fff;border:2px solid var(--gray-200);border-radius:14px;padding:1.2rem;margin-bottom:.85rem;cursor:pointer;transition:.22s;text-decoration:none;display:block;position:relative}
.car-card:hover{border-color:var(--blue);box-shadow:0 6px 20px rgba(59,130,246,0.1);transform:translateY(-2px)}

/* top row */
.card-top{display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:.65rem}
.card-top-left .brand{font-size:.68rem;font-weight:700;color:var(--blue);text-transform:uppercase;letter-spacing:.06em}
.card-top-left .name{font-size:1.05rem;font-weight:800;color:var(--gray-900);margin-top:.08rem}
.card-top-right{text-align:right}
.price{font-size:.92rem;font-weight:700;color:var(--gray-900)}
.price span{font-size:.68rem;color:var(--gray-400);font-weight:500}

/* availability + dealer count row */
.avail-row{display:flex;align-items:center;justify-content:flex-end;gap:.5rem;margin-top:.25rem;flex-wrap:wrap}
.avail-badge{display:inline-flex;align-items:center;gap:.3rem;padding:.25rem .55rem;border-radius:5px;font-size:.67rem;font-weight:700}
.avail-badge.yes{background:rgba(16,185,129,0.08);color:var(--green)}
.avail-badge.no{background:rgba(245,158,11,0.08);color:var(--amber)}
.dealer-count-badge{display:inline-flex;align-items:center;gap:.25rem;padding:.22rem .5rem;border-radius:5px;font-size:.66rem;font-weight:600;background:rgba(59,130,246,0.07);color:var(--blue)}

/* specs */
.specs{display:flex;gap:.85rem;flex-wrap:wrap;margin-bottom:.7rem}
.spec{display:flex;align-items:center;gap:.25rem;font-size:.72rem;color:var(--gray-600)}
.spec svg{color:var(--gray-400)}

/* AI why */
.ai-why{background:var(--gray-100);border-radius:8px;padding:.45rem .65rem;margin-bottom:.7rem}
.ai-why p{font-size:.7rem;color:var(--gray-600);line-height:1.5}
.ai-why strong{color:var(--gray-900)}

/* card footer */
.card-actions{display:flex;gap:.5rem;align-items:center;flex-wrap:wrap}
.btn-brochure{display:flex;align-items:center;gap:.3rem;background:none;border:1px solid var(--gray-200);color:var(--gray-600);padding:.38rem .7rem;border-radius:7px;font-size:.72rem;font-weight:600;cursor:pointer;font-family:inherit;transition:.2s;z-index:1;position:relative}
.btn-brochure:hover{border-color:var(--blue);color:var(--blue)}

/* select CTA pill on each card */
.card-select-cta{margin-left:auto;display:flex;align-items:center;gap:.3rem;color:var(--blue);font-size:.74rem;font-weight:700;opacity:.55;transition:.25s}
.car-card:hover .card-select-cta{opacity:1}

/* ─── LOC MODAL ─── */
.modal-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,0.4);z-index:500;align-items:center;justify-content:center;padding:1rem}
.modal-overlay.show{display:flex}
.modal{background:#fff;border-radius:16px;padding:1.75rem;max-width:380px;width:100%;box-shadow:0 20px 50px rgba(0,0,0,0.15)}
.modal h3{font-size:1rem;font-weight:800;margin-bottom:.25rem;color:var(--gray-900)}
.modal .msub{font-size:.74rem;color:var(--gray-600);margin-bottom:1rem}
.modal input{width:100%;padding:.6rem .75rem;border:1px solid var(--gray-200);border-radius:8px;font-size:.85rem;font-family:inherit;color:var(--gray-900)}
.modal input:focus{outline:none;border-color:var(--blue)}
.modal .or{text-align:center;color:var(--gray-400);font-size:.7rem;margin:.7rem 0;position:relative}
.modal .or::before,.modal .or::after{content:'';position:absolute;top:50%;width:38%;height:1px;background:var(--gray-200)}
.modal .or::before{left:0}.modal .or::after{right:0}
.modal .map-btn{width:100%;padding:.55rem;border:1px solid var(--gray-200);border-radius:8px;background:#fff;font-size:.78rem;color:var(--gray-600);cursor:pointer;font-family:inherit;display:flex;align-items:center;justify-content:center;gap:.4rem;transition:.2s}
.modal .map-btn:hover{border-color:var(--blue);color:var(--blue)}
.modal-btns{display:flex;gap:.5rem;margin-top:.9rem}
.modal-btns button{flex:1;padding:.55rem;border-radius:8px;font-size:.8rem;font-weight:700;cursor:pointer;font-family:inherit;border:none}
.modal-btns .c{background:var(--gray-100);color:var(--gray-600)}.modal-btns .s{background:var(--blue);color:#fff}

@media(max-width:480px){.specs{gap:.5rem}}
</style>
</head>
<body>

<!-- TOP NAV -->
<div class="topnav">
  <div class="topnav-left">
    <button class="back-btn" onclick="history.back()"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg>Back</button>
  </div>
  <a href="index.html" class="logo-sm"><div class="logo-box"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2L2 7v10c0 5.55 4.45 10 10 10s10-4.45 10-10V7L12 2z" fill="#fff" fill-opacity="0.15"/><path d="M12 8v8M8 12h8"/></svg></div>Drive Solutions</a>
</div>

<!-- HEADER -->
<div class="header">
  <div class="header-inner">
    <div class="query-tag">🔍 <span id="queryTag">Family SUV under 15 lakhs</span></div>
    <h1>Best matches for you</h1>
    <div class="loc-row">
      <div class="loc-pill">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
        <span id="locText">Detecting…</span>
      </div>
      <button class="loc-edit-btn" onclick="openLocModal()">✏️ Edit</button>
    </div>
    <div class="ai-box">
      <div class="ai-badge">AI</div>
      <p id="aiInsight">Based on your requirements, I found <strong>3 great SUVs</strong> matching your budget and seating needs. All offer 7-seater options and strong resale value.</p>
    </div>
  </div>
</div>

<!-- RESULTS -->
<div class="results-area">
  <div class="count" id="countLabel">Showing 3 results</div>
  <div id="carList"></div>
</div>

<!-- LOCATION EDIT MODAL -->
<div class="modal-overlay" id="locModal">
  <div class="modal">
    <h3>📍 Update Location</h3>
    <p class="msub">Enter a new pincode or pick on map</p>
    <input type="text" id="modPincode" placeholder="e.g. 400001" maxlength="6" oninput="modPincodeInput()">
    <div class="or">or</div>
    <button class="map-btn" onclick="window.open('https://maps.google.com','_blank');alert('Copy pincode from Google Maps and paste it here.')">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
      Pick on Google Maps
    </button>
    <div class="modal-btns">
      <button class="c" onclick="closeLocModal()">Cancel</button>
      <button class="s" onclick="saveLocation()">Save</button>
    </div>
  </div>
</div>

<script>
// ─── STATE ──────────────────────────────────
const P = new URLSearchParams(window.location.search);
let loc = { lat: P.get('lat')||null, lng: P.get('lng')||null, city: P.get('city')||'Mumbai', pincode: P.get('pincode')||'' };

// ─── MOCK DB ────────────────────────────────
const DB = [
  { id:'tata-safari',      brand:'Tata',     model:'Safari',          price:'₹14.99 – ₹22.49L', fuel:'Diesel',              seats:7, mileage:'17.8 km/l', safety:'5★', avail:true,  dealers:3, why:'Top-rated 7-seater in your budget. Best-in-class safety and strong resale value.' },
  { id:'hyundai-alcazar',  brand:'Hyundai',  model:'Alcazar',         price:'₹14.99 – ₹20.49L', fuel:'Diesel',              seats:7, mileage:'16.8 km/l', safety:'5★', avail:true,  dealers:2, why:'Spacious cabin, premium feel, and excellent warranty coverage across India.' },
  { id:'mahindra-xuv700',  brand:'Mahindra', model:'XUV700',          price:'₹13.90 – ₹22.90L', fuel:'Petrol / Diesel',     seats:7, mileage:'15.2 km/l', safety:'5★', avail:false, dealers:0, why:'Best tech features in segment. Very popular — limited dealer slots right now.' },
  { id:'toyota-innova',    brand:'Toyota',   model:'Innova Hycross',  price:'₹18.99 – ₹27.99L', fuel:'Hybrid',              seats:7, mileage:'22.1 km/l', safety:'4★', avail:true,  dealers:1, why:'Legendary reliability. Hybrid means very low running cost on long drives.' },
  { id:'kia-sonet',        brand:'Kia',      model:'Sonet',           price:'₹10.90 – ₹19.50L', fuel:'Petrol / Diesel / EV', seats:5, mileage:'18.4 km/l', safety:'5★', avail:true,  dealers:2, why:'Best value in segment if 5 seats works for you. Top-tier tech at this price.' }
];

// ─── INIT ───────────────────────────────────
(function(){
  const q = P.get('q') || 'Family SUV under 15 lakhs';
  document.getElementById('queryTag').textContent = q;
  document.title = 'Results: ' + q + ' – Drive Solutions';

  // Location display
  const locTxt = loc.city ? (loc.pincode ? loc.city+', '+loc.pincode : loc.city) : 'Location not set';
  document.getElementById('locText').textContent = locTxt;

  renderCars(q);
})();

// ─── RENDER CARS ────────────────────────────
function renderCars(q){
  const ql = (q||'').toLowerCase();
  let list = DB;
  if(ql.includes('electric')||ql.includes('ev')) list = DB.filter(c=>c.fuel.toLowerCase().includes('ev'));
  else if(ql.includes('5 seat')||ql.includes('compact')||ql.includes('hatchback')) list = DB.filter(c=>c.seats===5);
  if(!list.length) list = DB.slice(0,3);

  document.getElementById('countLabel').textContent = 'Showing ' + list.length + ' result' + (list.length>1?'s':'');

  document.getElementById('carList').innerHTML = list.map(c => `
    <div class="car-card" onclick="goToBooking('${c.id}')" title="Tap to book test drive">
      <div class="card-top">
        <div class="card-top-left">
          <div class="brand">${c.brand}</div>
          <div class="name">${c.model}</div>
        </div>
        <div class="card-top-right">
          <div class="price">${c.price}<span> ex.</span></div>
          <div class="avail-row">
            ${c.avail
              ? `<div class="dealer-count-badge">
                  <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                  ${c.dealers} dealer${c.dealers>1?'s':''} nearby
                </div>
                <div class="avail-badge yes">✓ Available</div>`
              : `<div class="avail-badge no">⏳ Coming Soon</div>`
            }
          </div>
        </div>
      </div>
      <div class="specs">
        <div class="spec"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>${c.fuel}</div>
        <div class="spec"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>${c.seats} Seats</div>
        <div class="spec"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>${c.safety} Safety</div>
        <div class="spec"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>${c.mileage}</div>
      </div>
      <div class="ai-why"><p><strong>Why this match:</strong> ${c.why}</p></div>
      <div class="card-actions">
        <button class="btn-brochure" onclick="event.stopPropagation();downloadBrochure('${c.brand} ${c.model}')">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
          Brochure PDF
        </button>
        ${c.avail
          ? `<div class="card-select-cta">
              Book Test Drive
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 18l6-6-6-6"/></svg>
            </div>`
          : `<div class="card-select-cta" style="color:var(--amber)">
              Coming Soon
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            </div>`
        }
      </div>
    </div>
  `).join('');
}

function downloadBrochure(name){
  alert('📄 Downloading brochure for ' + name + '…\n\n(In production, this links to the partner-provided PDF brochure.)');
}

// ─── GO TO BOOKING ──────────────────────────
function goToBooking(id){
  const car = DB.find(c => c.id === id);
  if(!car) return;
  if(!car.avail){
    alert('This vehicle is coming soon to dealers in your area. We\'ll notify you when it\'s available!');
    return;
  }
  const p = new URLSearchParams({
    vehicle: car.brand + ' ' + car.model,
    vehicleId: car.id,
    price: car.price,
    lat: loc.lat||'', lng: loc.lng||'',
    city: loc.city||'', pincode: loc.pincode||''
  });
  window.location.href = 'booking.html?' + p.toString();
}

// ─── LOCATION MODAL ─────────────────────────
function openLocModal(){ document.getElementById('locModal').classList.add('show') }
function closeLocModal(){ document.getElementById('locModal').classList.remove('show') }
function modPincodeInput(){
  const v = document.getElementById('modPincode').value.trim();
  const map={'400001':'Mumbai','400050':'Mumbai','110001':'Delhi','560001':'Bangalore','411001':'Pune','500001':'Hyderabad','600001':'Chennai'};
  if(v.length===6 && map[v]){ loc.pincode=v; loc.city=map[v]; }
}
function saveLocation(){
  const v = document.getElementById('modPincode').value.trim();
  if(v.length===6){ loc.pincode=v; }
  const map={'400001':'Mumbai','400050':'Mumbai','110001':'Delhi','560001':'Bangalore','411001':'Pune','500001':'Hyderabad','600001':'Chennai'};
  if(map[loc.pincode]) loc.city=map[loc.pincode];
  document.getElementById('locText').textContent = loc.city ? (loc.pincode ? loc.city+', '+loc.pincode : loc.city) : 'Location not set';
  closeLocModal();
}
// close modal on overlay click
document.getElementById('locModal').addEventListener('click', function(e){ if(e.target===this) closeLocModal(); });
</script>
</body>
</html>
