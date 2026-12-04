'use strict';

const stayChat = document.querySelector('[data-stay-chat]');

if (stayChat) {
  const launch = stayChat.querySelector('.stay-chat__launch');
  const panel = stayChat.querySelector('.stay-chat__panel');
  const close = stayChat.querySelector('.stay-chat__close');
  const reset = stayChat.querySelector('.stay-chat__reset');
  const mode = stayChat.querySelector('.stay-chat__mode');
  const log = stayChat.querySelector('.stay-chat__log');
  const prompts = stayChat.querySelector('.stay-chat__prompts');
  const form = stayChat.querySelector('.stay-chat__form');
  const input = form.elements.message;
  const sendButton = form.querySelector('[type="submit"]');
  let busy = false;

  function setOpen(open) {
    panel.hidden = !open;
    launch.hidden = open;
    launch.setAttribute('aria-expanded', String(open));
    (open ? (busy ? close : input) : launch).focus();
    if (open) log.scrollTop = log.scrollHeight;
  }

  function appendMessage(text, visitor = false) {
    const message = document.createElement('p');
    message.className = 'stay-chat__message' + (visitor ? ' stay-chat__message--visitor' : '');
    message.textContent = text;
    log.append(message);
    log.scrollTop = log.scrollHeight;
    return message;
  }

  function localLink(text, address) {
    if (typeof address !== 'string' || !address.startsWith('/')) return null;
    const url = new URL(address, window.location.origin);
    if (url.origin !== window.location.origin) return null;
    const link = document.createElement('a');
    link.href = url.href;
    link.textContent = text;
    return link;
  }

  function appendReply(reply) {
    const modeLabels = { ai: 'Trợ lý AI', lookup: 'Tra cứu dự phòng', local: 'Tra cứu tự động' };
    if (Object.hasOwn(modeLabels, reply.mode)) mode.textContent = modeLabels[reply.mode];
    appendMessage(reply.message);
    const number = new Intl.NumberFormat('vi-VN', { maximumFractionDigits: 1 });
    if (reply.hotels?.length) {
      const list = document.createElement('ul');
      list.className = 'stay-chat__results';
      reply.hotels.forEach(function (hotel) {
        const link = localLink(hotel.name, hotel.url);
        if (!link) return;
        const item = document.createElement('li');
        item.className = 'stay-chat__result';
        const meta = document.createElement('small');
        meta.textContent = [
          hotel.area,
          hotel.price && 'Từ ' + hotel.price + ' (tham khảo)',
          hotel.rating != null && number.format(hotel.rating) + '/5 Google',
          hotel.distance != null && number.format(hotel.distance) + ' km đường chim bay',
        ].filter(Boolean).join(' · ');
        item.append(link, meta);
        list.append(item);
      });
      log.append(list);
    }
    (reply.links || []).forEach(function (item) {
      const link = localLink(item.label, item.url);
      if (!link) return;
      link.className = 'stay-chat__link';
      log.append(link);
    });
    log.scrollTop = log.scrollHeight;
  }

  async function ask(message, clear = false) {
    if (busy || (!clear && !message)) return;
    busy = true;
    sendButton.disabled = reset.disabled = true;
    if (!clear) {
      appendMessage(message, true);
      input.value = '';
    }
    const waiting = appendMessage('Đang tra cứu…');
    const body = new URLSearchParams({
      _csrf: stayChat.dataset.csrf,
      hotel_id: stayChat.dataset.hotelId,
      action: clear ? 'reset' : 'ask',
      message,
    });
    const abort = new AbortController();
    const timeout = window.setTimeout(() => abort.abort(), 22000);
    try {
      const response = await fetch(stayChat.dataset.url, { method: 'POST', body, signal: abort.signal });
      const reply = await response.json();
      waiting.remove();
      if (clear && response.ok) log.replaceChildren();
      appendReply(reply);
    } catch {
      waiting.remove();
      appendMessage('Chưa kết nối được với cửa sổ tư vấn. Bạn thử lại sau nhé.');
      if (!clear && !input.value) input.value = message;
    } finally {
      window.clearTimeout(timeout);
      busy = false;
      sendButton.disabled = reset.disabled = false;
    }
  }

  launch.addEventListener('click', () => setOpen(true));
  close.addEventListener('click', () => setOpen(false));
  reset.addEventListener('click', () => { ask('', true); input.focus(); });
  panel.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') setOpen(false);
  });
  prompts.querySelectorAll('button').forEach(function (button) {
    button.addEventListener('click', () => { ask(button.textContent.trim()); input.focus(); });
  });
  form.addEventListener('submit', function (event) {
    event.preventDefault();
    ask(input.value.trim());
    input.focus();
  });
  stayChat.hidden = false;
}
