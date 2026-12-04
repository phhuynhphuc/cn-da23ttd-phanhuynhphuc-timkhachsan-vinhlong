/* app.js */
'use strict';

/* Đồng bộ danh sách khu vực theo tỉnh, vẫn giữ nguyên lựa chọn dùng được khi không có JavaScript */
document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('[data-district-province]').forEach(function (provinceSelect) {
    const form = provinceSelect.form;
    const districtSelect = form ? form.querySelector('[data-district-select]') : null;
    if (!districtSelect) return;

    const allDistrictOptions = Array.from(districtSelect.options).filter(function (option) {
      return option.value !== '';
    });
    const placeholderOption = Array.from(districtSelect.options).find(function (option) {
      return option.value === '';
    });

    function updateDistricts(resetSelection) {
      const provinceId = provinceSelect.value;
      const selectedDistrictId = resetSelection ? '' : districtSelect.value;
      const availableOptions = allDistrictOptions.filter(function (option) {
        return !provinceId || option.dataset.provinceId === provinceId;
      });
      const selectedDistrictAvailable = availableOptions.some(function (option) {
        return option.value === selectedDistrictId;
      });
      const fragment = document.createDocumentFragment();

      // Thay hẳn danh sách tùy chọn để giao diện chọn gốc không phụ thuộc hỗ trợ thuộc tính hidden.
      if (placeholderOption) fragment.appendChild(placeholderOption);
      availableOptions.forEach(function (option) {
        fragment.appendChild(option);
      });
      districtSelect.replaceChildren(fragment);
      districtSelect.value = selectedDistrictAvailable ? selectedDistrictId : '';
    }

    updateDistricts(false);
    provinceSelect.addEventListener('change', function () {
      updateDistricts(true);
    });
  });
});

/* Star picker đánh giá */
document.addEventListener('DOMContentLoaded', function () {
  const stars = document.querySelectorAll('.star-pick');
  const input = document.getElementById('diem-input');
  if (!stars.length || !input) return;
  stars.forEach(function (s) {
    s.addEventListener('mouseenter', function () { highlight(this); });
    s.addEventListener('mouseleave', function () { highlight(null); restoreActive(input.value); });
    s.addEventListener('click', function () { input.value = this.dataset.v; restoreActive(this.dataset.v); });
    s.addEventListener('keydown', function (event) {
      if (event.key !== 'ArrowLeft' && event.key !== 'ArrowRight' && event.key !== 'Home' && event.key !== 'End') return;
      event.preventDefault();
      const index = Array.from(stars).indexOf(this);
      const next = event.key === 'Home' ? 0 : event.key === 'End' ? stars.length - 1 : (index + (event.key === 'ArrowRight' ? 1 : -1) + stars.length) % stars.length;
      stars[next].focus();
      input.value = stars[next].dataset.v;
      restoreActive(input.value);
    });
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
      s.setAttribute('aria-checked', +s.dataset.v === +v ? 'true' : 'false');
    });
  }
  restoreActive(5);
});
