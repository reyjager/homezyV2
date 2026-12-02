const API = 'http://localhost:3001/api';

// Auth helpers
const Auth = {
  login(role, name) { sessionStorage.setItem('role', role); sessionStorage.setItem('name', name); },
  logout() { sessionStorage.clear(); window.location.href = '/'; },
  get role() { return sessionStorage.getItem('role'); },
  get name() { return sessionStorage.getItem('name'); },
  require(role) {
    if (!this.role) { window.location.href = '/login'; return false; }
    if (role && this.role !== role) { window.location.href = '/' + this.role; return false; }
    return true;
  }
};

// Status badge helper
function statusBadge(status) {
  const map = { completed: 'success', confirmed: 'info', pending: 'warning', cancelled: 'danger', approved: 'success', rejected: 'danger' };
  return `<span class="badge badge-${map[status] || 'gray'}">${status}</span>`;
}

// Stars helper
function stars(rating) {
  return `<span class="stars">${'★'.repeat(Math.floor(rating))}${'☆'.repeat(5 - Math.floor(rating))}</span> ${rating}`;
}

// Tab switching
function initTabs() {
  document.querySelectorAll('.tab-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      const group = btn.dataset.group;
      document.querySelectorAll(`.tab-btn[data-group="${group}"]`).forEach(b => b.classList.remove('active'));
      document.querySelectorAll(`.tab-content[data-group="${group}"]`).forEach(c => c.classList.remove('active'));
      btn.classList.add('active');
      document.getElementById(btn.dataset.tab).classList.add('active');
    });
  });
}

// Toast notification
function toast(msg, type = 'success') {
  const t = document.createElement('div');
  t.className = `alert alert-${type}`;
  t.style.cssText = 'position:fixed;top:80px;right:20px;z-index:999;min-width:280px;box-shadow:0 4px 12px rgba(0,0,0,.15)';
  t.textContent = msg;
  document.body.appendChild(t);
  setTimeout(() => t.remove(), 3000);
}
