<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Provider Dashboard — Homezy</title>
  <link rel="stylesheet" href="/css/style.css">
</head>
<body>
<nav>
  <a href="/" class="nav-brand"><img src="/images/homezy.png" alt="Homezy" height="55"></a>
  <div class="nav-links">
    <span id="nav-name" style="color:#64748b;font-size:.9rem"></span>
    <button class="btn btn-outline btn-sm" onclick="Auth.logout()">Logout</button>
  </div>
</nav>

<div class="dashboard">
  <aside class="sidebar">
    <div class="sidebar-user">
      <div class="avatar" style="background:#10b981">TM</div>
      <div class="name" id="sb-name">Thabo Mokoena</div>
      <div class="role">Service Provider</div>
    </div>
    <nav class="sidebar-nav">
      <a href="javascript:void(0)" class="active" onclick="showTab('overview')"><span class="icon">📊</span> Overview</a>
      <a href="javascript:void(0)" onclick="showTab('jobs')"><span class="icon">📋</span> My Jobs</a>
      <a href="javascript:void(0)" onclick="showTab('schedule')"><span class="icon">📅</span> Schedule</a>
      <a href="javascript:void(0)" onclick="showTab('earnings')"><span class="icon">💰</span> Earnings</a>
      <a href="javascript:void(0)" onclick="showTab('profile')"><span class="icon">👤</span> My Profile</a>
    </nav>
  </aside>

  <main class="main-content">

    <!-- OVERVIEW -->
    <div id="tab-overview">
      <div class="page-header">
        <h2>Welcome, <span id="welcome-name"></span>! 👋</h2>
        <p>Here's your performance summary</p>
      </div>

      <div style="margin-bottom:1.5rem;display:flex;align-items:center;gap:1rem;flex-wrap:wrap">
        <span>Availability Status:</span>
        <label style="display:flex;align-items:center;gap:.5rem;cursor:pointer">
          <input type="checkbox" id="avail-toggle" checked onchange="toggleAvail(this)">
          <span id="avail-label" class="badge badge-success">Available</span>
        </label>
      </div>

      <div class="dash-cards">
        <div class="dash-card"><div class="dash-card-num">142</div><div class="dash-card-label">Total Jobs</div></div>
        <div class="dash-card green"><div class="dash-card-num">4.8★</div><div class="dash-card-label">Average Rating</div></div>
        <div class="dash-card orange"><div class="dash-card-num">R35,500</div><div class="dash-card-label">Total Earned</div></div>
        <div class="dash-card red"><div class="dash-card-num">2</div><div class="dash-card-label">Pending Jobs</div></div>
      </div>

      <div class="section-title" style="margin-bottom:1rem">Upcoming Jobs</div>
      <div class="table-wrap">
        <table>
          <thead><tr><th>Customer</th><th>Service</th><th>Date</th><th>Time</th><th>Amount</th><th>Status</th><th>Action</th></tr></thead>
          <tbody id="upcoming-jobs"></tbody>
        </table>
      </div>
    </div>

    <!-- MY JOBS -->
    <div id="tab-jobs" style="display:none">
      <div class="page-header"><h2>My Jobs</h2><p>All your service assignments</p></div>
      <div style="display:flex;gap:.5rem;margin-bottom:1.5rem;flex-wrap:wrap">
        <button class="btn btn-sm btn-primary" onclick="filterJobs('all')">All</button>
        <button class="btn btn-sm btn-outline" onclick="filterJobs('pending')">Pending</button>
        <button class="btn btn-sm btn-outline" onclick="filterJobs('confirmed')">Confirmed</button>
        <button class="btn btn-sm btn-outline" onclick="filterJobs('completed')">Completed</button>
      </div>
      <div class="table-wrap">
        <table>
          <thead><tr><th>ID</th><th>Customer</th><th>Service</th><th>Date</th><th>Amount</th><th>Status</th><th>Action</th></tr></thead>
          <tbody id="jobs-table"></tbody>
        </table>
      </div>
    </div>

    <!-- SCHEDULE -->
    <div id="tab-schedule" style="display:none">
      <div class="page-header"><h2>My Schedule</h2><p>Manage your working hours and availability</p></div>
      <div class="form-wrap" style="max-width:100%">
        <div class="section-title" style="font-size:1rem;margin-bottom:1rem">Working Hours</div>
        <div id="schedule-grid"></div>
        <button class="btn btn-primary" style="margin-top:1rem" onclick="toast('Schedule saved!')">Save Schedule</button>
      </div>
    </div>

    <!-- EARNINGS -->
    <div id="tab-earnings" style="display:none">
      <div class="page-header"><h2>Earnings</h2><p>Your payment history and summary</p></div>
      <div class="dash-cards" style="margin-bottom:1.5rem">
        <div class="dash-card"><div class="dash-card-num">R35,500</div><div class="dash-card-label">Total Earned</div></div>
        <div class="dash-card green"><div class="dash-card-num">R4,200</div><div class="dash-card-label">This Month</div></div>
        <div class="dash-card orange"><div class="dash-card-num">R1,050</div><div class="dash-card-label">This Week</div></div>
        <div class="dash-card red"><div class="dash-card-num">R250</div><div class="dash-card-label">Pending Payout</div></div>
      </div>
      <div class="table-wrap">
        <div class="table-header"><h3>Payment History</h3></div>
        <table>
          <thead><tr><th>Booking ID</th><th>Customer</th><th>Service</th><th>Date</th><th>Amount</th><th>Status</th></tr></thead>
          <tbody id="earnings-table"></tbody>
        </table>
      </div>
    </div>

    <!-- PROFILE -->
    <div id="tab-profile" style="display:none">
      <div class="page-header"><h2>My Profile</h2><p>Update your provider information</p></div>
      <div class="form-wrap">
        <div class="form-row">
          <div class="form-group"><label>First Name</label><input type="text" value="Thabo"></div>
          <div class="form-group"><label>Last Name</label><input type="text" value="Mokoena"></div>
        </div>
        <div class="form-group"><label>Email</label><input type="email" value="thabo@example.com"></div>
        <div class="form-group"><label>Phone</label><input type="tel" value="+27 71 000 0000"></div>
        <div class="form-group"><label>Service Offered</label>
          <select><option>House Cleaning</option></select>
        </div>
        <div class="form-group"><label>Location / Area</label><input type="text" value="Johannesburg, Soweto"></div>
        <div class="form-group"><label>Bio / About</label>
          <textarea rows="3">Experienced house cleaner with 5+ years of professional service. Reliable, thorough, and trustworthy.</textarea>
        </div>
        <div class="form-group"><label>ID Number</label><input type="text" value="8001015009087" placeholder="SA ID Number"></div>
        <button class="btn btn-primary" onclick="toast('Profile updated!')">Save Changes</button>
      </div>
    </div>

  </main>
</div>

<script src="/js/app.js"></script>
<script>
  if (!Auth.require('provider')) throw '';
  document.getElementById('nav-name').textContent = Auth.name;
  document.getElementById('sb-name').textContent = Auth.name;
  document.getElementById('welcome-name').textContent = Auth.name.split(' ')[0];

  let allBookings = [];

  async function init() {
    allBookings = await fetch(`${API}/bookings`).then(r => r.json());

    const uj = document.getElementById('upcoming-jobs');
    allBookings.filter(b => b.status === 'pending' || b.status === 'confirmed').forEach(b => {
      uj.innerHTML += `
        <tr>
          <td>${b.customer}</td><td>${b.service}</td><td>${b.date}</td><td>${b.time}</td>
          <td>R${b.amount}</td><td>${statusBadge(b.status)}</td>
          <td style="display:flex;gap:.4rem">
            <button class="btn btn-sm btn-success" onclick="updateJob(${b.id},'confirmed')">Accept</button>
            <button class="btn btn-sm btn-danger" onclick="updateJob(${b.id},'cancelled')">Decline</button>
          </td>
        </tr>`;
    });

    renderJobs(allBookings);

    const et = document.getElementById('earnings-table');
    allBookings.filter(b => b.status === 'completed').forEach(b => {
      et.innerHTML += `<tr><td>${b.id}</td><td>${b.customer}</td><td>${b.service}</td><td>${b.date}</td><td>R${b.amount}</td><td>${statusBadge('completed')}</td></tr>`;
    });
  }

  function updateJob(id, status) {
    fetch(`${API}/bookings/${id}`, {
      method: 'PATCH',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ status })
    }).then(() => {
      toast(status === 'confirmed' ? 'Job accepted!' : 'Job declined!');
      return fetch(`${API}/bookings`).then(r => r.json());
    }).then(bookings => { allBookings = bookings; renderJobs(allBookings); });
  }

  function renderJobs(list) {
    const jt = document.getElementById('jobs-table');
    jt.innerHTML = '';
    list.forEach(b => {
      jt.innerHTML += `
        <tr>
          <td>${b.id}</td><td>${b.customer}</td><td>${b.service}</td>
          <td>${b.date} ${b.time}</td><td>R${b.amount}</td><td>${statusBadge(b.status)}</td>
          <td>${b.status === 'confirmed' ? `<button class="btn btn-sm btn-success" onclick="updateJob(${b.id},'completed')">Complete</button>` : '—'}</td>
        </tr>`;
    });
  }

  function filterJobs(status) {
    renderJobs(status === 'all' ? allBookings : allBookings.filter(b => b.status === status));
  }

  // Schedule
  const days = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'];
  const sg = document.getElementById('schedule-grid');
  days.forEach(d => {
    sg.innerHTML += `
      <div style="display:flex;align-items:center;gap:1rem;padding:.6rem 0;border-bottom:1px solid #e2e8f0;flex-wrap:wrap">
        <span style="width:100px;font-weight:600">${d}</span>
        <label style="display:flex;align-items:center;gap:.4rem">
          <input type="checkbox" ${d !== 'Sunday' ? 'checked' : ''}> Available
        </label>
        <input type="time" value="08:00" style="padding:.3rem .6rem;border:1px solid #e2e8f0;border-radius:6px">
        <span>to</span>
        <input type="time" value="17:00" style="padding:.3rem .6rem;border:1px solid #e2e8f0;border-radius:6px">
      </div>`;
  });

  function toggleAvail(cb) {
    const lbl = document.getElementById('avail-label');
    lbl.textContent = cb.checked ? 'Available' : 'Unavailable';
    lbl.className = 'badge ' + (cb.checked ? 'badge-success' : 'badge-gray');
    toast(cb.checked ? 'You are now available!' : 'You are now unavailable');
  }

  function showTab(name) {
    document.querySelectorAll('[id^="tab-"]').forEach(t => t.style.display = 'none');
    document.getElementById('tab-' + name).style.display = 'block';
    const tabs = ['overview','jobs','schedule','earnings','profile'];
    document.querySelectorAll('.sidebar-nav a').forEach((a, i) => a.classList.toggle('active', tabs[i] === name));
  }

  init();
</script>
</body>
</html>
