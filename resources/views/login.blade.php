<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login – Drive Solutions</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
*{margin:0;padding:0;box-sizing:border-box}
:root{
  --blue:#3B82F6;--blue-dark:#2563EB;--navy:#0F172A;--green:#10B981;
  --gray-900:#0F172A;--gray-700:#334155;--gray-600:#475569;--gray-400:#94A3B8;--gray-200:#E2E8F0;--gray-100:#F1F5F9;
}
body{font-family:'Inter',sans-serif;background:linear-gradient(180deg,#F8FAFC 0%,#fff 100%);color:var(--gray-900);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:1rem}

/* ─── CARD ─── */
.login-card{background:#fff;border-radius:20px;box-shadow:0 20px 60px rgba(0,0,0,0.08),0 0 0 1px var(--gray-200);max-width:400px;width:100%;padding:2.5rem 2rem}

/* logo */
.logo{display:flex;align-items:center;justify-content:center;gap:.5rem;margin-bottom:.75rem;text-decoration:none;color:var(--gray-900)}
.logo-icon{width:36px;height:36px;background:linear-gradient(135deg,var(--blue),var(--blue-dark));border-radius:10px;display:flex;align-items:center;justify-content:center}
.logo span{font-weight:800;font-size:1.1rem}

h1{font-size:1.5rem;font-weight:800;text-align:center;color:var(--gray-900);margin-bottom:.4rem}
.subtitle{font-size:.88rem;color:var(--gray-600);text-align:center;margin-bottom:2rem}

/* tabs */
.login-tabs{display:flex;gap:.5rem;margin-bottom:1.5rem;background:var(--gray-100);padding:.3rem;border-radius:10px}
.tab-btn{flex:1;padding:.6rem;background:transparent;border:none;border-radius:8px;font-size:.82rem;font-weight:600;color:var(--gray-600);cursor:pointer;font-family:inherit;transition:.2s}
.tab-btn.active{background:#fff;color:var(--blue);box-shadow:0 2px 6px rgba(0,0,0,0.05)}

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

/* OTP section */
.otp-section{display:none;margin-top:1.5rem}
.otp-section.show{display:block}
.otp-label{font-size:.78rem;font-weight:600;color:var(--gray-700);margin-bottom:.5rem;display:block}
.otp-sent-to{font-size:.75rem;color:var(--gray-600);margin-bottom:.75rem}
.otp-boxes{display:flex;gap:.5rem;justify-content:center;margin-bottom:.75rem}
.otp-box{width:48px;height:52px;border:1.5px solid var(--gray-200);border-radius:10px;text-align:center;font-size:1.3rem;font-weight:700;color:var(--gray-900);font-family:inherit;transition:.2s}
.otp-box:focus{outline:none;border-color:var(--blue);box-shadow:0 0 0 4px rgba(59,130,246,0.1)}
.otp-box.filled{border-color:var(--green);background:rgba(16,185,129,0.05)}
.otp-footer{display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem}
.otp-timer{font-size:.72rem;color:var(--gray-400)}
.resend-link{font-size:.72rem;color:var(--blue);text-decoration:none;font-weight:600;cursor:pointer}
.resend-link:hover{text-decoration:underline}
.resend-link.disabled{color:var(--gray-400);cursor:not-allowed;pointer-events:none}

/* remember & forgot */
.form-row{display:flex;justify-content:space-between;align-items:center;margin-bottom:1.25rem}
.checkbox-row{display:flex;align-items:center;gap:.4rem}
.checkbox-row input{cursor:pointer}
.checkbox-row label{font-size:.78rem;color:var(--gray-600);cursor:pointer}
.forgot-link{font-size:.78rem;color:var(--blue);text-decoration:none;font-weight:600}
.forgot-link:hover{text-decoration:underline}

/* submit */
.submit-btn{width:100%;padding:.8rem;background:var(--blue);color:#fff;border:none;border-radius:11px;font-size:.9rem;font-weight:700;cursor:pointer;font-family:inherit;transition:.2s;margin-bottom:1.25rem}
.submit-btn:hover{background:var(--blue-dark)}
.submit-btn:disabled{opacity:.5;cursor:not-allowed}

/* footer */
.form-footer{text-align:center;font-size:.82rem;color:var(--gray-600)}
.form-footer a{color:var(--blue);text-decoration:none;font-weight:600}
.form-footer a:hover{text-decoration:underline}

/* error message */
.error-msg{display:none;background:rgba(239,68,68,0.08);border:1px solid rgba(239,68,68,0.2);border-radius:10px;padding:.7rem .9rem;margin-bottom:1rem;font-size:.8rem;color:#DC2626}
.error-msg.show{display:block}

/* success message */
.success-msg{display:none;background:rgba(16,185,129,0.08);border:1px solid rgba(16,185,129,0.2);border-radius:10px;padding:.7rem .9rem;margin-bottom:1rem;font-size:.8rem;color:var(--green)}
.success-msg.show{display:block}

/* panel switching */
.auth-panel{display:none}
.auth-panel.active{display:block}
</style>
</head>
<body>

<div class="login-card">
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

  <h1>Welcome Back</h1>
  <p class="subtitle">Login to manage your test drives</p>

  <!-- Error Message -->
 <div class="error-msg @if($errors->any()) show @endif" id="errorMsg" style="@if($errors->any()) display:block @else display:none @endif">
    @if ($errors->any())
        {{ $errors->first() }}
    @endif
</div>
  
  <!-- Success Message -->
 <div class="success-msg @if(session('status')) show @endif" id="successMsg" style="@if(session('status')) display:block @else display:none @endif">
    @if (session('status'))
        {{ session('status') }}
    @endif
</div>

  <!-- Login Method Tabs -->
  <div class="login-tabs">
    <button class="tab-btn active" onclick="switchTab('phone')">📱 Phone</button>
    <button class="tab-btn" onclick="switchTab('email')">✉️ Email</button>
  </div>

  <!-- Google Sign In -->
  <button class="google-btn" onclick="googleSignIn()">
    <svg width="18" height="18" viewBox="0 0 24 24">
      <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
      <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
      <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
      <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
    </svg>
    Continue with Google
  </button>

  <div class="divider">or continue with</div>

  <!-- PHONE LOGIN PANEL -->
  <div class="auth-panel active" id="phonePanel">
    <form id="phoneLoginForm" onsubmit="sendOTP(event)">
      <div class="form-group">
        <label>Phone Number *</label>
        <div class="phone-input-wrapper">
          <select class="country-code" id="countryCode">
            <option value="+91">🇮🇳 +91</option>
            <option value="+1">🇺🇸 +1</option>
            <option value="+44">🇬🇧 +44</option>
            <option value="+971">🇦🇪 +971</option>
          </select>
          <input type="tel" id="phoneNumber" placeholder="9876543210" pattern="[0-9]{10}" maxlength="10" required>
        </div>
      </div>

      <button type="submit" class="submit-btn" id="sendOtpBtn">Send OTP</button>
    </form>

    <!-- OTP Verification Section -->
    <div class="otp-section" id="otpSection">
      <label class="otp-label">Enter OTP</label>
      <p class="otp-sent-to">OTP sent to <strong id="otpSentNumber"></strong></p>
      
      <div class="otp-boxes">
        <input type="text" class="otp-box" maxlength="1" id="otp1" oninput="moveToNext(this, 'otp2')" onkeydown="handleBackspace(event, this, null)">
        <input type="text" class="otp-box" maxlength="1" id="otp2" oninput="moveToNext(this, 'otp3')" onkeydown="handleBackspace(event, this, 'otp1')">
        <input type="text" class="otp-box" maxlength="1" id="otp3" oninput="moveToNext(this, 'otp4')" onkeydown="handleBackspace(event, this, 'otp2')">
        <input type="text" class="otp-box" maxlength="1" id="otp4" oninput="moveToNext(this, 'otp5')" onkeydown="handleBackspace(event, this, 'otp3')">
        <input type="text" class="otp-box" maxlength="1" id="otp5" oninput="moveToNext(this, 'otp6')" onkeydown="handleBackspace(event, this, 'otp4')">
        <input type="text" class="otp-box" maxlength="1" id="otp6" oninput="verifyOTP()" onkeydown="handleBackspace(event, this, 'otp5')">
      </div>

      <div class="otp-footer">
        <span class="otp-timer" id="otpTimer">Resend in <span id="countdown">30</span>s</span>
        <a href="#" class="resend-link disabled" id="resendLink" onclick="resendOTP(); return false;">Resend OTP</a>
      </div>

      <button class="submit-btn" onclick="verifyOTP()">Verify & Login</button>
    </div>
  </div>

  <!-- EMAIL LOGIN PANEL -->
  <div class="auth-panel" id="emailPanel">
    <form id="emailLoginForm" method="POST" action="{{ route('login') }}">
        
        @csrf 

        <div class="form-group">
            <label>Email Address</label>
          <input type="email" name="email" id="emailAddress" value="{{ old('email') }}" placeholder="rahul@email.com" required>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" id="password" placeholder="Enter your password" required>
        </div>

        <div class="form-row">
            <div class="checkbox-row">
                <input type="checkbox" name="remember" id="remember">
                <label for="remember">Remember me</label>
            </div>
            <a href="#" class="forgot-link" onclick="forgotPassword(); return false;">Forgot password?</a>
        </div>

        <button type="submit" class="submit-btn">Login</button>
    </form>
</div>

<div class="form-footer">
  Don't have an account? <a href="{{ route('register') }}">Sign up</a>
</div>

<script>
let otpTimer;
let countdown = 30;
let sentPhoneNumber = '';

// Switch between phone and email login
function switchTab(method) {
  // Update tab buttons
  document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
  event.target.classList.add('active');
  
  // Update panels
  document.getElementById('phonePanel').classList.toggle('active', method === 'phone');
  document.getElementById('emailPanel').classList.toggle('active', method === 'email');
  
  // Hide messages
  hideMessages();
}

// Google Sign In
function googleSignIn() {
  localStorage.setItem('user', JSON.stringify({
    name: 'Demo User',
    email: 'demo@drivesolutions.in',
    phone: '+91 9876543210',
    loggedIn: true
  }));
  
  setTimeout(() => {
   window.location.href = "{{ route('dashboard') }}";
  }, 500);
}

// Send OTP
function sendOTP(e) {
  e.preventDefault();
  
  const countryCode = document.getElementById('countryCode').value;
  const phoneNumber = document.getElementById('phoneNumber').value;
  
  if (phoneNumber.length !== 10) {
    showError('Please enter a valid 10-digit phone number');
    return;
  }
  
  sentPhoneNumber = countryCode + ' ' + phoneNumber;
  
  // Show OTP section
  document.getElementById('otpSection').classList.add('show');
  document.getElementById('otpSentNumber').textContent = sentPhoneNumber;
  document.getElementById('sendOtpBtn').textContent = 'Resend OTP';
  
  // Focus first OTP box
  document.getElementById('otp1').focus();
  
  // Start countdown
  startCountdown();
  
  // Show success message
  showSuccess('OTP sent to ' + sentPhoneNumber + ' (Demo: Use 123456)');
  
  console.log('OTP sent to:', sentPhoneNumber);
}

// Start OTP countdown
function startCountdown() {
  countdown = 30;
  document.getElementById('resendLink').classList.add('disabled');
  
  clearInterval(otpTimer);
  otpTimer = setInterval(() => {
    countdown--;
    document.getElementById('countdown').textContent = countdown;
    
    if (countdown <= 0) {
      clearInterval(otpTimer);
      document.getElementById('otpTimer').style.display = 'none';
      document.getElementById('resendLink').classList.remove('disabled');
    }
  }, 1000);
}

// Resend OTP
function resendOTP() {
  const phoneNumber = document.getElementById('phoneNumber').value;
  if (phoneNumber) {
    // Clear OTP boxes
    for (let i = 1; i <= 6; i++) {
      document.getElementById('otp' + i).value = '';
    }
    document.getElementById('otp1').focus();
    
    startCountdown();
    document.getElementById('otpTimer').style.display = 'block';
    showSuccess('OTP resent successfully!');
    console.log('OTP resent to:', sentPhoneNumber);
  }
}

// Move to next OTP box
function moveToNext(current, nextId) {
  if (current.value.length === 1) {
    current.classList.add('filled');
    if (nextId) {
      document.getElementById(nextId).focus();
    }
  }
}

// Handle backspace in OTP boxes
function handleBackspace(event, current, prevId) {
  if (event.key === 'Backspace' && !current.value && prevId) {
    document.getElementById(prevId).focus();
  }
}

// Verify OTP
function verifyOTP() {
  const otp = 
    document.getElementById('otp1').value +
    document.getElementById('otp2').value +
    document.getElementById('otp3').value +
    document.getElementById('otp4').value +
    document.getElementById('otp5').value +
    document.getElementById('otp6').value;
  
  if (otp.length !== 6) {
    showError('Please enter complete OTP');
    return;
  }
  
  // Demo: Accept 123456 as valid OTP
  if (otp === '123456') {
    // Create session
    const phoneNumber = document.getElementById('phoneNumber').value;
    const countryCode = document.getElementById('countryCode').value;
    
    localStorage.setItem('user', JSON.stringify({
      name: 'User',
      email: '',
      phone: countryCode + ' ' + phoneNumber,
      loggedIn: true,
      phoneVerified: true
    }));
    
    showSuccess('Login successful! Redirecting...');
    
    setTimeout(() => {
      window.location.href = "{{ route('dashboard') }}";
    }, 1000);
  } else {
    showError('Invalid OTP. Please try again. (Demo: Use 123456)');
    // Clear OTP boxes
    for (let i = 1; i <= 6; i++) {
      const box = document.getElementById('otp' + i);
      box.value = '';
      box.classList.remove('filled');
    }
    document.getElementById('otp1').focus();
  }
}

// Email/Password Login
function handleEmailLogin(e) {
  e.preventDefault();
  
  const email = document.getElementById('emailAddress').value;
  const password = document.getElementById('password').value;
  
  // Demo login - accept any email with password "demo123"
  if (password === 'demo123') {
    localStorage.setItem('user', JSON.stringify({
      name: email.split('@')[0],
      email: email,
      phone: '',
      loggedIn: true
    }));
    
    window.location.href = "{{ route('dashboard') }}";
  } else {
    showError('Invalid email or password');
  }
}

// Forgot Password
function forgotPassword() {
  const email = prompt('Enter your email address to reset password:');
  if (email) {
    alert('Password reset link has been sent to ' + email);
  }
}

// Show error message
function showError(message) {
    const errorMsg = document.getElementById('errorMsg'); // ID नीट तपासा
    errorMsg.textContent = message;
    errorMsg.classList.add('show');
   
    setTimeout(() => errorMsg.classList.remove('show'), 3000);
}

// Show success message
function showSuccess(message) {
    const successMsg = document.getElementById('successMsg'); // ID नीट तपासा
    successMsg.textContent = message;
    successMsg.classList.add('show');
    
    setTimeout(() => successMsg.classList.remove('show'), 3000);
}

// Hide all messages
function hideMessages() {
  document.getElementById('errorMsg').classList.remove('show');
  document.getElementById('successMsg').classList.remove('show');
}
</script>
</body>
</html>
