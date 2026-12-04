'use strict';

(() => {
  const appName = document.currentScript.dataset.appName;
  const switcher = '.destination-explorer__switcher a';
  const layers = '.destination-explorer__toolbar a';
  const cards = '.place-card__photo, .place-card h3 a';
  let pending;

  document.addEventListener('click', async event => {
    const loadMap = event.target.closest('.destination-explorer__load-map');
    if (loadMap && !event.defaultPrevented && event.button === 0 &&
        !event.ctrlKey && !event.metaKey && !event.shiftKey && !event.altKey) {
      const container = loadMap.closest('.destination-explorer__map');
      const source = container?.querySelector('template')?.content.querySelector('iframe');
      if (!source) return;
      event.preventDefault();
      const frame = source.cloneNode(true);
      frame.removeAttribute('loading');
      container.replaceChildren(frame);
      frame.focus();
      return;
    }

    const link = event.target.closest(`${switcher}, ${layers}, ${cards}`);
    if (!link || event.defaultPrevented || event.button !== 0 || event.ctrlKey ||
        event.metaKey || event.shiftKey || event.altKey) return;

    const map = document.querySelector('.destination-explorer');
    const disclaimer = document.querySelector('.destination-map-disclaimer');
    const stays = document.querySelector('.explore-stays');
    if (!map || !disclaimer || !stays) return;
    event.preventDefault();
    pending?.abort();
    const request = new AbortController();
    pending = request;
    const timeout = setTimeout(() => request.abort('timeout'), 10000);
    const url = new URL(link.href);
    const fragmentUrl = new URL(url);
    fragmentUrl.searchParams.set('fragment', 'destination');
    map.setAttribute('aria-busy', 'true');
    const status = document.createElement('p');
    status.className = 'destination-load-status';
    status.setAttribute('role', 'status');
    status.textContent = 'Đang tải ' + link.textContent.trim() + '…';
    map.querySelector('.destination-load-status')?.remove();
    map.prepend(status);
    document.querySelector('.destination-load-error')?.remove();
    try {
      const response = await fetch(fragmentUrl, {signal: request.signal});
      if (!response.ok) throw new Error('Destination unavailable');
      const template = document.createElement('template');
      template.innerHTML = await response.text();
      const nextMap = template.content.querySelector('.destination-explorer');
      const nextDisclaimer = template.content.querySelector('.destination-map-disclaimer');
      const nextStays = template.content.querySelector('.explore-stays');
      if (!nextMap || !nextDisclaimer || !nextStays) throw new Error('Incomplete destination');
      if (request.signal.aborted) return;

      const restoreFocus = document.activeElement === link;
      map.replaceWith(nextMap);
      disclaimer.replaceWith(nextDisclaimer);
      stays.replaceWith(nextStays);
      if (!nextStays.closest('#stays')) {
        history.replaceState(history.state, '', url);
        document.title = 'Khám phá ' + nextMap.dataset.destinationName + ' – ' + appName;
      }
      if (link.matches(cards)) nextMap.scrollIntoView({block: 'center'});
      if (restoreFocus) {
        const controls = link.matches(layers) ? layers : switcher;
        nextMap.querySelector(controls + '.is-active')?.focus({preventScroll: true});
      }
    } catch (error) {
      if (request.signal.aborted && request.signal.reason !== 'timeout') return;
      window.location.assign(url.href);
    } finally {
      clearTimeout(timeout);
      status.remove();
      if (pending === request) map.removeAttribute('aria-busy');
    }
  });
})();
