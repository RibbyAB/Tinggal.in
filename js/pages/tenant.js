// ==========================================================================
// Tinggal.in — Area Tenant (/tenant/*)
// ==========================================================================

import { BANK_ACCOUNT, formatRp } from '../data.js';
import { ICONS } from '../illustrations.js';

function billBadge(status) {
  if (status === 'Lunas' || status === 'Disetujui') return `<span class="badge badge-green">${status}</span>`;
  if (status === 'Menunggu') return `<span class="badge badge-amber">${status}</span>`;
  if (status === 'Belum Dibayar' || status === 'Ditolak') return `<span class="badge badge-red">${status}</span>`;
  return `<span class="badge badge-neutral">${status}</span>`;
}

// --------------------------------------------------------------------------
// 1. Tenant Dashboard (/tenant/dashboard)
// --------------------------------------------------------------------------
export function renderTenantDashboard(ctx) {
  const { state } = ctx;
  const user = state.currentUser;
  const tenant = state.tenants.find(t => t.email === user.email) || state.tenants[0];
  const myBills = state.bills.filter(b => b.tenantName === tenant.name);
  const unpaidBill = myBills.find(b => b.status === 'Belum Dibayar');
  const myComplaints = state.complaints.filter(c => c.tenantName === tenant.name);

  return `
    <div class="page-header">
      <div>
        <h1 class="page-title">Halo, ${tenant.name}</h1>
        <p class="page-subtitle">Kamar ${tenant.room} · Deluxe · sewa sejak ${tenant.checkIn}</p>
      </div>
      <div class="page-actions">
        <a href="#/tenant/bills" class="btn btn-primary btn-sm">${ICONS.upload} Bayar Tagihan</a>
      </div>
    </div>

    <div class="kpi-grid" style="grid-template-columns:repeat(3,1fr)">
      <div class="kpi-card kpi-featured">
        <div class="kpi-top">
          <span class="kpi-label">Kamar Aktif</span>
          <span class="kpi-icon">${ICONS.door}</span>
        </div>
        <div class="kpi-value">Kamar ${tenant.room}</div>
        <div class="kpi-sub">Harga terkunci ${formatRp(tenant.lockedPrice)}/bulan</div>
      </div>

      <div class="kpi-card">
        <div class="kpi-top">
          <span class="kpi-label">Tagihan Belum Dibayar</span>
          <span class="kpi-icon kpi-icon-amber">${ICONS.receipt}</span>
        </div>
        <div class="kpi-value">${unpaidBill ? formatRp(unpaidBill.amount) : 'Lunas'}</div>
        <div class="kpi-sub">${unpaidBill ? `Periode ${unpaidBill.period} · Jatuh tempo ${unpaidBill.dueDateFull}` : 'Semua tagihan bulan ini lunas'}</div>
      </div>

      <div class="kpi-card">
        <div class="kpi-top">
          <span class="kpi-label">Komplain Aktif</span>
          <span class="kpi-icon">${ICONS.message}</span>
        </div>
        <div class="kpi-value">${myComplaints.filter(c => c.status !== 'Resolved').length}</div>
        <div class="kpi-sub">Total ${myComplaints.length} laporan diajukan</div>
      </div>
    </div>

    <div class="grid-equal-2">
      <div class="card">
        <div class="card-header">
          <h2 class="card-title">Tagihan Terbaru</h2>
          <a href="#/tenant/bills" class="link-action">Buka Tagihan & Pembayaran →</a>
        </div>
        <div class="complaint-list">
          ${myBills.slice(0, 3).map(b => `
            <div class="complaint-item">
              <div>
                <div class="complaint-title">${b.period}</div>
                <div class="complaint-meta">${formatRp(b.amount)} · Jatuh tempo ${b.dueDateFull}</div>
              </div>
              ${billBadge(b.status)}
            </div>
          `).join('')}
        </div>
      </div>

      <div class="card">
        <div class="card-header">
          <h2 class="card-title">Komplain Saya</h2>
          <a href="#/tenant/complaints" class="link-action">Kelola Komplain →</a>
        </div>
        <div class="complaint-list">
          ${myComplaints.length === 0 ? `<div class="card-body" style="color:var(--text-500)">Belum ada komplain.</div>` : myComplaints.map(c => `
            <div class="complaint-item">
              <div>
                <div class="complaint-title">${c.title}</div>
                <div class="complaint-meta">${c.date} · Prioritas ${c.priority}</div>
              </div>
              <span class="badge ${c.status === 'Resolved' ? 'badge-green' : c.status === 'In Progress' ? 'badge-amber' : 'badge-red'}">${c.status}</span>
            </div>
          `).join('')}
        </div>
      </div>
    </div>
  `;
}

// --------------------------------------------------------------------------
// 2. Tagihan & Pembayaran (/tenant/bills)
// --------------------------------------------------------------------------
export function renderTenantBills(ctx) {
  const { state } = ctx;
  const user = state.currentUser;
  const tenant = state.tenants.find(t => t.email === user.email) || state.tenants[0];
  const myBills = state.bills.filter(b => b.tenantName === tenant.name);
  const myPayments = state.payments.filter(p => p.tenantName === tenant.name);
  const activeBill = myBills.find(b => b.status === 'Belum Dibayar') || myBills[0];

  return `
    <div class="page-header">
      <div>
        <h1 class="page-title">Tagihan & Pembayaran</h1>
        <p class="page-subtitle">Kamar ${tenant.room} · Deluxe · sewa sejak Agustus 2026</p>
      </div>
    </div>

    ${activeBill ? `
      <section class="billing-hero-card">
        <div class="billing-hero-left">
          ${activeBill.status === 'Belum Dibayar'
            ? `<span class="due-pill">ⓘ Jatuh tempo 2 hari lagi</span>`
            : `<span class="due-pill" style="color:var(--green-800)">✓ Status: ${activeBill.status}</span>`}
          <div class="billing-hero-period">Tagihan ${activeBill.period}</div>
          <div class="billing-hero-amount">${formatRp(activeBill.amount)}</div>
          <div class="billing-hero-note">
            Bayar sebelum <strong>${activeBill.dueDateFull}</strong> agar status tidak menjadi terlambat.
          </div>
          <button type="button" class="btn btn-white btn-lg" data-open-upload-bill="${activeBill.id}">
            ${ICONS.upload} Bayar Sekarang
          </button>
        </div>

        <div class="billing-hero-right">
          <h3>Transfer ke rekening pemilik</h3>
          <div>
            <div class="bank-field-label">Bank</div>
            <div class="bank-field-val">${BANK_ACCOUNT.bank}</div>
          </div>
          <div>
            <div class="bank-field-label">Nomor rekening</div>
            <div class="bank-field-val">
              <span>${BANK_ACCOUNT.number}</span>
              <button type="button" class="copy-btn" data-copy-text="${BANK_ACCOUNT.number}" title="Salin nomor rekening">
                ${ICONS.copy}
              </button>
            </div>
          </div>
          <div>
            <div class="bank-field-label">Atas nama</div>
            <div class="bank-field-val">${BANK_ACCOUNT.holder}</div>
          </div>
        </div>
      </section>
    ` : ''}

    <section class="grid-2-1" style="grid-template-columns:1.35fr 1fr;margin-bottom:0">
      <div class="card">
        <div class="card-header">
          <h2 class="card-title">Riwayat Tagihan</h2>
        </div>
        <div class="table-responsive">
          <table class="data-table">
            <thead>
              <tr>
                <th>Periode</th>
                <th>Jumlah</th>
                <th>Jatuh Tempo</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              ${myBills.map(b => `
                <tr>
                  <td><strong>${b.period}</strong></td>
                  <td>${formatRp(b.amount)}</td>
                  <td>${b.dueDate}</td>
                  <td>${billBadge(b.status)}</td>
                  <td>
                    ${b.status === 'Belum Dibayar'
                      ? `<button type="button" class="btn btn-primary btn-sm" data-open-upload-bill="${b.id}">${ICONS.upload} Bayar</button>`
                      : `<button type="button" class="btn btn-secondary btn-sm" data-bill-detail="${b.id}">Detail</button>`}
                  </td>
                </tr>
              `).join('')}
            </tbody>
          </table>
        </div>
      </div>

      <div class="card">
        <div class="card-header">
          <h2 class="card-title">Riwayat Pembayaran</h2>
        </div>
        <div>
          ${myPayments.map(p => `
            <div class="payment-history-item">
              <div class="payment-status-icon" style="background:${p.status === 'Disetujui' ? 'var(--green-100)' : p.status === 'Ditolak' ? 'var(--red-bg)' : 'var(--amber-bg)'};color:${p.status === 'Disetujui' ? 'var(--green-800)' : p.status === 'Ditolak' ? 'var(--red-text)' : 'var(--amber-text)'}">
                ${p.status === 'Disetujui' ? ICONS.check : p.status === 'Ditolak' ? ICONS.x : ICONS.clock}
              </div>
              <div style="flex:1;min-width:0">
                <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:2px">
                  <strong style="font-size:13.5px">${p.periodFull}</strong>
                  ${billBadge(p.status)}
                </div>
                <div style="font-size:12.5px;color:var(--text-700)">${formatRp(p.amount)} · ${p.date} · ${p.method}</div>
                <div style="font-size:12px;color:var(--text-500);margin-top:2px">
                  ${p.note} ·
                  <button type="button" class="link-action" style="background:none;border:none;padding:0;font-size:12px" data-view-proof="${p.id}">
                    Lihat bukti
                  </button>
                </div>
              </div>
            </div>
          `).join('')}
        </div>
      </div>
    </section>
  `;
}

// --------------------------------------------------------------------------
// 3. Komplain Tenant (/tenant/complaints)
// --------------------------------------------------------------------------
export function renderTenantComplaints(ctx) {
  const { state } = ctx;
  const user = state.currentUser;
  const myComplaints = state.complaints.filter(c => c.tenantName === user.name);

  return `
    <div class="page-header">
      <div>
        <h1 class="page-title">Komplain Kamar</h1>
        <p class="page-subtitle">Laporkan kendala fasilitas agar segera ditangani pengelola.</p>
      </div>
    </div>

    <div class="grid-2-1" style="grid-template-columns:1fr 1.4fr">
      <div class="card">
        <div class="card-header"><h2 class="card-title">Ajukan Komplain Baru</h2></div>
        <form id="tenant-complaint-form" class="card-body">
          <div class="form-group">
            <label class="form-label">Judul Kendala</label>
            <input name="title" type="text" class="form-input" placeholder="Misal: Keran air bocor" required />
          </div>
          <div class="form-group">
            <label class="form-label">Prioritas</label>
            <select name="priority" class="form-select">
              <option value="Rendah">Rendah</option>
              <option value="Sedang" selected>Sedang</option>
              <option value="Tinggi">Tinggi</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Deskripsi Detail</label>
            <textarea name="description" rows="3" class="form-textarea" placeholder="Jelaskan kendala yang dialami..." required></textarea>
          </div>
          <button type="submit" class="btn btn-primary btn-block">${ICONS.send} Kirim Komplain</button>
        </form>
      </div>

      <div class="card">
        <div class="card-header"><h2 class="card-title">Riwayat Komplain Saya</h2></div>
        <div class="complaint-list">
          ${myComplaints.length === 0 ? `<div class="card-body" style="color:var(--text-500)">Belum ada komplain yang dikirim.</div>` : myComplaints.map(c => `
            <div class="complaint-item">
              <div>
                <div class="complaint-title">${c.title}</div>
                <div class="complaint-meta" style="margin-bottom:4px">Kamar ${c.room} · ${c.date} · Prioritas ${c.priority}</div>
                <div style="font-size:12.5px;color:var(--text-700)">${c.description}</div>
              </div>
              <span class="badge ${c.status === 'Resolved' ? 'badge-green' : c.status === 'In Progress' ? 'badge-amber' : 'badge-red'}">${c.status}</span>
            </div>
          `).join('')}
        </div>
      </div>
    </div>
  `;
}

// --------------------------------------------------------------------------
// 4. Profil Tenant (/tenant/profile)
// --------------------------------------------------------------------------
export function renderTenantProfile(ctx) {
  const { state } = ctx;
  const user = state.currentUser;
  const tenant = state.tenants.find(t => t.email === user.email) || state.tenants[0];

  return `
    <div class="page-header">
      <div>
        <h1 class="page-title">Profil Penghuni</h1>
        <p class="page-subtitle">Informasi akun dan kontrak sewa aktif.</p>
      </div>
    </div>

    <div class="grid-equal-2">
      <div class="card">
        <div class="card-header"><h2 class="card-title">Informasi Pribadi</h2></div>
        <div class="card-body" style="display:grid;gap:14px">
          <div style="display:flex;align-items:center;gap:14px">
            <span class="avatar-circle" style="width:52px;height:52px;font-size:18px">${tenant.initials}</span>
            <div>
              <div style="font-size:16px;font-weight:800">${tenant.name}</div>
              <div style="font-size:12.5px;color:var(--text-500)">${tenant.email}</div>
            </div>
          </div>
          <div><div class="bank-field-label">Nomor Telepon</div><div class="bank-field-val">${tenant.phone}</div></div>
          <div><div class="bank-field-label">Status Hunian</div><div><span class="badge badge-green">${tenant.status}</span></div></div>
        </div>
      </div>

      <div class="card">
        <div class="card-header"><h2 class="card-title">Detail Sewa Kamar</h2></div>
        <div class="card-body" style="display:grid;gap:12px">
          <div><div class="bank-field-label">Nomor Kamar</div><div class="bank-field-val">Kamar ${tenant.room} (Deluxe)</div></div>
          <div><div class="bank-field-label">Tanggal Check-in</div><div class="bank-field-val">${tenant.checkIn}</div></div>
          <div><div class="bank-field-label">Harga Sewa Terkunci</div><div class="bank-field-val">${formatRp(tenant.lockedPrice)} / bulan</div></div>
        </div>
      </div>
    </div>
  `;
}
