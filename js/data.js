// ==========================================================================
// Tinggal.in — Store, Initial Seed Data & Persistence
// ==========================================================================

const STORAGE_KEY = 'tinggalin_state_v1';

export const DEMO_USERS = [
  {
    id: 'u-owner',
    name: 'Budi Santoso',
    email: 'owner@tinggal.in',
    password: 'password123',
    role: 'owner',
    roleLabel: 'Owner',
    initials: 'B',
    phone: '0812-0000-0000'
  },
  {
    id: 'u-admin',
    name: 'Rina Wijaya',
    email: 'admin@tinggal.in',
    password: 'password123',
    role: 'admin',
    roleLabel: 'Admin',
    initials: 'R',
    phone: '0812-1111-2222'
  },
  {
    id: 'u-tenant',
    name: 'Tenant Demo',
    email: 'tenant@tinggal.in',
    password: 'password123',
    role: 'tenant',
    roleLabel: 'Tenant',
    initials: 'T',
    roomNumber: '101',
    phone: '0813-4567-8901'
  }
];

export const BANK_ACCOUNT = {
  bank: 'BCA',
  number: '0000 0000 00',
  holder: 'Budi Santoso'
};

export const REVENUE_SERIES = [
  { month: 'Apr', value: 15.8 },
  { month: 'Mei', value: 17.0 },
  { month: 'Jun', value: 18.6 },
  { month: 'Jul', value: 19.8 },
  { month: 'Agu', value: 21.0 },
  { month: 'Sep', value: 22.4 }
];

function createSeedData() {
  return {
    currentUser: null,
    rooms: [
      // 6 Featured Available Rooms (shown first on Landing Page)
      {
        id: '204',
        number: '204',
        type: 'Deluxe',
        floor: 2,
        capacity: 2,
        price: 1800000,
        status: 'Tersedia',
        variant: 'deluxe-green',
        facilities: ['AC', 'Kamar mandi dalam', 'WiFi', 'Lemari pakaian', 'Meja & lampu belajar', 'Parkir motor'],
        description: 'Kamar Deluxe di lantai 2 dengan jendela menghadap taman. Cocok untuk mahasiswa atau pekerja yang butuh ruang tenang — sudah termasuk kasur, lemari, meja belajar, dan kamar mandi dalam.'
      },
      {
        id: '205',
        number: '205',
        type: 'VIP',
        floor: 2,
        capacity: 1,
        price: 2500000,
        status: 'Tersedia',
        variant: 'vip-dark',
        facilities: ['AC', 'Kamar mandi dalam', 'WiFi', 'Smart TV 32"', 'Lemari pakaian', 'Meja & lampu belajar', 'Parkir motor'],
        description: 'Kamar VIP eksklusif dengan Smart TV, pencahayaan hangat, serta privasi penuh untuk satu penghuni. Dilengkapi akses WiFi cepat dan kamar mandi dalam dengan water heater.'
      },
      {
        id: '206',
        number: '206',
        type: 'Standard',
        floor: 2,
        capacity: 2,
        price: 1200000,
        status: 'Tersedia',
        variant: 'standard-mint',
        facilities: ['Kipas angin plafon', 'WiFi', 'Lemari pakaian', 'Meja & lampu belajar', 'Parkir motor'],
        description: 'Kamar Standard ekonomis dengan sirkulasi udara baik, jendela besar, kipas angin plafon, dan area parkir motor tertutup.'
      },
      {
        id: '301',
        number: '301',
        type: 'Deluxe',
        floor: 3,
        capacity: 2,
        price: 1800000,
        status: 'Tersedia',
        variant: 'deluxe-blue',
        facilities: ['AC', 'Kamar mandi dalam', 'WiFi', 'Lemari pakaian', 'Meja & lampu belajar', 'Parkir motor'],
        description: 'Kamar Deluxe di lantai 3 dengan pemandangan terbuka dan cahaya matahari sore yang hangat. Tenang dan nyaman untuk bekerja maupun belajar.'
      },
      {
        id: '302',
        number: '302',
        type: 'VIP',
        floor: 3,
        capacity: 1,
        price: 2500000,
        status: 'Tersedia',
        variant: 'vip-terra',
        facilities: ['AC', 'Kamar mandi dalam', 'WiFi', 'Smart TV 32"', 'Lemari pakaian', 'Meja & lampu belajar', 'Parkir motor'],
        description: 'Kamar VIP lantai 3 bertema hangat dengan Smart TV, AC hemat energi, meja kerja ergonomis, dan kamar mandi dalam.'
      },
      {
        id: '303',
        number: '303',
        type: 'Standard',
        floor: 3,
        capacity: 2,
        price: 1200000,
        status: 'Tersedia',
        variant: 'standard-amber',
        facilities: ['Kipas angin plafon', 'WiFi', 'Lemari pakaian', 'Meja & lampu belajar', 'Parkir motor'],
        description: 'Kamar Standard lantai 3 dengan pencahayaan alami, bersih, dan akses cepat ke area jemur bersama.'
      },
      // Remaining 4 Tersedia (total 10 Tersedia)
      { id: '207', number: '207', type: 'Standard', floor: 2, capacity: 1, price: 1200000, status: 'Tersedia', variant: 'standard-mint', facilities: ['Kipas angin plafon', 'WiFi', 'Lemari pakaian', 'Parkir motor'], description: 'Kamar Standard lantai 2 yang rapi dan nyaman.' },
      { id: '304', number: '304', type: 'Deluxe', floor: 3, capacity: 2, price: 1800000, status: 'Tersedia', variant: 'deluxe-green', facilities: ['AC', 'Kamar mandi dalam', 'WiFi', 'Lemari pakaian', 'Parkir motor'], description: 'Kamar Deluxe lantai 3 siap huni.' },
      { id: '305', number: '305', type: 'VIP', floor: 3, capacity: 1, price: 2500000, status: 'Tersedia', variant: 'vip-dark', facilities: ['AC', 'Kamar mandi dalam', 'WiFi', 'Smart TV 32"', 'Parkir motor'], description: 'Kamar VIP lantai 3 lengkap dengan Smart TV.' },
      { id: '306', number: '306', type: 'Standard', floor: 3, capacity: 2, price: 1200000, status: 'Tersedia', variant: 'standard-amber', facilities: ['Kipas angin plafon', 'WiFi', 'Lemari pakaian', 'Parkir motor'], description: 'Kamar Standard ekonomis siap huni.' },
      // 7 Terisi Penuh
      { id: '101', number: '101', type: 'Deluxe', floor: 1, capacity: 2, price: 1800000, status: 'Terisi penuh', variant: 'deluxe-green', facilities: ['AC', 'Kamar mandi dalam', 'WiFi', 'Lemari pakaian', 'Meja & lampu belajar', 'Parkir motor'], description: 'Kamar Deluxe lantai 1 dekat akses utama.' },
      { id: '102', number: '102', type: 'VIP', floor: 1, capacity: 1, price: 2500000, status: 'Terisi penuh', variant: 'vip-dark', facilities: ['AC', 'Kamar mandi dalam', 'WiFi', 'Smart TV 32"', 'Parkir motor'], description: 'Kamar VIP lantai 1.' },
      { id: '103', number: '103', type: 'Standard', floor: 1, capacity: 2, price: 1200000, status: 'Terisi penuh', variant: 'standard-mint', facilities: ['Kipas angin plafon', 'WiFi', 'Lemari pakaian', 'Parkir motor'], description: 'Kamar Standard lantai 1.' },
      { id: '104', number: '104', type: 'Deluxe', floor: 1, capacity: 2, price: 1800000, status: 'Terisi penuh', variant: 'deluxe-blue', facilities: ['AC', 'Kamar mandi dalam', 'WiFi', 'Lemari pakaian', 'Parkir motor'], description: 'Kamar Deluxe lantai 1.' },
      { id: '105', number: '105', type: 'Standard', floor: 1, capacity: 2, price: 1200000, status: 'Terisi penuh', variant: 'standard-amber', facilities: ['Kipas angin plafon', 'WiFi', 'Lemari pakaian', 'Parkir motor'], description: 'Kamar Standard lantai 1.' },
      { id: '201', number: '201', type: 'Deluxe', floor: 2, capacity: 2, price: 1800000, status: 'Terisi penuh', variant: 'deluxe-green', facilities: ['AC', 'Kamar mandi dalam', 'WiFi', 'Lemari pakaian', 'Parkir motor'], description: 'Kamar Deluxe lantai 2.' },
      { id: '202', number: '202', type: 'VIP', floor: 2, capacity: 1, price: 2500000, status: 'Terisi penuh', variant: 'vip-terra', facilities: ['AC', 'Kamar mandi dalam', 'WiFi', 'Smart TV 32"', 'Parkir motor'], description: 'Kamar VIP lantai 2.' },
      // 1 Maintenance (total = 18)
      { id: '203', number: '203', type: 'Standard', floor: 2, capacity: 2, price: 1200000, status: 'Maintenance', variant: 'standard-mint', facilities: ['Kipas angin plafon', 'WiFi', 'Lemari pakaian'], description: 'Sedang dalam perawatan rutin pengecatan.' }
    ],
    tenants: [
      { id: 't-1', name: 'Tenant Demo', initials: 'T', room: '101', phone: '0813-4567-8901', email: 'tenant@tinggal.in', checkIn: '10 Agustus 2026', lockedPrice: 1800000, occupants: 2, status: 'Aktif' },
      { id: 't-2', name: 'Andi Pratama', initials: 'A', room: '102', phone: '0812-8899-1122', email: 'andi@mail.com', checkIn: '01 Juli 2026', lockedPrice: 2500000, occupants: 1, status: 'Aktif' },
      { id: 't-3', name: 'Dewi Lestari', initials: 'D', room: '103', phone: '0856-7788-3344', email: 'dewi@mail.com', checkIn: '15 Juni 2026', lockedPrice: 1200000, occupants: 2, status: 'Aktif' },
      { id: 't-4', name: 'Rizky Ramadhan', initials: 'R', room: '104', phone: '0811-2233-4455', email: 'rizky@mail.com', checkIn: '05 Mei 2026', lockedPrice: 1800000, occupants: 2, status: 'Aktif' },
      { id: 't-5', name: 'Siti Aisyah', initials: 'S', room: '105', phone: '0821-5544-6677', email: 'siti@mail.com', checkIn: '12 April 2026', lockedPrice: 1200000, occupants: 2, status: 'Aktif' },
      { id: 't-6', name: 'Fajar Nugroho', initials: 'F', room: '201', phone: '0819-9988-7766', email: 'fajar@mail.com', checkIn: '20 Maret 2026', lockedPrice: 1800000, occupants: 2, status: 'Aktif' },
      { id: 't-7', name: 'Nadia Putri', initials: 'N', room: '202', phone: '0852-1122-3344', email: 'nadia@mail.com', checkIn: '02 Februari 2026', lockedPrice: 2500000, occupants: 2, status: 'Aktif' }
    ],
    bills: [
      { id: 'b-101-okt', tenantId: 't-1', tenantName: 'Tenant Demo', room: '101', period: 'Oktober 2026', amount: 1800000, dueDate: '10 Okt', dueDateFull: '10 Oktober 2026', status: 'Belum Dibayar' },
      { id: 'b-101-sep', tenantId: 't-1', tenantName: 'Tenant Demo', room: '101', period: 'September 2026', amount: 1800000, dueDate: '10 Sep', dueDateFull: '10 September 2026', status: 'Menunggu' },
      { id: 'b-101-agu', tenantId: 't-1', tenantName: 'Tenant Demo', room: '101', period: 'Agustus 2026', amount: 1800000, dueDate: '10 Agu', dueDateFull: '10 Agustus 2026', status: 'Lunas' },
      { id: 'b-102-okt', tenantId: 't-2', tenantName: 'Andi Pratama', room: '102', period: 'Oktober 2026', amount: 2500000, dueDate: '10 Okt', dueDateFull: '10 Oktober 2026', status: 'Lunas' },
      { id: 'b-103-okt', tenantId: 't-3', tenantName: 'Dewi Lestari', room: '103', period: 'Oktober 2026', amount: 1200000, dueDate: '10 Okt', dueDateFull: '10 Oktober 2026', status: 'Belum Dibayar' },
      { id: 'b-104-okt', tenantId: 't-4', tenantName: 'Rizky Ramadhan', room: '104', period: 'Oktober 2026', amount: 1800000, dueDate: '10 Okt', dueDateFull: '10 Oktober 2026', status: 'Lunas' },
      { id: 'b-105-okt', tenantId: 't-5', tenantName: 'Siti Aisyah', room: '105', period: 'Oktober 2026', amount: 1200000, dueDate: '10 Okt', dueDateFull: '10 Oktober 2026', status: 'Lunas' },
      { id: 'b-201-okt', tenantId: 't-6', tenantName: 'Fajar Nugroho', room: '201', period: 'Oktober 2026', amount: 1800000, dueDate: '10 Okt', dueDateFull: '10 Oktober 2026', status: 'Belum Dibayar' },
      { id: 'b-202-okt', tenantId: 't-7', tenantName: 'Nadia Putri', room: '202', period: 'Oktober 2026', amount: 2500000, dueDate: '10 Okt', dueDateFull: '10 Oktober 2026', status: 'Lunas' }
    ],
    payments: [
      { id: 'p-1', billId: 'b-101-sep', tenantId: 't-1', tenantName: 'Tenant Demo', initials: 'T', room: '101', period: 'Sep 2026', periodFull: 'September 2026', amount: 1800000, method: 'E-Wallet', date: '9 Sep 2026', status: 'Menunggu', note: 'Sedang dicek pemilik kost', proofName: 'bukti-ewallet-sep2026.jpg' },
      { id: 'p-2', billId: 'b-102-sep', tenantId: 't-2', tenantName: 'Andi Pratama', initials: 'A', room: '102', period: 'Sep 2026', periodFull: 'September 2026', amount: 2500000, method: 'E-Wallet', date: '10 Sep 2026', status: 'Menunggu', note: 'Menunggu verifikasi Owner', proofName: 'qris-andi-102.png' },
      { id: 'p-3', billId: 'b-103-sep', tenantId: 't-3', tenantName: 'Dewi Lestari', initials: 'D', room: '103', period: 'Sep 2026', periodFull: 'September 2026', amount: 1200000, method: 'Transfer Bank', date: '11 Sep 2026', status: 'Menunggu', note: 'Menunggu verifikasi Owner', proofName: 'bca-dewi-103.jpg' },
      { id: 'p-4', billId: 'b-104-sep', tenantId: 't-4', tenantName: 'Rizky Ramadhan', initials: 'R', room: '104', period: 'Sep 2026', periodFull: 'September 2026', amount: 1800000, method: 'E-Wallet', date: '12 Sep 2026', status: 'Menunggu', note: 'Menunggu verifikasi Owner', proofName: 'gopay-rizky-104.png' },
      { id: 'p-5', billId: 'b-105-sep', tenantId: 't-5', tenantName: 'Siti Aisyah', initials: 'S', room: '105', period: 'Sep 2026', periodFull: 'September 2026', amount: 1200000, method: 'Transfer Bank', date: '13 Sep 2026', status: 'Menunggu', note: 'Menunggu verifikasi Owner', proofName: 'bca-siti-105.jpg' },
      { id: 'p-6', billId: 'b-201-sep', tenantId: 't-6', tenantName: 'Fajar Nugroho', initials: 'F', room: '201', period: 'Sep 2026', periodFull: 'September 2026', amount: 1800000, method: 'E-Wallet', date: '14 Sep 2026', status: 'Menunggu', note: 'Menunggu verifikasi Owner', proofName: 'ovo-fajar-201.jpg' },
      { id: 'p-7', billId: 'b-202-sep', tenantId: 't-7', tenantName: 'Nadia Putri', initials: 'N', room: '202', period: 'Sep 2026', periodFull: 'September 2026', amount: 2500000, method: 'Transfer Bank', date: '14 Sep 2026', status: 'Menunggu', note: 'Menunggu verifikasi Owner', proofName: 'bca-nadia-202.jpg' },
      { id: 'p-8', billId: 'b-102-agu', tenantId: 't-2', tenantName: 'Andi Pratama', initials: 'A', room: '102', period: 'Okt 2026', periodFull: 'Oktober 2026', amount: 2500000, method: 'Transfer Bank', date: '05 Okt 2026', status: 'Disetujui', note: 'Diverifikasi Budi Santoso, 06 Okt 2026', proofName: 'bca-andi-okt.jpg' },
      { id: 'p-9', billId: 'b-104-okt', tenantId: 't-4', tenantName: 'Rizky Ramadhan', initials: 'R', room: '104', period: 'Okt 2026', periodFull: 'Oktober 2026', amount: 1800000, method: 'E-Wallet', date: '06 Okt 2026', status: 'Disetujui', note: 'Diverifikasi Budi Santoso, 07 Okt 2026', proofName: 'ewallet-rizky-okt.png' },
      { id: 'p-10', billId: 'b-202-okt', tenantId: 't-7', tenantName: 'Nadia Putri', initials: 'N', room: '202', period: 'Okt 2026', periodFull: 'Oktober 2026', amount: 2500000, method: 'Transfer Bank', date: '07 Okt 2026', status: 'Disetujui', note: 'Diverifikasi Budi Santoso, 07 Okt 2026', proofName: 'bca-nadia-okt.jpg' },
      { id: 'p-11', billId: 'b-101-agu', tenantId: 't-1', tenantName: 'Tenant Demo', initials: 'T', room: '101', period: 'Agu 2026', periodFull: 'Agustus 2026', amount: 1800000, method: 'Transfer Bank', date: '8 Agu 2026', status: 'Disetujui', note: 'Diverifikasi Budi Santoso, 10 Agu 2026', proofName: 'bca-tenant-agu2026.jpg' }
    ],
    complaints: [
      { id: 'c-1', tenantId: 't-1', tenantName: 'Tenant Demo', room: '101', title: 'AC tidak dingin', description: 'AC kamar 101 sejak kemarin malam hanya keluar angin biasa, belum terasa dingin.', priority: 'Sedang', status: 'Open', date: '07 Okt 2026' },
      { id: 'c-2', tenantId: 't-4', tenantName: 'Rizky Ramadhan', room: '104', title: 'Lampu kamar mati', description: 'Lampu utama berkedip lalu mati total pagi ini.', priority: 'Tinggi', status: 'In Progress', date: '06 Okt 2026' },
      { id: 'c-3', tenantId: 't-5', tenantName: 'Siti Aisyah', room: '105', title: 'Area parkir kurang bersih', description: 'Ada daun kering dan genangan kecil di sudut parkiran motor.', priority: 'Rendah', status: 'Open', date: '05 Okt 2026' }
    ],
    activityLogs: [
      { id: 'log-1', actor: 'Budi Santoso (Owner)', action: 'Menyetujui pembayaran Kamar 202 (Nadia Putri) — Rp 2.500.000', time: '07 Okt 2026, 14:20', type: 'payment' },
      { id: 'log-2', actor: 'Tenant Demo (Tenant)', action: 'Melaporkan komplain: AC tidak dingin (Kamar 101)', time: '07 Okt 2026, 09:15', type: 'complaint' },
      { id: 'log-3', actor: 'Rina Wijaya (Admin)', action: 'Mengubah status komplain Kamar 104 menjadi In Progress', time: '06 Okt 2026, 16:40', type: 'complaint' },
      { id: 'log-4', actor: 'Budi Santoso (Owner)', action: 'Menerbitkan tagihan massal periode Oktober 2026 (7 kamar)', time: '01 Okt 2026, 08:00', type: 'bill' },
      { id: 'log-5', actor: 'Tenant Demo (Tenant)', action: 'Mengunggah bukti pembayaran September 2026 (E-Wallet)', time: '09 Sep 2026, 19:05', type: 'payment' }
    ]
  };
}

export function loadState() {
  try {
    const raw = localStorage.getItem(STORAGE_KEY);
    if (!raw) {
      const seed = createSeedData();
      saveState(seed);
      return seed;
    }
    return JSON.parse(raw);
  } catch {
    return createSeedData();
  }
}

export function saveState(state) {
  try {
    localStorage.setItem(STORAGE_KEY, JSON.stringify(state));
  } catch {
    // ignore quota issues
  }
}

export function resetState() {
  const seed = createSeedData();
  saveState(seed);
  return seed;
}

export function formatRp(num) {
  return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
}

export function formatRpShort(num) {
  const jt = Number(num || 0) / 1000000;
  return 'Rp ' + jt.toFixed(1).replace('.', ',') + ' jt';
}

export function addActivityLog(state, actor, action, type = 'system') {
  const now = new Date();
  const time = now.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' }) +
    ', ' + now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
  state.activityLogs.unshift({
    id: 'log-' + Date.now(),
    actor,
    action,
    time,
    type
  });
}
