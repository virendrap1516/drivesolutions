<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Settings – Drive Solutions</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
*{margin:0;padding:0;box-sizing:border-box}
:root{
  --blue:#3B82F6;--blue-dark:#2563EB;--navy:#0F172A;--green:#10B981;--red:#EF4444;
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
.main{max-width:900px;margin:0 auto;padding:2rem 1.5rem}
.page-header{margin-bottom:2rem}
.page-header h1{font-size:1.75rem;font-weight:800;margin-bottom:.4rem}
.page-header p{font-size:.9rem;color:var(--gray-600)}

/* section */
.section{background:#fff;border:1px solid var(--gray-200);border-radius:16px;padding:1.75rem;margin-bottom:1.5rem}
.section h3{font-size:1.05rem;font-weight:700;margin-bottom:1.25rem;padding-bottom:.75rem;border-bottom:1px solid var(--gray-100)}

/* setting item */
.setting-item{display:flex;justify-content:space-between;align-items:center;padding:.85rem 0;border-bottom:1px solid var(--gray-100)}
.setting-item:last-child{border:none}
.setting-left{flex:1}
.setting-left h4{font-size:.85rem;font-weight:600;margin-bottom:.15rem}
.setting-left p{font-size:.75rem;color:var(--gray-600)}
.setting-right{display:flex;align-items:center;gap:.75rem}

/* toggle */
.toggle{position:relative;width:48px;height:26px;background:var(--gray-200);border-radius:100px;cursor:pointer;transition:.3s}
.toggle.active{background:var(--blue)}
.toggle::after{content:'';position:absolute;top:3px;left:3px;width:20px;height:20px;background:#fff;border-radius:50%;transition:.3s}
.toggle.active::after{left:25px}

/* select */
select{padding:.5rem .75rem;border:1.5px solid var(--gray-200);border-radius:8px;font-size:.82rem;font-family:inherit;color:var(--gray-700);cursor:pointer;background:#fff;min-width:140px}
select:focus{outline:none;border-color:var(--blue)}

/* buttons */
.btn{padding:.6rem 1.2rem;border-radius:9px;font-size:.82rem;font-weight:600;cursor:pointer;font-family:inherit;border:none;transition:.2s}
.btn-primary{background:var(--blue);color:#fff}
.btn-primary:hover{background:var(--blue-dark)}
.btn-secondary{background:var(--gray-100);color:var(--gray-700);border:1px solid var(--gray-200)}
.btn-secondary:hover{background:var(--gray-200)}
.btn-danger{background:rgba(239,68,68,0.1);color:var(--red);border:1px solid rgba(239,68,68,0.2)}
.btn-danger:hover{background:rgba(239,68,68,0.15)}

/* danger zone */
.danger-zone{background:rgba(239,68,68,0.04);border:1.5px solid rgba(239,68,68,0.15)}
.danger-zone h3{color:var(--red)}

/* success toast */
.success-toast{display:none;position:fixed;top:2rem;right:2rem;background:var(--green);color:#fff;padding:1rem 1.5rem;border-radius:12px;box-shadow:0 8px 24px rgba(16,185,129,0.3);font-size:.85rem;font-weight:600;z-index:1000}
.success-toast.show{display:block;animation:slideIn .3s ease}
@keyframes slideIn{from{transform:translateX(100%)}to{transform:translateX(0)}}

/* modal */
.modal-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,0.5);z-index:2000;align-items:center;justify-content:center;padding:1rem}
.modal-overlay.show{display:flex}
.modal{background:#fff;border-radius:16px;padding:2rem;max-width:420px;width:100%}
.modal h3{font-size:1.15rem;font-weight:800;margin-bottom:.5rem}
.modal p{font-size:.85rem;color:var(--gray-600);margin-bottom:1.5rem;line-height:1.6}
.modal-actions{display:flex;gap:.75rem;justify-content:flex-end}

@media(max-width:768px){
  .setting-item{flex-direction:column;align-items:flex-start;gap:.75rem}
  .setting-right{width:100%;justify-content:space-between}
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
    <h1>Settings</h1>
    <p>Manage your app preferences and account settings</p>
  </div>

  <!-- Appearance -->
  <div class="section">
    <h3>Appearance</h3>
    <div class="setting-item">
      <div class="setting-left">
        <h4>Theme</h4>
        <p>Choose your preferred theme</p>
      </div>
      <div class="setting-right">
        <select id="theme" onchange="changeTheme()">
          <option value="light">Light</option>
          <option value="dark">Dark</option>
          <option value="auto">Auto</option>
        </select>
      </div>
    </div>
    <div class="setting-item">
      <div class="setting-left">
        <h4>Compact View</h4>
        <p>Show more content on screen</p>
      </div>
      <div class="setting-right">
        <div class="toggle" onclick="toggleSetting(this)"></div>
      </div>
    </div>
  </div>

  <!-- Notifications -->
  <div class="section">
    <h3>Notifications</h3>
    <div class="setting-item">
      <div class="setting-left">
        <h4>Push Notifications</h4>
        <p>Get real-time updates on your device</p>
      </div>
      <div class="setting-right">
        <div class="toggle active" onclick="toggleSetting(this)"></div>
      </div>
    </div>
    <div class="setting-item">
      <div class="setting-left">
        <h4>Booking Reminders</h4>
        <p>Get notified before your test drives</p>
      </div>
      <div class="setting-right">
        <select>
          <option>1 day before</option>
          <option>2 days before</option>
          <option>1 week before</option>
        </select>
      </div>
    </div>
    <div class="setting-item">
      <div class="setting-left">
        <h4>Marketing Emails</h4>
        <p>Receive deals and promotional offers</p>
      </div>
      <div class="setting-right">
        <div class="toggle" onclick="toggleSetting(this)"></div>
      </div>
    </div>
  </div>

  <!-- Privacy & Security -->
  <div class="section">
    <h3>Privacy & Security</h3>
    <div class="setting-item">
      <div class="setting-left">
        <h4>Two-Factor Authentication</h4>
        <p>Add an extra layer of security</p>
      </div>
      <div class="setting-right">
        <button class="btn btn-secondary" onclick="setup2FA()">Enable</button>
      </div>
    </div>
    <div class="setting-item">
      <div class="setting-left">
        <h4>Share Usage Data</h4>
        <p>Help us improve Drive Solutions</p>
      </div>
      <div class="setting-right">
        <div class="toggle active" onclick="toggleSetting(this)"></div>
      </div>
    </div>
    <div class="setting-item">
      <div class="setting-left">
        <h4>Location Services</h4>
        <p>Allow us to find dealers near you</p>
      </div>
      <div class="setting-right">
        <div class="toggle active" onclick="toggleSetting(this)"></div>
      </div>
    </div>
  </div>

  <!-- Data & Storage -->
  <div class="section">
    <h3>Data & Storage</h3>
    <div class="setting-item">
      <div class="setting-left">
        <h4>Download My Data</h4>
        <p>Get a copy of all your information</p>
      </div>
      <div class="setting-right">
        <button class="btn btn-secondary" onclick="downloadData()">Download</button>
      </div>
    </div>
    <div class="setting-item">
      <div class="setting-left">
        <h4>Clear Cache</h4>
        <p>Free up space (42 MB)</p>
      </div>
      <div class="setting-right">
        <button class="btn btn-secondary" onclick="clearCache()">Clear</button>
      </div>
    </div>
  </div>

  <!-- Account Management -->
  <div class="section">
    <h3>Account Management</h3>
    <div class="setting-item">
      <div class="setting-left">
        <h4>Connected Accounts</h4>
        <p>Manage linked social accounts</p>
      </div>
      <div class="setting-right">
        <button class="btn btn-secondary" onclick="manageConnections()">Manage</button>
      </div>
    </div>
    <div class="setting-item">
      <div class="setting-left">
        <h4>Export Bookings</h4>
        <p>Download your booking history as CSV</p>
      </div>
      <div class="setting-right">
        <button class="btn btn-secondary" onclick="exportBookings()">Export</button>
      </div>
    </div>
  </div>

  <!-- Danger Zone -->
  <div class="section danger-zone">
    <h3>⚠️ Danger Zone</h3>
    <div class="setting-item">
      <div class="setting-left">
        <h4>Deactivate Account</h4>
        <p>Temporarily disable your account</p>
      </div>
      <div class="setting-right">
        <button class="btn btn-secondary" onclick="deactivateAccount()">Deactivate</button>
      </div>
    </div>
    <div class="setting-item">
      <div class="setting-left">
        <h4>Delete Account</h4>
        <p>Permanently delete your account and all data</p>
      </div>
      <div class="setting-right">
        <button class="btn btn-danger" onclick="openDeleteModal()">Delete</button>
      </div>
    </div>
  </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal-overlay" id="deleteModal">
  <div class="modal">
    <h3>Delete Account?</h3>
    <p>This action cannot be undone. All your bookings, preferences, and data will be permanently deleted.</p>
    <div class="modal-actions">
      <button class="btn btn-secondary" onclick="closeDeleteModal()">Cancel</button>
      <button class="btn btn-danger" onclick="confirmDelete()">Delete Forever</button>
    </div>
  </div>
</div>

<!-- Success Toast -->
<div class="success-toast" id="successToast">✓ Settings saved!</div>

<script>
// Load user data
window.onload = function() {
  const user = JSON.parse(localStorage.getItem('user') || '{}');
  
  if (!user.loggedIn) {
    window.location.href = 'login.html';
    return;
  }
};

// Toggle setting
function toggleSetting(element) {
  element.classList.toggle('active');
  showSuccess('Setting updated!');
}

// Change theme
function changeTheme() {
  const theme = document.getElementById('theme').value;
  showSuccess('Theme changed to ' + theme);
  // In real app: Apply theme changes
}

// Setup 2FA
function setup2FA() {
  alert('Two-factor authentication setup would open here.\nYou would scan a QR code with your authenticator app.');
}

// Download data
function downloadData() {
  showSuccess('Preparing your data for download...');
  // In real app: Generate and download data export
}

// Clear cache
function clearCache() {
  if (confirm('Clear all cached data? This will free up 42 MB.')) {
    showSuccess('Cache cleared successfully!');
  }
}

// Manage connections
function manageConnections() {
  alert('Connected accounts management would open here.\nYou could link/unlink Google, Facebook, etc.');
}

// Export bookings
function exportBookings() {
  showSuccess('Downloading booking history...');
  // In real app: Generate CSV and download
}

// Deactivate account
function deactivateAccount() {
  if (confirm('Deactivate your account? You can reactivate it anytime by logging in.')) {
    showSuccess('Account deactivated. Redirecting...');
    setTimeout(() => {
      localStorage.removeItem('user');
      window.location.href = 'login.html';
    }, 2000);
  }
}

// Delete account modal
function openDeleteModal() {
  document.getElementById('deleteModal').classList.add('show');
}

function closeDeleteModal() {
  document.getElementById('deleteModal').classList.remove('show');
}

function confirmDelete() {
  alert('Account deletion request submitted.\nIn a real app, this would require email confirmation and have a grace period.');
  localStorage.removeItem('user');
  window.location.href = 'index.html';
}

// Show success message
function showSuccess(message) {
  const toast = document.getElementById('successToast');
  toast.textContent = '✓ ' + message;
  toast.classList.add('show');
  setTimeout(() => {
    toast.classList.remove('show');
  }, 3000);
}

// Close modal on overlay click
document.getElementById('deleteModal').addEventListener('click', function(e) {
  if (e.target === this) {
    closeDeleteModal();
  }
});
</script>
</body>
</html>
