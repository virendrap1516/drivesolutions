<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Report Issue – Drive Solutions</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
*{margin:0;padding:0;box-sizing:border-box}
:root{
  --blue:#3B82F6;--blue-dark:#2563EB;--navy:#0F172A;--green:#10B981;--red:#EF4444;--amber:#F59E0B;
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

/* info card */
.info-card{background:linear-gradient(135deg,rgba(239,68,68,0.05),rgba(239,68,68,0.02));border:1.5px solid rgba(239,68,68,0.15);border-radius:14px;padding:1.25rem;margin-bottom:2rem}
.info-card h3{font-size:.9rem;font-weight:700;color:var(--red);margin-bottom:.5rem;display:flex;align-items:center;gap:.5rem}
.info-card p{font-size:.8rem;color:var(--gray-700);line-height:1.6}

/* booking summary */
.booking-summary{background:#fff;border:1px solid var(--gray-200);border-radius:14px;padding:1.25rem;margin-bottom:2rem}
.booking-summary h3{font-size:.82rem;font-weight:700;color:var(--gray-400);text-transform:uppercase;letter-spacing:.06em;margin-bottom:.85rem}
.summary-row{display:flex;justify-content:space-between;padding:.4rem 0;border-bottom:1px solid var(--gray-100)}
.summary-row:last-child{border:none}
.summary-row .label{font-size:.78rem;color:var(--gray-600)}
.summary-row .value{font-size:.78rem;font-weight:600;color:var(--gray-900)}

/* issue types */
.issue-types{background:#fff;border:1px solid var(--gray-200);border-radius:14px;padding:1.5rem;margin-bottom:1.5rem}
.issue-types h3{font-size:1.05rem;font-weight:700;margin-bottom:1rem}
.issue-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:.75rem}
.issue-option{padding:.85rem 1rem;border:2px solid var(--gray-200);border-radius:10px;cursor:pointer;transition:.2s;display:flex;align-items:center;gap:.6rem;background:#fff}
.issue-option:hover{border-color:var(--blue);background:rgba(59,130,246,0.02)}
.issue-option.selected{border-color:var(--blue);background:rgba(59,130,246,0.05)}
.issue-option .icon{font-size:1.3rem}
.issue-option .text{flex:1}
.issue-option .text h4{font-size:.82rem;font-weight:700;color:var(--gray-900);margin-bottom:.1rem}
.issue-option .text p{font-size:.7rem;color:var(--gray-600)}
.issue-option input[type="radio"]{width:18px;height:18px;cursor:pointer}

/* form section */
.form-section{background:#fff;border:1px solid var(--gray-200);border-radius:14px;padding:1.5rem;margin-bottom:1.5rem}
.form-section h3{font-size:1.05rem;font-weight:700;margin-bottom:1rem}
.form-group{margin-bottom:1rem}
.form-group label{display:block;font-size:.78rem;font-weight:600;color:var(--gray-700);margin-bottom:.4rem}
.form-group textarea{width:100%;padding:.75rem;border:1.5px solid var(--gray-200);border-radius:10px;font-size:.85rem;font-family:inherit;color:var(--gray-900);resize:vertical;min-height:120px;transition:.2s}
.form-group textarea:focus{outline:none;border-color:var(--blue);box-shadow:0 0 0 4px rgba(59,130,246,0.1)}
.char-count{font-size:.7rem;color:var(--gray-400);text-align:right;margin-top:.3rem}

/* priority */
.priority-group{display:flex;gap:.75rem;flex-wrap:wrap}
.priority-btn{padding:.6rem 1.2rem;border:1.5px solid var(--gray-200);border-radius:8px;background:#fff;font-size:.8rem;font-weight:600;cursor:pointer;font-family:inherit;transition:.2s;display:flex;align-items:center;gap:.4rem}
.priority-btn:hover{border-color:var(--blue)}
.priority-btn.selected{border-color:var(--blue);background:rgba(59,130,246,0.08);color:var(--blue)}
.priority-btn.high.selected{border-color:var(--red);background:rgba(239,68,68,0.08);color:var(--red)}

/* file upload */
.upload-area{border:2px dashed var(--gray-200);border-radius:10px;padding:1.5rem;text-align:center;cursor:pointer;transition:.2s;background:var(--gray-50)}
.upload-area:hover{border-color:var(--blue);background:rgba(59,130,246,0.02)}
.upload-area.dragover{border-color:var(--blue);background:rgba(59,130,246,0.08)}
.upload-icon{font-size:2rem;margin-bottom:.5rem;opacity:.5}
.upload-area p{font-size:.8rem;color:var(--gray-600);margin-bottom:.3rem}
.upload-area span{font-size:.7rem;color:var(--gray-400)}
.file-list{margin-top:.75rem;display:flex;flex-direction:column;gap:.5rem}
.file-item{display:flex;align-items:center;justify-content:space-between;padding:.5rem .75rem;background:#fff;border:1px solid var(--gray-200);border-radius:8px;font-size:.75rem}
.file-item .remove{color:var(--red);cursor:pointer;font-weight:700}

/* contact preference */
.contact-options{display:flex;gap:.75rem;flex-wrap:wrap}
.contact-opt{padding:.5rem 1rem;border:1.5px solid var(--gray-200);border-radius:8px;background:#fff;cursor:pointer;transition:.2s;font-size:.8rem;font-weight:600}
.contact-opt:hover{border-color:var(--blue)}
.contact-opt.selected{border-color:var(--blue);background:rgba(59,130,246,0.08);color:var(--blue)}

/* buttons */
.btn-group{display:flex;gap:.75rem;margin-top:1.5rem}
.btn{flex:1;padding:.85rem;border-radius:11px;font-size:.9rem;font-weight:700;cursor:pointer;font-family:inherit;border:none;transition:.2s}
.btn-primary{background:var(--red);color:#fff}
.btn-primary:hover{background:#DC2626}
.btn-primary:disabled{opacity:.5;cursor:not-allowed}
.btn-secondary{background:var(--gray-100);color:var(--gray-700);border:1px solid var(--gray-200)}
.btn-secondary:hover{background:var(--gray-200)}

/* success modal */
.modal-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,0.5);z-index:2000;align-items:center;justify-content:center;padding:1rem}
.modal-overlay.show{display:flex}
.modal{background:#fff;border-radius:18px;padding:2.5rem 2rem;max-width:460px;width:100%;text-align:center}
.modal .icon{font-size:3.5rem;margin-bottom:1rem}
.modal h3{font-size:1.3rem;font-weight:800;margin-bottom:.5rem;color:var(--green)}
.modal p{font-size:.88rem;color:var(--gray-600);margin-bottom:.5rem;line-height:1.6}
.modal .tracking-id{background:var(--gray-100);padding:.75rem;border-radius:10px;font-family:monospace;font-weight:700;color:var(--blue);margin:1rem 0;font-size:.9rem}
.modal .btn{width:100%;margin-top:1rem}

@media(max-width:768px){
  .issue-grid{grid-template-columns:1fr}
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
    <h1>Report an Issue</h1>
    <p>Help us improve your experience by reporting any problems you faced</p>
  </div>

  <!-- Info Card -->
  <div class="info-card">
    <h3>
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
        <circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/>
      </svg>
      We take complaints seriously
    </h3>
    <p>Your feedback helps us maintain quality standards. We'll review your complaint and respond within 24-48 hours. For urgent safety concerns, please call our helpline: <strong>+91 1800-123-4567</strong></p>
  </div>

  <!-- Booking Summary -->
  <div class="booking-summary">
    <h3>Booking Details</h3>
    <div class="summary-row">
      <span class="label">Booking ID</span>
      <span class="value" id="bookingId">#DT-20260125-3912</span>
    </div>
    <div class="summary-row">
      <span class="label">Vehicle</span>
      <span class="value" id="vehicleName">Mahindra XUV700</span>
    </div>
    <div class="summary-row">
      <span class="label">Dealer</span>
      <span class="value" id="dealerName">Elite Motors, Mumbai</span>
    </div>
    <div class="summary-row">
      <span class="label">Date</span>
      <span class="value" id="bookingDate">Thu, 25 Jan 2026</span>
    </div>
  </div>

  <!-- Issue Types -->
  <div class="issue-types">
    <h3>What type of issue did you face?</h3>
    <div class="issue-grid">
      <label class="issue-option" onclick="selectIssue(this)">
        <div class="icon">🚗</div>
        <div class="text">
          <h4>Vehicle Condition</h4>
          <p>Cleanliness, maintenance, features not working</p>
        </div>
        <input type="radio" name="issueType" value="vehicle_condition">
      </label>

      <label class="issue-option" onclick="selectIssue(this)">
        <div class="icon">👤</div>
        <div class="text">
          <h4>Dealer Behavior</h4>
          <p>Unprofessional conduct, rudeness</p>
        </div>
        <input type="radio" name="issueType" value="dealer_behavior">
      </label>

      <label class="issue-option" onclick="selectIssue(this)">
        <div class="icon">⏰</div>
        <div class="text">
          <h4>Timing Issues</h4>
          <p>Delays, wrong schedule, not available</p>
        </div>
        <input type="radio" name="issueType" value="timing_issues">
      </label>

      <label class="issue-option" onclick="selectIssue(this)">
        <div class="icon">📍</div>
        <div class="text">
          <h4>Location/Facility</h4>
          <p>Poor facilities, parking, amenities</p>
        </div>
        <input type="radio" name="issueType" value="facility_issues">
      </label>

      <label class="issue-option" onclick="selectIssue(this)">
        <div class="icon">🔧</div>
        <div class="text">
          <h4>Technical/Mechanical</h4>
          <p>Vehicle problems during test drive</p>
        </div>
        <input type="radio" name="issueType" value="technical_issues">
      </label>

      <label class="issue-option" onclick="selectIssue(this)">
        <div class="icon">📝</div>
        <div class="text">
          <h4>Documentation</h4>
          <p>Missing papers, ID issues, paperwork errors</p>
        </div>
        <input type="radio" name="issueType" value="documentation">
      </label>

      <label class="issue-option" onclick="selectIssue(this)">
        <div class="icon">💰</div>
        <div class="text">
          <h4>Pricing/Hidden Charges</h4>
          <p>Unexpected fees, pricing discrepancies</p>
        </div>
        <input type="radio" name="issueType" value="pricing_issues">
      </label>

      <label class="issue-option" onclick="selectIssue(this)">
        <div class="icon">🔒</div>
        <div class="text">
          <h4>Safety Concerns</h4>
          <p>Unsafe vehicle, driving conditions</p>
        </div>
        <input type="radio" name="issueType" value="safety_concerns">
      </label>

      <label class="issue-option" onclick="selectIssue(this)">
        <div class="icon">📞</div>
        <div class="text">
          <h4>Communication</h4>
          <p>No response, wrong info, miscommunication</p>
        </div>
        <input type="radio" name="issueType" value="communication">
      </label>

      <label class="issue-option" onclick="selectIssue(this)">
        <div class="icon">📋</div>
        <div class="text">
          <h4>Other Issue</h4>
          <p>Something else not listed above</p>
        </div>
        <input type="radio" name="issueType" value="other">
      </label>
    </div>
  </div>

  <!-- Issue Details -->
  <div class="form-section">
    <h3>Describe the Issue</h3>
    <div class="form-group">
      <label>Please provide details *</label>
      <textarea id="issueDetails" placeholder="Tell us what happened. Include dates, times, and any specific incidents..." maxlength="1000" oninput="updateCharCount()"></textarea>
      <div class="char-count"><span id="charCount">0</span>/1000 characters</div>
    </div>

    <div class="form-group">
      <label>Priority Level</label>
      <div class="priority-group">
        <button type="button" class="priority-btn" onclick="selectPriority(this, 'low')">
          🟢 Low - Minor inconvenience
        </button>
        <button type="button" class="priority-btn selected" onclick="selectPriority(this, 'medium')">
          🟡 Medium - Significant issue
        </button>
        <button type="button" class="priority-btn high" onclick="selectPriority(this, 'high')">
          🔴 High - Urgent/Safety concern
        </button>
      </div>
    </div>
  </div>

  <!-- Upload Evidence -->
  <div class="form-section">
    <h3>Upload Supporting Files (Optional)</h3>
    <div class="upload-area" id="uploadArea" onclick="document.getElementById('fileInput').click()">
      <div class="upload-icon">📎</div>
      <p><strong>Click to upload</strong> or drag and drop</p>
      <span>Images, videos, or documents (Max 5 files, 10MB each)</span>
    </div>
    <input type="file" id="fileInput" multiple accept="image/*,video/*,.pdf,.doc,.docx" style="display:none" onchange="handleFiles(this.files)">
    <div class="file-list" id="fileList"></div>
  </div>

  <!-- Contact Preference -->
  <div class="form-section">
    <h3>How should we contact you?</h3>
    <div class="contact-options">
      <button type="button" class="contact-opt selected" onclick="toggleContact(this)">📧 Email</button>
      <button type="button" class="contact-opt selected" onclick="toggleContact(this)">📱 Phone</button>
      <button type="button" class="contact-opt" onclick="toggleContact(this)">💬 WhatsApp</button>
      <button type="button" class="contact-opt" onclick="toggleContact(this)">📲 SMS</button>
    </div>
  </div>

  <!-- Submit -->
  <div class="btn-group">
    <button class="btn btn-secondary" onclick="cancelReport()">Cancel</button>
    <button class="btn btn-primary" id="submitBtn" onclick="submitComplaint()">Submit Complaint</button>
  </div>
</div>

<!-- Success Modal -->
<div class="modal-overlay" id="successModal">
  <div class="modal">
    <div class="icon">✅</div>
    <h3>Complaint Submitted Successfully</h3>
    <p>Thank you for bringing this to our attention. We take your feedback seriously and will investigate this matter.</p>
    <div class="tracking-id">Tracking ID: <span id="trackingId">CMP-20260201-8392</span></div>
    <p style="font-size:.8rem">You will receive updates via your preferred contact method within 24-48 hours.</p>
    <button class="btn btn-primary" onclick="goToDashboard()">Back to Dashboard</button>
  </div>
</div>

<script>
// Get booking ID from URL
const params = new URLSearchParams(window.location.search);
const bookingId = params.get('id') || 'DT-20260125-3912';

// Load user data
window.onload = function() {
  const user = JSON.parse(localStorage.getItem('user') || '{}');
  if (!user.loggedIn) {
    window.location.href = 'login.html';
    return;
  }
  
  // In real app: Fetch booking details from API
  document.getElementById('bookingId').textContent = '#' + bookingId;
};

let selectedPriorityLevel = 'medium';
let uploadedFiles = [];

// Select issue type
function selectIssue(element) {
  document.querySelectorAll('.issue-option').forEach(opt => opt.classList.remove('selected'));
  element.classList.add('selected');
  element.querySelector('input').checked = true;
}

// Select priority
function selectPriority(element, level) {
  document.querySelectorAll('.priority-btn').forEach(btn => btn.classList.remove('selected'));
  element.classList.add('selected');
  selectedPriorityLevel = level;
}

// Toggle contact method
function toggleContact(element) {
  element.classList.toggle('selected');
}

// Character count
function updateCharCount() {
  const text = document.getElementById('issueDetails').value;
  document.getElementById('charCount').textContent = text.length;
}

// File upload
function handleFiles(files) {
  const fileList = document.getElementById('fileList');
  
  Array.from(files).forEach(file => {
    if (uploadedFiles.length >= 5) {
      alert('Maximum 5 files allowed');
      return;
    }
    
    if (file.size > 10 * 1024 * 1024) {
      alert(file.name + ' is too large. Max 10MB per file.');
      return;
    }
    
    uploadedFiles.push(file);
    
    const fileItem = document.createElement('div');
    fileItem.className = 'file-item';
    fileItem.innerHTML = `
      <span>📎 ${file.name} (${(file.size / 1024).toFixed(1)} KB)</span>
      <span class="remove" onclick="removeFile(${uploadedFiles.length - 1})">✕</span>
    `;
    fileList.appendChild(fileItem);
  });
}

function removeFile(index) {
  uploadedFiles.splice(index, 1);
  const fileList = document.getElementById('fileList');
  fileList.children[index].remove();
}

// Drag and drop
const uploadArea = document.getElementById('uploadArea');
uploadArea.addEventListener('dragover', (e) => {
  e.preventDefault();
  uploadArea.classList.add('dragover');
});
uploadArea.addEventListener('dragleave', () => {
  uploadArea.classList.remove('dragover');
});
uploadArea.addEventListener('drop', (e) => {
  e.preventDefault();
  uploadArea.classList.remove('dragover');
  handleFiles(e.dataTransfer.files);
});

// Submit complaint
function submitComplaint() {
  const issueType = document.querySelector('input[name="issueType"]:checked');
  const issueDetails = document.getElementById('issueDetails').value.trim();
  
  if (!issueType) {
    alert('Please select an issue type');
    return;
  }
  
  if (!issueDetails) {
    alert('Please describe the issue');
    return;
  }
  
  if (issueDetails.length < 20) {
    alert('Please provide more details (at least 20 characters)');
    return;
  }
  
  const contactMethods = Array.from(document.querySelectorAll('.contact-opt.selected'))
    .map(el => el.textContent.trim());
  
  const complaint = {
    bookingId: bookingId,
    issueType: issueType.value,
    issueDetails: issueDetails,
    priority: selectedPriorityLevel,
    files: uploadedFiles.map(f => f.name),
    contactMethods: contactMethods,
    timestamp: new Date().toISOString()
  };
  
  console.log('Complaint submitted:', complaint);
  
  // Generate tracking ID
  const trackingId = 'CMP-' + new Date().toISOString().slice(0,10).replace(/-/g,'') + '-' + Math.floor(Math.random() * 9000 + 1000);
  document.getElementById('trackingId').textContent = trackingId;
  
  // Show success modal
  document.getElementById('successModal').classList.add('show');
}

// Cancel
function cancelReport() {
  if (confirm('Cancel complaint submission? Your progress will be lost.')) {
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
