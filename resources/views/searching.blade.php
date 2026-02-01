<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Searching… – Drive Solutions</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap');
*{margin:0;padding:0;box-sizing:border-box}
:root{--blue:#3B82F6;--blue-dark:#2563EB;--navy:#0F172A;--green:#10B981;--gray-900:#0F172A;--gray-700:#334155;--gray-600:#475569;--gray-400:#94A3B8;--gray-200:#E2E8F0;--gray-100:#F1F5F9}
body{font-family:'Inter',sans-serif;background:#F8FAFC;color:var(--gray-900);min-height:100vh;display:flex;flex-direction:column;align-items:center;justify-content:center;overflow:hidden;position:relative}

/* subtle background blobs */
.bg1{position:absolute;width:380px;height:380px;border-radius:50%;background:radial-gradient(circle,rgba(59,130,246,0.08) 0%,transparent 70%);top:-120px;right:-100px;pointer-events:none}
.bg2{position:absolute;width:280px;height:280px;border-radius:50%;background:radial-gradient(circle,rgba(16,185,129,0.06) 0%,transparent 70%);bottom:-80px;left:-60px;pointer-events:none}

.card{position:relative;z-index:1;text-align:center;max-width:460px;width:90%;padding:2.5rem 1.5rem;background:#fff;border-radius:22px;box-shadow:0 8px 40px rgba(0,0,0,0.06),0 0 0 1px var(--gray-200)}

/* logo */
.logo{display:flex;align-items:center;justify-content:center;gap:.5rem;margin-bottom:2rem}
.logo-box{width:32px;height:32px;background:linear-gradient(135deg,var(--blue),var(--blue-dark));border-radius:9px;display:flex;align-items:center;justify-content:center}
.logo span{font-weight:800;font-size:1.05rem;color:var(--gray-900)}

/* spinner */
.spinner-wrap{width:80px;height:80px;margin:0 auto 1.6rem;position:relative}
.spinner{width:80px;height:80px;border-radius:50%;border:3px solid var(--gray-200);border-top-color:var(--blue);animation:spin .9s linear infinite}
@keyframes spin{to{transform:rotate(360deg)}}
.ai-label{position:absolute;inset:0;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:.68rem;color:var(--blue);letter-spacing:.14em}

/* query bubble */
.query-bubble{background:var(--gray-100);border:1px solid var(--gray-200);border-radius:12px;padding:.75rem 1.1rem;margin-bottom:1.75rem;display:inline-block}
.query-bubble .label{color:var(--gray-400);font-size:.71rem;font-weight:600}
.query-bubble .text{color:var(--gray-900);font-size:.9rem;font-weight:700;margin-top:.1rem}

/* steps */
.steps{text-align:left;display:flex;flex-direction:column;gap:.8rem}
.step{display:flex;align-items:flex-start;gap:.75rem}
.step-icon{width:30px;height:30px;border-radius:8px;background:var(--gray-100);border:1px solid var(--gray-200);display:flex;align-items:center;justify-content:center;flex-shrink:0;transition:.4s}
.step-text h4{font-size:.78rem;font-weight:600;color:var(--gray-400);transition:.4s}
.step-text p{font-size:.68rem;color:var(--gray-400);margin-top:.06rem}

.step.done .step-icon{background:rgba(16,185,129,0.1);border-color:rgba(16,185,129,0.3)}
.step.done .step-text h4{color:var(--green)}
.step.done .step-text p{color:var(--gray-400)}

.step.active .step-icon{background:rgba(59,130,246,0.1);border-color:rgba(59,130,246,0.35);box-shadow:0 0 10px rgba(59,130,246,0.18)}
.step.active .step-text h4{color:var(--blue)}
.step.active .step-text p{color:var(--gray-600)}

/* progress */
.progress-wrap{margin-top:1.75rem}
.progress-bg{height:3px;background:var(--gray-200);border-radius:2px;overflow:hidden}
.progress-bar{height:100%;width:0;background:linear-gradient(90deg,var(--blue),#818CF8);border-radius:2px;transition:width .3s ease}
.progress-foot{display:flex;justify-content:space-between;margin-top:.4rem}
.progress-foot span{font-size:.68rem;color:var(--gray-400);font-weight:500}
.progress-foot .pct{color:var(--blue);font-weight:700}
</style>
</head>
<body>
<div class="bg1"></div><div class="bg2"></div>

<div class="card">
  <!-- Logo -->
  <div class="logo">
    <div class="logo-box"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2L2 7v10c0 5.55 4.45 10 10 10s10-4.45 10-10V7L12 2z" fill="#fff" fill-opacity="0.15"/><path d="M12 8v8M8 12h8"/></svg></div>
    <span>Drive Solutions</span>
  </div>

  <!-- Spinner -->
  <div class="spinner-wrap">
    <div class="spinner"></div>
    <div class="ai-label">AI</div>
  </div>

  <!-- Query -->
  <div class="query-bubble">
    <div class="label">Searching for</div>
    <div class="text" id="queryText">Family SUV under 15 lakhs</div>
  </div>

  <!-- Steps -->
  <div class="steps">
    <div class="step done" id="s1">
      <div class="step-icon"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="var(--green)" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg></div>
      <div class="step-text"><h4>Understanding your requirements</h4><p>Parsing budget, type, preferences</p></div>
    </div>
    <div class="step active" id="s2">
      <div class="step-icon"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="var(--blue)" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg></div>
      <div class="step-text"><h4>Scanning vehicle database</h4><p>Matching specs across all brands</p></div>
    </div>
    <div class="step" id="s3">
      <div class="step-icon"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="var(--gray-400)" stroke-width="2.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg></div>
      <div class="step-text"><h4>Finding dealers near you</h4><p>Checking availability & distance</p></div>
    </div>
    <div class="step" id="s4">
      <div class="step-icon"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="var(--gray-400)" stroke-width="2.5"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></div>
      <div class="step-text"><h4>Ranking best matches</h4><p>Sorting by relevance & value</p></div>
    </div>
  </div>

  <!-- Progress -->
  <div class="progress-wrap">
    <div class="progress-bg"><div class="progress-bar" id="bar"></div></div>
    <div class="progress-foot"><span id="pLabel">Analysing…</span><span class="pct" id="pPct">0%</span></div>
  </div>
</div>

<script>
const P = new URLSearchParams(window.location.search);
const q = P.get('q') || 'Family SUV under 15 lakhs';
document.getElementById('queryText').textContent = q;

const TL = [
  {id:'s1', dur:1200, lbl:'Analysing…',            next:'s2'},
  {id:'s2', dur:1800, lbl:'Scanning database…',    next:'s3'},
  {id:'s3', dur:1500, lbl:'Finding nearby dealers…', next:'s4'},
  {id:'s4', dur:1200, lbl:'Ranking results…',      next:null}
];
const TOTAL = TL.reduce((a,s) => a + s.dur, 0);
const START = Date.now();

// Smooth progress animation
(function tick(){
  const pct = Math.min(((Date.now() - START) / TOTAL) * 100, 100);
  document.getElementById('bar').style.width = pct + '%';
  document.getElementById('pPct').textContent = Math.round(pct) + '%';
  if(pct < 100) requestAnimationFrame(tick);
})();

// Step transitions
let cum = 0;
TL.forEach(s => {
  cum += s.dur;
  setTimeout(() => {
    const el = document.getElementById(s.id);
    el.classList.remove('active');
    el.classList.add('done');
    // swap icon to green checkmark
    el.querySelector('.step-icon').innerHTML = '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="var(--green)" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>';
    if(s.next){
      const nx = document.getElementById(s.next);
      nx.classList.add('active');
      // swap icon to blue active icon
      if(s.next === 's2') nx.querySelector('.step-icon').innerHTML = '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="var(--blue)" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>';
      else if(s.next === 's3') nx.querySelector('.step-icon').innerHTML = '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="var(--blue)" stroke-width="2.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>';
      else if(s.next === 's4') nx.querySelector('.step-icon').innerHTML = '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="var(--blue)" stroke-width="2.5"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>';
    }
    document.getElementById('pLabel').textContent = s.lbl;
  }, cum);
});

// Redirect to results — pass ALL params through
setTimeout(() => {
  const out = new URLSearchParams();
  out.set('q', q);
  ['lat','lng','city','pincode'].forEach(k => { if(P.get(k)) out.set(k, P.get(k)); });
  window.location.href = 'results.html?' + out.toString();
}, TOTAL + 600);
</script>
</body>
</html>
