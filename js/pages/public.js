// ==========================================================================
// Tinggal.in — Public Pages: Landing (/), Detail Kamar (/rooms/{id}),
// Login (/login), Interactive Sitemap (/sitemap)
// ==========================================================================

import { DEMO_USERS, formatRp } from '../data.js';
import { ICONS, renderBuildingIllustration, renderRoomIllustration } from '../illustrations.js';

function renderPublicNavbar(state) {
  const user = state.currentUser;
  const authBtn = user
    ? `<a href="#/${user.role}/dashboard" class="btn btn-primary btn-sm">${ICONS.dashboard} Dashboard (${user.roleLabel})</a>`
    : `<a href="#/login" class="btn btn-primary btn-sm">${ICONS.login} Masuk</a>`;

  return `
    <header class="pub-navbar">
      <div class="container pub-navbar-inner">
        <a href="#/" class="brand-logo">
          <span class="brand-icon brand-icon-green">${ICONS.house}</span>
          <span>Tinggal.in</span>
        </a>
        <nav class="pub-nav-links">
          <a href="#/" data-scroll="kamar">Kamar</a>
          <a href="#/" data-scroll="fasilitas">Fasilitas</a>
          <a href="#/" data-scroll="cara-bayar">Cara Bayar</a>
          <a href="#/" data-scroll="kontak">Kontak</a>
        </nav>
        <div class="pub-nav-actions">
          ${authBtn}
        </div>
      </div>
    </header>
  `;
}

function renderPublicFooter() {
  return `
    <footer id="kontak" class="pub-footer">
      <div class="container">
        <div class="pub-footer-grid">
          <div>
            <div class="brand-logo" style="color:#fff;margin-bottom:10px">
              <span class="brand-icon brand-icon-white">${ICONS.house}</span>
              <span>Tinggal.in</span>
            </div>
            <p style="max-width:290px">
              Kost nyaman dengan tagihan dan pembayaran yang bisa dipantau langsung dari dashboard.
            </p>
          </div>
          <div>
            <h4>Alamat</h4>
            <p>Jl. Contoh Alamat No. 1<br/>Bandar Lampung</p>
          </div>
          <div>
            <h4>Kontak</h4>
            <ul class="pub-footer-list">
              <li>${ICONS.phone} 0812-0000-0000</li>
              <li>${ICONS.mail} halo@tinggal.in</li>
            </ul>
          </div>
        </div>
        <div class="pub-footer-bottom">
          <span>© 2026 Tinggal.in</span>
          <div class="footer-links">
            <a href="#/sitemap">Sitemap Sistem</a>
            <a href="#/login">Masuk Akun</a>
          </div>
        </div>
      </div>
    </footer>
  `;
}

function renderRoomCard(room) {
  const hasAC = room.facilities.some(f => f.toLowerCase().includes('ac'));
  const hasBath = room.facilities.some(f => f.toLowerCase().includes('kamar mandi'));
  const hasTV = room.facilities.some(f => f.toLowerCase().includes('tv'));

  return `
    <article class="room-card">
      <a href="#/rooms/${room.number}" class="room-card-img">
        ${renderRoomIllustration(room.variant, 0)}
      </a>
      <div class="room-card-body">
        <div class="room-card-badges">
          <span class="badge badge-neutral">${room.type}</span>
          <span class="badge badge-green">${room.status}</span>
        </div>
        <h3 class="room-card-title">Kamar ${room.number}</h3>
        <div class="room-card-meta">Lantai ${room.floor} · ${room.capacity} orang</div>
        <div class="room-card-icons" title="Fasilitas utama">
          ${hasAC ? `<span title="AC">${ICONS.snowflake}</span>` : `<span title="Kipas Angin">${ICONS.door}</span>`}
          <span title="WiFi">${ICONS.wifi}</span>
          ${hasBath ? `<span title="Kamar mandi dalam">${ICONS.drop}</span>` : ''}
          ${hasTV ? `<span title="Smart TV">${ICONS.tv}</span>` : ''}
        </div>
        <div class="room-card-footer">
          <div class="room-price">${formatRp(room.price)}<span>/bulan</span></div>
          <a href="#/rooms/${room.number}" class="btn btn-secondary btn-sm">Lihat Detail</a>
        </div>
      </div>
    </article>
  `;
}

// --------------------------------------------------------------------------
// 1. Landing Page (/)
// --------------------------------------------------------------------------
export function renderLandingPage(ctx) {
  const { state, ui } = ctx;
  const filter = ui.landingFilter || 'Semua';
  const availableRooms = state.rooms.filter(r => r.status === 'Tersedia');
  const displayedRooms = (filter === 'Semua'
    ? availableRooms
    : availableRooms.filter(r => r.type === filter)
  ).slice(0, 6);

  return `
    ${renderPublicNavbar(state)}

    <section class="hero-section">
      <div class="container hero-grid">
        <div>
          <span class="hero-location-pill">${ICONS.mapPin} Bandar Lampung</span>
          <h1 class="hero-title">Kost nyaman,<br/>tagihan tanpa ribet.</h1>
          <p class="hero-subtitle">
            Pilih kamar, check-in, lalu bayar dan pantau tagihan bulanan langsung dari dashboard — tanpa catatan manual.
          </p>
          <div class="hero-cta-group">
            <button type="button" class="btn btn-white btn-lg" data-scroll-target="kamar">Lihat Kamar Tersedia</button>
            <a href="#/login" class="btn btn-ghost-white btn-lg">Masuk</a>
          </div>
        </div>
        <div class="hero-illustration-wrap">
          ${renderBuildingIllustration()}
        </div>
      </div>
    </section>

    <div class="container stats-strip-wrap">
      <div class="stats-strip">
        <div class="stats-strip-item">
          <div class="stats-strip-val">${state.rooms.length}</div>
          <div class="stats-strip-label">Kamar</div>
        </div>
        <div class="stats-strip-item">
          <div class="stats-strip-val">3</div>
          <div class="stats-strip-label">Tipe kamar</div>
        </div>
        <div class="stats-strip-item">
          <div class="stats-strip-val">Rp 1,2 jt</div>
          <div class="stats-strip-label">Mulai dari, per bulan</div>
        </div>
        <div class="stats-strip-item">
          <div style="color:var(--green-700)">${ICONS.shield}</div>
          <div class="stats-strip-label">Pembayaran diverifikasi pemilik</div>
        </div>
      </div>
    </div>

    <section id="kamar" class="landing-section">
      <div class="container">
        <div class="section-header-row">
          <div>
            <div class="section-kicker">PILIHAN KAMAR</div>
            <h2 class="section-title">Kamar Tersedia</h2>
          </div>
          <div class="filter-pills" role="tablist">
            ${['Semua', 'Standard', 'Deluxe', 'VIP'].map(type => `
              <button type="button" class="filter-pill ${filter === type ? 'active' : ''}" data-room-filter="${type}">
                ${type}
              </button>
            `).join('')}
          </div>
        </div>

        <div class="rooms-grid">
          ${displayedRooms.map(renderRoomCard).join('')}
        </div>
      </div>
    </section>

    <section id="fasilitas" class="landing-section">
      <div class="container">
        <div class="section-header-center">
          <div class="section-kicker">FASILITAS</div>
          <h2 class="section-title">Semua yang kamu butuhkan</h2>
        </div>
        <div class="facilities-grid">
          <div class="facility-card">
            <div class="facility-icon-box">${ICONS.wifi}</div>
            <h3>WiFi di setiap kamar</h3>
            <p>Internet untuk kuliah dan kerja dari kamar.</p>
          </div>
          <div class="facility-card">
            <div class="facility-icon-box">${ICONS.drop}</div>
            <h3>Kamar mandi dalam</h3>
            <p>Tersedia di kamar Deluxe dan VIP.</p>
          </div>
          <div class="facility-card">
            <div class="facility-icon-box">${ICONS.camera}</div>
            <h3>CCTV 24 jam</h3>
            <p>Area bersama dan parkir terpantau.</p>
          </div>
          <div class="facility-card">
            <div class="facility-icon-box">${ICONS.parking}</div>
            <h3>Parkir motor</h3>
            <p>Area parkir tertutup untuk penghuni.</p>
          </div>
        </div>
      </div>
    </section>

    <section id="cara-bayar" class="landing-section">
      <div class="container">
        <div class="section-header-center">
          <div class="section-kicker">CARA BAYAR</div>
          <h2 class="section-title">Bayar sewa dalam tiga langkah</h2>
        </div>
        <div class="steps-grid">
          <div class="step-card">
            <span class="badge badge-green">Langkah 1</span>
            <h3>Check-in kamar</h3>
            <p>Pengelola mendaftarkan sewamu. Harga sewa dikunci sejak hari pertama.</p>
          </div>
          <div class="step-card">
            <span class="badge badge-green">Langkah 2</span>
            <h3>Terima tagihan bulanan</h3>
            <p>Tagihan muncul otomatis di dashboard lengkap dengan tanggal jatuh tempo.</p>
          </div>
          <div class="step-card">
            <span class="badge badge-green">Langkah 3</span>
            <h3>Upload bukti transfer</h3>
            <p>Pemilik memverifikasi pembayaranmu, status tagihan langsung berubah jadi lunas.</p>
          </div>
        </div>
      </div>
    </section>

    ${renderPublicFooter()}
  `;
}

// --------------------------------------------------------------------------
// 2. Detail Kamar (/rooms/{room})
// --------------------------------------------------------------------------
export function renderRoomDetailPage(ctx, roomNumber) {
  const { state, ui, navigate } = ctx;
  const room = state.rooms.find(r => r.number === roomNumber) || state.rooms[0];
  if (!room) {
    navigate('/');
    return '';
  }

  const activeThumb = ui.roomThumbIndex || 0;
  const activeTab = ui.roomDetailTab || 'deskripsi';
  const otherRooms = state.rooms
    .filter(r => r.status === 'Tersedia' && r.number !== room.number)
    .slice(0, 3);

  const facilityIcon = (name) => {
    const n = name.toLowerCase();
    if (n.includes('ac')) return ICONS.snowflake;
    if (n.includes('mandi')) return ICONS.drop;
    if (n.includes('wifi')) return ICONS.wifi;
    if (n.includes('tv')) return ICONS.tv;
    if (n.includes('parkir')) return ICONS.parking;
    return ICONS.door;
  };

  return `
    ${renderPublicNavbar(state)}

    <main class="container">
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="#/">Beranda</a>
        <span>/</span>
        <a href="#/">Kamar</a>
        <span>/</span>
        <span>Kamar ${room.number}</span>
      </nav>

      <div class="detail-grid">
        <div>
          <div class="detail-gallery-main">
            ${renderRoomIllustration(room.variant, activeThumb)}
          </div>
          <div class="detail-thumbs">
            ${[0, 1, 2, 3].map(idx => `
              <button type="button" class="detail-thumb ${activeThumb === idx ? 'active' : ''}" data-thumb-idx="${idx}" aria-label="Sudut kamar ${idx + 1}">
                ${renderRoomIllustration(room.variant, idx)}
              </button>
            `).join('')}
          </div>
        </div>

        <div>
          <div class="room-card-badges">
            <span class="badge badge-neutral">${room.type}</span>
            <span class="badge ${room.status === 'Tersedia' ? 'badge-green' : room.status === 'Maintenance' ? 'badge-amber' : 'badge-neutral'}">
              ${room.status === 'Tersedia' ? `${ICONS.check} Tersedia` : room.status}
            </span>
          </div>

          <h1 class="detail-info-title">Kamar ${room.number}</h1>
          <div class="detail-info-meta">
            <span>Lantai ${room.floor}</span>
            <span>·</span>
            <span>Kapasitas ${room.capacity} orang</span>
          </div>

          <div class="detail-price">${formatRp(room.price)} <span>/bulan</span></div>

          <div style="font-size:12.5px;font-weight:700;margin-bottom:8px;color:var(--text-700)">Fasilitas kamar</div>
          <div class="facility-list-box">
            ${room.facilities.map(f => `
              <div class="facility-list-row">
                ${facilityIcon(f)}
                <span>${f}</span>
              </div>
            `).join('')}
          </div>

          <div class="detail-cta-card">
            <h3>Tertarik dengan kamar ini?</h3>
            <p>Hubungi pengelola untuk jadwal survei. Setelah sepakat, pengelola akan mendaftarkan sewamu.</p>
            <button type="button" class="btn btn-primary btn-block" data-contact-owner="${room.number}">
              ${ICONS.phone} Hubungi Pengelola
            </button>
            <a href="#/login" class="btn btn-secondary btn-block">Sudah jadi penghuni? Masuk</a>
          </div>
        </div>
      </div>

      <section class="detail-tabs-card">
        <div class="detail-tabs-header">
          <button type="button" class="detail-tab-btn ${activeTab === 'deskripsi' ? 'active' : ''}" data-detail-tab="deskripsi">Deskripsi</button>
          <button type="button" class="detail-tab-btn ${activeTab === 'aturan' ? 'active' : ''}" data-detail-tab="aturan">Aturan Kost</button>
          <button type="button" class="detail-tab-btn ${activeTab === 'lokasi' ? 'active' : ''}" data-detail-tab="lokasi">Lokasi</button>
        </div>
        <div class="detail-tabs-body">
          ${activeTab === 'deskripsi' ? `
            <p style="margin:0">${room.description}</p>
            <div class="detail-note">
              <span>ⓘ</span>
              <span>Harga sewa dikunci saat check-in. Perubahan harga kamar di kemudian hari tidak memengaruhi tagihanmu.</span>
            </div>
          ` : activeTab === 'aturan' ? `
            <ul style="margin:0;padding-left:18px;display:grid;gap:6px">
              <li>Tamu menginap wajib melapor kepada pengelola/admin kost.</li>
              <li>Jam tenang berlaku mulai pukul 22.00 WIB demi kenyamanan bersama.</li>
              <li>Pembayaran sewa bulanan maksimal tanggal 10 setiap bulan berjalan.</li>
              <li>Dilarang merokok di dalam kamar dan area tertutup.</li>
            </ul>
          ` : `
            <p style="margin:0 0 8px"><strong>Alamat:</strong> Jl. Contoh Alamat No. 1, Bandar Lampung</p>
            <p style="margin:0;color:var(--text-500)">5 menit dari kampus utama, dekat minimarket, laundry, dan halte transportasi umum.</p>
          `}
        </div>
      </section>

      <section class="landing-section" style="padding-top:40px">
        <div class="section-header-row" style="margin-bottom:18px">
          <h2 class="section-title" style="font-size:20px">Kamar lain yang tersedia</h2>
          <a href="#/" class="link-action">Lihat semua →</a>
        </div>
        <div class="rooms-grid">
          ${otherRooms.map(r => `
            <article class="room-card">
              <a href="#/rooms/${r.number}" class="room-card-img">${renderRoomIllustration(r.variant, 0)}</a>
              <div class="room-card-body" style="padding:14px">
                <div style="display:flex;align-items:center;justify-content:space-between;gap:8px">
                  <div>
                    <h3 class="room-card-title" style="font-size:15px">Kamar ${r.number}</h3>
                    <div class="room-card-meta" style="margin-top:0">${r.type}</div>
                  </div>
                  <div class="room-price" style="font-size:14.5px">${formatRp(r.price)}</div>
                </div>
              </div>
            </article>
          `).join('')}
        </div>
      </section>
    </main>

    ${renderPublicFooter()}
  `;
}

// --------------------------------------------------------------------------
// 3. Login Page (/login)
// --------------------------------------------------------------------------
export function renderLoginPage(ctx) {
  const { ui } = ctx;
  const showPass = ui.showPassword || false;
  const errorMsg = ui.loginError || '';

  return `
    <div class="login-screen">
      <div class="login-card">
        <div class="login-left">
          <a href="#/" class="login-back">← Kembali ke beranda</a>

          <div class="brand-logo">
            <span class="brand-icon brand-icon-green">${ICONS.house}</span>
            <span>Tinggal.in</span>
          </div>

          <h1 class="login-title">Selamat datang kembali</h1>
          <p class="login-sub">Masuk untuk mengelola kost atau membayar tagihanmu.</p>

          ${errorMsg ? `<div class="badge badge-red" style="padding:8px 12px;border-radius:8px;margin-bottom:12px;width:100%">${errorMsg}</div>` : ''}

          <form id="login-form">
            <div class="form-group">
              <label class="form-label" for="login-email">Email</label>
              <div class="input-wrap">
                <span class="input-icon">${ICONS.mail}</span>
                <input id="login-email" name="email" type="email" class="form-input with-left-icon"
                  placeholder="nama@email.com" value="${ui.loginEmail || ''}" required />
              </div>
            </div>

            <div class="form-group">
              <label class="form-label" for="login-password">Password</label>
              <div class="input-wrap">
                <span class="input-icon">${ICONS.lock}</span>
                <input id="login-password" name="password" type="${showPass ? 'text' : 'password'}"
                  class="form-input with-left-icon with-right-btn"
                  placeholder="••••••••" value="${ui.loginPassword || ''}" required />
                <button type="button" class="input-right-btn" data-toggle-pass aria-label="Tampilkan password">
                  ${ICONS.eye}
                </button>
              </div>
            </div>

            <button type="submit" class="btn btn-primary btn-block btn-lg" style="margin-top:6px">Masuk</button>
          </form>

          <div class="demo-box">
            <div class="demo-box-title">ⓘ Akun demo · password: password123</div>
            ${DEMO_USERS.map(u => `
              <button type="button" class="demo-account-btn" data-demo-login="${u.email}">
                <span><strong>${u.roleLabel}</strong> — ${u.email}</span>
                <span style="color:var(--green-700);font-weight:600">Pakai →</span>
              </button>
            `).join('')}
          </div>
        </div>

        <div class="login-right">
          <div class="login-right-bg">
            ${renderRoomIllustration('deluxe-green', 0)}
          </div>
          <div class="login-right-overlay">
            <h2>Satu dashboard untuk kamar, tagihan, dan pembayaran.</h2>
            <p>Owner memverifikasi, tenant tinggal upload bukti transfer.</p>
          </div>
        </div>
      </div>
    </div>
  `;
}

// --------------------------------------------------------------------------
// 4. Interactive Sitemap Page (/sitemap)
// --------------------------------------------------------------------------
export function renderSitemapPage(ctx) {
  const { state } = ctx;
  const node = (title, path, designed = false, note = '') => `
    <a href="#${path}" class="sitemap-node ${designed ? 'designed' : ''}">
      <div class="sitemap-node-top">
        <span>${title}</span>
        ${designed ? `<span class="sitemap-tag-designed">Didesain</span>` : ''}
      </div>
      <span class="sitemap-node-path">${path}</span>
      ${note ? `<span class="sitemap-node-note">${note}</span>` : ''}
    </a>
  `;

  return `
    ${renderPublicNavbar(state)}
    <main class="sitemap-page">
      <h1 class="page-title" style="font-size:28px">Sitemap Tinggal.in</h1>
      <p class="page-subtitle">Sistem manajemen kost — halaman publik dan area setelah login untuk tiga peran pengguna. Klik halaman mana saja untuk langsung membuka.</p>

      <div class="sitemap-legend">
        <span style="display:inline-flex;align-items:center;gap:7px">
          <span class="legend-swatch" style="background:var(--green-700)"></span> 5 halaman utama yang didesain
        </span>
        <span style="display:inline-flex;align-items:center;gap:7px">
          <span class="legend-swatch" style="background:#fff;border:1px solid var(--border-strong)"></span> Halaman sistem lengkap (semua aktif)
        </span>
        <span style="display:inline-flex;align-items:center;gap:7px">
          <span class="legend-swatch" style="background:#b94a38"></span> Bisa dibuka tanpa login
        </span>
      </div>

      <div class="sitemap-root-node">
        <div style="font-size:18px;font-weight:800">Tinggal.in</div>
        <div style="font-size:12px;opacity:.8">tinggal.in</div>
      </div>

      <div class="sitemap-columns">
        <div>
          <div class="sitemap-col-header" style="background:#b94a38">
            <div style="font-weight:700">Halaman Publik</div>
            <div style="font-size:11.5px;opacity:.88">tanpa login</div>
          </div>
          ${node('Landing Page', '/', true)}
          ${node('Detail Kamar', '/rooms/204', true)}
          ${node('Login', '/login', true)}
        </div>

        <div>
          <div class="sitemap-col-header" style="background:#1b4332">
            <div style="font-weight:700">Area Owner</div>
            <div style="font-size:11.5px;opacity:.88">/owner</div>
          </div>
          ${node('Dashboard', '/owner/dashboard', true)}
          ${node('Kamar', '/owner/rooms')}
          ${node('Penghuni', '/owner/tenants')}
          ${node('Sewa (check-in / out)', '/owner/rentals')}
          ${node('Tagihan', '/owner/bills')}
          ${node('Pembayaran', '/owner/payments', false, 'Approve/reject — khusus Owner')}
          ${node('Komplain', '/owner/complaints')}
          ${node('Laporan Pendapatan', '/owner/reports')}
          ${node('Activity Log', '/activity-logs')}
        </div>

        <div>
          <div class="sitemap-col-header" style="background:#265b3f">
            <div style="font-weight:700">Area Admin</div>
            <div style="font-size:11.5px;opacity:.88">/admin</div>
          </div>
          ${node('Dashboard', '/admin/dashboard')}
          ${node('Kamar', '/admin/rooms')}
          ${node('Penghuni', '/admin/tenants')}
          ${node('Sewa (check-in / out)', '/admin/rentals')}
          ${node('Tagihan', '/admin/bills')}
          ${node('Pembayaran', '/admin/payments', false, 'Hanya lihat, tanpa approve')}
          ${node('Komplain', '/admin/complaints')}
        </div>

        <div>
          <div class="sitemap-col-header" style="background:#3e8e5c">
            <div style="font-weight:700">Area Tenant</div>
            <div style="font-size:11.5px;opacity:.88">/tenant</div>
          </div>
          ${node('Dashboard', '/tenant/dashboard')}
          ${node('Tagihan & Pembayaran', '/tenant/bills', true)}
          ${node('Komplain', '/tenant/complaints')}
          ${node('Profil', '/tenant/profile')}
        </div>
      </div>
    </main>
    ${renderPublicFooter()}
  `;
}
