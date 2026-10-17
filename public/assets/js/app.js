/* app.js */
'use strict';

/* Khởi tạo bản đồ trang chủ / tìm kiếm */
function initMap(containerId, points, defaultLat, defaultLon, zoom) {
  const el = document.getElementById(containerId);
  if (!el) return;
  const map = L.map(el).setView([defaultLat, defaultLon], zoom || 12);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
    maxZoom: 19
  }).addTo(map);

  const icon = L.divIcon({
    className: '',
    html: '<div style="background:#1a6fc4;color:#fff;border-radius:50%;width:32px;height:32px;display:flex;align-items:center;justify-content:center;font-size:16px;box-shadow:0 2px 6px rgba(0,0,0,.3)">🏨</div>',
    iconSize: [32, 32], iconAnchor: [16, 16], popupAnchor: [0, -18]
  });

  const bounds = [];
  (points || []).forEach(function (p) {
    if (!p.lat || !p.lon) return;
    bounds.push([p.lat, p.lon]);
    L.marker([p.lat, p.lon], { icon })
      .addTo(map)
      .bindPopup(
        '<div style="min-width:200px">' +
        '<strong>' + escHtml(p.ten) + '</strong><br>' +
        '<span style="color:#888;font-size:.8rem">' + escHtml(p.ten_khu_vuc) + ' · ' + escHtml(p.ten_loai_hinh) + '</span><br>' +
        '<span style="color:#1a6fc4;font-weight:700">' + formatVnd(p.gia_tu) + ' đ/đêm</span><br><br>' +
        '<a href="' + window.APP_BASE + '/index.php?page=hotel&id=' + p.id + '" style="background:#1a6fc4;color:#fff;padding:4px 12px;border-radius:6px;text-decoration:none;font-size:.85rem">Xem chi tiết →</a>' +
        '</div>',
        { maxWidth: 260 }
      );
  });
  if (bounds.length > 1) map.fitBounds(bounds, { padding: [30, 30] });
}

/* Bản đồ chi tiết khách sạn */
function initDetailMap(containerId, lat, lon, name, address) {
  const el = document.getElementById(containerId);
  if (!el) return;
  if (!lat || !lon) {
    el.innerHTML = '<div class="d-flex align-items-center justify-content-center h-100 text-muted"><div class="text-center"><i class="bi bi-geo-alt fs-1 d-block mb-2"></i><p>Chưa có tọa độ.<br><a href="https://www.google.com/maps/search/?api=1&query=' + encodeURIComponent(address) + '" target="_blank" rel="noopener">Mở Google Maps</a></p></div></div>';
    return;
  }
  const map = L.map(el).setView([lat, lon], 15);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; OpenStreetMap', maxZoom: 19
  }).addTo(map);
  const icon = L.divIcon({
    className: '',
    html: '<div style="background:#1a6fc4;color:#fff;border-radius:50%;width:40px;height:40px;display:flex;align-items:center;justify-content:center;font-size:20px;box-shadow:0 3px 8px rgba(0,0,0,.35)">🏨</div>',
    iconSize: [40, 40], iconAnchor: [20, 20], popupAnchor: [0, -24]
  });
  L.marker([lat, lon], { icon }).addTo(map)
   .bindPopup('<strong>' + escHtml(name) + '</strong><br><span style="font-size:.82rem;color:#555">' + escHtml(address) + '</span>').openPopup();
}

function escHtml(str) {
  return String(str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}
function formatVnd(n) {
  return Number(n).toLocaleString('vi-VN');
}

/* Star picker đánh giá */
document.addEventListener('DOMContentLoaded', function () {
  const stars = document.querySelectorAll('.star-pick');
  const input = document.getElementById('diem-input');
  if (!stars.length || !input) return;
  stars.forEach(function (s) {
    s.addEventListener('mouseenter', function () { highlight(this); });
    s.addEventListener('mouseleave', function () { highlight(null); restoreActive(input.value); });
    s.addEventListener('click', function () { input.value = this.dataset.v; restoreActive(this.dataset.v); });
  });
  function highlight(el) {
    const v = el ? +el.dataset.v : 0;
    stars.forEach(function (s) {
      s.textContent = +s.dataset.v <= v ? '★' : '☆';
    });
  }
  function restoreActive(v) {
    stars.forEach(function (s) {
      s.textContent = +s.dataset.v <= +v ? '★' : '☆';
    });
  }
  restoreActive(5);
});
