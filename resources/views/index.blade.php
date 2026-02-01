<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Drive Solutions – Your Complete Car Purchase Solution</title>
<link rel="icon" type="image/png" href="{{ asset('images/48x48%20icon.png') }}">
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
*{margin:0;padding:0;box-sizing:border-box}
:root{
  --blue:#3B82F6;--blue-dark:#2563EB;--navy:#0F172A;
  --gray-900:#0F172A;--gray-700:#334155;--gray-600:#475569;--gray-400:#94A3B8;--gray-200:#E2E8F0;--gray-100:#F1F5F9;
  --green:#10B981;
}
body{font-family:'Inter',sans-serif;background:#fff;color:var(--gray-900);line-height:1.6;overflow-x:hidden}

/* ─── NAV ─── */
nav{position:fixed;top:0;left:0;right:0;z-index:1000;background:rgba(255,255,255,0.97);backdrop-filter:blur(12px);border-bottom:1px solid var(--gray-200);padding:.75rem 0;transition:.3s}
.nav-inner{max-width:1100px;margin:0 auto;padding:0 1.5rem;display:flex;justify-content:space-between;align-items:center}
.logo{display:flex;align-items:center;gap:.55rem;text-decoration:none;color:var(--gray-900);font-weight:800;font-size:1.2rem;flex-shrink:0}
.logo-icon{width:34px;height:34px;background:linear-gradient(135deg,var(--blue),var(--blue-dark));border-radius:9px;display:flex;align-items:center;justify-content:center}

/* nav links center */
.nav-links{display:flex;align-items:center;gap:1.75rem;position:absolute;left:50%;transform:translateX(-50%)}
.nav-links a{color:var(--gray-600);text-decoration:none;font-size:.82rem;font-weight:600;transition:.2s;position:relative;padding:.25rem 0}
.nav-links a::after{content:'';position:absolute;bottom:-2px;left:0;width:0;height:2px;background:var(--blue);border-radius:1px;transition:.25s}
.nav-links a:hover{color:var(--blue)}
.nav-links a:hover::after{width:100%}

/* nav right actions */
.nav-actions{display:flex;align-items:center;gap:.65rem;flex-shrink:0}
.btn-login{color:var(--gray-700);background:none;border:1px solid var(--gray-200);padding:.42rem .95rem;border-radius:8px;font-weight:600;font-size:.82rem;cursor:pointer;font-family:inherit;transition:.2s}
.btn-login:hover{border-color:var(--blue);color:var(--blue)}
.btn-register{background:var(--blue);color:#fff;border:none;padding:.42rem .95rem;border-radius:8px;font-weight:700;font-size:.82rem;cursor:pointer;font-family:inherit;transition:.2s}
.btn-register:hover{background:var(--blue-dark)}

/* mobile nav toggle */
.nav-toggle{display:none;background:none;border:none;cursor:pointer;padding:.3rem}

/* ─── HERO ─── */
.hero{min-height:100vh;display:flex;align-items:center;justify-content:center;padding:7rem 1.5rem 4rem;background:linear-gradient(180deg,#FAFBFC 0%,#fff 100%)}
.hero-inner{max-width:780px;width:100%;text-align:center}
.hero-badge{display:inline-block;background:#FEF3C7;color:#92400E;padding:.45rem 1.1rem;border-radius:100px;font-size:.82rem;font-weight:600;margin-bottom:1.75rem}
h1{font-size:clamp(2.6rem,5vw,3.6rem);font-weight:800;line-height:1.15;color:var(--gray-900);letter-spacing:-.02em;margin-bottom:1.1rem}
h1 .accent{color:var(--blue)}
.hero-sub{font-size:1.15rem;color:var(--gray-600);max-width:560px;margin:0 auto 2.5rem;line-height:1.7}

/* ─── SEARCH ─── */
.search-box{background:#fff;border-radius:16px;padding:.9rem;box-shadow:0 20px 60px rgba(0,0,0,0.07),0 0 0 1px var(--gray-200);margin-bottom:1.75rem}
.search-row{display:flex;align-items:center;gap:.75rem;background:var(--gray-100);border:2px solid transparent;border-radius:12px;padding:.65rem .85rem;transition:.3s}
.search-row:focus-within{background:#fff;border-color:var(--blue);box-shadow:0 0 0 4px rgba(59,130,246,0.1)}
.search-row input{flex:1;border:none;background:transparent;font-size:1rem;color:var(--gray-900);outline:none;font-family:inherit;font-weight:500}
.search-row input::placeholder{color:var(--gray-400)}
.mic-btn{width:42px;height:42px;border-radius:10px;background:linear-gradient(135deg,var(--blue),var(--blue-dark));border:none;color:#fff;cursor:pointer;display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 4px 12px rgba(59,130,246,0.3);transition:.2s}
.mic-btn:hover{transform:translateY(-1px);box-shadow:0 6px 16px rgba(59,130,246,0.4)}
.mic-btn.recording{animation:micPulse 1.4s ease-in-out infinite}
@keyframes micPulse{0%,100%{box-shadow:0 4px 12px rgba(59,130,246,0.3)}50%{box-shadow:0 6px 24px rgba(239,68,68,0.6);background:linear-gradient(135deg,#EF4444,#DC2626)}}

/* ─── CHIPS ─── */
.chips{display:flex;flex-wrap:wrap;gap:.6rem;justify-content:center;margin-bottom:3.5rem}
.chip{background:var(--gray-100);border:1px solid var(--gray-200);color:var(--gray-700);padding:.5rem 1.1rem;border-radius:100px;font-size:.85rem;font-weight:500;cursor:pointer;transition:.25s;font-family:inherit}
.chip:hover{background:var(--blue);color:#fff;border-color:var(--blue);transform:translateY(-1px)}

/* ─── HOW IT WORKS ─── */
.how{padding:5rem 1.5rem;background:#fff}
.how-inner{max-width:1000px;margin:0 auto;text-align:center}
.how h2{font-size:2.2rem;font-weight:800;color:var(--gray-900);margin-bottom:.6rem}
.how .sub{font-size:1.05rem;color:var(--gray-600);margin-bottom:3rem}
.steps-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:1.25rem}
.step-card{background:var(--gray-100);border-radius:14px;padding:1.75rem 1.25rem;border:1px solid var(--gray-200);transition:.2s}
.step-card:hover{border-color:var(--blue);transform:translateY(-2px);box-shadow:0 8px 24px rgba(59,130,246,0.08)}
.step-num{width:34px;height:34px;background:var(--navy);color:#fff;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:.78rem;font-weight:700;margin:0 auto 1rem}
.step-card h4{font-size:.92rem;font-weight:700;color:var(--gray-900);margin-bottom:.35rem}
.step-card p{font-size:.78rem;color:var(--gray-600);line-height:1.55}

/* ─── BENEFITS ─── */
.benefits{padding:5rem 1.5rem;background:linear-gradient(180deg,#F8FAFC 0%,#fff 100%)}
.benefits-inner{max-width:1100px;margin:0 auto}
.benefits h2{font-size:2.2rem;font-weight:800;color:var(--gray-900);margin-bottom:.6rem;text-align:center}
.benefits .sub{font-size:1.05rem;color:var(--gray-600);margin-bottom:3.5rem;text-align:center}
.benefits-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:1.5rem}
.benefit-card{background:#fff;border-radius:16px;padding:2rem;border:1px solid var(--gray-200);transition:.2s;display:flex;gap:1.25rem}
.benefit-card:hover{border-color:var(--blue);box-shadow:0 12px 32px rgba(59,130,246,0.08);transform:translateY(-2px)}
.benefit-icon{width:52px;height:52px;background:linear-gradient(135deg,var(--blue),var(--blue-dark));border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.benefit-content h3{font-size:1.05rem;font-weight:700;color:var(--gray-900);margin-bottom:.4rem}
.benefit-content p{font-size:.85rem;color:var(--gray-600);line-height:1.6}

/* ─── PARTNER CTA ─── */
.partner-cta{background:var(--navy);padding:3.5rem 1.5rem;text-align:center}
.partner-cta h2{color:#fff;font-size:1.7rem;font-weight:800;margin-bottom:.5rem}
.partner-cta p{color:var(--gray-400);font-size:.92rem;max-width:500px;margin:0 auto 1.25rem;line-height:1.6}
.partner-cta a{display:inline-block;border:1px solid rgba(255,255,255,0.3);color:#fff;padding:.6rem 1.5rem;border-radius:10px;text-decoration:none;font-size:.88rem;font-weight:600;transition:.2s}
.partner-cta a:hover{background:rgba(255,255,255,0.08);border-color:rgba(255,255,255,0.5)}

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

/* ─── LOCATION MODAL ─── */
.modal-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,0.45);z-index:2000;align-items:center;justify-content:center;padding:1rem}
.modal-overlay.show{display:flex}
.modal{background:#fff;border-radius:18px;padding:2rem;max-width:420px;width:100%;box-shadow:0 25px 60px rgba(0,0,0,0.18);position:relative}
.modal-close{position:absolute;top:.85rem;right:.85rem;background:none;border:none;color:var(--gray-400);cursor:pointer;font-size:1.4rem;line-height:1}
.modal-close:hover{color:var(--gray-900)}
.modal h3{font-size:1.15rem;font-weight:800;color:var(--gray-900);margin-bottom:.3rem}
.modal .modal-sub{font-size:.78rem;color:var(--gray-600);margin-bottom:1.25rem}
.modal label{display:block;font-size:.75rem;font-weight:600;color:var(--gray-600);margin-bottom:.3rem;margin-top:.6rem}
.modal input{width:100%;padding:.65rem .8rem;border:1px solid var(--gray-200);border-radius:9px;font-size:.88rem;font-family:inherit;color:var(--gray-900)}
.modal input:focus{outline:none;border-color:var(--blue);box-shadow:0 0 0 3px rgba(59,130,246,0.12)}
.modal .or{text-align:center;color:var(--gray-400);font-size:.72rem;margin:1rem 0;position:relative}
.modal .or::before,.modal .or::after{content:'';position:absolute;top:50%;width:35%;height:1px;background:var(--gray-200)}
.modal .or::before{left:0}.modal .or::after{right:0}
.modal .map-pick-btn{width:100%;padding:.6rem;border:1px solid var(--gray-200);border-radius:9px;background:#fff;font-size:.82rem;color:var(--gray-600);cursor:pointer;font-family:inherit;display:flex;align-items:center;justify-content:center;gap:.45rem;transition:.2s}
.modal .map-pick-btn:hover{border-color:var(--blue);color:var(--blue)}
.modal .gps-btn{width:100%;padding:.55rem;border:1px solid var(--gray-200);border-radius:9px;background:var(--gray-100);font-size:.8rem;color:var(--gray-700);cursor:pointer;font-family:inherit;display:flex;align-items:center;justify-content:center;gap:.4rem;margin-top:.5rem;transition:.2s}
.modal .gps-btn:hover{border-color:var(--blue);background:rgba(59,130,246,0.06);color:var(--blue)}
.modal-footer{margin-top:1.25rem;display:flex;gap:.6rem}
.modal-footer button{flex:1;padding:.6rem;border-radius:9px;font-size:.82rem;font-weight:700;cursor:pointer;font-family:inherit;border:none;transition:.2s}
.btn-cancel{background:var(--gray-100);color:var(--gray-600)}
.btn-cancel:hover{background:var(--gray-200)}
.btn-confirm{background:var(--blue);color:#fff}
.btn-confirm:hover{background:var(--blue-dark)}
.loc-detected{display:none;align-items:center;gap:.4rem;background:rgba(16,185,129,0.08);border:1px solid rgba(16,185,129,0.2);border-radius:8px;padding:.4rem .7rem;margin-top:.75rem;font-size:.75rem;color:var(--green);font-weight:600}
.loc-detected.show{display:flex}

/* ─── AUTH MODAL ─── */
.auth-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,0.4);z-index:2000;align-items:center;justify-content:center;padding:1rem}
.auth-overlay.show{display:flex}
.auth-modal{background:#fff;border-radius:16px;padding:2rem;max-width:380px;width:100%;position:relative}
.auth-modal-close{position:absolute;top:.75rem;right:.8rem;background:none;border:none;color:var(--gray-400);cursor:pointer;font-size:1.35rem}
.auth-modal-close:hover{color:var(--gray-900)}
.auth-tabs{display:flex;gap:.5rem;background:var(--gray-100);border-radius:9px;padding:.25rem;margin-bottom:1.25rem}
.auth-tab{flex:1;padding:.42rem;border-radius:7px;border:none;background:none;font-size:.8rem;font-weight:600;color:var(--gray-600);cursor:pointer;font-family:inherit;transition:.2s}
.auth-tab.active{background:#fff;color:var(--blue);box-shadow:0 1px 3px rgba(0,0,0,0.08)}
.auth-panel{display:none}
.auth-panel.show{display:block}
.auth-panel .fg{margin-bottom:.65rem}
.auth-panel .fg label{display:block;font-size:.73rem;font-weight:600;color:var(--gray-600);margin-bottom:.22rem}
.auth-panel .fg input{width:100%;padding:.55rem .7rem;border:1px solid var(--gray-200);border-radius:8px;font-size:.84rem;font-family:inherit;color:var(--gray-900)}
.auth-panel .fg input:focus{outline:none;border-color:var(--blue);box-shadow:0 0 0 3px rgba(59,130,246,0.1)}
.auth-submit{width:100%;padding:.58rem;background:var(--blue);color:#fff;border:none;border-radius:8px;font-size:.85rem;font-weight:700;cursor:pointer;font-family:inherit;transition:.2s;margin-top:.35rem}
.auth-submit:hover{background:var(--blue-dark)}
.auth-divider{text-align:center;font-size:.7rem;color:var(--gray-400);margin:1rem 0;position:relative}
.auth-divider::before,.auth-divider::after{content:'';position:absolute;top:50%;width:35%;height:1px;background:var(--gray-200)}
.auth-divider::before{left:0}.auth-divider::after{right:0}
.auth-google{width:100%;padding:.52rem;border:1px solid var(--gray-200);border-radius:8px;background:#fff;font-size:.8rem;color:var(--gray-700);cursor:pointer;font-family:inherit;display:flex;align-items:center;justify-content:center;gap:.45rem;transition:.2s}
.auth-google:hover{border-color:#4285F4;background:rgba(66,133,244,0.04)}

@media(max-width:900px){
  .nav-links{display:none}
  .nav-toggle{display:flex}
  .benefits-grid{grid-template-columns:1fr}
}
@media(max-width:640px){
  .steps-grid{grid-template-columns:repeat(2,1fr)}
  .hero-sub{font-size:1rem}
  .footer-top{grid-template-columns:1fr 1fr;gap:1.5rem}
  .footer-bottom{flex-direction:column;align-items:flex-start}
  .steps-grid{grid-template-columns:1fr}
}
</style>
</head>
<body>

<nav>
  <div class="nav-inner">
    <a href="/" class="logo">
      <img src="{{ asset('images/180x180%20icon.png') }}" alt="Drive Solutions" style="width: 34px; height: 34px; border-radius: 9px;">
           Drive Solutions
    </a>
    <!-- Center nav links -->
    <div class="nav-links">
      <a href="#how">How It Works</a>
    </div>

    <!-- Right actions -->
   <div class="nav-actions">
   <button class="btn-login" onclick="window.location.href='{{ route('login') }}'">Login</button>
   <button class="btn-register" onclick="window.location.href='{{ route('register') }}'">Register</button>
   </div>

    <!-- Mobile toggle -->
   <button class="nav-toggle" onclick="window.location.href='/register'">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="var(--gray-700)" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
    </button>
  </div>
</nav>

<section class="hero">
  <div class="hero-inner">
    <div class="hero-badge">🚗 Your Complete Car Purchase Platform</div>
    <h1>Find your perfect vehicle.<br><span class="accent">Get the best deal today.</span></h1>
    <p class="hero-sub">Tell us what you need — we'll find the perfect vehicle, book your test drive, get you the best dealer price, arrange financing, and help with insurance. Your complete car buying solution.</p>
    <div class="search-box">
      <div class="search-row">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--gray-400)" stroke-width="2" style="flex-shrink:0"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
        <input type="text" id="searchInput" placeholder="e.g. Family SUV under 15 lakhs, need test drive + financing…" onkeydown="if(event.key==='Enter')doSearch()">
        <button class="mic-btn" id="micBtn" onclick="toggleMic()" title="Voice search">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2"><rect x="9" y="1" width="6" height="12" rx="3"/><path d="M19 10v1a7 7 0 0 1-14 0v-1"/><path d="M12 18v4"/><path d="M8 22h8"/></svg>
        </button>
      </div>
    </div>
    <div class="chips">
      <div class="chip" onclick="setChip('Family SUV under 15 lakhs')">Family SUV under ₹15L</div>
      <div class="chip" onclick="setChip('Electric car under 20 lakhs')">Electric Car under ₹20L</div>
      <div class="chip" onclick="setChip('Best bike for daily commute')">Daily Commute Bike</div>
      <div class="chip" onclick="setChip('Luxury sedan for long drives')">Luxury Sedan</div>
      <div class="chip" onclick="setChip('Compact hatchback for city')">City Hatchback</div>
    </div>
  </div>
</section>

<section class="how" id="how">
  <div class="how-inner">
    <h2>How It Works</h2>
    <p class="sub">From search to purchase — we handle everything</p>
    <div class="steps-grid">
      <div class="step-card"><div class="step-num">1</div><h4>Tell Us Your Need</h4><p>Share your requirements in plain language or by voice.</p></div>
      <div class="step-card"><div class="step-num">2</div><h4>AI Finds Best Match</h4><p>Get personalized vehicle recommendations with best dealer prices.</p></div>
      <div class="step-card"><div class="step-num">3</div><h4>Test Drive</h4><p>Book test drive at nearest store. We confirm and remind you.</p></div>
      <div class="step-card"><div class="step-num">4</div><h4>Best Deal</h4><p>Get discounts, financing options & insurance in one place.</p></div>
    </div>
  </div>
</section>

<section class="benefits">
  <div class="benefits-inner">
    <h2>Everything You Need to Buy Your Dream Car</h2>
    <p class="sub">We don't just help you find cars — we help you get the best deal</p>
    <div class="benefits-grid">
      <div class="benefit-card">
        <div class="benefit-icon">
          <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2">
            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
            <circle cx="12" cy="10" r="3"/>
          </svg>
        </div>
        <div class="benefit-content">
          <h3>Test Drive from Nearest Store</h3>
          <p>Book confirmed test drives at authorized dealerships closest to you. We handle scheduling, confirmations, and reminders so you can focus on the drive.</p>
        </div>
      </div>
      
      <div class="benefit-card">
        <div class="benefit-icon">
          <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2">
            <path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
          </svg>
        </div>
        <div class="benefit-content">
          <h3>Best Dealer Discounts</h3>
          <p>Access exclusive dealer pricing and discounts not available to walk-in customers. We negotiate on your behalf to get you the lowest price possible.</p>
        </div>
      </div>
      
      <div class="benefit-card">
        <div class="benefit-icon">
          <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2">
            <rect x="2" y="7" width="20" height="14" rx="2"/>
            <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/>
          </svg>
        </div>
        <div class="benefit-content">
          <h3>Better Financing Options</h3>
          <p>Compare loan offers from multiple banks and NBFCs. Get pre-approved financing with competitive interest rates tailored to your credit profile.</p>
        </div>
      </div>
      
      <div class="benefit-card">
        <div class="benefit-icon">
          <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2">
            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
          </svg>
        </div>
        <div class="benefit-content">
          <h3>Insurance Assistance</h3>
          <p>Get instant insurance quotes from top providers. We help you understand coverage options and choose the best policy for your new vehicle.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<div class="partner-cta">
  <h2>Are you a dealer or OEM?</h2>
  <p>Get confirmed, verified test drive bookings. Zero junk leads. We handle everything — from discovery to confirmation.</p>
  <a href="/partner">Learn Partner Benefits →</a>
</div>

<!-- FOOTER -->
<footer>
  <div class="footer-inner">
    <div class="footer-top">
      <div class="footer-brand">
        <div class="footer-logo">
          <div class="fl-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2L2 7v10c0 5.55 4.45 10 10 10s10-4.45 10-10V7L12 2z" fill="#fff" fill-opacity="0.15"/><path d="M12 8v8M8 12h8"/></svg></div>
          <span class="fl-name">Drive Solutions</span>
        </div>
        <p>Your complete car purchase platform. From discovery to financing, we help you get the best deal on your dream vehicle.</p>
      </div>
      <div class="footer-col">
        <h5>Product</h5>
        <ul>
          <li><a href="#how">How It Works</a></li>
          <li><a href="#">Test Drive Booking</a></li>
          <li><a href="#">Best Dealer Prices</a></li>
          <li><a href="#">Financing Options</a></li>
          <li><a href="#">Insurance Assistance</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h5>Partners</h5>
        <ul>
          <li><a href="partner">Dealer Program</a></li>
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

<!-- LOCATION MODAL -->
<div class="modal-overlay" id="locModal">
  <div class="modal">
    <button class="modal-close" onclick="closeLocModal()">×</button>
    <h3>📍 Where are you looking?</h3>
    <p class="modal-sub">We'll find the best vehicles and dealers near you.</p>
    <label>Enter your pincode</label>
    <input type="text" id="modalPincode" placeholder="e.g. 400001" maxlength="6" oninput="onPincodeInput()">
    <div class="loc-detected" id="locDetected">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
      <span id="locDetectedText">Mumbai, 400001</span>
    </div>
    <div class="or">or</div>
    <button class="map-pick-btn" onclick="openGoogleMaps()">
      <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
      Pick on Google Maps
    </button>
    <button class="gps-btn" onclick="detectGPS()">
      <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="3"/><line x1="12" y1="2" x2="12" y2="5"/><line x1="12" y1="19" x2="12" y2="22"/><line x1="2" y1="12" x2="5" y2="12"/><line x1="19" y1="12" x2="22" y2="12"/></svg>
      Use my current location
    </button>
    <div class="modal-footer">
      <button class="btn-cancel" onclick="skipLocation()">Skip</button>
      <button class="btn-confirm" onclick="confirmLocation()">Continue</button>
    </div>
  </div>
</div>

<script>
// ─── VOICE ──────────────────────────────────
let recognition=null,isRecording=false;
function toggleMic(){
  if(!('webkitSpeechRecognition' in window)&&!('SpeechRecognition' in window)){alert('Voice search works in Chrome or Edge.');return}
  if(isRecording){recognition.stop();return}
  const S=window.SpeechRecognition||window.webkitSpeechRecognition;
  recognition=new S();recognition.lang='en-IN';recognition.interimResults=true;
  recognition.onstart=()=>{isRecording=true;document.getElementById('micBtn').classList.add('recording')};
  recognition.onresult=(e)=>{let t='';for(let i=e.resultIndex;i<e.results.length;i++)t+=e.results[i][0].transcript;document.getElementById('searchInput').value=t};
  recognition.onend=()=>{isRecording=false;document.getElementById('micBtn').classList.remove('recording')};
  recognition.onerror=()=>{isRecording=false;document.getElementById('micBtn').classList.remove('recording')};
  recognition.start();
}
function setChip(t){document.getElementById('searchInput').value=t;doSearch()}

// ─── SEARCH / LOCATION ──────────────────────
let pendingQuery='',locLat=null,locLng=null,locCity='',locPincode='';
function doSearch(){
  const q=document.getElementById('searchInput').value.trim();
  if(!q){document.getElementById('searchInput').focus();return}
  pendingQuery=q;
  document.getElementById('locModal').classList.add('show');
}
function closeLocModal(){document.getElementById('locModal').classList.remove('show')}
function skipLocation(){closeLocModal();goToSearching()}
function goToSearching(){
  const p = new URLSearchParams({
    q: pendingQuery, 
    lat: locLat || '', 
    lng: locLng || '', 
    city: locCity, 
    pincode: locPincode
  });
  
  
  window.location.href = "{{ route('searching') }}?" + p.toString();
}
function onPincodeInput(){
  const v=document.getElementById('modalPincode').value.trim();
  const map={'400001':'Mumbai','400050':'Mumbai','400053':'Mumbai','110001':'Delhi','110007':'Delhi','560001':'Bangalore','411001':'Pune','500001':'Hyderabad','600001':'Chennai'};
  if(v.length===6){locPincode=v;locCity=map[v]||'';if(locCity){showLocDetected(locCity+', '+locPincode)}}
}
function detectGPS(){
  if(!navigator.geolocation){alert('Not supported. Enter pincode.');return}
  navigator.geolocation.getCurrentPosition(pos=>{
    locLat=pos.coords.latitude;locLng=pos.coords.longitude;
    fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${locLat}&lon=${locLng}`)
      .then(r=>r.json()).then(d=>{
        locCity=d.address.city||d.address.town||'';
        locPincode=d.address.postcode||'';
        document.getElementById('modalPincode').value=locPincode;
        showLocDetected((locCity?locCity+', ':'')+locPincode);
      }).catch(()=>{});
  },()=>{alert('Access denied. Please enter pincode manually.')});
}
function openGoogleMaps(){ 
    window.open('https://www.google.com/maps', '_blank'); 
    alert('Find your location on Google Maps, copy the pincode, and paste it here.');
}
function showLocDetected(t){
    document.getElementById('locDetected').classList.add('show');
    document.getElementById('locDetectedText').textContent = t;
}

function confirmLocation(){
    closeLocModal();
    goToSearching();
}

// close on overlay click
document.getElementById('locModal').addEventListener('click',function(e){if(e.target===this)closeLocModal()});
</script>
</body>
</html>
