<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Customer Dashboard — HomeServe</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .nav-brand span { color: #f59e0b; }
    .sidebar { width: 240px; min-height: calc(100vh - 56px); background: #1e293b; flex-shrink: 0; }
    .sidebar-nav a { display: flex; align-items: center; gap: .8rem; padding: .75rem 1.5rem; color: rgba(255,255,255,.7); text-decoration: none; font-size: .9rem; transition: all .2s; }
    .sidebar-nav a:hover, .sidebar-nav a.active { background: rgba(255,255,255,.1); color: #fff; }
    .avatar { width: 52px; height: 52px; border-radius: 50%; background: #2563eb; color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 700; flex-shrink: 0; }
    .service-card { cursor: pointer; transition: all .3s; }
    .service-card:hover { transform: translateY(-3px); border-color: #2563eb !important; }
    .stars { color: #f59e0b; }
    @media(max-width:768px){ .sidebar { display: none; } }
  </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-light bg-white shadow-sm px-3">
  <a href="/" class="navbar-brand"><img src="/images/homezy.png" alt="Homezy" height="55"></a>
  <div class="d-flex align-items-center gap-3">
    <span id="nav-name" class="text-muted small"></span>
    <button class="btn btn-outline-secondary btn-sm" onclick="Auth.logout()">Logout</button>
  </div>
</nav>

<div class="d-flex">
  <aside class="sidebar text-white py-3">
    <div class="px-3 pb-3 mb-2 border-bottom border-secondary">
      <div class="avatar mb-2">JS</div>
      <div class="fw-bold" id="sb-name">Jane Smith</div>
      <div class="small opacity-50">Customer</div>
    </div>
    <nav class="sidebar-nav">
      <a href="javascript:void(0)" class="active" onclick="showTab('home')"><span>🏠</span> Home</a>
      <a href="javascript:void(0)" onclick="showTab('book')"><span>➕</span> Book Service</a>
      <a href="javascript:void(0)" onclick="showTab('bookings')"><span>📋</span> My Bookings</a>
      <a href="javascript:void(0)" onclick="showTab('providers')"><span>🔧</span> Find Providers</a>
      <a href="javascript:void(0)" onclick="showTab('profile')"><span>👤</span> My Profile</a>
    </nav>
  </aside>

  <main class="flex-grow-1 p-4">

    <div id="tab-home">
      <div class="mb-4"><h4 class="fw-bold">Welcome back, <span id="welcome-name"></span>! 👋</h4><p class="text-muted">What service do you need today?</p></div>
      <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3"><div class="card border-start border-primary border-4 shadow-sm p-3"><div class="fs-2 fw-bold">5</div><div class="text-muted small">Total Bookings</div></div></div>
        <div class="col-6 col-lg-3"><div class="card border-start border-success border-4 shadow-sm p-3"><div class="fs-2 fw-bold">3</div><div class="text-muted small">Completed</div></div></div>
        <div class="col-6 col-lg-3"><div class="card border-start border-warning border-4 shadow-sm p-3"><div class="fs-2 fw-bold">1</div><div class="text-muted small">Upcoming</div></div></div>
        <div class="col-6 col-lg-3"><div class="card border-start border-danger border-4 shadow-sm p-3"><div class="fs-2 fw-bold">1</div><div class="text-muted small">Cancelled</div></div></div>
      </div>
      <h6 class="fw-bold mb-3">Quick Book a Service</h6>
      <div class="row g-3" id="quick-services"></div>
    </div>

    <div id="tab-book" style="display:none">
      <div class="mb-4"><h4 class="fw-bold">Book a Service</h4><p class="text-muted">Fill in the details to schedule your service</p></div>
      <div class="card shadow-sm p-4" style="max-width:600px">
        <form onsubmit="submitBooking(event)">
          <div class="mb-3"><label class="form-label fw-semibold">Select Service</label><select id="book-service" class="form-select" required onchange="updateProviders()"><option value="">-- Choose a service --</option></select></div>
          <div class="mb-3"><label class="form-label fw-semibold">Select Provider</label><select id="book-provider" class="form-select" required><option value="">-- Choose a provider --</option></select></div>
          <div class="row g-3 mb-3">
            <div class="col-md-6"><label class="form-label fw-semibold">Preferred Date</label><input type="date" id="book-date" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label fw-semibold">Preferred Time</label><input type="time" id="book-time" class="form-control" required></div>
          </div>
          <div class="mb-3"><label class="form-label fw-semibold">Address</label><input type="text" id="book-address" class="form-control" placeholder="Your service address" required></div>
          <div class="mb-3"><label class="form-label fw-semibold">Special Instructions (optional)</label><textarea id="book-notes" class="form-control" rows="3" placeholder="Any specific requirements..."></textarea></div>
          <button type="submit" class="btn btn-primary w-100 fw-bold">Confirm Booking</button>
        </form>
      </div>
    </div>

    <div id="tab-bookings" style="display:none">
      <div class="mb-3"><h4 class="fw-bold">My Bookings</h4><p class="text-muted">Track all your service requests</p></div>
      <div class="d-flex gap-2 mb-3 flex-wrap">
        <button class="btn btn-sm btn-primary" onclick="filterMyBookings('all',this)">All</button>
        <button class="btn btn-sm btn-outline-secondary" onclick="filterMyBookings('pending',this)">Pending</button>
        <button class="btn btn-sm btn-outline-secondary" onclick="filterMyBookings('completed',this)">Completed</button>
        <button class="btn btn-sm btn-outline-secondary" onclick="filterMyBookings('cancelled',this)">Cancelled</button>
      </div>
      <div class="card shadow-sm"><div class="table-responsive"><table class="table table-hover mb-0"><thead class="table-light"><tr><th>ID</th><th>Service</th><th>Provider</th><th>Date & Time</th><th>Amount</th><th>Status</th><th>Action</th></tr></thead><tbody id="my-bookings-table"></tbody></table></div></div>
    </div>

    <div id="tab-providers" style="display:none">
      <div class="mb-3"><h4 class="fw-bold">Find Providers</h4><p class="text-muted">Browse verified service providers</p></div>
      <div class="d-flex gap-2 mb-3 flex-wrap">
        <select id="filter-service" class="form-select form-select-sm w-auto" onchange="filterProviders()"><option value="">All Services</option></select>
        <select id="filter-avail" class="form-select form-select-sm w-auto" onchange="filterProviders()"><option value="">All Availability</option><option value="true">Available Now</option></select>
      </div>
      <div class="row g-3" id="cust-providers"></div>
    </div>

    <div id="tab-profile" style="display:none">
      <div class="mb-4"><h4 class="fw-bold">My Profile</h4><p class="text-muted">Manage your account details</p></div>
      <div class="card shadow-sm p-4" style="max-width:600px">
        <div class="row g-3 mb-3">
          <div class="col-md-6"><label class="form-label fw-semibold">First Name</label><input type="text" class="form-control" value="Jane"></div>
          <div class="col-md-6"><label class="form-label fw-semibold">Last Name</label><input type="text" class="form-control" value="Smith"></div>
        </div>
        <div class="mb-3"><label class="form-label fw-semibold">Email</label><input type="email" class="form-control" value="jane@example.com"></div>
        <div class="mb-3"><label class="form-label fw-semibold">Phone</label><input type="tel" class="form-control" value="+27 82 000 0000"></div>
        <div class="mb-3"><label class="form-label fw-semibold">Address</label><input type="text" class="form-control" value="123 Main Street, Johannesburg"></div>
        <button class="btn btn-primary fw-bold" onclick="toast('Profile updated!')">Save Changes</button>
      </div>
    </div>

  </main>
</div>

<!-- Booking Modal -->
<div class="modal fade" id="book-modal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">✅ Booking Confirmed!</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p>Your booking has been submitted successfully. A provider will confirm shortly.</p>
        <div id="modal-details" class="bg-light rounded p-3 small"></div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-primary" data-bs-dismiss="modal" onclick="showTab('bookings')">Done</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="/js/app.js"></script>
<script>
  if (!Auth.require('customer')) throw '';
  document.getElementById('nav-name').textContent = Auth.name;
  document.getElementById('sb-name').textContent = Auth.name;
  document.getElementById('welcome-name').textContent = Auth.name.split(' ')[0];
  document.getElementById('book-date').min = new Date().toISOString().split('T')[0];

  let allProviders = [], allBookings = [];

  async function init() {
    const [services, providers, bookings] = await Promise.all([
      fetch(`${API}/services`).then(r => r.json()),
      fetch(`${API}/providers`).then(r => r.json()),
      fetch(`${API}/bookings`).then(r => r.json())
    ]);
    allProviders = providers;
    allBookings = bookings;

    const qs = document.getElementById('quick-services');
    services.slice(0, 8).forEach(s => {
      qs.innerHTML += `<div class="col-6 col-md-3"><div class="card service-card shadow-sm p-3 text-center border" onclick="openBooking('${s.name}')"><div class="fs-2">${s.icon}</div><div class="fw-bold small">${s.name}</div><div class="text-primary small fw-bold">From R${s.price}</div></div></div>`;
    });

    const bs = document.getElementById('book-service');
    services.forEach(s => bs.innerHTML += `<option value="${s.name}">${s.icon} ${s.name} — R${s.price}</option>`);

    const fs = document.getElementById('filter-service');
    [...new Set(providers.map(p => p.service))].forEach(s => fs.innerHTML += `<option value="${s}">${s}</option>`);

    updateProviders();
    renderMyBookings(allBookings);
    renderProviders(allProviders);
  }

  function updateProviders() {
    const svc = document.getElementById('book-service').value;
    const bp = document.getElementById('book-provider');
    bp.innerHTML = '<option value="">-- Choose a provider --</option>';
    allProviders.filter(p => !svc || p.service === svc).forEach(p => {
      bp.innerHTML += `<option value="${p.name}">${p.name} ${p.available ? '✅' : '⏳'}</option>`;
    });
  }

  function openBooking(svc) {
    document.getElementById('book-service').value = svc;
    updateProviders();
    showTab('book');
  }

  function submitBooking(e) {
    e.preventDefault();
    const svc = document.getElementById('book-service').value;
    const prov = document.getElementById('book-provider').value;
    const date = document.getElementById('book-date').value;
    const time = document.getElementById('book-time').value;
    const price = allProviders.find(p => p.name === prov)?.price ?? 0;
    fetch(`${API}/bookings`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ customer: Auth.name, service: svc, provider: prov, date, time, status: 'pending', amount: price })
    }).then(() => {
      document.getElementById('modal-details').innerHTML = `<b>Service:</b> ${svc}<br><b>Provider:</b> ${prov}<br><b>Date:</b> ${date} at ${time}`;
      new bootstrap.Modal(document.getElementById('book-modal')).show();
      return fetch(`${API}/bookings`).then(r => r.json());
    }).then(bookings => { allBookings = bookings; renderMyBookings(allBookings); });
  }

  function renderMyBookings(list) {
    const t = document.getElementById('my-bookings-table');
    t.innerHTML = '';
    list.forEach(b => {
      t.innerHTML += `<tr><td>${b.id}</td><td>${b.service}</td><td>${b.provider}</td><td>${b.date} ${b.time}</td><td>R${b.amount}</td><td>${statusBadge(b.status)}</td><td>${b.status === 'pending' ? `<button class="btn btn-sm btn-danger" onclick="cancelBooking(${b.id})">Cancel</button>` : '—'}</td></tr>`;
    });
  }

  function cancelBooking(id) {
    fetch(`${API}/bookings/${id}`, {
      method: 'PATCH',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ status: 'cancelled' })
    }).then(() => fetch(`${API}/bookings`).then(r => r.json()))
      .then(bookings => { allBookings = bookings; renderMyBookings(allBookings); toast('Booking cancelled!', 'danger'); });
  }

  function filterMyBookings(status, btn) {
    document.querySelectorAll('#tab-bookings .btn').forEach(b => { b.className = 'btn btn-sm btn-outline-secondary'; });
    btn.className = 'btn btn-sm btn-primary';
    renderMyBookings(status === 'all' ? allBookings : allBookings.filter(b => b.status === status));
  }

  function renderProviders(list) {
    const cp = document.getElementById('cust-providers');
    cp.innerHTML = '';
    list.forEach(p => {
      cp.innerHTML += `
        <div class="col-md-6">
          <div class="card shadow-sm p-3 d-flex flex-row gap-3">
            <div class="avatar">${p.avatar}</div>
            <div class="flex-grow-1">
              <div class="fw-bold">${p.name} ${p.verified ? '✅' : ''}</div>
              <div class="text-muted small">${p.service} · 📍 ${p.location}</div>
              <div class="d-flex flex-wrap gap-2 small my-1">
                <span class="stars">${'★'.repeat(Math.floor(p.rating))}</span> ${p.rating}
                <span>${p.jobs} jobs</span>
                <span class="badge ${p.available ? 'bg-success' : 'bg-secondary'}">${p.available ? 'Available' : 'Busy'}</span>
              </div>
              <button class="btn btn-sm btn-primary mt-1" onclick="openBooking('${p.service}')">Book Now</button>
            </div>
          </div>
        </div>`;
    });
  }

  function filterProviders() {
    const svc = document.getElementById('filter-service').value;
    const avail = document.getElementById('filter-avail').value;
    let list = allProviders;
    if (svc) list = list.filter(p => p.service === svc);
    if (avail) list = list.filter(p => String(p.available) === avail);
    renderProviders(list);
  }

  function showTab(name) {
    document.querySelectorAll('[id^="tab-"]').forEach(t => t.style.display = 'none');
    document.getElementById('tab-' + name).style.display = 'block';
    const tabs = ['home','book','bookings','providers','profile'];
    document.querySelectorAll('.sidebar-nav a').forEach((a, i) => a.classList.toggle('active', tabs[i] === name));
  }

  init();
</script>
</body>
</html>
