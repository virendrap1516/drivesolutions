<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Booking Confirmed – Drive Solutions</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
*{margin:0;padding:0;box-sizing:border-box}
:root{--blue:#3B82F6;--blue-dark:#2563EB;--navy:#0F172A;--green:#10B981;--green-light:#D1FAE5;--amber:#F59E0B;--gray-900:#0F172A;--gray-700:#334155;--gray-600:#475569;--gray-400:#94A3B8;--gray-200:#E2E8F0;--gray-100:#F1F5F9;--wp-green:#25D366;--wp-dark:#075E54}
body{font-family:'Inter',sans-serif;background:#F8FAFC;color:var(--gray-900);min-height:100vh}

/* ─── TOP ─── */
.top-bar{background:#fff;border-bottom:1px solid var(--gray-200);padding:.75rem 1.25rem;display:flex;align-items:center;justify-content:center}
.logo{display:flex;align-items:center;gap:.4rem;text-decoration:none;color:var(--gray-900);font-weight:800;font-size:1rem}
.logo .lb{width:28px;height:28px;background:linear-gradient(135deg,var(--blue),var(--blue-dark));border-radius:7px;display:flex;align-items:center;justify-content:center}

/* ─── HERO CONFIRM ─── */
.confirm-hero{background:linear-gradient(135deg,#ECFDF5,#D1FAE5);border-bottom:1px solid rgba(16,185,129,0.2);padding:1.75rem 1.25rem;text-align:center}
.confirm-hero .icon{font-size:2.6rem;margin-bottom:.5rem}
.confirm-hero h1{font-size:1.25rem;font-weight:800;color:#065F46;margin-bottom:.25rem}
.confirm-hero p{font-size:.78rem;color:#047857;max-width:380px;margin:0 auto}

/* ─── MAIN ─── */
.main{max-width:520px;margin:1.25rem auto;padding:0 1.25rem 2.5rem}

/* section cards */
.section-card{background:#fff;border:1px solid var(--gray-200);border-radius:14px;padding:1.1rem;margin-bottom:.85rem}
.section-card h3{font-size:.78rem;font-weight:700;color:var(--gray-400);text-transform:uppercase;letter-spacing:.06em;margin-bottom:.7rem}

/* booking details grid */
.detail-row{display:flex;justify-content:space-between;align-items:center;padding:.35rem 0;border-bottom:1px solid var(--gray-100)}
.detail-row:last-child{border:none}
.detail-row .label{font-size:.76rem;color:var(--gray-400)}
.detail-row .value{font-size:.78rem;font-weight:600;color:var(--gray-900)}

/* ─── WHATSAPP BUBBLE ─── */
.wp-section{margin-bottom:.85rem}
.wp-section h3{font-size:.78rem;font-weight:700;color:var(--gray-400);text-transform:uppercase;letter-spacing:.06em;margin-bottom:.6rem}
.wp-bubble-wrap{background:#ECE5DD;border-radius:14px;padding:.75rem .85rem .75rem 1rem;cursor:pointer;transition:.2s;position:relative}
.wp-bubble-wrap:hover{background:#ddd5cd}
.wp-bubble-wrap .wp-header{display:flex;align-items:center;gap:.5rem;margin-bottom:.45rem}
.wp-bubble-wrap .wp-header .wp-logo{width:26px;height:26px;background:var(--wp-green);border-radius:50%;display:flex;align-items:center;justify-content:center}
.wp-bubble-wrap .wp-header span{font-size:.72rem;font-weight:600;color:var(--wp-dark)}
.wp-bubble{background:#fff;border-radius:12px 12px 12px 4px;padding:.7rem .85rem;box-shadow:0 1px 3px rgba(0,0,0,0.08);max-width:320px}
.wp-bubble .wp-from{font-size:.66rem;font-weight:700;color:var(--wp-dark);margin-bottom:.25rem}
.wp-bubble p{font-size:.75rem;color:#1a1a1a;line-height:1.55}
.wp-bubble .wp-time{font-size:.62rem;color:var(--gray-400);text-align:right;margin-top:.35rem}
.wp-bubble .wp-ticks{color:var(--wp-green)}
/* sent confirmation overlay */
.wp-sent-overlay{display:none;position:absolute;inset:0;background:rgba(37,211,102,0.15);border-radius:14px;align-items:center;justify-content:center;z-index:2}
.wp-sent-overlay.show{display:flex}
.wp-sent-badge{background:var(--wp-green);color:#fff;padding:.45rem 1.1rem;border-radius:100px;font-size:.78rem;font-weight:700;display:flex;align-items:center;gap:.4rem}
.wp-click-hint{font-size:.68rem;color:var(--gray-400);margin-top:.5rem;text-align:center}

/* ─── NOTIFICATION BADGES ─── */
.notif-row{display:flex;align-items:center;gap:.65rem;padding:.55rem 0;border-bottom:1px solid var(--gray-100)}
.notif-row:last-child{border:none}
.notif-icon{width:34px;height:34px;border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:.95rem;flex-shrink:0}
.notif-text h4{font-size:.76rem;font-weight:600;color:var(--gray-900)}
.notif-text p{font-size:.68rem;color:var(--gray-600);margin-top:.06rem}
.notif-badge{margin-left:auto;font-size:.64rem;font-weight:700;padding:.18rem .45rem;border-radius:5px;flex-shrink:0}
.notif-badge.sent{background:rgba(16,185,129,0.1);color:var(--green)}
.notif-badge.sched{background:rgba(245,158,11,0.1);color:var(--amber)}

/* ─── ACTION CARDS ─── */
.action-card{background:#fff;border:1px solid var(--gray-200);border-radius:12px;padding:.85rem 1rem;margin-bottom:.6rem;display:flex;align-items:center;gap:.75rem;cursor:pointer;transition:.2s}
.action-card:hover{border-color:var(--blue);background:rgba(59,130,246,0.02)}
.action-icon{width:38px;height:38px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1.1rem;flex-shrink:0}
.action-text h4{font-size:.78rem;font-weight:700;color:var(--gray-900)}
.action-text p{font-size:.7rem;color:var(--gray-600);margin-top:.06rem}
.action-arrow{color:var(--gray-400);margin-left:auto;flex-shrink:0}

/* uber card */
.uber-card{background:var(--navy);border-radius:12px;padding:.85rem 1rem;display:flex;align-items:center;gap:.75rem;margin-bottom:.6rem}
.uber-card .action-text h4{color:#fff}
.uber-card .action-text p{color:var(--gray-400)}
.uber-card .action-arrow{color:rgba(255,255,255,0.5)}
.uber-card:hover{opacity:.9}

/* reschedule */
.reschedule-card{background:var(--gray-100);border:1px solid var(--gray-200);border-radius:12px;padding:.85rem 1rem;margin-top:.25rem}
.reschedule-card h4{font-size:.76rem;font-weight:700;color:var(--gray-900);margin-bottom:.25rem}
.reschedule-card p{font-size:.72rem;color:var(--gray-600);line-height:1.55}
.reschedule-card .contact-row{display:flex;gap:1rem;margin-top:.55rem;flex-wrap:wrap}
.reschedule-card .contact-row a{color:var(--blue);font-size:.74rem;font-weight:600;text-decoration:none}
.reschedule-card .contact-row a:hover{text-decoration:underline}

/* dealer map card */
.map-card{background:#fff;border:1px solid var(--gray-200);border-radius:12px;overflow:hidden;margin-bottom:.85rem}
.map-card iframe{width:100%;height:160px;border:0;display:block}
.map-footer{padding:.6rem .8rem;display:flex;align-items:center;justify-content:space-between;border-top:1px solid var(--gray-100)}
.map-footer .mf-left{font-size:.72rem}
.map-footer .mf-left strong{color:var(--gray-900);display:block}
.map-footer .mf-left span{color:var(--gray-600)}
.map-footer a{color:var(--blue);font-size:.72rem;font-weight:600;text-decoration:none}

@media(max-width:480px){.wp-bubble{max-width:100%}}
</style>
</head>
<body>

<!-- TOP -->
<div class="top-bar">
  <a href="index.html" class="logo"><div class="lb"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2L2 7v10c0 5.55 4.45 10 10 10s10-4.45 10-10V7L12 2z" fill="#fff" fill-opacity="0.15"/><path d="M12 8v8M8 12h8"/></svg></div>Drive Solutions</a>
</div>

<!-- CONFIRM HERO -->
<div class="confirm-hero">
  <div class="icon">📞</div>
  <h1>Booking Request Received!</h1>
  <p>The dealer will call you within 24 hours to confirm your appointment.</p>
</div>

<!-- MAIN -->
<div class="main">

  <!-- Booking Details -->
  <div class="section-card">
    <h3>Booking Details</h3>
    <div class="detail-row"><span class="label">Vehicle</span><span class="value" id="detVehicle">Tata Safari</span></div>
    <div class="detail-row"><span class="label">Dealer</span><span class="value" id="detDealer">AutoMax Motors, Andheri</span></div>
    <div class="detail-row"><span class="label">Address</span><span class="value" id="detAddr" style="text-align:right;max-width:220px">Plot 42, Andheri West, Mumbai</span></div>
    <div class="detail-row"><span class="label">Date</span><span class="value" id="detDate">Saturday, 8 Feb 2026</span></div>
    <div class="detail-row"><span class="label">Time</span><span class="value" id="detTime">2:00 PM</span></div>
    <div class="detail-row"><span class="label">Booking ID</span><span class="value" style="font-family:monospace;font-size:.72rem">#DT-20260208-4821</span></div>
  </div>

  <!-- Call Confirmation Notice -->
  <div class="section-card" style="background:rgba(59,130,246,0.04);border-color:rgba(59,130,246,0.2)">
    <h3 style="color:var(--blue)">📞 Call Confirmation Required</h3>
    <div class="detail-row" style="border:none;padding:.5rem 0">
      <span class="value" style="font-size:.82rem;line-height:1.6;color:var(--gray-700)">
        <strong>Important:</strong> Your appointment is not yet confirmed. Our dealer partner will call you within 24 hours to:<br>
        • Confirm vehicle availability<br>
        • Verify your preferred date and time<br>
        • Provide any additional details<br><br>
        You'll receive a confirmation notification once the call is completed.
      </span>
    </div>
  </div>

  <!-- Dealer Map -->
  <div class="map-card">
    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3770.098!2d72.8335!3d19.1168!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be7c9d90e5f7a25%3A0xa5e3c1c2f9de7c86!2sAndheri+West%2C+Mumbai!5e0!3m2!1sen!2sin!4v1234" loading="lazy" allowfullscreen referrerpolicy="no-referrer-when-downgrade"></iframe>
    <div class="map-footer">
      <div class="mf-left"><strong id="mapDealerName">AutoMax Motors</strong><span id="mapDealerAddr">Plot 42, Andheri West, Mumbai 400053</span></div>
      <a href="https://maps.google.com" target="_blank">Open →</a>
    </div>
  </div>

  <!-- WhatsApp Message Template -->
  <div class="wp-section">
    <h3>WhatsApp Confirmation</h3>
    <div class="wp-bubble-wrap" onclick="wpSend()" id="wpWrap">
      <div class="wp-sent-overlay" id="wpSent"><div class="wp-sent-badge">✓ Confirmation Sent!</div></div>
      <div class="wp-header">
        <div class="wp-logo"><svg width="14" height="14" viewBox="0 0 24 24" fill="#fff"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg></div>
        <span>Drive Solutions – Booking Confirmation</span>
      </div>
      <div class="wp-bubble">
        <div class="wp-from">Drive Solutions</div>
        <p>
          👋 Hi <strong>Rahul</strong>, your test drive is confirmed!<br><br>
          🚗 <strong>Tata Safari</strong><br>
          📍 AutoMax Motors, Andheri West<br>
          📅 Sat, 8 Feb 2026 at 2:00 PM<br><br>
          📌 Dealer address & directions are attached.<br>
          ⏰ You'll get a reminder 1 day before.<br><br>
          Need to reschedule? Reply here or call us.<br>
          — Drive Solutions Team
        </p>
        <div class="wp-time">10:32 AM <span class="wp-ticks">✓✓</span></div>
      </div>
    </div>
    <div class="wp-click-hint" id="wpHint">👆 Tap to send confirmation on WhatsApp</div>
  </div>

  <!-- Notifications -->
  <div class="section-card">
    <h3>Notifications</h3>
    <div class="notif-row">
      <div class="notif-icon" style="background:rgba(37,211,102,0.1)">💬</div>
      <div class="notif-text"><h4>WhatsApp</h4><p>Booking request received</p></div>
      <div class="notif-badge sent" id="wpBadge">Sent</div>
    </div>
    <div class="notif-row">
      <div class="notif-icon" style="background:rgba(59,130,246,0.1)">📞</div>
      <div class="notif-text"><h4>Dealer Call</h4><p>Confirmation call pending</p></div>
      <div class="notif-badge sched">Awaiting</div>
    </div>
    <div class="notif-row">
      <div class="notif-icon" style="background:rgba(59,130,246,0.1)">📱</div>
      <div class="notif-text"><h4>SMS</h4><p>Short confirmation sent</p></div>
      <div class="notif-badge sent">Sent</div>
    </div>
    <div class="notif-row">
      <div class="notif-icon" style="background:rgba(99,102,241,0.1)">✉️</div>
      <div class="notif-text"><h4>Email</h4><p>Full details emailed to you</p></div>
      <div class="notif-badge sent">Sent</div>
    </div>
    <div class="notif-row">
      <div class="notif-icon" style="background:rgba(245,158,11,0.1)">⏰</div>
      <div class="notif-text"><h4>Reminder</h4><p>1 day before your test drive</p></div>
      <div class="notif-badge sched">Scheduled</div>
    </div>
  </div>

  <!-- Add to Calendar -->
  <div class="action-card" onclick="addToCalendar()">
    <div class="action-icon" style="background:rgba(59,130,246,0.1)">📅</div>
    <div class="action-text"><h4>Add to Calendar</h4><p>Google Calendar, Outlook, Apple Calendar</p></div>
    <div class="action-arrow"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18l6-6-6-6"/></svg></div>
  </div>

  <!-- Book Uber -->
  <div class="uber-card action-card" onclick="bookUber()" style="background:var(--navy)">
    <div class="action-icon" style="background:rgba(255,255,255,0.1)">🚗</div>
    <div class="action-text"><h4 style="color:#fff">Need a ride to the dealer?</h4><p style="color:var(--gray-400)">Book an Uber to arrive on time</p></div>
    <div class="action-arrow" style="color:rgba(255,255,255,0.4)"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18l6-6-6-6"/></svg></div>
  </div>

  <!-- Reschedule -->
  <div class="reschedule-card">
    <h4>🔄 Need to Reschedule?</h4>
    <p>You can reschedule your test drive up to 2 hours before the scheduled time. Contact us through any of the options below:</p>
    <div class="contact-row">
      <a href="#">📱 WhatsApp Us</a>
      <a href="#">📞 +91 98000 12345</a>
      <a href="#">✉️ Email Support</a>
    </div>
  </div>

</div>

<script>
// WhatsApp bubble click → show sent
function wpSend(){
  document.getElementById('wpSent').classList.add('show');
  document.getElementById('wpHint').style.display='none';
  document.getElementById('wpBadge').textContent='Sent';
}

// Calendar
function addToCalendar(){
  const title = encodeURIComponent('Test Drive: Tata Safari');
  const loc = encodeURIComponent('AutoMax Motors, Plot 42, Andheri West, Mumbai 400053');
  const desc = encodeURIComponent('Test drive booking at AutoMax Motors.\nVehicle: Tata Safari\nTime: 2:00 PM\nDealer: +91 98765 43210');
  const url = `https://calendar.google.com/calendar/r/eventedit?text=${title}&dates=20260208T140000/20260208T150000&details=${desc}&location=${loc}`;
  window.open(url,'_blank');
}

// Uber
function bookUber(){
  window.open('https://uber.com','_blank');
}
</script>
</body>
</html>
