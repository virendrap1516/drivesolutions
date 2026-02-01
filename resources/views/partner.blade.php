<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Partner With Us – Drive Solutions</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
*{margin:0;padding:0;box-sizing:border-box}
:root{--blue:#3B82F6;--blue-dark:#2563EB;--navy:#0F172A;--green:#10B981;--gray-900:#0F172A;--gray-700:#334155;--gray-600:#475569;--gray-400:#94A3B8;--gray-200:#E2E8F0;--gray-100:#F1F5F9}
body{font-family:'Inter',sans-serif;background:#fff;color:var(--gray-900);line-height:1.6}

/* ─── NAV ─── */
nav{background:rgba(255,255,255,0.97);backdrop-filter:blur(12px);border-bottom:1px solid var(--gray-200);padding:.9rem 0;position:sticky;top:0;z-index:100}
.nav-inner{max-width:1100px;margin:0 auto;padding:0 1.5rem;display:flex;justify-content:space-between;align-items:center}
.logo{display:flex;align-items:center;gap:.6rem;text-decoration:none;color:var(--gray-900);font-weight:800;font-size:1.25rem}
.logo .lb{width:34px;height:34px;background:linear-gradient(135deg,var(--blue),var(--blue-dark));border-radius:9px;display:flex;align-items:center;justify-content:center}
.nav-back{color:var(--gray-600);text-decoration:none;font-size:.82rem;font-weight:600;display:flex;align-items:center;gap:.3rem}
.nav-back:hover{color:var(--blue)}

/* ─── HERO ─── */
.hero{background:var(--navy);color:#fff;padding:4rem 1.5rem 3.5rem;text-align:center}
.hero-badge{display:inline-block;background:rgba(59,130,246,0.15);border:1px solid rgba(59,130,246,0.3);color:#60A5FA;padding:.4rem .9rem;border-radius:100px;font-size:.76rem;font-weight:600;margin-bottom:1.1rem}
.hero h1{font-size:clamp(2rem,4vw,2.8rem);font-weight:800;line-height:1.2;margin-bottom:.65rem}
.hero p{color:var(--gray-400);font-size:.95rem;max-width:520px;margin:0 auto;line-height:1.7}

/* ─── BENEFITS ─── */
.benefits{padding:3.5rem 1.5rem;background:#F8FAFC}
.benefits-inner{max-width:900px;margin:0 auto}
.benefits h2{font-size:1.6rem;font-weight:800;color:var(--gray-900);text-align:center;margin-bottom:.4rem}
.benefits .sub{text-align:center;color:var(--gray-600);font-size:.88rem;margin-bottom:2rem}
.ben-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:1rem}
.ben-card{background:#fff;border:1px solid var(--gray-200);border-radius:14px;padding:1.4rem 1.1rem}
.ben-card .icon{font-size:1.6rem;margin-bottom:.55rem}
.ben-card h4{font-size:.88rem;font-weight:700;color:var(--gray-900);margin-bottom:.3rem}
.ben-card p{font-size:.76rem;color:var(--gray-600);line-height:1.55}

/* ─── STATS ─── */
.stats{display:flex;justify-content:center;gap:2.5rem;flex-wrap:wrap;padding:2rem 1.5rem;background:#fff;border-top:1px solid var(--gray-200);border-bottom:1px solid var(--gray-200)}
.stat{text-align:center}
.stat .num{font-size:1.6rem;font-weight:800;color:var(--blue)}
.stat .lbl{font-size:.72rem;color:var(--gray-600);font-weight:500;margin-top:.12rem}

/* ─── FORM SECTION ─── */
.form-section{padding:3rem 1.5rem;background:#F8FAFC}
.form-wrap{max-width:600px;margin:0 auto;display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;align-items:start}
.form-left h2{font-size:1.5rem;font-weight:800;color:var(--gray-900);margin-bottom:.5rem}
.form-left p{font-size:.82rem;color:var(--gray-600);line-height:1.6;margin-bottom:1.25rem}
.checklist{list-style:none}
.checklist li{display:flex;align-items:flex-start;gap:.5rem;font-size:.78rem;color:var(--gray-700);margin-bottom:.5rem}
.checklist li .ck{width:18px;height:18px;background:rgba(16,185,129,0.1);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;margin-top:.05rem}

.form-card{background:#fff;border:1px solid var(--gray-200);border-radius:16px;padding:1.75rem}
.form-card h3{font-size:1rem;font-weight:800;color:var(--gray-900);margin-bottom:.25rem}
.form-card .fsub{font-size:.74rem;color:var(--gray-600);margin-bottom:1.25rem}
.fg{margin-bottom:.7rem}
.fg label{display:block;font-size:.73rem;font-weight:600;color:var(--gray-600);margin-bottom:.25rem}
.fg input,.fg select,.fg textarea{width:100%;padding:.58rem .7rem;border:1px solid var(--gray-200);border-radius:8px;font-size:.84rem;font-family:inherit;color:var(--gray-900);background:#fff;transition:.2s}
.fg input:focus,.fg select:focus,.fg textarea:focus{outline:none;border-color:var(--blue);box-shadow:0 0 0 3px rgba(59,130,246,0.1)}
.fg textarea{resize:vertical;min-height:70px}
.fg select{appearance:none;background-image:url("data:image/svg+xml,%3Csvg width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%2394A3B8' stroke-width='2'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right .65rem center}
.input-row{display:flex;gap:.5rem}
.input-row .fg{flex:1}
.submit-btn{width:100%;padding:.62rem;background:var(--blue);color:#fff;border:none;border-radius:9px;font-size:.88rem;font-weight:700;cursor:pointer;font-family:inherit;transition:.2s;margin-top:.4rem}
.submit-btn:hover{background:var(--blue-dark)}
.form-note{font-size:.68rem;color:var(--gray-400);text-align:center;margin-top:.6rem;line-height:1.5}

/* success state */
.success-state{display:none;text-align:center;padding:1.5rem 0}
.success-state .sicon{font-size:2.8rem;margin-bottom:.6rem}
.success-state h3{font-size:1.05rem;font-weight:800;color:var(--green);margin-bottom:.3rem}
.success-state p{font-size:.78rem;color:var(--gray-600);line-height:1.6}

/* ─── FOOTER ─── */
footer{background:#0F172A;padding:3rem 1.5rem 1.75rem}
.footer-inner{max-width:960px;margin:0 auto}
.footer-top{display:grid;grid-template-columns:1.4fr 1fr 1fr 1fr;gap:2rem;padding-bottom:2rem;border-bottom:1px solid rgba(255,255,255,0.08)}
.footer-brand .footer-logo{display:flex;align-items:center;gap:.5rem;margin-bottom:.75rem}
.footer-brand .fl-icon{width:30px;height:30px;background:linear-gradient(135deg,var(--blue),var(--blue-dark));border-radius:8px;display:flex;align-items:center;justify-content:center}
.footer-brand .fl-name{font-size:1.05rem;font-weight:800;color:#fff}
.footer-brand p{font-size:.75rem;color:var(--gray-400);line-height:1.65;max-width:260px}
.footer-col h5{font-size:.72rem;font-weight:700;color:var(--gray-400);text-transform:uppercase;letter-spacing:.08em;margin-bottom:.9rem}
.footer-col ul{list-style:none}
.footer-col ul li{margin-bottom:.5rem}
.footer-col ul li a{color:var(--gray-400);text-decoration:none;font-size:.78rem;transition:.2s}
.footer-col ul li a:hover{color:#fff}
.footer-bottom{display:flex;justify-content:space-between;align-items:center;padding-top:1.25rem;flex-wrap:wrap;gap:.75rem}
.footer-bottom .copyright{font-size:.72rem;color:var(--gray-600)}
.footer-socials{display:flex;gap:.9rem}
.footer-socials a{color:var(--gray-400);text-decoration:none;display:flex;align-items:center;justify-content:center;width:30px;height:30px;border-radius:6px;border:1px solid rgba(255,255,255,0.1);transition:.2s}
.footer-socials a:hover{border-color:var(--blue);color:var(--blue)}
@media(max-width:640px){.footer-top{grid-template-columns:1fr 1fr;gap:1.5rem}.footer-bottom{flex-direction:column;align-items:flex-start}}

@media(max-width:640px){
  .ben-grid{grid-template-columns:1fr}
  .form-wrap{grid-template-columns:1fr}
  .form-left{display:none}
}
</style>
</head>
<body>

<!-- NAV -->
<nav>
  <div class="nav-inner">
    <a href="index.html" class="logo"><div class="lb"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2L2 7v10c0 5.55 4.45 10 10 10s10-4.45 10-10V7L12 2z" fill="#fff" fill-opacity="0.15"/><path d="M12 8v8M8 12h8"/></svg></div>Drive Solutions</a>
    <a href="index.html" class="nav-back"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg>Back to Home</a>
  </div>
</nav>

<!-- HERO -->
<section class="hero">
  <div class="hero-badge">🤝 Partner Program</div>
  <h1>Grow your dealership<br>with confirmed test drives</h1>
  <p>Join Drive Solutions and receive verified, qualified leads. Zero junk. We handle discovery, verification, and confirmation — you just deliver great test drives.</p>
</section>

<!-- BENEFITS -->
<section class="benefits">
  <div class="benefits-inner">
    <h2>Why Partner With Us?</h2>
    <p class="sub">Everything you need to fill your showroom — without the noise</p>
    <div class="ben-grid">
      <div class="ben-card"><div class="icon">✅</div><h4>Confirmed Leads Only</h4><p>Every lead is phone-verified and confirmed via a call before it reaches you. No more chasing ghosts.</p></div>
      <div class="ben-card"><div class="icon">🎯</div><h4>Qualified Buyers</h4><p>We ask about timeline, budget, and financing on the confirmation call. You get full context with every lead.</p></div>
      <div class="ben-card"><div class="icon">📈</div><h4>Higher Show-Up Rate</h4><p>Our reminders and confirmation process delivers 70%+ show-up rates vs the industry average of 30-40%.</p></div>
      <div class="ben-card"><div class="icon">💰</div><h4>Free for 1-2 Months</h4><p>We're proving the model first. Get confirmed test drive leads at zero cost during our launch period.</p></div>
      <div class="ben-card"><div class="icon">🎙️</div><h4>Call Recordings Included</h4><p>Every confirmation call is recorded. You receive the recording along with the lead — full context guaranteed.</p></div>
      <div class="ben-card"><div class="icon">📊</div><h4>Real-Time Dashboard</h4><p>Track your leads, show-ups, and conversions. Full transparency on every booking we send your way.</p></div>
    </div>
  </div>
</section>

<!-- STATS -->
<div class="stats">
  <div class="stat"><div class="num">70%+</div><div class="lbl">Show-up Rate</div></div>
  <div class="stat"><div class="num">500-1K</div><div class="lbl">Monthly Enquiries</div></div>
  <div class="stat"><div class="num">₹0</div><div class="lbl">Cost for 1-2 Months</div></div>
  <div class="stat"><div class="num">3x</div><div class="lbl">Better Than Industry Avg</div></div>
</div>

<!-- FORM -->
<section class="form-section">
  <div class="form-wrap">
    <div class="form-left">
      <h2>Get Started<br>in 5 Minutes</h2>
      <p>Fill in the form and our team will reach out within 24 hours to set up your account and integrate your dealership.</p>
      <ul class="checklist">
        <li><div class="ck"><svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="var(--green)" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg></div>Free onboarding & setup</li>
        <li><div class="ck"><svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="var(--green)" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg></div>We collect brochures & details from you</li>
        <li><div class="ck"><svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="var(--green)" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg></div>Start receiving leads in 48 hours</li>
        <li><div class="ck"><svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="var(--green)" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg></div>Dedicated account manager</li>
      </ul>
    </div>

    <div class="form-card">
      <!-- Form state -->
      <div id="formView">
        <h3>Let's Get Started</h3>
        <p class="fsub">Tell us about your dealership</p>

        <div class="input-row">
          <div class="fg"><label>Contact Name</label><input type="text" id="fName" placeholder="Amit Sharma"></div>
          <div class="fg"><label>Designation</label><input type="text" id="fDesig" placeholder="General Manager"></div>
        </div>
        <div class="fg"><label>Dealership / Company Name</label><input type="text" id="fDealer" placeholder="AutoMax Motors"></div>
        <div class="input-row">
          <div class="fg"><label>Phone Number</label><input type="tel" id="fPhone" placeholder="+91 98765 43210"></div>
          <div class="fg"><label>Email</label><input type="email" id="fEmail" placeholder="amit@automax.com"></div>
        </div>
        <div class="fg">
          <label>Brand(s) You Represent</label>
          <select id="fBrand">
            <option value="" disabled selected>Select brand</option>
            <option>Tata Motors</option>
            <option>Hyundai</option>
            <option>Mahindra</option>
            <option>Toyota</option>
            <option>Kia</option>
            <option>Maruti Suzuki</option>
            <option>Honda</option>
            <option>Volkswagen</option>
            <option>Mercedes-Benz</option>
            <option>BMW</option>
            <option>Audi</option>
            <option>Other</option>
          </select>
        </div>
        <div class="fg">
          <label>City / Location</label>
          <input type="text" id="fCity" placeholder="Mumbai">
        </div>
        <div class="fg">
          <label>How many test drives do you handle per month?</label>
          <select id="fVolume">
            <option value="" disabled selected>Select range</option>
            <option>Less than 10</option>
            <option>10 – 30</option>
            <option>30 – 50</option>
            <option>50+</option>
          </select>
        </div>
        <div class="fg">
          <label>Anything else you'd like to share?</label>
          <textarea id="fNotes" placeholder="e.g. We have 3 locations, interested in EV segment, currently running offers…"></textarea>
        </div>
        <button class="submit-btn" onclick="submitForm()">Submit & Get Started →</button>
        <p class="form-note">We'll get back to you within 24 hours. No spam, no unsolicited calls.</p>
      </div>

      <!-- Success state -->
      <div class="success-state" id="successView">
        <div class="sicon">🎉</div>
        <h3>Thank You!</h3>
        <p>We've received your details. Our team will contact you within <strong>24 hours</strong> to set up your account and get you started with confirmed test drive leads.</p>
      </div>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer>
  <div class="footer-inner">
    <div class="footer-top">
      <div class="footer-brand">
        <div class="footer-logo">
          <div class="fl-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2L2 7v10c0 5.55 4.45 10 10 10s10-4.45 10-10V7L12 2z" fill="#fff" fill-opacity="0.15"/><path d="M12 8v8M8 12h8"/></svg></div>
          <span class="fl-name">Drive Solutions</span>
        </div>
        <p>Making vehicle discovery simple. From search to purchase, we're with you every step of the way.</p>
      </div>
      <div class="footer-col">
        <h5>Product</h5>
        <ul>
          <li><a href="index.html#how">How It Works</a></li>
          <li><a href="#">AI Matching</a></li>
          <li><a href="#">Test Drive Booking</a></li>
          <li><a href="#">Vehicle Compare</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h5>Partners</h5>
        <ul>
          <li><a href="partner.html">Dealer Program</a></li>
          <li><a href="#">OEM Integration</a></li>
          <li><a href="#">Lead Pricing</a></li>
          <li><a href="#">Partner Dashboard</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h5>Company</h5>
        <ul>
          <li><a href="#">About Us</a></li>
          <li><a href="#">Contact</a></li>
          <li><a href="#">Privacy Policy</a></li>
          <li><a href="#">Terms of Service</a></li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <span class="copyright">© 2026 Drive Solutions. Making vehicle discovery simple.</span>
      <div class="footer-socials">
        <a href="#"><svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg></a>
        <a href="#"><svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg></a>
        <a href="#"><svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg></a>
        <a href="#"><svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg></a>
      </div>
    </div>
  </div>
</footer>

<script>
function submitForm(){
  // Basic validation
  const name = document.getElementById('fName').value.trim();
  const dealer = document.getElementById('fDealer').value.trim();
  const phone = document.getElementById('fPhone').value.trim();
  const email = document.getElementById('fEmail').value.trim();

  if(!name){ alert('Please enter your name.'); return; }
  if(!dealer){ alert('Please enter your dealership name.'); return; }
  if(!phone){ alert('Please enter your phone number.'); return; }
  if(!email){ alert('Please enter your email.'); return; }

  // Show success
  document.getElementById('formView').style.display='none';
  document.getElementById('successView').style.display='block';
}
</script>
</body>
</html>
