<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Apply as Provider — Homezy</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .nav-brand span { color: #f59e0b; }
    footer a { color: #f59e0b; }
  </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
  <div class="container">
    <a href="/" class="navbar-brand fw-bold text-primary fs-4 nav-brand">Home<span>Serve</span></a>
    <div class="d-flex gap-2">
      <a href="/" class="btn btn-outline-secondary btn-sm">Home</a>
      <a href="/login" class="btn btn-primary btn-sm">Login</a>
    </div>
  </div>
</nav>

<div class="text-white text-center py-5" style="background:linear-gradient(135deg,#2563eb,#312e81)">
  <div class="container">
    <h1 class="fw-bold display-6 mb-2">Join Homezy as a Provider</h1>
    <p class="opacity-90 fs-5 mx-auto" style="max-width:550px">Earn money doing what you're good at. Set your own hours and grow your client base.</p>
  </div>
</div>

<div class="bg-white py-4">
  <div class="container">
    <div class="row g-4 text-center justify-content-center">
      <div class="col-6 col-md-3"><div class="fs-1">💰</div><strong>Earn More</strong><p class="text-muted small mt-1">Set competitive rates and keep most of your earnings</p></div>
      <div class="col-6 col-md-3"><div class="fs-1">📅</div><strong>Flexible Hours</strong><p class="text-muted small mt-1">Work when you want, accept jobs that suit your schedule</p></div>
      <div class="col-6 col-md-3"><div class="fs-1">🛡️</div><strong>Verified Badge</strong><p class="text-muted small mt-1">Get verified to build trust and attract more customers</p></div>
      <div class="col-6 col-md-3"><div class="fs-1">📱</div><strong>Easy Management</strong><p class="text-muted small mt-1">Manage bookings, schedule, and payments in one place</p></div>
    </div>
  </div>
</div>

<div class="container py-5">
  <div class="card shadow-sm mx-auto" style="max-width:700px">
    <div class="card-body p-4">
      <h4 class="fw-bold mb-4">📝 Provider Application Form</h4>

      <div id="form-success" class="alert alert-success d-none">
        ✅ Application submitted successfully! We'll review it and contact you within 2-3 business days.
      </div>

      <form id="apply-form" onsubmit="submitApp(event)">

        <h6 class="fw-bold text-primary border-bottom pb-2 mb-3">Personal Information</h6>
        <div class="row g-3 mb-3">
          <div class="col-md-6"><label class="form-label fw-semibold">First Name *</label><input type="text" class="form-control" required placeholder="Your first name"></div>
          <div class="col-md-6"><label class="form-label fw-semibold">Last Name *</label><input type="text" class="form-control" required placeholder="Your last name"></div>
          <div class="col-md-6"><label class="form-label fw-semibold">Email Address *</label><input type="email" class="form-control" required placeholder="your@email.com"></div>
          <div class="col-md-6"><label class="form-label fw-semibold">Phone Number *</label><input type="tel" class="form-control" required placeholder="+27 XX XXX XXXX"></div>
          <div class="col-md-6"><label class="form-label fw-semibold">ID Number *</label><input type="text" class="form-control" required placeholder="SA ID Number" maxlength="13"></div>
          <div class="col-md-6"><label class="form-label fw-semibold">Date of Birth *</label><input type="date" class="form-control" required></div>
          <div class="col-12"><label class="form-label fw-semibold">Residential Address *</label><input type="text" class="form-control" required placeholder="Street, City, Province"></div>
        </div>

        <h6 class="fw-bold text-primary border-bottom pb-2 mb-3">Service Information</h6>
        <div class="row g-3 mb-3">
          <div class="col-md-6">
            <label class="form-label fw-semibold">Primary Service *</label>
            <select class="form-select" required id="primary-service"><option value="">-- Select service --</option></select>
          </div>
          <div class="col-md-6">
            <label class="form-label fw-semibold">Years of Experience *</label>
            <select class="form-select" required>
              <option value="">-- Select --</option>
              <option>Less than 1 year</option><option>1-2 years</option><option>3-5 years</option><option>5-10 years</option><option>10+ years</option>
            </select>
          </div>
          <div class="col-md-6"><label class="form-label fw-semibold">Service Area *</label><input type="text" class="form-control" required placeholder="e.g. Johannesburg, Soweto"></div>
          <div class="col-md-6"><label class="form-label fw-semibold">Hourly / Job Rate (ZAR) *</label><input type="number" class="form-control" required placeholder="e.g. 250" min="50"></div>
          <div class="col-12"><label class="form-label fw-semibold">Skills & Experience *</label><textarea class="form-control" rows="4" required placeholder="Tell us about your skills..."></textarea></div>
        </div>

        <h6 class="fw-bold text-primary border-bottom pb-2 mb-3">Verification & Documents</h6>
        <div class="row g-3 mb-3">
          <div class="col-md-6"><label class="form-label fw-semibold">Upload ID Document *</label><input type="file" class="form-control" accept=".pdf,.jpg,.png" required></div>
          <div class="col-md-6"><label class="form-label fw-semibold">Upload Profile Photo *</label><input type="file" class="form-control" accept=".jpg,.png" required></div>
          <div class="col-12"><label class="form-label fw-semibold">Proof of Skills (optional)</label><input type="file" class="form-control" accept=".pdf,.jpg,.png"></div>
        </div>

        <h6 class="fw-bold text-primary border-bottom pb-2 mb-3">Banking Details</h6>
        <div class="row g-3 mb-3">
          <div class="col-md-6">
            <label class="form-label fw-semibold">Bank Name *</label>
            <select class="form-select" required><option value="">-- Select bank --</option><option>ABSA</option><option>FNB</option><option>Standard Bank</option><option>Nedbank</option><option>Capitec</option><option>African Bank</option></select>
          </div>
          <div class="col-md-6">
            <label class="form-label fw-semibold">Account Type *</label>
            <select class="form-select" required><option value="">-- Select --</option><option>Cheque / Current</option><option>Savings</option></select>
          </div>
          <div class="col-md-6"><label class="form-label fw-semibold">Account Number *</label><input type="text" class="form-control" required placeholder="Account number"></div>
          <div class="col-md-6"><label class="form-label fw-semibold">Branch Code *</label><input type="text" class="form-control" required placeholder="Branch code"></div>
        </div>

        <div class="alert alert-warning small">
          <strong>⚠️ Declaration:</strong> By submitting this form, I confirm that all information provided is accurate and truthful.
        </div>

        <div class="form-check mb-4">
          <input type="checkbox" class="form-check-input" id="agree" required>
          <label class="form-check-label" for="agree">I agree to the <a href="#">Terms & Conditions</a> and <a href="#">Privacy Policy</a> *</label>
        </div>

        <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold">Submit Application</button>
      </form>
    </div>
  </div>
</div>

<footer class="bg-dark text-white-50 text-center py-4">
  <p>© 2025 <strong class="text-white">Homezy</strong> — Questions? Contact <a href="#">support@Homezy.co.za</a></p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="/js/app.js"></script>
<script>
  fetch(`${API}/services`).then(r => r.json()).then(services => {
    const ps = document.getElementById('primary-service');
    services.forEach(s => ps.innerHTML += `<option value="${s.name}">${s.icon} ${s.name}</option>`);
  });

  function submitApp(e) {
    e.preventDefault();
    document.getElementById('apply-form').classList.add('d-none');
    document.getElementById('form-success').classList.remove('d-none');
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }
</script>
</body>
</html>
