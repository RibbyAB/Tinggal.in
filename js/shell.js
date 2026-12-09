// ==========================================================================
// Tinggal.in — Authenticated Dashboard Shell (Owner, Admin, Tenant)
// ==========================================================================

import { DEMO_USERS } from './data.js';
import { ICONS } from './illustrations.js';

function getNavItems(role, state) {
  const pendingPayments = state.payments.filter(p => p.status === 'Menunggu').length;
  const openComplaints = state.complaints.filter(c => c.status !== 'Resolved').length;

  if (role === 'owner') {
    return [
      { label: 'Dashboard', path: '/owner/dashboard', icon: ICONS.dashboard },
      { label: 'Kamar', path: '/owner/rooms', icon: ICONS.door },
      { label: 'Penghuni', path: '/owner/tenants', icon: ICONS.users },
      { label: 'Sewa', path: '/owner/rentals', icon: ICONS.key },
      { label: 'Tagihan', path: '/owner/bills', icon: ICONS.receipt },
      { label: 'Pembayaran', path: '/owner/payments', icon: ICONS.wallet, badge: pendingPayments || null },
      { label: 'Komplain', path: '/owner/complaints', icon: ICONS.message, badge: openComplaints || null },
      { label: 'Laporan', path: '/owner/reports', icon: ICONS.chart },
      { label: 'Activity Log', path: '/activity-logs', icon: ICONS.clock }
    ];
  }

  if (role === 'admin') {
    return [
      { label: 'Dashboard', path: '/admin/dashboard', icon: ICONS.dashboard },
      { label: 'Kamar', path: '/admin/rooms', icon: ICONS.door },
      { label: 'Penghuni', path: '/admin/tenants', icon: ICONS.users },
      { label: 'Sewa', path: '/admin/rentals', icon: ICONS.key },
      { label: 'Tagihan', path: '/admin/bills', icon: ICONS.receipt },
      { label: 'Pembayaran', path: '/admin/payments', icon: ICONS.wallet },
      { label: 'Komplain', path: '/admin/complaints', icon: ICONS.message, badge: openComplaints || null }
    ];
  }

  return [
    { label: 'Dashboard', path: '/tenant/dashboard', icon: ICONS.dashboard },
    { label: 'Tagihan & Pembayaran', path: '/tenant/bills', icon: ICONS.receipt },
    { label: 'Komplain', path: '/tenant/complaints', icon: ICONS.message },
    { label: 'Profil', path: '/tenant/profile', icon: ICONS.user }
  ];
}

export function renderAppShell(ctx, currentPath, bodyHtml) {
  const { state, ui } = ctx;
  const user = state.currentUser;
  const navItems = getNavItems(user.role, state);
  const notifCount = user.role === 'tenant'
    ? state.bills.filter(b => b.tenantName === user.name && b.status !== 'Lunas').length + 1
    : state.complaints.filter(c => c.status !== 'Resolved').length;

  return `
    <div class="app-shell">
      <aside class="sidebar ${ui.mobileSidebarOpen ? 'open' : ''}">
        <a href="#/" class="sidebar-brand" title="Lihat halaman publik">
          <span class="brand-icon brand-icon-white">${ICONS.house}</span>
          <div>
            <div class="sidebar-brand-title">Tinggal.in</div>
            <div class="sidebar-brand-role">${user.roleLabel}</div>
          </div>
        </a>

        <nav class="sidebar-nav">
          ${navItems.map(item => `
            <a href="#${item.path}" class="sidebar-link ${currentPath === item.path ? 'active' : ''}">
              ${item.icon}
              <span>${item.label}</span>
              ${item.badge ? `<span class="nav-count">${item.badge}</span>` : ''}
            </a>
          `).join('')}
        </nav>

        <div class="sidebar-footer">
          <a href="#/" class="sidebar-link">${ICONS.door}<span>Halaman Publik</span></a>
          <a href="#/sitemap" class="sidebar-link">${ICONS.chart}<span>Sitemap</span></a>
        </div>
      </aside>

      <div class="shell-main">
        <header class="topbar">
          <div class="topbar-left">
            <button type="button" class="mobile-menu-btn" data-toggle-sidebar aria-label="Menu">
              ${ICONS.menu}
            </button>
            <div class="topbar-search">
              ${ICONS.search}
              <input id="global-search" type="search" placeholder="Cari..." value="${ui.searchQuery || ''}" />
            </div>
          </div>

          <div class="topbar-right">
            <button type="button" class="notif-btn" data-toggle-notif aria-label="Notifikasi">
              ${ICONS.bell}
              ${notifCount > 0 ? `<span class="notif-badge">${notifCount}</span>` : ''}
            </button>

            <button type="button" class="user-menu-btn" data-toggle-usermenu>
              <span class="avatar-circle">${user.initials}</span>
              <div>
                <div class="user-menu-name">${user.name}</div>
                <div class="user-menu-role">${user.roleLabel}</div>
              </div>
              <span style="color:var(--text-400);font-size:11px;margin-left:4px">▾</span>
            </button>

            ${ui.notifOpen ? `
              <div class="dropdown-popover" style="width:300px;right:60px">
                <div style="padding:6px 10px;font-weight:700;font-size:12.5px;color:var(--text-700)">Notifikasi Terbaru</div>
                <div class="dropdown-divider"></div>
                ${user.role === 'tenant' ? `
                  <a href="#/tenant/bills" class="dropdown-item">Tagihan Oktober 2026 jatuh tempo 2 hari lagi</a>
                  <a href="#/tenant/bills" class="dropdown-item">Pembayaran Sep 2026 sedang diverifikasi</a>
                  <a href="#/tenant/complaints" class="dropdown-item">Komplain Kamar 101 berstatus Open</a>
                ` : `
                  <a href="#/${user.role}/payments" class="dropdown-item">${state.payments.filter(p => p.status === 'Menunggu').length} pembayaran menunggu verifikasi</a>
                  <a href="#/${user.role}/complaints" class="dropdown-item">3 komplain aktif perlu ditindaklanjuti</a>
                  <a href="#/${user.role}/bills" class="dropdown-item">Periode tagihan Oktober 2026 berjalan</a>
                `}
              </div>
            ` : ''}

            ${ui.userMenuOpen ? `
              <div class="dropdown-popover">
                <div style="padding:6px 10px;font-size:11.5px;color:var(--text-500);font-weight:600">Ganti Peran Demo</div>
                ${DEMO_USERS.map(u => `
                  <button type="button" class="dropdown-item" data-switch-role="${u.email}">
                    <span class="avatar-circle" style="width:26px;height:26px;font-size:11px">${u.initials}</span>
                    <div>
                      <div style="font-weight:600;line-height:1.2">${u.name}</div>
                      <div style="font-size:11px;color:var(--text-500)">${u.roleLabel}</div>
                    </div>
                  </button>
                `).join('')}
                <div class="dropdown-divider"></div>
                <button type="button" class="dropdown-item" data-reset-demo style="color:var(--text-500)">Reset Data Demo</button>
                <button type="button" class="dropdown-item" data-logout style="color:var(--red-text);font-weight:600">
                  ${ICONS.logout} Keluar
                </button>
              </div>
            ` : ''}
          </div>
        </header>

        <main class="shell-content">
          ${bodyHtml}
        </main>

        <footer class="shell-footer">
          <span>© 2026 Tinggal.in</span>
          <span>Peran aktif: <strong>${user.roleLabel}</strong></span>
        </footer>
      </div>
    </div>
  `;
}
