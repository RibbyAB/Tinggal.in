// ==========================================================================
// Tinggal.in — Main Router, State Actions & Modals
// ==========================================================================

import { DEMO_USERS, addActivityLog, formatRp, loadState, resetState, saveState } from './data.js';
import { ICONS } from './illustrations.js';
import { renderAppShell } from './shell.js';
import { renderLandingPage, renderLoginPage, renderRoomDetailPage, renderSitemapPage } from './pages/public.js';
import {
  renderActivityLogs,
  renderBillsManagement,
  renderComplaintsManagement,
  renderOwnerAdminDashboard,
  renderOwnerReports,
  renderPaymentsManagement,
  renderRentalsManagement,
  renderRoomsManagement,
  renderTenantsManagement
} from './pages/owner-admin.js';
import {
  renderTenantBills,
  renderTenantComplaints,
  renderTenantDashboard,
  renderTenantProfile
} from './pages/tenant.js';

const appRoot = document.getElementById('app');
const modalRoot = document.getElementById('modal-root');
const toastRoot = document.getElementById('toast-root');

let state = loadState();
const ui = {
  landingFilter: 'Semua',
  mgmtRoomFilter: 'Semua',
  roomThumbIndex: 0,
  roomDetailTab: 'deskripsi',
  showPassword: false,
  loginEmail: '',
  loginPassword: '',
  loginError: '',
  searchQuery: '',
  notifOpen: false,
  userMenuOpen: false,
  mobileSidebarOpen: false,
  modal: null // { type, data }
};

function showToast(message) {
  const el = document.createElement('div');
  el.className = 'toast';
  el.innerHTML = `${ICONS.check} <span>${message}</span>`;
  toastRoot.appendChild(el);
  setTimeout(() => el.remove(), 3200);
}

function getRoute() {
  const hash = window.location.hash.replace(/^#/, '') || '/';
  return hash.startsWith('/') ? hash : '/' + hash;
}

function navigate(path) {
  window.location.hash = '#' + path;
}

function loginAs(userObj) {
  state.currentUser = userObj;
  ui.loginError = '';
  ui.userMenuOpen = false;
  ui.notifOpen = false;
  saveState(state);
  navigate(`/${userObj.role}/dashboard`);
}

function renderModal() {
  if (!ui.modal) {
    modalRoot.innerHTML = '';
    return;
  }

  const { type, data } = ui.modal;

  if (type === 'upload-payment') {
    const unpaidBills = state.bills.filter(b => b.tenantName === state.currentUser?.name && b.status !== 'Lunas');
    const selectedId = data?.billId || unpaidBills[0]?.id || '';
    const selectedBill = state.bills.find(b => b.id === selectedId) || unpaidBills[0];
    const method = data?.method || 'Transfer Bank';
    const fileName = data?.fileName || '';

    modalRoot.innerHTML = `
      <div class="modal-backdrop" data-close-modal-backdrop>
        <div class="modal-dialog" role="dialog" aria-modal="true" aria-labelledby="modal-upload-title">
          <div class="modal-header">
            <h2 class="modal-title" id="modal-upload-title">Upload Bukti Pembayaran</h2>
            <button type="button" class="modal-close" data-close-modal aria-label="Tutup">${ICONS.x}</button>
          </div>
          <form id="upload-proof-form">
            <div class="modal-body">
              <div class="form-group">
                <label class="form-label" for="upload-bill-select">Tagihan</label>
                <select id="upload-bill-select" name="billId" class="form-select">
                  ${(unpaidBills.length ? unpaidBills : state.bills.slice(0, 2)).map(b => `
                    <option value="${b.id}" ${b.id === selectedId ? 'selected' : ''}>
                      ${b.period} — ${formatRp(b.amount)}
                    </option>
                  `).join('')}
                </select>
              </div>

              <div class="form-group">
                <label class="form-label" for="upload-amount">Jumlah dibayar</label>
                <div class="prefix-input">
                  <span class="prefix-input-addon">Rp</span>
                  <input id="upload-amount" name="amount" type="text" readonly
                    value="${Number(selectedBill?.amount || 1800000).toLocaleString('id-ID')}" />
                </div>
                <div class="helper-text">Terisi otomatis sesuai tagihan yang dipilih.</div>
              </div>

              <div class="form-group">
                <label class="form-label">Metode</label>
                <div class="method-segment">
                  ${['Transfer Bank', 'E-Wallet', 'Tunai'].map(m => `
                    <button type="button" class="method-btn ${method === m ? 'active' : ''}" data-select-method="${m}">
                      ${m === 'Transfer Bank' ? ICONS.receipt : m === 'E-Wallet' ? ICONS.wallet : ICONS.door}
                      <span>${m}</span>
                    </button>
                  `).join('')}
                </div>
              </div>

              <div class="form-group" style="margin-bottom:4px">
                <label class="form-label">Bukti transfer</label>
                <label class="file-picker-box" style="cursor:pointer">
                  <span class="file-picker-btn">Choose File</span>
                  <span class="file-picker-name">${fileName || 'No file chosen'}</span>
                  <input id="proof-file-input" type="file" accept=".jpg,.jpeg,.png,.webp" class="sr-only" />
                </label>
                <div class="helper-text">JPG, PNG, atau WEBP. Maksimal 5 MB.</div>
              </div>
            </div>

            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-close-modal>Batal</button>
              <button type="submit" class="btn btn-primary">${ICONS.send} Kirim untuk Verifikasi</button>
            </div>
          </form>
        </div>
      </div>
    `;
    return;
  }

  if (type === 'view-proof') {
    const payment = state.payments.find(p => p.id === data.paymentId);
    if (!payment) return;
    modalRoot.innerHTML = `
      <div class="modal-backdrop" data-close-modal-backdrop>
        <div class="modal-dialog">
          <div class="modal-header">
            <h2 class="modal-title">Bukti Pembayaran — ${payment.tenantName}</h2>
            <button type="button" class="modal-close" data-close-modal>${ICONS.x}</button>
          </div>
          <div class="modal-body">
            <div style="background:var(--surface-tint);border:1px dashed var(--green-600);border-radius:12px;padding:24px;text-align:center;margin-bottom:14px">
              <div style="font-size:12px;color:var(--green-800);font-weight:700;margin-bottom:6px">STRUK PEMBAYARAN (${payment.method.toUpperCase()})</div>
              <div style="font-size:24px;font-weight:800;color:var(--text-900)">${formatRp(payment.amount)}</div>
              <div style="font-size:12.5px;color:var(--text-500);margin-top:4px">Kamar ${payment.room} · ${payment.periodFull} · ${payment.date}</div>
              <div style="font-size:11.5px;color:var(--text-400);margin-top:8px">File: ${payment.proofName || 'bukti-transfer.jpg'}</div>
            </div>
            <div style="font-size:13px;color:var(--text-700)">Status saat ini: <strong>${payment.status}</strong> (${payment.note})</div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-close-modal>Tutup</button>
          </div>
        </div>
      </div>
    `;
    return;
  }

  if (type === 'generate-bill') {
    modalRoot.innerHTML = `
      <div class="modal-backdrop" data-close-modal-backdrop>
        <div class="modal-dialog">
          <div class="modal-header">
            <h2 class="modal-title">Generate Tagihan Bulanan</h2>
            <button type="button" class="modal-close" data-close-modal>${ICONS.x}</button>
          </div>
          <form id="generate-bill-form">
            <div class="modal-body">
              <div class="form-group">
                <label class="form-label">Periode Tagihan</label>
                <input name="period" type="text" class="form-input" value="November 2026" required />
              </div>
              <div class="form-group">
                <label class="form-label">Tanggal Jatuh Tempo</label>
                <input name="dueDateFull" type="text" class="form-input" value="10 November 2026" required />
              </div>
              <p class="helper-text">Akan menerbitkan tagihan otomatis untuk ${state.tenants.length} penghuni aktif sesuai harga sewa yang terkunci.</p>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-close-modal>Batal</button>
              <button type="submit" class="btn btn-primary">+ Generate Sekarang</button>
            </div>
          </form>
        </div>
      </div>
    `;
    return;
  }

  if (type === 'checkin') {
    const avail = state.rooms.filter(r => r.status === 'Tersedia');
    const prefill = data?.roomNumber || avail[0]?.number || '';
    modalRoot.innerHTML = `
      <div class="modal-backdrop" data-close-modal-backdrop>
        <div class="modal-dialog">
          <div class="modal-header">
            <h2 class="modal-title">Check-in Penghuni Baru</h2>
            <button type="button" class="modal-close" data-close-modal>${ICONS.x}</button>
          </div>
          <form id="checkin-form">
            <div class="modal-body">
              <div class="form-group">
                <label class="form-label">Pilih Kamar</label>
                <select name="room" class="form-select" required>
                  ${avail.map(r => `<option value="${r.number}" ${r.number === prefill ? 'selected' : ''}>Kamar ${r.number} (${r.type} — ${formatRp(r.price)})</option>`).join('')}
                </select>
              </div>
              <div class="form-group">
                <label class="form-label">Nama Lengkap</label>
                <input name="name" type="text" class="form-input" placeholder="Misal: Bagas Saputra" required />
              </div>
              <div class="form-group">
                <label class="form-label">Email</label>
                <input name="email" type="email" class="form-input" placeholder="bagas@email.com" required />
              </div>
              <div class="form-group">
                <label class="form-label">No. HP / WhatsApp</label>
                <input name="phone" type="text" class="form-input" placeholder="0812-xxxx-xxxx" required />
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-close-modal>Batal</button>
              <button type="submit" class="btn btn-primary">Simpan & Check-in</button>
            </div>
          </form>
        </div>
      </div>
    `;
    return;
  }

  if (type === 'bill-detail') {
    const bill = state.bills.find(b => b.id === data.billId);
    if (!bill) return;
    modalRoot.innerHTML = `
      <div class="modal-backdrop" data-close-modal-backdrop>
        <div class="modal-dialog">
          <div class="modal-header">
            <h2 class="modal-title">Detail Tagihan ${bill.period}</h2>
            <button type="button" class="modal-close" data-close-modal>${ICONS.x}</button>
          </div>
          <div class="modal-body" style="display:grid;gap:10px">
            <div><span class="bank-field-label">Penghuni</span><div class="bank-field-val">${bill.tenantName} (Kamar ${bill.room})</div></div>
            <div><span class="bank-field-label">Nominal</span><div class="bank-field-val">${formatRp(bill.amount)}</div></div>
            <div><span class="bank-field-label">Jatuh Tempo</span><div class="bank-field-val">${bill.dueDateFull}</div></div>
            <div><span class="bank-field-label">Status</span><div><strong>${bill.status}</strong></div></div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-close-modal>Tutup</button>
          </div>
        </div>
      </div>
    `;
  }
}

function render() {
  const path = getRoute();
  const ctx = { state, ui, navigate };

  // Public routes
  if (path === '/' || path === '') {
    appRoot.innerHTML = renderLandingPage(ctx);
    renderModal();
    return;
  }
  if (path.startsWith('/rooms/')) {
    const roomNum = path.split('/')[2];
    appRoot.innerHTML = renderRoomDetailPage(ctx, roomNum);
    renderModal();
    return;
  }
  if (path === '/login') {
    appRoot.innerHTML = renderLoginPage(ctx);
    renderModal();
    return;
  }
  if (path === '/sitemap') {
    appRoot.innerHTML = renderSitemapPage(ctx);
    renderModal();
    return;
  }

  // Protected routes -> auto-resolve or redirect to login
  if (!state.currentUser) {
    // Allow direct deep-link demo preview if clicked from Sitemap by auto-selecting matching demo role or redirecting to login
    if (path.startsWith('/owner') || path === '/activity-logs') {
      state.currentUser = DEMO_USERS[0];
      saveState(state);
    } else if (path.startsWith('/admin')) {
      state.currentUser = DEMO_USERS[1];
      saveState(state);
    } else if (path.startsWith('/tenant')) {
      state.currentUser = DEMO_USERS[2];
      saveState(state);
    } else {
      navigate('/login');
      return;
    }
  }

  let bodyHtml = '';
  const role = state.currentUser.role;

  if (path === '/owner/dashboard' || path === '/admin/dashboard') {
    const targetRole = path.startsWith('/admin') ? 'admin' : 'owner';
    if (role !== targetRole) {
      state.currentUser = DEMO_USERS.find(u => u.role === targetRole);
      saveState(state);
    }
    bodyHtml = renderOwnerAdminDashboard(ctx, targetRole);
  } else if (path === '/owner/rooms' || path === '/admin/rooms') {
    bodyHtml = renderRoomsManagement(ctx, path.startsWith('/admin') ? 'admin' : 'owner');
  } else if (path === '/owner/tenants' || path === '/admin/tenants') {
    bodyHtml = renderTenantsManagement(ctx);
  } else if (path === '/owner/rentals' || path === '/admin/rentals') {
    bodyHtml = renderRentalsManagement(ctx);
  } else if (path === '/owner/bills' || path === '/admin/bills') {
    bodyHtml = renderBillsManagement(ctx);
  } else if (path === '/owner/payments' || path === '/admin/payments') {
    bodyHtml = renderPaymentsManagement(ctx, path.startsWith('/admin') ? 'admin' : 'owner');
  } else if (path === '/owner/complaints' || path === '/admin/complaints') {
    bodyHtml = renderComplaintsManagement(ctx);
  } else if (path === '/owner/reports') {
    bodyHtml = renderOwnerReports(ctx);
  } else if (path === '/activity-logs') {
    bodyHtml = renderActivityLogs(ctx);
  } else if (path === '/tenant/dashboard') {
    if (role !== 'tenant') {
      state.currentUser = DEMO_USERS[2];
      saveState(state);
    }
    bodyHtml = renderTenantDashboard(ctx);
  } else if (path === '/tenant/bills') {
    if (role !== 'tenant') {
      state.currentUser = DEMO_USERS[2];
      saveState(state);
    }
    bodyHtml = renderTenantBills(ctx);
  } else if (path === '/tenant/complaints') {
    bodyHtml = renderTenantComplaints(ctx);
  } else if (path === '/tenant/profile') {
    bodyHtml = renderTenantProfile(ctx);
  } else {
    appRoot.innerHTML = renderLandingPage(ctx);
    renderModal();
    return;
  }

  appRoot.innerHTML = renderAppShell(ctx, path, bodyHtml);
  renderModal();
}

// ==========================================================================
// Event Delegation
// ==========================================================================
document.addEventListener('click', (e) => {
  const target = e.target.closest('[data-room-filter], [data-mgmt-room-filter], [data-scroll], [data-scroll-target], [data-thumb-idx], [data-detail-tab], [data-contact-owner], [data-toggle-pass], [data-demo-login], [data-toggle-sidebar], [data-toggle-notif], [data-toggle-usermenu], [data-switch-role], [data-logout], [data-reset-demo], [data-open-upload-bill], [data-close-modal], [data-close-modal-backdrop], [data-select-method], [data-copy-text], [data-view-proof], [data-approve-payment], [data-reject-payment], [data-open-modal], [data-checkout-tenant], [data-bill-detail]');

  if (!target) {
    if (ui.notifOpen || ui.userMenuOpen) {
      ui.notifOpen = false;
      ui.userMenuOpen = false;
      render();
    }
    return;
  }

  if (target.hasAttribute('data-room-filter')) {
    ui.landingFilter = target.getAttribute('data-room-filter');
    render();
    return;
  }

  if (target.hasAttribute('data-mgmt-room-filter')) {
    ui.mgmtRoomFilter = target.getAttribute('data-mgmt-room-filter');
    render();
    return;
  }

  if (target.hasAttribute('data-scroll') || target.hasAttribute('data-scroll-target')) {
    const id = target.getAttribute('data-scroll') || target.getAttribute('data-scroll-target');
    if (getRoute() !== '/') {
      navigate('/');
      setTimeout(() => document.getElementById(id)?.scrollIntoView({ behavior: 'smooth' }), 60);
    } else {
      e.preventDefault();
      document.getElementById(id)?.scrollIntoView({ behavior: 'smooth' });
    }
    return;
  }

  if (target.hasAttribute('data-thumb-idx')) {
    ui.roomThumbIndex = Number(target.getAttribute('data-thumb-idx'));
    render();
    return;
  }

  if (target.hasAttribute('data-detail-tab')) {
    ui.roomDetailTab = target.getAttribute('data-detail-tab');
    render();
    return;
  }

  if (target.hasAttribute('data-contact-owner')) {
    const rm = target.getAttribute('data-contact-owner');
    showToast(`Membuka WhatsApp pengelola untuk survei Kamar ${rm} (0812-0000-0000)`);
    return;
  }

  if (target.hasAttribute('data-toggle-pass')) {
    ui.showPassword = !ui.showPassword;
    render();
    return;
  }

  if (target.hasAttribute('data-demo-login')) {
    const email = target.getAttribute('data-demo-login');
    const found = DEMO_USERS.find(u => u.email === email);
    if (found) {
      ui.loginEmail = found.email;
      ui.loginPassword = found.password;
      loginAs(found);
      showToast(`Masuk sebagai ${found.name} (${found.roleLabel})`);
    }
    return;
  }

  if (target.hasAttribute('data-toggle-sidebar')) {
    ui.mobileSidebarOpen = !ui.mobileSidebarOpen;
    render();
    return;
  }

  if (target.hasAttribute('data-toggle-notif')) {
    ui.notifOpen = !ui.notifOpen;
    ui.userMenuOpen = false;
    render();
    return;
  }

  if (target.hasAttribute('data-toggle-usermenu')) {
    ui.userMenuOpen = !ui.userMenuOpen;
    ui.notifOpen = false;
    render();
    return;
  }

  if (target.hasAttribute('data-switch-role')) {
    const email = target.getAttribute('data-switch-role');
    const found = DEMO_USERS.find(u => u.email === email);
    if (found) {
      loginAs(found);
      showToast(`Beralih ke akun ${found.roleLabel}`);
    }
    return;
  }

  if (target.hasAttribute('data-logout')) {
    state.currentUser = null;
    ui.userMenuOpen = false;
    saveState(state);
    navigate('/login');
    showToast('Berhasil keluar dari akun');
    return;
  }

  if (target.hasAttribute('data-reset-demo')) {
    const curRole = state.currentUser?.role;
    state = resetState();
    if (curRole) {
      state.currentUser = DEMO_USERS.find(u => u.role === curRole) || null;
      saveState(state);
    }
    ui.userMenuOpen = false;
    render();
    showToast('Data demo berhasil dikembalikan ke kondisi awal');
    return;
  }

  if (target.hasAttribute('data-open-upload-bill')) {
    const billId = target.getAttribute('data-open-upload-bill');
    ui.modal = { type: 'upload-payment', data: { billId, method: 'Transfer Bank', fileName: '' } };
    renderModal();
    return;
  }

  if (target.hasAttribute('data-close-modal') || (target.hasAttribute('data-close-modal-backdrop') && e.target === target)) {
    ui.modal = null;
    renderModal();
    return;
  }

  if (target.hasAttribute('data-select-method')) {
    if (ui.modal?.type === 'upload-payment') {
      ui.modal.data.method = target.getAttribute('data-select-method');
      renderModal();
    }
    return;
  }

  if (target.hasAttribute('data-copy-text')) {
    const txt = target.getAttribute('data-copy-text');
    navigator.clipboard?.writeText(txt).catch(() => {});
    showToast(`Nomor rekening ${txt} disalin`);
    return;
  }

  if (target.hasAttribute('data-view-proof')) {
    ui.modal = { type: 'view-proof', data: { paymentId: target.getAttribute('data-view-proof') } };
    renderModal();
    return;
  }

  if (target.hasAttribute('data-approve-payment')) {
    const pid = target.getAttribute('data-approve-payment');
    const pay = state.payments.find(p => p.id === pid);
    if (pay) {
      pay.status = 'Disetujui';
      pay.note = `Diverifikasi ${state.currentUser.name}, hari ini`;
      const bill = state.bills.find(b => b.id === pay.billId);
      if (bill) bill.status = 'Lunas';
      addActivityLog(state, `${state.currentUser.name} (Owner)`, `Menyetujui pembayaran Kamar ${pay.room} (${pay.tenantName}) — ${formatRp(pay.amount)}`, 'payment');
      saveState(state);
      render();
      showToast(`Pembayaran ${pay.tenantName} disetujui`);
    }
    return;
  }

  if (target.hasAttribute('data-reject-payment')) {
    const pid = target.getAttribute('data-reject-payment');
    const pay = state.payments.find(p => p.id === pid);
    if (pay) {
      pay.status = 'Ditolak';
      pay.note = `Ditolak ${state.currentUser.name} — mohon unggah ulang bukti yang jelas`;
      const bill = state.bills.find(b => b.id === pay.billId);
      if (bill) bill.status = 'Belum Dibayar';
      addActivityLog(state, `${state.currentUser.name} (Owner)`, `Menolak pembayaran Kamar ${pay.room} (${pay.tenantName})`, 'payment');
      saveState(state);
      render();
      showToast(`Pembayaran ${pay.tenantName} ditolak`);
    }
    return;
  }

  if (target.hasAttribute('data-open-modal')) {
    const modalType = target.getAttribute('data-open-modal');
    const prefillRoom = target.getAttribute('data-prefill-room') || '';
    ui.modal = { type: modalType, data: { roomNumber: prefillRoom } };
    renderModal();
    return;
  }

  if (target.hasAttribute('data-checkout-tenant')) {
    const tid = target.getAttribute('data-checkout-tenant');
    const idx = state.tenants.findIndex(t => t.id === tid);
    if (idx !== -1) {
      const removed = state.tenants.splice(idx, 1)[0];
      const room = state.rooms.find(r => r.number === removed.room);
      if (room) room.status = 'Tersedia';
      addActivityLog(state, `${state.currentUser.name} (${state.currentUser.roleLabel})`, `Check-out ${removed.name} dari Kamar ${removed.room}`, 'rental');
      saveState(state);
      render();
      showToast(`${removed.name} berhasil check-out. Kamar ${removed.room} kini Tersedia.`);
    }
    return;
  }

  if (target.hasAttribute('data-bill-detail')) {
    ui.modal = { type: 'bill-detail', data: { billId: target.getAttribute('data-bill-detail') } };
    renderModal();
  }
});

document.addEventListener('change', (e) => {
  const el = e.target;

  if (el.id === 'upload-bill-select' && ui.modal?.type === 'upload-payment') {
    ui.modal.data.billId = el.value;
    renderModal();
    return;
  }

  if (el.id === 'proof-file-input' && ui.modal?.type === 'upload-payment') {
    const file = el.files?.[0];
    if (file) {
      ui.modal.data.fileName = file.name;
      renderModal();
    }
    return;
  }

  if (el.hasAttribute('data-change-room-status')) {
    const roomNum = el.getAttribute('data-change-room-status');
    const room = state.rooms.find(r => r.number === roomNum);
    if (room) {
      room.status = el.value;
      addActivityLog(state, `${state.currentUser.name} (${state.currentUser.roleLabel})`, `Mengubah status Kamar ${room.number} menjadi ${room.status}`, 'room');
      saveState(state);
      render();
      showToast(`Status Kamar ${room.number} diperbarui menjadi ${room.status}`);
    }
    return;
  }

  if (el.hasAttribute('data-change-complaint-status')) {
    const cid = el.getAttribute('data-change-complaint-status');
    const comp = state.complaints.find(c => c.id === cid);
    if (comp) {
      comp.status = el.value;
      addActivityLog(state, `${state.currentUser.name} (${state.currentUser.roleLabel})`, `Mengubah status komplain "${comp.title}" menjadi ${comp.status}`, 'complaint');
      saveState(state);
      render();
      showToast(`Komplain diperbarui: ${comp.status}`);
    }
  }
});

document.addEventListener('input', (e) => {
  if (e.target.id === 'global-search') {
    ui.searchQuery = e.target.value;
    render();
    const input = document.getElementById('global-search');
    if (input) {
      input.focus();
      input.setSelectionRange(input.value.length, input.value.length);
    }
  }
});

document.addEventListener('submit', (e) => {
  const form = e.target;

  if (form.id === 'login-form') {
    e.preventDefault();
    const fd = new FormData(form);
    const email = (fd.get('email') || '').toString().trim().toLowerCase();
    const password = (fd.get('password') || '').toString();
    ui.loginEmail = email;
    ui.loginPassword = password;

    const user = DEMO_USERS.find(u => u.email.toLowerCase() === email && u.password === password);
    if (!user) {
      ui.loginError = 'Email atau password tidak sesuai. Gunakan akun demo di bawah.';
      render();
      return;
    }
    loginAs(user);
    showToast(`Selamat datang, ${user.name}!`);
    return;
  }

  if (form.id === 'upload-proof-form') {
    e.preventDefault();
    const billId = ui.modal.data.billId;
    const bill = state.bills.find(b => b.id === billId);
    if (!bill) return;

    bill.status = 'Menunggu';
    const user = state.currentUser;
    state.payments.unshift({
      id: 'p-' + Date.now(),
      billId: bill.id,
      tenantId: bill.tenantId,
      tenantName: bill.tenantName,
      initials: user.initials,
      room: bill.room,
      period: bill.period.slice(0, 3) + ' 2026',
      periodFull: bill.period,
      amount: bill.amount,
      method: ui.modal.data.method || 'Transfer Bank',
      date: 'Hari ini',
      status: 'Menunggu',
      note: 'Sedang dicek pemilik kost',
      proofName: ui.modal.data.fileName || 'bukti-transfer-baru.jpg'
    });

    addActivityLog(state, `${user.name} (Tenant)`, `Mengunggah bukti pembayaran ${bill.period} (${ui.modal.data.method})`, 'payment');
    saveState(state);
    ui.modal = null;
    render();
    showToast('Bukti pembayaran terkirim! Menunggu verifikasi Owner.');
    return;
  }

  if (form.id === 'generate-bill-form') {
    e.preventDefault();
    const fd = new FormData(form);
    const period = fd.get('period').toString().trim();
    const dueDateFull = fd.get('dueDateFull').toString().trim();
    const shortDue = dueDateFull.split(' ').slice(0, 2).join(' ').slice(0, 6);

    state.tenants.forEach(t => {
      state.bills.unshift({
        id: `b-${t.room}-${Date.now()}`,
        tenantId: t.id,
        tenantName: t.name,
        room: t.room,
        period,
        amount: t.lockedPrice,
        dueDate: shortDue,
        dueDateFull,
        status: 'Belum Dibayar'
      });
    });

    addActivityLog(state, `${state.currentUser.name} (${state.currentUser.roleLabel})`, `Menerbitkan tagihan massal periode ${period} (${state.tenants.length} kamar)`, 'bill');
    saveState(state);
    ui.modal = null;
    render();
    showToast(`Berhasil menerbitkan tagihan periode ${period}`);
    return;
  }

  if (form.id === 'checkin-form') {
    e.preventDefault();
    const fd = new FormData(form);
    const roomNum = fd.get('room').toString();
    const name = fd.get('name').toString().trim();
    const email = fd.get('email').toString().trim();
    const phone = fd.get('phone').toString().trim();
    const room = state.rooms.find(r => r.number === roomNum);
    if (!room) return;

    room.status = 'Terisi penuh';
    state.tenants.unshift({
      id: 't-' + Date.now(),
      name,
      initials: name[0]?.toUpperCase() || 'P',
      room: roomNum,
      phone,
      email,
      checkIn: 'Hari ini',
      lockedPrice: room.price,
      occupants: 1,
      status: 'Aktif'
    });

    addActivityLog(state, `${state.currentUser.name} (${state.currentUser.roleLabel})`, `Check-in ${name} ke Kamar ${roomNum}`, 'rental');
    saveState(state);
    ui.modal = null;
    render();
    showToast(`${name} berhasil check-in ke Kamar ${roomNum}`);
    return;
  }

  if (form.id === 'tenant-complaint-form') {
    e.preventDefault();
    const fd = new FormData(form);
    const user = state.currentUser;
    const title = fd.get('title').toString().trim();
    const priority = fd.get('priority').toString();
    const description = fd.get('description').toString().trim();

    state.complaints.unshift({
      id: 'c-' + Date.now(),
      tenantId: user.id,
      tenantName: user.name,
      room: user.roomNumber || '101',
      title,
      description,
      priority,
      status: 'Open',
      date: 'Hari ini'
    });

    addActivityLog(state, `${user.name} (Tenant)`, `Mengirim komplain: ${title} (Kamar ${user.roomNumber || '101'})`, 'complaint');
    saveState(state);
    render();
    showToast('Komplain berhasil dikirim ke pengelola');
  }
});

window.addEventListener('hashchange', () => {
  ui.mobileSidebarOpen = false;
  ui.notifOpen = false;
  ui.userMenuOpen = false;
  render();
});

render();
