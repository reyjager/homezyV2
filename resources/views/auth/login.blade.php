<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login — Homezy</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background: linear-gradient(135deg, #2563eb 0%, #312e81 100%); min-height: 100vh; }
    .brand span { color: #f59e0b; }
    .role-tab { flex: 1; padding: .5rem; text-align: center; border-radius: 6px; cursor: pointer; font-size: .85rem; font-weight: 600; color: #64748b; transition: all .2s; }
    .role-tab.active { background: #fff; color: #2563eb; box-shadow: 0 2px 6px rgba(0,0,0,.1); }
  </style>
</head>
<body class="d-flex align-items-center justify-content-center py-5">

<div class="card shadow-lg p-4" style="width:100%;max-width:420px">
  <div class="text-center mb-4">
    <img src="/images/homezy.png" alt="Homezy" height="65" class="mb-2">
    <p class="text-muted small mt-1">Sign in to your account</p>
  </div>

  <div class="d-flex gap-1 mb-3 p-1 rounded" style="background:#f1f5f9">
    <div class="role-tab active" data-role="customer" onclick="setRole('customer')">👤 Customer</div>
    <div class="role-tab" data-role="provider" onclick="setRole('provider')">🔧 Provider</div>
    <div class="role-tab" data-role="admin" onclick="setRole('admin')">⚙️ Admin</div>
  </div>

  <div class="alert alert-info py-2 small" id="hint">
    Demo: username <strong>customer</strong> / password <strong>cust123</strong>
  </div>

  <div id="error-msg"></div>

  <form onsubmit="doLogin(event)">
    <div class="mb-3">
      <label class="form-label fw-semibold">Username</label>
      <input type="text" id="username" class="form-control" placeholder="Enter username" required>
    </div>
    <div class="mb-3">
      <label class="form-label fw-semibold">Password</label>
      <input type="password" id="password" class="form-control" placeholder="Enter password" required>
    </div>
    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">Sign In</button>
  </form>

  <p class="text-center mt-3 small text-muted">
    Want to offer services? <a href="/apply" class="fw-bold">Apply here</a>
  </p>
  <p class="text-center small">
    <a href="/" class="text-muted">← Back to Home</a>
  </p>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="/js/app.js"></script>
<script>
  let currentRole = 'customer';
  const hints = {
    customer: 'Demo: username <strong>customer</strong> / password <strong>cust123</strong>',
    provider: 'Demo: username <strong>provider</strong> / password <strong>prov123</strong>',
    admin: 'Demo: username <strong>admin</strong> / password <strong>admin123</strong>'
  };

  function setRole(role) {
    currentRole = role;
    document.querySelectorAll('.role-tab').forEach(t => t.classList.toggle('active', t.dataset.role === role));
    document.getElementById('hint').innerHTML = hints[role];
  }

  function doLogin(e) {
    e.preventDefault();
    const username = document.getElementById('username').value.trim();
    const password = document.getElementById('password').value;
    const errEl = document.getElementById('error-msg');
    fetch(`${API}/users?username=${username}&password=${password}&role=${currentRole}`)
      .then(r => r.json())
      .then(users => {
        if (users.length) {
          Auth.login(users[0].role, users[0].name);
          window.location.href = '/' + users[0].role;
        } else {
          errEl.innerHTML = '<div class="alert alert-danger">Invalid credentials. Please try again.</div>';
        }
      })
      .catch(() => errEl.innerHTML = '<div class="alert alert-danger">Could not reach mock server. Is it running?</div>');
  }
</script>
</body>
</html>
