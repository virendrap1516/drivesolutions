<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Profile – Drive Solutions</title>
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
.main{max-width:900px;margin:0 auto;padding:2rem 1.5rem}
.page-header{margin-bottom:2rem}
.page-header h1{font-size:1.75rem;font-weight:800;margin-bottom:.4rem}
.page-header p{font-size:.9rem;color:var(--gray-600)}

/* profile card */
.profile-card{background:#fff;border:1px solid var(--gray-200);border-radius:16px;padding:2rem;margin-bottom:1.5rem}
.profile-header{display:flex;align-items:center;gap:1.5rem;margin-bottom:2rem;padding-bottom:2rem;border-bottom:1px solid var(--gray-200)}
.avatar-wrapper{position:relative}
.avatar-large{width:90px;height:90px;border-radius:50%;background:linear-gradient(135deg,var(--blue),var(--blue-dark));color:#fff;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:2rem}
.avatar-edit{position:absolute;bottom:0;right:0;width:32px;height:32px;background:var(--blue);color:#fff;border-radius:50%;border:3px solid #fff;display:flex;align-items:center;justify-content:center;cursor:pointer;font-size:.85rem}
.profile-info h2{font-size:1.4rem;font-weight:800;margin-bottom:.3rem}
.profile-info .email{color:var(--gray-600);font-size:.9rem;margin-bottom:.15rem}
.profile-info .joined{color:var(--gray-400);font-size:.78rem}

/* form */
.form-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:1.25rem;margin-bottom:1.5rem}
.form-group{margin-bottom:1.25rem}
.form-group.full-width{grid-column:1/-1}
.form-group label{display:block;font-size:.78rem;font-weight:600;color:var(--gray-700);margin-bottom:.4rem}
.form-group input,.form-group textarea{width:100%;padding:.7rem .9rem;border:1.5px solid var(--gray-200);border-radius:10px;font-size:.88rem;font-family:inherit;color:var(--gray-900);transition:.2s}
.form-group input:focus,.form-group textarea:focus{outline:none;border-color:var(--blue);box-shadow:0 0 0 4px rgba(59,130,246,0.1)}
.form-group textarea{resize:vertical;min-height:100px}
.form-group .hint{font-size:.72rem;color:var(--gray-400);margin-top:.3rem}

/* buttons */
.btn-group{display:flex;gap:.75rem;flex-wrap:wrap}
.btn{padding:.7rem 1.5rem;border-radius:10px;font-size:.88rem;font-weight:600;cursor:pointer;font-family:inherit;border:none;transition:.2s}
.btn-primary{background:var(--blue);color:#fff}
.btn-primary:hover{background:var(--blue-dark)}
.btn-secondary{background:var(--gray-100);color:var(--gray-700);border:1px solid var(--gray-200)}
.btn-secondary:hover{background:var(--gray-200)}

/* sections */
.section{background:#fff;border:1px solid var(--gray-200);border-radius:16px;padding:1.75rem;margin-bottom:1.5rem}
.section h3{font-size:1.05rem;font-weight:700;margin-bottom:1.25rem;padding-bottom:.75rem;border-bottom:1px solid var(--gray-100)}

/* preference items */
.pref-item{display:flex;justify-content:space-between;align-items:center;padding:.85rem 0;border-bottom:1px solid var(--gray-100)}
.pref-item:last-child{border:none}
.pref-left h4{font-size:.85rem;font-weight:600;margin-bottom:.15rem}
.pref-left p{font-size:.75rem;color:var(--gray-600)}
.toggle{position:relative;width:48px;height:26px;background:var(--gray-200);border-radius:100px;cursor:pointer;transition:.3s}
.toggle.active{background:var(--blue)}
.toggle::after{content:'';position:absolute;top:3px;left:3px;width:20px;height:20px;background:#fff;border-radius:50%;transition:.3s}
.toggle.active::after{left:25px}

/* success message */
.success-toast{display:none;position:fixed;top:2rem;right:2rem;background:var(--green);color:#fff;padding:1rem 1.5rem;border-radius:12px;box-shadow:0 8px 24px rgba(16,185,129,0.3);font-size:.85rem;font-weight:600;z-index:1000}
.success-toast.show{display:block;animation:slideIn .3s ease}
@keyframes slideIn{from{transform:translateX(100%)}to{transform:translateX(0)}}

@media(max-width:768px){
  .form-grid{grid-template-columns:1fr}
  .profile-header{flex-direction:column;text-align:center}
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
    <h1>My Profile</h1>
    <p>Manage your account details and preferences</p>
  </div>

  <!-- Profile Card -->
  <div class="profile-card">
    <div class="profile-header">
      <div class="avatar-wrapper">
        <div class="avatar-large" id="avatarLarge">RS</div>
        <div class="avatar-edit">📷</div>
      </div>
      <div class="profile-info">
        <h2 id="displayName">Rahul Sharma</h2>
        <div class="email" id="displayEmail"><a href="/cdn-cgi/l/email-protection" class="__cf_email__" data-cfemail="6715060f120b27020a060e0b4904080a">[email&#160;protected]</a></div>
        <div class="joined">Member since January 2026</div>
      </div>
    </div>

    <form id="profileForm" onsubmit="saveProfile(event)">
      <div class="form-grid">
        <div class="form-group">
          <label>First Name *</label>
          <input type="text" id="firstName" value="Rahul" required>
        </div>
        <div class="form-group">
          <label>Last Name *</label>
          <input type="text" id="lastName" value="Sharma" required>
        </div>
        <div class="form-group">
          <label>Email Address *</label>
          <input type="email" id="email" value="rahul@email.com" required>
        </div>
        <div class="form-group">
          <label>Phone Number *</label>
          <input type="tel" id="phone" value="+91 9876543210" required>
        </div>
        <div class="form-group full-width">
          <label>Location</label>
          <input type="text" id="location" placeholder="Mumbai, Maharashtra">
          <div class="hint">This helps us find dealers near you</div>
        </div>
      </div>

      <div class="btn-group">
        <button type="submit" class="btn btn-primary">Save Changes</button>
        <button type="button" class="btn btn-secondary" onclick="cancelEdit()">Cancel</button>
      </div>
    </form>
  </div>

  <!-- Preferences -->
  <div class="section">
    <h3>Notification Preferences</h3>
    <div class="pref-item">
      <div class="pref-left">
        <h4>Email Notifications</h4>
        <p>Receive booking confirmations and updates via email</p>
      </div>
      <div class="toggle active" onclick="togglePref(this)"></div>
    </div>
    <div class="pref-item">
      <div class="pref-left">
        <h4>SMS Notifications</h4>
        <p>Get text messages for important updates</p>
      </div>
      <div class="toggle active" onclick="togglePref(this)"></div>
    </div>
    <div class="pref-item">
      <div class="pref-left">
        <h4>WhatsApp Notifications</h4>
        <p>Receive updates on WhatsApp</p>
      </div>
      <div class="toggle active" onclick="togglePref(this)"></div>
    </div>
    <div class="pref-item">
      <div class="pref-left">
        <h4>Promotional Emails</h4>
        <p>Get deals, offers, and new vehicle launches</p>
      </div>
      <div class="toggle" onclick="togglePref(this)"></div>
    </div>
  </div>

  <!-- Password -->
  <div class="section">
    <h3>Change Password</h3>
    <form id="passwordForm" onsubmit="changePassword(event)">
      <div class="form-group">
        <label>Current Password</label>
        <input type="password" id="currentPassword" placeholder="Enter current password">
      </div>
      <div class="form-group">
        <label>New Password</label>
        <input type="password" id="newPassword" placeholder="Enter new password" minlength="6">
      </div>
      <div class="form-group">
        <label>Confirm New Password</label>
        <input type="password" id="confirmPassword" placeholder="Confirm new password" minlength="6">
      </div>
      <button type="submit" class="btn btn-primary">Update Password</button>
    </form>
  </div>
</div>

<!-- Success Toast -->
<div class="success-toast" id="successToast">✓ Changes saved successfully!</div>

<script data-cfasync="false" src="/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script><script>
// Load user data
window.onload = function() {
  const user = JSON.parse(localStorage.getItem('user') || '{}');
  
  if (!user.loggedIn) {
    window.location.href = 'login.html';
    return;
  }
  
  // Set display name and email
  document.getElementById('displayName').textContent = user.name || 'User';
  document.getElementById('displayEmail').textContent = user.email || '';
  
  // Set avatar
  const initials = (user.name || 'U').split(' ').map(n => n[0]).join('').toUpperCase().substring(0, 2);
  document.getElementById('avatarLarge').textContent = initials;
  
  // Populate form
  const names = (user.name || '').split(' ');
  document.getElementById('firstName').value = names[0] || '';
  document.getElementById('lastName').value = names.slice(1).join(' ') || '';
  document.getElementById('email').value = user.email || '';
  document.getElementById('phone').value = user.phone || '';
};

// Save profile
function saveProfile(e) {
  e.preventDefault();
  
  const firstName = document.getElementById('firstName').value;
  const lastName = document.getElementById('lastName').value;
  const email = document.getElementById('email').value;
  const phone = document.getElementById('phone').value;
  const location = document.getElementById('location').value;
  
  // Update user data
  const user = JSON.parse(localStorage.getItem('user') || '{}');
  user.name = `${firstName} ${lastName}`;
  user.email = email;
  user.phone = phone;
  user.location = location;
  
  localStorage.setItem('user', JSON.stringify(user));
  
  // Update display
  document.getElementById('displayName').textContent = user.name;
  document.getElementById('displayEmail').textContent = email;
  
  const initials = user.name.split(' ').map(n => n[0]).join('').toUpperCase().substring(0, 2);
  document.getElementById('avatarLarge').textContent = initials;
  
  // Show success message
  showSuccess('Profile updated successfully!');
}

// Cancel edit
function cancelEdit() {
  window.location.reload();
}

// Toggle preference
function togglePref(element) {
  element.classList.toggle('active');
  showSuccess('Preferences updated!');
}

// Change password
function changePassword(e) {
  e.preventDefault();
  
  const current = document.getElementById('currentPassword').value;
  const newPass = document.getElementById('newPassword').value;
  const confirm = document.getElementById('confirmPassword').value;
  
  if (!current || !newPass || !confirm) {
    alert('Please fill all password fields');
    return;
  }
  
  if (newPass !== confirm) {
    alert('New passwords do not match');
    return;
  }
  
  if (newPass.length < 6) {
    alert('Password must be at least 6 characters');
    return;
  }
  
  // In real app: API call to change password
  showSuccess('Password changed successfully!');
  document.getElementById('passwordForm').reset();
}

// Show success message
function showSuccess(message) {