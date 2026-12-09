// ==========================================================================
// Tinggal.in — Custom Flat-Vector SVG Illustrations & Icons
// ==========================================================================

const ROOM_THEMES = {
  'deluxe-green': {
    wall: '#DCE8DE',
    floor: '#D8C9B0',
    floorLine: '#C9B89C',
    curtain: '#2F7048',
    blanket: '#3B8A57',
    blanketTop: '#56A472',
    rug: '#B4BA9C',
    skyTop: '#CBE6EE',
    skyBot: '#E8F3E4',
    sun: '#F8E391',
    hasAC: true,
    hasFan: false,
    hasTV: false
  },
  'vip-dark': {
    wall: '#DDE8DE',
    floor: '#D9CAB2',
    floorLine: '#C8B89E',
    curtain: '#244A34',
    blanket: '#1D442E',
    blanketTop: '#316246',
    rug: '#B6BC9F',
    skyTop: '#F9D6A5',
    skyBot: '#FCEBD1',
    sun: '#F4A261',
    hasAC: true,
    hasFan: false,
    hasTV: true
  },
  'standard-mint': {
    wall: '#E2EBE2',
    floor: '#DCCDB6',
    floorLine: '#CBBBA2',
    curtain: '#2D6D47',
    blanket: '#4D9B6B',
    blanketTop: '#6CB888',
    rug: '#B8C0A2',
    skyTop: '#CEE8EF',
    skyBot: '#EAF4E7',
    sun: '#F9E697',
    hasAC: false,
    hasFan: true,
    hasTV: false
  },
  'deluxe-blue': {
    wall: '#DDE7DF',
    floor: '#DACBB3',
    floorLine: '#C8B89E',
    curtain: '#4E7AA4',
    blanket: '#5A85AF',
    blanketTop: '#7BA3CA',
    rug: '#B5BAC0',
    skyTop: '#FAD9AE',
    skyBot: '#FCECD5',
    sun: '#F4A261',
    hasAC: true,
    hasFan: false,
    hasTV: false
  },
  'vip-terra': {
    wall: '#E2E9E1',
    floor: '#DACAB2',
    floorLine: '#C8B79D',
    curtain: '#9E5644',
    blanket: '#BC6C56',
    blanketTop: '#D28772',
    rug: '#C2AA9C',
    skyTop: '#D4E9EF',
    skyBot: '#ECF4E8',
    sun: '#F7DF8D',
    hasAC: true,
    hasFan: false,
    hasTV: true
  },
  'standard-amber': {
    wall: '#E3EBE2',
    floor: '#DBD0BA',
    floorLine: '#CABCA4',
    curtain: '#C78246',
    blanket: '#D99B5E',
    blanketTop: '#E5B27C',
    rug: '#C6BA9F',
    skyTop: '#D0E9F0',
    skyBot: '#EAF5E9',
    sun: '#F9E38B',
    hasAC: false,
    hasFan: true,
    hasTV: false
  }
};

export function renderBuildingIllustration() {
  return `
    <svg viewBox="0 0 420 330" fill="none" xmlns="http://www.w3.org/2000/svg" aria-label="Ilustrasi Gedung Kost Tinggal.in">
      <!-- Background glow -->
      <circle cx="372" cy="48" r="24" fill="#E8D89E" opacity="0.9"/>
      <ellipse cx="210" cy="304" rx="188" ry="16" fill="#2A6547" opacity="0.55"/>

      <!-- Left & Right Bushes -->
      <circle cx="62" cy="272" r="28" fill="#4E9663"/>
      <circle cx="88" cy="280" r="22" fill="#3D7F51"/>
      <circle cx="352" cy="274" r="26" fill="#4E9663"/>
      <circle cx="326" cy="282" r="20" fill="#3D7F51"/>

      <!-- Building Main Body -->
      <rect x="82" y="48" width="256" height="248" rx="8" fill="#F5F3EC"/>
      <!-- Roof trim -->
      <rect x="74" y="42" width="272" height="14" rx="5" fill="#DCE4DD"/>
      <!-- Signboard -->
      <rect x="160" y="64" width="100" height="22" rx="4" fill="#183D2D"/>
      <text x="210" y="79" text-anchor="middle" fill="#FFFFFF" font-family="Plus Jakarta Sans, sans-serif" font-size="10.5" font-weight="800" letter-spacing="1">TINGGAL.IN</text>

      <!-- Floor 3 Windows -->
      <rect x="108" y="102" width="36" height="44" rx="3" fill="#DDE6E3" stroke="#E5DFD2" stroke-width="2"/>
      <rect x="162" y="102" width="36" height="44" rx="3" fill="#F4DB8D" stroke="#E5DFD2" stroke-width="2"/>
      <rect x="222" y="102" width="36" height="44" rx="3" fill="#DDE6E3" stroke="#E5DFD2" stroke-width="2"/>
      <rect x="276" y="102" width="36" height="44" rx="3" fill="#F4DB8D" stroke="#E5DFD2" stroke-width="2"/>

      <!-- Floor 2 Windows -->
      <rect x="108" y="164" width="36" height="44" rx="3" fill="#F4DB8D" stroke="#E5DFD2" stroke-width="2"/>
      <rect x="162" y="164" width="36" height="44" rx="3" fill="#DDE6E3" stroke="#E5DFD2" stroke-width="2"/>
      <rect x="222" y="164" width="36" height="44" rx="3" fill="#F4DB8D" stroke="#E5DFD2" stroke-width="2"/>
      <rect x="276" y="164" width="36" height="44" rx="3" fill="#DDE6E3" stroke="#E5DFD2" stroke-width="2"/>

      <!-- Floor 1 Windows & Entrance Door -->
      <rect x="108" y="228" width="36" height="42" rx="3" fill="#DDE6E3" stroke="#E5DFD2" stroke-width="2"/>
      <rect x="276" y="228" width="36" height="42" rx="3" fill="#DDE6E3" stroke="#E5DFD2" stroke-width="2"/>

      <!-- Entrance Door -->
      <rect x="188" y="232" width="44" height="64" rx="4" fill="#1E4B35"/>
      <circle cx="222" cy="264" r="3" fill="#F4DB8D"/>
      <rect x="176" y="294" width="68" height="5" rx="2" fill="#CBD5CD"/>
    </svg>
  `;
}

export function renderRoomIllustration(variant = 'deluxe-green', angleIndex = 0) {
  const keys = Object.keys(ROOM_THEMES);
  const resolvedKey = angleIndex === 0
    ? (ROOM_THEMES[variant] ? variant : 'deluxe-green')
    : keys[(keys.indexOf(variant) + angleIndex) % keys.length];
  const t = ROOM_THEMES[resolvedKey] || ROOM_THEMES['deluxe-green'];

  return `
    <svg viewBox="0 0 400 280" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMidYMid slice">
      <defs>
        <linearGradient id="sky-${resolvedKey}-${angleIndex}" x1="0" y1="0" x2="0" y2="1">
          <stop offset="0%" stop-color="${t.skyTop}"/>
          <stop offset="100%" stop-color="${t.skyBot}"/>
        </linearGradient>
      </defs>

      <!-- Wall -->
      <rect width="400" height="202" fill="${t.wall}"/>
      <!-- Floor -->
      <rect y="202" width="400" height="78" fill="${t.floor}"/>
      <line x1="0" y1="222" x2="400" y2="222" stroke="${t.floorLine}" stroke-width="1"/>
      <line x1="0" y1="244" x2="400" y2="244" stroke="${t.floorLine}" stroke-width="1"/>
      <line x1="0" y1="264" x2="400" y2="264" stroke="${t.floorLine}" stroke-width="1"/>

      <!-- Rug -->
      <ellipse cx="145" cy="238" rx="68" ry="15" fill="${t.rug}" opacity="0.78"/>

      <!-- Window -->
      <rect x="52" y="28" width="112" height="106" rx="4" fill="url(#sky-${resolvedKey}-${angleIndex})" stroke="#F6F7F4" stroke-width="5"/>
      <!-- Hills outside -->
      <path d="M55 112 Q86 92 118 108 T161 110 L161 131 L55 131 Z" fill="#A6C89E" opacity="0.8"/>
      <circle cx="132" cy="58" r="11" fill="${t.sun}"/>
      <!-- Window crossbars -->
      <line x1="108" y1="28" x2="108" y2="134" stroke="#F6F7F4" stroke-width="3"/>
      <line x1="52" y1="84" x2="164" y2="84" stroke="#F6F7F4" stroke-width="3"/>
      <!-- Curtains -->
      <rect x="44" y="22" width="22" height="122" rx="3" fill="${t.curtain}"/>
      <rect x="150" y="22" width="22" height="122" rx="3" fill="${t.curtain}"/>

      ${t.hasAC ? `
        <!-- Wall AC -->
        <rect x="272" y="34" width="96" height="32" rx="6" fill="#F8FAF8" stroke="#D5DED7" stroke-width="1.5"/>
        <line x1="284" y1="58" x2="356" y2="58" stroke="#CBD5CE" stroke-width="2" stroke-linecap="round"/>
        <circle cx="354" cy="46" r="2.2" fill="#2F7048"/>
      ` : ''}

      ${t.hasFan ? `
        <!-- Ceiling Fan -->
        <line x1="322" y1="0" x2="322" y2="34" stroke="#3E5645" stroke-width="3"/>
        <rect x="315" y="32" width="14" height="8" rx="4" fill="#3E5645"/>
        <ellipse cx="294" cy="36" rx="22" ry="4" fill="#516B59"/>
        <ellipse cx="350" cy="36" rx="22" ry="4" fill="#516B59"/>
      ` : ''}

      <!-- Floating Shelf & Decor -->
      <rect x="252" y="104" width="84" height="7" rx="2" fill="#9E7B58"/>
      <rect x="262" y="82" width="8" height="22" rx="1" fill="#4D8A62"/>
      <rect x="272" y="86" width="7" height="18" rx="1" fill="#E1B563"/>
      <rect x="281" y="84" width="8" height="20" rx="1" fill="#7CA0BA"/>
      <circle cx="318" cy="91" r="11" fill="#5E9472"/>

      <!-- Nightstand -->
      <rect x="258" y="156" width="88" height="52" rx="4" fill="#9E7B58"/>
      <line x1="264" y1="182" x2="340" y2="182" stroke="#856544" stroke-width="2"/>
      <circle cx="282" cy="170" r="2.5" fill="#F3E5D0"/>
      <circle cx="322" cy="170" r="2.5" fill="#F3E5D0"/>

      ${t.hasTV ? `
        <!-- Smart TV on Nightstand -->
        <rect x="272" y="106" width="60" height="40" rx="4" fill="#2B3930" stroke="#1E2922" stroke-width="3"/>
        <path d="M276 112 L328 112 L328 140 Z" fill="#3A4B40" opacity="0.5"/>
        <rect x="298" y="146" width="8" height="10" fill="#2B3930"/>
        <rect x="288" y="153" width="28" height="3" rx="1.5" fill="#2B3930"/>
      ` : ''}

      <!-- Bed -->
      <rect x="64" y="114" width="14" height="96" rx="3" fill="#8B6846"/>
      <rect x="228" y="154" width="10" height="56" rx="2" fill="#8B6846"/>
      <rect x="74" y="168" width="158" height="32" rx="4" fill="#8B6846"/>
      <!-- Mattress & Pillow -->
      <rect x="78" y="148" width="150" height="26" rx="5" fill="#F5F7F4"/>
      <rect x="82" y="136" width="44" height="18" rx="7" fill="#FFFFFF" stroke="#E4EAE5" stroke-width="1.5"/>
      <!-- Blanket -->
      <rect x="118" y="148" width="112" height="28" rx="4" fill="${t.blanket}"/>
      <rect x="118" y="148" width="20" height="28" rx="3" fill="${t.blanketTop}"/>
    </svg>
  `;
}

export const ICONS = {
  house: `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10.5L12 3l9 7.5"/><path d="M5 9.5V20a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V9.5"/><path d="M9 21v-6h6v6"/></svg>`,
  dashboard: `<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/></svg>`,
  door: `<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M13 4h3a2 2 0 0 1 2 2v14"/><path d="M2 20h20"/><path d="M13 20V4L6 6v14"/><circle cx="10" cy="12" r="1"/></svg>`,
  users: `<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>`,
  key: `<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="7.5" cy="15.5" r="5.5"/><path d="m21 2-9.6 9.6"/><path d="m15.5 7.5 3 3L22 7l-3-3"/></svg>`,
  receipt: `<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z"/><path d="M8 7h8"/><path d="M8 11h8"/><path d="M8 15h5"/></svg>`,
  wallet: `<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 7V4a1 1 0 0 0-1-1H5a2 2 0 0 0 0 4h15a1 1 0 0 1 1 1v4h-3a2 2 0 0 0 0 4h3a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1"/><path d="M3 5v14a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-4"/></svg>`,
  message: `<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>`,
  chart: `<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3v18h18"/><path d="m19 9-5 5-4-4-3 3"/></svg>`,
  clock: `<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>`,
  user: `<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>`,
  search: `<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>`,
  bell: `<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>`,
  upload: `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>`,
  copy: `<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>`,
  check: `<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><polyline points="20 6 9 17 4 12"/></svg>`,
  x: `<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>`,
  wifi: `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 13a10 10 0 0 1 14 0"/><path d="M8.5 16.5a5 5 0 0 1 7 0"/><path d="M2 8.82a15 15 0 0 1 20 0"/><line x1="12" y1="20" x2="12.01" y2="20"/></svg>`,
  snowflake: `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="2" y1="12" x2="22" y2="12"/><line x1="12" y1="2" x2="12" y2="22"/><path d="m20 16-4-4 4-4"/><path d="m4 8 4 4-4 4"/><path d="m16 4-4 4-4-4"/><path d="m8 20 4-4 4 4"/></svg>`,
  drop: `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22a7 7 0 0 0 7-7c0-2-1-3.9-3-5.5s-3.5-4-4-6.5c-.5 2.5-2 4.9-4 6.5C6 11.1 5 13 5 15a7 7 0 0 0 7 7z"/></svg>`,
  tv: `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="15" rx="2"/><polyline points="17 2 12 7 7 2"/></svg>`,
  parking: `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M9 17V7h4a3 3 0 0 1 0 6H9"/></svg>`,
  camera: `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m22 8-6 4 6 4V8Z"/><rect x="2" y="6" width="14" height="12" rx="2"/></svg>`,
  calendar: `<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>`,
  login: `<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>`,
  logout: `<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>`,
  eye: `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>`,
  mail: `<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>`,
  lock: `<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>`,
  send: `<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>`,
  image: `<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/></svg>`,
  menu: `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg>`,
  shield: `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>`,
  mapPin: `<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>`,
  phone: `<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>`
};
