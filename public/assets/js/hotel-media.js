'use strict';
document.addEventListener('DOMContentLoaded', function () {
  const links = Array.from(document.querySelectorAll('[data-hotel-photo]'));
  if (!links.length || typeof HTMLDialogElement === 'undefined') return;
  const dialog = document.createElement('dialog');
  dialog.className = 'hotel-photo-dialog';
  dialog.setAttribute('aria-label', 'Thư viện ảnh khách sạn');
  dialog.innerHTML = '<div class="hotel-photo-dialog__tools"><button type="button" data-prev aria-label="Ảnh trước">←</button><span class="hotel-photo-dialog__number" aria-live="polite"></span><div><button type="button" data-next aria-label="Ảnh sau">→</button> <button type="button" data-close aria-label="Đóng thư viện ảnh">Đóng ✕</button></div></div><img alt=""><p class="hotel-photo-dialog__caption"></p>';
  document.body.appendChild(dialog);
  let current = 0;
  let opener;
  const image = dialog.querySelector('img');
  function render(index) {
    current = (index + links.length) % links.length;
    image.src = links[current].href;
    image.alt = links[current].dataset.caption || 'Ảnh do cơ sở công bố';
    dialog.querySelector('.hotel-photo-dialog__caption').textContent = image.alt;
    dialog.querySelector('.hotel-photo-dialog__number').textContent = (current + 1) + ' / ' + links.length;
  }
  links.forEach(function (link, index) {
    link.addEventListener('click', function (event) {
      if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
      event.preventDefault();
      opener = link;
      render(index);
      dialog.showModal();
    });
  });
  dialog.querySelector('[data-close]').addEventListener('click', function () { dialog.close(); });
  dialog.querySelector('[data-prev]').addEventListener('click', function () { render(current - 1); });
  dialog.querySelector('[data-next]').addEventListener('click', function () { render(current + 1); });
  dialog.addEventListener('keydown', function (event) {
    if (event.key === 'ArrowLeft') { event.preventDefault(); render(current - 1); }
    if (event.key === 'ArrowRight') { event.preventDefault(); render(current + 1); }
  });
  dialog.addEventListener('click', function (event) { if (event.target === dialog) dialog.close(); });
  dialog.addEventListener('close', function () { if (opener) opener.focus(); });
});
