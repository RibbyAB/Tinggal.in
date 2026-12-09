// ==========================================================================
// Tinggal.in — SVG Area Chart & Donut Chart Components
// ==========================================================================

export function renderRevenueAreaChart(series) {
  const width = 560;
  const height = 210;
  const padL = 42;
  const padR = 16;
  const padT = 16;
  const padB = 28;
  const chartW = width - padL - padR;
  const chartH = height - padT - padB;
  const maxY = 25;

  const points = series.map((item, idx) => {
    const x = padL + (idx / (series.length - 1)) * chartW;
    const y = padT + chartH - (item.value / maxY) * chartH;
    return { ...item, x, y };
  });

  const linePath = points.map((p, i) => `${i === 0 ? 'M' : 'L'} ${p.x.toFixed(1)} ${p.y.toFixed(1)}`).join(' ');
  const areaPath = `${linePath} L ${points[points.length - 1].x.toFixed(1)} ${padT + chartH} L ${points[0].x.toFixed(1)} ${padT + chartH} Z`;

  const yTicks = [0, 5, 10, 15, 20, 25];

  return `
    <svg viewBox="0 0 ${width} ${height}" width="100%" aria-label="Grafik Pendapatan Bulanan">
      <defs>
        <linearGradient id="revGrad" x1="0" y1="0" x2="0" y2="1">
          <stop offset="0%" stop-color="#2F7048" stop-opacity="0.28"/>
          <stop offset="100%" stop-color="#2F7048" stop-opacity="0.02"/>
        </linearGradient>
      </defs>

      ${yTicks.map(v => {
        const y = padT + chartH - (v / maxY) * chartH;
        return `
          <line x1="${padL}" y1="${y}" x2="${width - padR}" y2="${y}" stroke="#E7EDE8" stroke-width="1"/>
          <text x="${padL - 8}" y="${y + 4}" text-anchor="end" fill="#8A968E" font-size="11" font-family="Plus Jakarta Sans, sans-serif">${v} jt</text>
        `;
      }).join('')}

      <path d="${areaPath}" fill="url(#revGrad)"/>
      <path d="${linePath}" fill="none" stroke="#2D6A4F" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>

      ${points.map(p => `
        <g>
          <circle cx="${p.x}" cy="${p.y}" r="4.5" fill="#FFFFFF" stroke="#2D6A4F" stroke-width="2.2">
            <title>${p.month} 2026: Rp ${p.value.toFixed(1).replace('.', ',')} jt</title>
          </circle>
          <text x="${p.x}" y="${height - 6}" text-anchor="middle" fill="#66736A" font-size="11.5" font-family="Plus Jakarta Sans, sans-serif">${p.month}</text>
        </g>
      `).join('')}
    </svg>
  `;
}

export function renderRoomStatusDonut(occupied, available, maintenance) {
  const total = occupied + available + maintenance || 1;
  const r = 56;
  const cx = 78;
  const cy = 78;
  const C = 2 * Math.PI * r;

  const seg1 = (occupied / total) * C;
  const seg2 = (available / total) * C;
  const seg3 = (maintenance / total) * C;

  return `
    <div class="donut-wrap">
      <svg width="156" height="156" viewBox="0 0 156 156" aria-label="Status Kamar">
        <circle cx="${cx}" cy="${cy}" r="${r}" fill="none" stroke="#EFF3EF" stroke-width="22"/>
        <!-- Terisi penuh -->
        <circle cx="${cx}" cy="${cy}" r="${r}" fill="none" stroke="#235B3A" stroke-width="22"
          stroke-dasharray="${seg1} ${C}" stroke-dashoffset="0" transform="rotate(-90 ${cx} ${cy})"/>
        <!-- Tersedia -->
        <circle cx="${cx}" cy="${cy}" r="${r}" fill="none" stroke="#8AC29D" stroke-width="22"
          stroke-dasharray="${seg2} ${C}" stroke-dashoffset="${-seg1}" transform="rotate(-90 ${cx} ${cy})"/>
        <!-- Maintenance -->
        <circle cx="${cx}" cy="${cy}" r="${r}" fill="none" stroke="#DF9D37" stroke-width="22"
          stroke-dasharray="${seg3} ${C}" stroke-dashoffset="${-(seg1 + seg2)}" transform="rotate(-90 ${cx} ${cy})"/>
      </svg>

      <div class="donut-legend">
        <div class="donut-legend-row">
          <span class="legend-left"><span class="legend-dot" style="background:#235B3A"></span>Terisi penuh</span>
          <strong>${occupied}</strong>
        </div>
        <div class="donut-legend-row">
          <span class="legend-left"><span class="legend-dot" style="background:#8AC29D"></span>Tersedia</span>
          <strong>${available}</strong>
        </div>
        <div class="donut-legend-row">
          <span class="legend-left"><span class="legend-dot" style="background:#DF9D37"></span>Maintenance</span>
          <strong>${maintenance}</strong>
        </div>
      </div>
    </div>
  `;
}
