<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Create Account – Drive Solutions</title>
<link rel="icon" type="image/x-icon" href="{{ asset('images/favicon_naav.ico') }}">
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
*{margin:0;padding:0;box-sizing:border-box}
:root{
  --blue:#3B82F6;--blue-dark:#2563EB;--navy:#0F172A;--green:#10B981;
  --gray-900:#0F172A;--gray-700:#334155;--gray-600:#475569;--gray-400:#94A3B8;--gray-200:#E2E8F0;--gray-100:#F1F5F9;
}
body{font-family:'Inter',sans-serif;background:linear-gradient(180deg,#F8FAFC 0%,#fff 100%);color:var(--gray-900);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:1rem}

/* ─── CARD ─── */
.register-card{background:#fff;border-radius:20px;box-shadow:0 20px 60px rgba(0,0,0,0.08),0 0 0 1px var(--gray-200);max-width:420px;width:100%;padding:2.5rem 2rem}

/* logo */
.logo{display:flex;align-items:center;justify-content:center;gap:.5rem;margin-bottom:.75rem;text-decoration:none;color:var(--gray-900)}
.logo-icon{width:36px;height:36px;background:linear-gradient(135deg,var(--blue),var(--blue-dark));border-radius:10px;display:flex;align-items:center;justify-content:center}
.logo span{font-weight:800;font-size:1.1rem}

h1{font-size:1.5rem;font-weight:800;text-align:center;color:var(--gray-900);margin-bottom:.4rem}
.subtitle{font-size:.88rem;color:var(--gray-600);text-align:center;margin-bottom:2rem}

/* Google Sign In */
.google-btn{width:100%;padding:.75rem;border:1.5px solid var(--gray-200);border-radius:11px;background:#fff;font-size:.88rem;font-weight:600;color:var(--gray-700);cursor:pointer;font-family:inherit;display:flex;align-items:center;justify-content:center;gap:.6rem;transition:.2s;margin-bottom:1.5rem}
.google-btn:hover{border-color:#4285F4;background:rgba(66,133,244,0.04)}

/* divider */
.divider{text-align:center;font-size:.75rem;color:var(--gray-400);margin:1.5rem 0;position:relative}
.divider::before,.divider::after{content:'';position:absolute;top:50%;width:42%;height:1px;background:var(--gray-200)}
.divider::before{left:0}
.divider::after{right:0}

/* form */
.form-group{margin-bottom:1rem}
.form-group label{display:block;font-size:.78rem;font-weight:600;color:var(--gray-700);margin-bottom:.35rem}
.form-group input{width:100%;padding:.7rem .9rem;border:1.5px solid var(--gray-200);border-radius:10px;font-size:.88rem;font-family:inherit;color:var(--gray-900);transition:.2s}
.form-group input:focus{outline:none;border-color:var(--blue);box-shadow:0 0 0 4px rgba(59,130,246,0.1)}
.form-group input::placeholder{color:var(--gray-400)}

/* phone input */
.phone-input-wrapper{display:flex;gap:.5rem}
.country-code{padding:.7rem .75rem;border:1.5px solid var(--gray-200);border-radius:10px;font-size:.88rem;font-weight:600;color:var(--gray-700);background:var(--gray-50);min-width:75px}
.phone-input-wrapper input{flex:1}

/* OTP verification */
.otp-section{display:none;margin-top:1rem;padding:1.25rem;background:var(--gray-50);border-radius:12px}
.otp-section.show{display:block}
.otp-label{font-size:.82rem;font-weight:600;color:var(--gray-700);margin-bottom:.5rem;display:block}
.otp-sent-to{font-size:.75rem;color:var(--gray-600);margin-bottom:.75rem}
.otp-boxes{display:flex;gap:.4rem;justify-content:center;margin-bottom:.75rem}
.otp-box{width:44px;height:48px;border:1.5px solid var(--gray-200);border-radius:10px;text-align:center;font-size:1.2rem;font-weight:700;color:var(--gray-900);font-family:inherit;transition:.2s;background:#fff}
.otp-box:focus{outline:none;border-color:var(--blue);box-shadow:0 0 0 3px rgba(59,130,246,0.1)}
.otp-box.filled{border-color:var(--green);background:rgba(16,185,129,0.05)}
.otp-footer{display:flex;justify-content:space-between;align-items:center;font-size:.72rem}
.otp-timer{color:var(--gray-400)}
.resend-link{color:var(--blue);text-decoration:none;font-weight:600}
.resend-link:hover{text-decoration:underline}
.resend-link.disabled{color:var(--gray-400);pointer-events:none}

/* checkbox */
.checkbox-row{display:flex;align-items:flex-start;gap:.5rem;margin:1.25rem 0}
.checkbox-row input{margin-top:.15rem;cursor:pointer}
.checkbox-row label{font-size:.76rem;color:var(--gray-600);line-height:1.5;cursor:pointer}
.checkbox-row label a{color:var(--blue);text-decoration:none}

/* submit */
.submit-btn{width:100%;padding:.8rem;background:var(--blue);color:#fff;border:none;border-radius:11px;font-size:.9rem;font-weight:700;cursor:pointer;font-family:inherit;transition:.2s;margin-bottom:1.25rem}
.submit-btn:hover{background:var(--blue-dark)}
.submit-btn:disabled{opacity:.5;cursor:not-allowed}

/* footer */
.form-footer{text-align:center;font-size:.82rem;color:var(--gray-600)}
.form-footer a{color:var(--blue);text-decoration:none;font-weight:600}
.form-footer a:hover{text-decoration:underline}

/* success message */
.success-msg{display:none;text-align:center;padding:1.5rem;background:rgba(16,185,129,0.08);border:1px solid rgba(16,185,129,0.2);border-radius:12px;margin-bottom:1.25rem}
.success-msg.show{display:block}
.success-msg .icon{font-size:2.5rem;margin-bottom:.5rem}
.success-msg h4{font-size:1.05rem;font-weight:700;color:var(--green);margin-bottom:.3rem}
.success-msg p{font-size:.8rem;color:var(--gray-600)}

.info-note{background:rgba(59,130,246,0.05);border:1px solid rgba(59,130,246,0.1);border-radius:10px;padding:.75rem;margin-bottom:1rem;font-size:.75rem;color:var(--gray-700);line-height:1.5}
</style>
</head>
<body>

<div class="register-card">
  <!-- Logo -->
  <a href="{{ url('/') }}" class="logo">
    <div class="logo-icon">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
        <path d="M12 2L2 7v10c0 5.55 4.45 10 10 10s10-4.45 10-10V7L12 2z" fill="#fff" fill-opacity="0.15"/>
        <path d="M12 8v8M8 12h8"/>
      </svg>
    </div>
    <span>Drive Solutions</span>
  </a>
<div class="error-msg" id="errorMsg" style="display:none; background:rgba(239,68,68,0.08); border:1px solid rgba(239,68,68,0.2); border-radius:10px; padding:.7rem .9rem; margin-bottom:1rem; font-size:.8rem; color:#DC2626;"></div>

@if ($errors->any())
    <div class="error-msg show" style="display:block; background:rgba(239,68,68,0.08); border:1px solid rgba(239,68,68,0.2); border-radius:10px; padding:.7rem .9rem; margin-bottom:1rem; font-size:.8rem; color:#DC2626;">
        {{ $errors->first() }}
    </div>
@endif
  <h1>Create Your Account</h1>
  <p class="subtitle">Start your journey to find the perfect car</p>

  <!-- Success Message -->
  <div class="success-msg" id="successMsg">
    <div class="icon">✅</div>
    <h4>Account Created!</h4>
    <p>Redirecting to your dashboard...</p>
  </div>

  <!-- Google Sign In -->
  <button class="google-btn" onclick="googleSignIn()">
    <svg width="18" height="18" viewBox="0 0 24 24">
      <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
      <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
      <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
      <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
    </svg>
    Sign up with Google
  </button>

  <div class="divider">or sign up with phone</div>

  <!-- Info Note -->
  <div class="info-note">
    📱 We'll verify your phone number with OTP. You can add email and password later in your profile settings.
  </div>

  <!-- Registration Form -->
  <form id="registerForm" method="POST" action="{{ route('register') }}" onsubmit="handleRegister(event)">
    @csrf
    <div class="form-group">
      <label>Full Name *</label>
      <input type="text" name="name" id="fullName" value="{{ old('name') }}" placeholder="Rahul Sharma" required>
    </div>

    <div class="form-group">
      <label>Phone Number *</label>
      <div class="phone-input-wrapper">
        <select class="country-code" id="countryCode">
          <option value="+91">🇮🇳 +91</option>
          <option value="+1">🇺🇸 +1</option>
          <option value="+44">🇬🇧 +44</option>
          <option value="+971">🇦🇪 +971</option>
        </select>
        <input type="tel" name="phone" id="phone" value="{{ old('phone') }}" placeholder="9876543210" pattern="[0-9]{10}" maxlength="10" required>
      </div>
    </div>

    <!-- OTP Verification -->
    <div class="otp-section" id="otpSection">
      <label class="otp-label">📱 Verify Phone Number</label>
      <p class="otp-sent-to">Enter the 6-digit OTP sent to <strong id="phoneDisplay"></strong></p>
      <div class="otp-boxes">
        <input type="text" class="otp-box" maxlength="1" id="otp1" oninput="moveToNext(this, 'otp2')">
        <input type="text" class="otp-box" maxlength="1" id="otp2" oninput="moveToNext(this, 'otp3')">
        <input type="text" class="otp-box" maxlength="1" id="otp3" oninput="moveToNext(this, 'otp4')">
        <input type="text" class="otp-box" maxlength="1" id="otp4" oninput="moveToNext(this, 'otp5')">
        <input type="text" class="otp-box" maxlength="1" id="otp5" oninput="moveToNext(this, 'otp6')">
        <input type="text" class="otp-box" maxlength="1" id="otp6" oninput="verifyOTP()">
      </div>
      <div class="otp-footer">
        <span class="otp-timer">Resend in <span id="countdown">30</span>s</span>
        <a href="#" class="resend-link disabled" id="resendLink" onclick="resendOTP(); return false;">Resend OTP</a>
      </div>
    </div>

    <div class="checkbox-row">
      <input type="checkbox" id="terms" required>
      <label for="terms">I agree to the <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a></label>
    </div>

    <button type="submit" class="submit-btn" id="submitBtn">Send OTP</button>
  </form>

  <div class="form-footer">
   Already have an account? <a href="{{ route('login') }}">Sign in</a>
  </div>
</div>

<script>
let phoneVerified = false;
let otpTimer;
let countdown = 30;
let sentPhone = '';

// Google Sign In
function googleSignIn() {
  alert('Google Sign-In would be integrated here using Google OAuth 2.0');
  setTimeout(() => {
   window.location.href = "{{ route('dashboard') }}";
  }, 1000);
}

// Handle Registration / Send OTP
function handleRegister(e) {
  if (phoneVerified) {
    return true; 
  }
  e.preventDefault();
  
  const phone = document.getElementById('phone').value.trim();
  const countryCode = document.getElementById('countryCode').value;
  const fullName = document.getElementById('fullName').value.trim();
  
  if (!phoneVerified) {
    // Send OTP
    if (phone.length !== 10) {
      showError('Please enter a valid 10-digit phone number');
      return;
    }
    
    sentPhone = countryCode + ' ' + phone;
    document.getElementById('phoneDisplay').textContent = sentPhone;
    document.getElementById('otpSection').classList.add('show');
    document.getElementById('otp1').focus();
    document.getElementById('submitBtn').textContent = 'Verify OTP & Create Account';
    
    // Start countdown
    startCountdown();
    
    alert('OTP sent to ' + sentPhone + ' (Demo: Use 123456)');
    console.log('OTP sent to:', sentPhone);
  } else {
    // Create account (after OTP verified)
    createAccount(fullName, sentPhone);
  }
}

// Start countdown
function startCountdown() {
  countdown = 30;
  document.getElementById('resendLink').classList.add('disabled');
  
  clearInterval(otpTimer);
  otpTimer = setInterval(() => {
    countdown--;
    document.getElementById('countdown').textContent = countdown;
    
    if (countdown <= 0) {
      clearInterval(otpTimer);
      document.getElementById('resendLink').classList.remove('disabled');
    }
  }, 1000);
}

// Resend OTP
function resendOTP() {
  for (let i = 1; i <= 6; i++) {
    document.getElementById('otp' + i).value = '';
  }
  document.getElementById('otp1').focus();
  startCountdown();
  alert('OTP resent to ' + sentPhone);
}

// Move to next OTP input
function moveToNext(current, nextId) {
  if (current.value.length === 1 && nextId) {
    current.classList.add('filled');
    document.getElementById(nextId).focus();
  }
}

// Verify OTP
function verifyOTP() {
  const otp = document.getElementById('otp1').value + 
              document.getElementById('otp2').value + 
              document.getElementById('otp3').value + 
              document.getElementById('otp4').value + 
              document.getElementById('otp5').value + 
              document.getElementById('otp6').value;
  
  if (otp.length !== 6) return;
  
  // Demo: Accept 123456 as valid OTP
  if (otp === '123456') {
    phoneVerified = true;
    
    // Mark all boxes as filled
    for (let i = 1; i <= 6; i++) {
      document.getElementById('otp' + i).classList.add('filled');
    }
    
    // Update button
    document.getElementById('submitBtn').textContent = 'Create Account';
    document.getElementById('submitBtn').style.background = 'var(--green)';
    
    // Clear OTP inputs
    setTimeout(() => {
      ['otp1', 'otp2', 'otp3', 'otp4', 'otp5', 'otp6'].forEach(id => {
        document.getElementById(id).value = '';
      });
    }, 500);
    
    alert('✅ Phone number verified successfully!');
    setTimeout(() => {
    document.getElementById('registerForm').submit();
}, 1000);
  } else {
    alert('Invalid OTP. Please try again. (Demo: Use 123456)');
    for (let i = 1; i <= 6; i++) {
      document.getElementById('otp' + i).value = '';
    }
    document.getElementById('otp1').focus();
  }
}

// Create Account
function createAccount(fullName, phone) {
  // Show success message
  document.getElementById('registerForm').style.display = 'none';
  document.querySelector('.google-btn').style.display = 'none';
  document.querySelector('.divider').style.display = 'none';
  document.querySelector('.form-footer').style.display = 'none';
  document.querySelector('.info-note').style.display = 'none';
  document.getElementById('successMsg').classList.add('show');
  
  // Store user data
  localStorage.setItem('user', JSON.stringify({
    name: fullName,
    email: '', // Can be added later
    phone: phone,
    loggedIn: true,
    phoneVerified: true
  }));
  
  // Redirect to dashboard
  setTimeout(() => {
   window.location.href = "{{ route('dashboard') }}";
  }, 2000);
}
// Show error message function
function showError(message) {
    const errorMsg = document.getElementById('errorMsg');
    errorMsg.textContent = message;
    errorMsg.style.display = 'block';
    
   
    setTimeout(() => {
        errorMsg.style.display = 'none';
    }, 3000);
}
</script>
</body>
</html>
