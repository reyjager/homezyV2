<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard — Homezy</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .nav-brand span { color: #f59e0b; }
    .sidebar { width: 240px; min-height: calc(100vh - 56px); background: #1e293b; flex-shrink: 0; }
    .sidebar-nav a { display: flex; align-items: center; gap: .8rem; padding: .75rem 1.5rem; color: rgba(255,255,255,.7); text-decoration: none; font-size: .9rem; transition: all .2s; }
    .sidebar-nav a:hover, .sidebar-nav a.active { background: rgba(255,255,255,.1); color: #fff; }
    .avatar { width: 52px; height: 52px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; flex-shrink: 0; }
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
      <div class="avatar bg-warning text-dark mb-2">AD</div>
      <div class="fw-bold" id="sb-name">Admin</div>
      <div class="small opacity-50">Administrator</div>
    </div>
    <nav class="sidebar-nav">
      <a href="javascript:void(0)" class="active" onclick="showTab('overview')"><span>📊</span> Overview</a>
      <a href="javascript:void(0)" onclick="showTab('bookings')"><span>📋</span> Bookings</a>
      <a href="javascript:void(0)" onclick="showTab('providers')"><span>🔧</span> Providers</a>
      <a href="javascript:void(0)" onclick="showTab('applications')"><span>📝</span> Applications</a>
      <a href="javascript:void(0)" onclick="showTab('customers')"><span>👥</span> Customers</a>
      <a href="javascript:void(0)" onclick="showTab('services')"><span>🛠️</span> Services</a>
    </nav>
  </aside>

  <main class="flex-grow-1 p-4">

    <div id="tab-overview">
      <div class="mb-4"><h4 class="fw-bold">Dashboard Overview</h4><p class="text-muted">Platform summary at a glance</p></div>
      <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3"><div class="card border-start border-primary border-4 shadow-sm p-3"><div class="fs-2 fw-bold">248</div><div class="text-muted small">Total Providers</div></div></div>
        <div class="col-6 col-lg-3"><div class="card border-start border-success border-4 shadow-sm p-3"><div class="fs-2 fw-bold">1,540</div><div class="text-muted small">Total Customers</div></div></div>
        <div class="col-6 col-lg-3"><div class="card border-start border-warning border-4 shadow-sm p-3"><div class="fs-2 fw-bold">8,920</div><div class="text-muted small">Jobs Completed</div></div></div>
        <div class="col-6 col-lg-3"><div class="card border-start border-danger border-4 shadow-sm p-3"><div class="fs-2 fw-bold" id="pending-count">0</div><div class="text-muted small">Pending Bookings</div></div></div>
      </div>
      <div class="row g-3">
        <div class="col-md-6"><div class="card shadow-sm"><div class="card-header fw-bold">Recent Bookings</div><table class="table table-sm mb-0"><thead class="table-light"><tr><th>ID</th><th>Customer</th><th>Service</th><th>Status</th></tr></thead><tbody id="recent-bookings"></tbody></table></div></div>
        <div class="col-md-6"><div class="card shadow-sm"><div class="card-header fw-bold">Pending Applications</div><table class="table table-sm mb-0"><thead class="table-light"><tr><th>Name</th><th>Service</th><th>Status</th></tr></thead><tbody id="recent-apps"></tbody></table></div></div>
      </div>
    </div>

    <div id="tab-bookings" style="display:none">
      <div class="mb-4"><h4 class="fw-bold">All Bookings</h4><p class="text-muted">Manage and track all service bookings</p></div>
      <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
          <span class="fw-bold">Bookings (<span id="booking-count">0</span>)</span>
          <input type="text" class="form-control form-control-sm w-auto" placeholder="Search..." oninput="filterBookings(this.value)">
        </div>
        <div class="table-responsive"><table class="table table-hover mb-0"><thead class="table-light"><tr><th>ID</th><th>Customer</th><th>Service</th><th>Provider</th><th>Date</th><th>Amount</th><th>Status</th></tr></thead><tbody id="bookings-table"></tbody></table></div>
      </div>
    </div>

    <div id="tab-providers" style="display:none">
      <div class="mb-4"><h4 class="fw-bold">Service Providers</h4><p class="text-muted">All registered providers</p></div>
      <div class="row g-3" id="admin-providers"></div>
    </div>

    <div id="tab-applications" style="display:none">
      <div class="mb-4"><h4 class="fw-bold">Provider Applications</h4><p class="text-muted">Review and manage new applications</p></div>
      <div class="card shadow-sm"><div class="table-responsive"><table class="table table-hover mb-0"><thead class="table-light"><tr><th>ID</th><th>Name</th><th>Service</th><th>Location</th><th>Experience</th><th>Date</th><th>Status</th><th>Action</th></tr></thead><tbody id="apps-table"></tbody></table></div></div>
    </div>

    <div id="tab-customers" style="display:none">
      <div class="mb-4"><h4 class="fw-bold">Customers</h4><p class="text-muted">Registered customer accounts</p></div>
      <div class="card shadow-sm"><div class="table-responsive"><table class="table table-hover mb-0"><thead class="table-light"><tr><th>Name</th><th>Bookings</th><th>Total Spent</th><th>Status</th></tr></thead><tbody>
        <tr><td>Jane Smith</td><td>12</td><td>R3,200</td><td><span class="badge bg-success">Active</span></td></tr>
        <tr><td>Mike Johnson</td><td>5</td><td>R1,450</td><td><span class="badge bg-success">Active</span></td></tr>
        <tr><td>Sarah Williams</td><td>8</td><td>R2,100</td><td><span class="badge bg-success">Active</span></td></tr>
        <tr><td>David Brown</td><td>3</td><td>R900</td><td><span class="badge bg-warning text-dark">Inactive</span></td></tr>
        <tr><td>Lisa Davis</td><td>15</td><td>R4,800</td><td><span class="badge bg-success">Active</span></td></tr>
      </tbody></table></div></div>
    </div>

    <div id="tab-services" style="display:none">
      <div class="mb-4"><h4 class="fw-bold">Service Categories</h4><p class="text-muted">All available service types</p></div>
      <div class="row g-3" id="admin-services"></div>
    </div>

  </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="/js/app.js"></script>
<script>
  if (!Auth.require('admin')) throw '';
  document.getElementById('nav-name').textContent = Auth.name;
  document.getElementById('sb-name').textContent = Auth.name;

  let allBookings = [], allProviders = [], allApplications = [], allServices = [];

  async function init() {
    [allBookings, allProviders, allApplications, allServices] = await Promise.all([
      fetch(`${API}/bookings`).then(r => r.json()),
      fetch(`${API}/providers`).then(r => r.json()),
      fetch(`${API}/applications`).then(r => r.json()),
      fetch(`${API}/services`).then(r => r.json())
    ]);

    document.getElementById('pending-count').textContent = allBookings.filter(b => b.status === 'pending').length;

    const rb = document.getElementById('recent-bookings');
    allBookings.slice(0, 4).forEach(b => rb.innerHTML += `<tr><td>${b.id}</td><td>${b.customer}</td><td>${b.service}</td><td>${statusBadge(b.status)}</td></tr>`);

    const ra = document.getElementById('recent-apps');
    allApplications.forEach(a => ra.innerHTML += `<tr><td>${a.name}</td><td>${a.service}</td><td>${statusBadge(a.status)}</td></tr>`);

    document.getElementById('booking-count').textContent = allBookings.length;
    renderBookings(allBookings);
    renderAdminProviders(allProviders);
    renderApplications(allApplications);
    renderServices(allServices);
  }

  function renderBookings(list) {
    const bt = document.getElementById('bookings-table');
    bt.innerHTML = '';
    list.forEach(b => bt.innerHTML += `<tr><td>${b.id}</td><td>${b.customer}</td><td>${b.service}</td><td>${b.provider}</td><td>${b.date} ${b.time}</td><td>R${b.amount}</td><td>${statusBadge(b.status)}</td></tr>`);
  }

  function filterBookings(q) {
    renderBookings(allBookings.filter(b =>
      b.customer.toLowerCase().includes(q.toLowerCase()) ||
      b.service.toLowerCase().includes(q.toLowerCase()) ||
      String(b.id).includes(q)
    ));
  }

  function renderAdminProviders(list) {
    const ap = document.getElementById('admin-providers');
    ap.innerHTML = '';
    list.forEach(p => {
      ap.innerHTML += `
        <div class="col-md-6">
          <div class="card shadow-sm p-3 d-flex flex-row gap-3">
            <div class="avatar bg-primary text-white">${p.avatar}</div>
            <div class="flex-grow-1">
              <div class="fw-bold">${p.name}</div>
              <div class="text-muted small">${p.service} · 📍 ${p.location}</div>
              <div class="d-flex flex-wrap gap-2 small my-1">
                <span class="stars">${'★'.repeat(Math.floor(p.rating))}</span> ${p.rating}
                <span class="badge ${p.verified ? 'bg-success' : 'bg-warning text-dark'}">${p.verified ? 'Verified' : 'Unverified'}</span>
                <span class="badge ${p.available ? 'bg-info text-dark' : 'bg-secondary'}">${p.available ? 'Available' : 'Busy'}</span>
              </div>
              <div class="d-flex gap-2 mt-2">
                <button class="btn btn-sm btn-success" onclick="updateProvider(${p.id}, true)">Approve</button>
                <button class="btn btn-sm btn-danger" onclick="updateProvider(${p.id}, false)">Suspend</button>
              </div>
            </div>
          </div>
        </div>`;
    });
  }

  function updateProvider(id, verified) {
    fetch(`${API}/providers/${id}`, {
      method: 'PATCH',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ verified })
    }).then(() => toast(verified ? 'Provider approved!' : 'Provider suspended!', verified ? 'success' : 'danger'));
  }

  function renderApplications(list) {
    const at = document.getElementById('apps-table');
    at.innerHTML = '';
    list.forEach(a => {
      at.innerHTML += `<tr><td>${a.id}</td><td>${a.name}</td><td>${a.service}</td><td>${a.location}</td><td>${a.experience}</td><td>${a.date}</td><td>${statusBadge(a.status)}</td><td><button class="btn btn-sm btn-success me-1" onclick="updateApp('${a.id}','approved')">✓</button><button class="btn btn-sm btn-danger" onclick="updateApp('${a.id}','rejected')">✗</button></td></tr>`;
    });
  }

  function updateApp(id, status) {
    fetch(`${API}/applications/${id}`, {
      method: 'PATCH',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ status })
    }).then(() => fetch(`${API}/applications`).then(r => r.json()))
      .then(apps => { allApplications = apps; renderApplications(apps); toast(status === 'approved' ? 'Approved!' : 'Rejected!', status === 'approved' ? 'success' : 'danger'); });
  }

  function renderServices(list) {
    const as2 = document.getElementById('admin-services');
    as2.innerHTML = '';
    list.forEach(s => {
      as2.innerHTML += `
        <div class="col-6 col-md-4 col-lg-3">
          <div class="card shadow-sm p-3 text-center">
            <div class="fs-2 mb-1">${s.icon}</div>
            <div class="fw-bold small">${s.name}</div>
            <div class="text-primary small fw-bold">R${s.price}</div>
            <button class="btn btn-sm btn-outline-primary mt-2" onclick="toast('Edit coming soon!')">Edit</button>
          </div>
        </div>`;
    });
  }

  function showTab(name) {
    document.querySelectorAll('[id^="tab-"]').forEach(t => t.style.display = 'none');
    document.getElementById('tab-' + name).style.display = 'block';
    const tabs = ['overview','bookings','providers','applications','customers','services'];
    document.querySelectorAll('.sidebar-nav a').forEach((a, i) => a.classList.toggle('active', tabs[i] === name));
  }

  init();
</script>
</body>
</html>
