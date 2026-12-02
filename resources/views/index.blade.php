<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Homezy - On-Demand Household Services</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .hero { background: linear-gradient(135deg, #2563eb 0%, #1e40af 50%, #312e81 100%); }
    .hero h1 span { color: #f59e0b; }
    .nav-brand span { color: #f59e0b; }
    .stat-num { font-size: 2rem; font-weight: 800; color: #2563eb; }
    .service-card { transition: all .3s; cursor: pointer; border: 2px solid transparent; }
    .service-card:hover { transform: translateY(-4px); border-color: #2563eb; }
    .service-icon { font-size: 2.5rem; }
    .provider-card { transition: all .3s; }
    .provider-card:hover { transform: translateY(-3px); }
    .avatar { width: 52px; height: 52px; border-radius: 50%; background: #2563eb; color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 700; flex-shrink: 0; }
    .stars { color: #f59e0b; }
    .step-num { width: 48px; height: 48px; background: #2563eb; color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 1.2rem; margin: 0 auto 1rem; }
    footer a { color: #f59e0b; }
  </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
  <div class="container">
    <a href="/" class="navbar-brand"><img src="/images/homezy.png" alt="Homezy" height="55"></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto align-items-center gap-2">
        <li class="nav-item"><a href="#services" class="nav-link">Services</a></li>
        <li class="nav-item"><a href="#providers" class="nav-link">Providers</a></li>
        <li class="nav-item"><a href="#how" class="nav-link">How It Works</a></li>
        <li class="nav-item"><a href="/apply" class="nav-link">Become a Provider</a></li>
        <li class="nav-item"><a href="/login" class="btn btn-primary btn-sm">Login</a></li>
      </ul>
    </div>
  </div>
</nav>

<section class="hero text-white text-center py-5">
  <div class="container py-4">
    <h1 class="fw-bold display-5 mb-3">Household Services,<br><span>On Your Schedule</span></h1>
    <p class="lead opacity-90 mx-auto mb-4" style="max-width:600px">Connect with verified, skilled service providers for all your home needs — cleaning, repairs, gardening, and more.</p>
    <div class="d-flex gap-3 justify-content-center flex-wrap">
      <a href="/login" class="btn btn-warning btn-lg fw-bold">Book a Service</a>
      <a href="/apply" class="btn btn-outline-light btn-lg">Become a Provider</a>
    </div>
  </div>
</section>

<div class="bg-white shadow-sm">
  <div class="container">
    <div class="row text-center">
      <div class="col-6 col-md-3 py-4 border-end"><div class="stat-num">248</div><div class="text-muted small">Verified Providers</div></div>
      <div class="col-6 col-md-3 py-4 border-end"><div class="stat-num">1,540</div><div class="text-muted small">Happy Customers</div></div>
      <div class="col-6 col-md-3 py-4 border-end"><div class="stat-num">8,920</div><div class="text-muted small">Jobs Completed</div></div>
      <div class="col-6 col-md-3 py-4"><div class="stat-num">4.7★</div><div class="text-muted small">Average Rating</div></div>
    </div>
  </div>
</div>

<div class="container py-5" id="services">
  <h2 class="fw-bold mb-1">Our Services</h2>
  <p class="text-muted mb-4">Choose from a wide range of professional household services</p>
  <div class="row g-3" id="services-grid"></div>
</div>

<div class="bg-white py-5" id="how">
  <div class="container">
    <h2 class="fw-bold mb-1">How It Works</h2>
    <p class="text-muted mb-4">Get help in 4 simple steps</p>
    <div class="row g-3">
      <div class="col-sm-6 col-lg-3"><div class="card h-100 text-center p-4 border-0 shadow-sm"><div class="step-num">1</div><h6 class="fw-bold">Choose a Service</h6><p class="text-muted small">Browse our range of household services and select what you need.</p></div></div>
      <div class="col-sm-6 col-lg-3"><div class="card h-100 text-center p-4 border-0 shadow-sm"><div class="step-num">2</div><h6 class="fw-bold">Pick a Provider</h6><p class="text-muted small">View verified providers, their ratings, and availability.</p></div></div>
      <div class="col-sm-6 col-lg-3"><div class="card h-100 text-center p-4 border-0 shadow-sm"><div class="step-num">3</div><h6 class="fw-bold">Schedule & Confirm</h6><p class="text-muted small">Select your preferred date and time, then confirm your booking.</p></div></div>
      <div class="col-sm-6 col-lg-3"><div class="card h-100 text-center p-4 border-0 shadow-sm"><div class="step-num">4</div><h6 class="fw-bold">Pay After Service</h6><p class="text-muted small">Pay securely once the job is done to your satisfaction.</p></div></div>
    </div>
  </div>
</div>

<div class="container py-5" id="providers">
  <h2 class="fw-bold mb-1">Top Rated Providers</h2>
  <p class="text-muted mb-4">Trusted professionals ready to help you today</p>
  <div class="row g-3" id="providers-grid"></div>
  <div class="text-center mt-4">
    <a href="/login" class="btn btn-primary">View All Providers</a>
  </div>
</div>

<div class="text-white text-center py-5" style="background:linear-gradient(135deg,#2563eb,#312e81)">
  <div class="container">
    <h2 class="fw-bold mb-3">Ready to Get Started?</h2>
    <p class="opacity-90 mb-4 fs-5">Join thousands of satisfied customers and skilled providers on Homezy.</p>
    <div class="d-flex gap-3 justify-content-center flex-wrap">
      <a href="/login" class="btn btn-warning btn-lg fw-bold">Book Now</a>
      <a href="/apply" class="btn btn-outline-light btn-lg">Apply as Provider</a>
    </div>
  </div>
</div>

<footer class="bg-dark text-white-50 text-center py-4">
  <p class="mb-1">© 2025 <strong class="text-white">Homezy</strong> — Connecting homes with trusted service providers.</p>
  <p><a href="/login">Login</a> · <a href="/apply">Apply as Provider</a></p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="/js/app.js"></script>
<script>
function stars(r) {
  return `<span class="stars">${'★'.repeat(Math.floor(r))}${'☆'.repeat(5-Math.floor(r))}</span> ${r}`;
}

async function init() {
  const [services, providers] = await Promise.all([
    fetch(`${API}/services`).then(r => r.json()),
    fetch(`${API}/providers`).then(r => r.json())
  ]);

  const sg = document.getElementById('services-grid');
  services.forEach(s => {
    sg.innerHTML += `
      <div class="col-6 col-md-4 col-lg-3">
        <div class="card h-100 service-card shadow-sm p-3" onclick="window.location.href='/login'">
          <div class="service-icon mb-2">${s.icon}</div>
          <div class="fw-bold mb-1">${s.name}</div>
          <div class="text-muted small mb-2">${s.desc}</div>
          <div class="text-primary fw-bold">From R${s.price}</div>
        </div>
      </div>`;
  });

  const pg = document.getElementById('providers-grid');
  providers.slice(0, 4).forEach(p => {
    pg.innerHTML += `
      <div class="col-md-6">
        <div class="card provider-card shadow-sm p-3 d-flex flex-row gap-3">
          <div class="avatar">${p.avatar}</div>
          <div>
            <div class="fw-bold">${p.name} ${p.verified ? '✅' : ''}</div>
            <div class="text-muted small mb-1">${p.service}</div>
            <div class="d-flex flex-wrap gap-2 small text-muted">
              <span>${stars(p.rating)}</span>
              <span>📍 ${p.location}</span>
              <span>✅ ${p.jobs} jobs</span>
              <span class="badge ${p.available ? 'bg-success' : 'bg-secondary'}">${p.available ? 'Available' : 'Busy'}</span>
            </div>
          </div>
        </div>
      </div>`;
  });
}
init();
</script>
</body>
</html>
