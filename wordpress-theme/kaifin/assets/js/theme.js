const initKaifinTheme = () => {
  const toggle = document.querySelector('.mobile-menu-toggle');
  const menu = document.querySelector('.mobile-menu');
  if (toggle && menu) {
    const closeButton = menu.querySelector('.mobile-menu__close');
    const setMenuState = (isOpen, restoreFocus = true) => {
      menu.hidden = !isOpen;
      toggle.setAttribute('aria-expanded', String(isOpen));
      document.body.classList.toggle('menu-open', isOpen);
      if (isOpen) menu.querySelector('a')?.focus();
      else if (restoreFocus) toggle.focus();
    };
    toggle.addEventListener('click', () => setMenuState(toggle.getAttribute('aria-expanded') !== 'true'));
    closeButton?.addEventListener('click', () => setMenuState(false));
    menu.querySelectorAll('a').forEach((item) => item.addEventListener('click', () => setMenuState(false, false)));
    document.addEventListener('keydown', (event) => { if (event.key === 'Escape') setMenuState(false); });
  }

  document.querySelectorAll('[data-photo-carousel]').forEach((carousel) => {
    const viewport = carousel.querySelector('[data-photo-carousel-viewport]');
    const dialog = carousel.querySelector('[data-photo-carousel-dialog]');
    const lightboxImage = carousel.querySelector('[data-photo-carousel-lightbox-image]');
    if (!viewport || !dialog || !lightboxImage) return;
    carousel.querySelectorAll('[data-photo-carousel-direction]').forEach((button) => {
      button.addEventListener('click', () => {
        const direction = Number(button.dataset.photoCarouselDirection) || 1;
        const max = Math.max(0, viewport.scrollWidth - viewport.clientWidth);
        const atStart = viewport.scrollLeft <= 2;
        const atEnd = viewport.scrollLeft >= max - 2;
        if ((direction < 0 && atStart) || (direction > 0 && atEnd)) {
          viewport.scrollTo({ left: direction > 0 ? 0 : max, behavior: 'smooth' });
          return;
        }
        viewport.scrollBy({ left: viewport.clientWidth * .82 * direction, behavior: 'smooth' });
      });
    });
    carousel.querySelectorAll('[data-photo-carousel-open]').forEach((button) => {
      button.addEventListener('click', () => {
        lightboxImage.src = button.dataset.image || '';
        lightboxImage.alt = button.dataset.alt || '';
        if (typeof dialog.showModal === 'function') dialog.showModal();
      });
    });
    carousel.querySelector('[data-photo-carousel-close]')?.addEventListener('click', () => dialog.close());
    dialog.addEventListener('click', (event) => { if (event.target === dialog) dialog.close(); });
  });

  document.querySelectorAll('[data-banquet-menu-gallery]').forEach((gallery) => {
    const dialog = gallery.parentElement?.querySelector('[data-banquet-menu-dialog]');
    const image = dialog?.querySelector('[data-banquet-menu-image]');
    if (!dialog || !image) return;
    gallery.querySelectorAll('[data-banquet-menu-open]').forEach((link) => link.addEventListener('click', (event) => {
      event.preventDefault();
      image.src = link.dataset.image || '';
      image.alt = link.dataset.alt || '';
      if (typeof dialog.showModal === 'function') dialog.showModal();
    }));
    dialog.querySelector('[data-banquet-menu-close]')?.addEventListener('click', () => dialog.close());
    dialog.addEventListener('click', (event) => { if (event.target === dialog) dialog.close(); });
  });

  document.querySelectorAll('[data-menu-viewer]').forEach((viewer) => {
    const sources = [...viewer.querySelectorAll('[data-menu-viewer-source] a')];
    const trigger = viewer.querySelector('[data-menu-viewer-open]');
    const dialog = viewer.querySelector('[data-menu-viewer-dialog]');
    const image = dialog?.querySelector('[data-menu-viewer-image]');
    const indexLabel = dialog?.querySelector('[data-menu-viewer-index]');
    if (!sources.length || !trigger || !dialog || !image) return;
    let index = 0;
    let zoom = 1;
    const render = () => {
      const source = sources[index];
      image.src = source.dataset.image || source.href;
      image.alt = source.dataset.alt || '';
      image.style.transform = `scale(${zoom})`;
      if (indexLabel) indexLabel.textContent = `${index + 1} / ${sources.length}`;
    };
    trigger.addEventListener('click', () => { index = 0; zoom = 1; render(); dialog.showModal(); });
    dialog.querySelector('[data-menu-viewer-close]')?.addEventListener('click', () => dialog.close());
    dialog.querySelector('[data-menu-viewer-prev]')?.addEventListener('click', () => { index = (index - 1 + sources.length) % sources.length; zoom = 1; render(); });
    dialog.querySelector('[data-menu-viewer-next]')?.addEventListener('click', () => { index = (index + 1) % sources.length; zoom = 1; render(); });
    dialog.querySelectorAll('[data-menu-viewer-zoom]').forEach((button) => button.addEventListener('click', () => { zoom = Math.max(1, Math.min(3, zoom + Number(button.dataset.menuViewerZoom || 0) * .5)); render(); }));
    dialog.addEventListener('click', (event) => { if (event.target === dialog) dialog.close(); });
  });

  document.querySelectorAll('.team-carousel').forEach((carousel) => {
    if (carousel.dataset.controlsBound) return;
    carousel.dataset.controlsBound = 'true';
    const slides = [...carousel.querySelectorAll('[data-team-slide]')];
    if (!slides.length) return;
    let active = 0;
    const setActive = (index) => {
      active = (index + slides.length) % slides.length;
      slides.forEach((slide, slideIndex) => {
        slide.classList.toggle('is-active', slideIndex === active);
        slide.classList.toggle('is-previous', slideIndex === (active - 1 + slides.length) % slides.length);
        slide.classList.toggle('is-next', slideIndex === (active + 1) % slides.length);
        slide.classList.toggle('is-hidden', ![active, (active - 1 + slides.length) % slides.length, (active + 1) % slides.length].includes(slideIndex));
      });
    };
    carousel.querySelectorAll('[data-team-direction]').forEach((button) => button.addEventListener('click', () => setActive(active + Number(button.dataset.teamDirection))));
    setActive(active);
  });

  const bookingModal = document.querySelector('.restoplace-modal');
  const bookingFrame = bookingModal?.querySelector('.restoplace-modal__frame');
  const openBooking = () => {
    if (!bookingModal || !bookingFrame) return;
    if (!bookingFrame.getAttribute('src')) bookingFrame.src = bookingFrame.dataset.src || '';
    if (!bookingModal.open) bookingModal.showModal();
  };
  document.querySelectorAll('.restoplace-click-open').forEach((button) => button.addEventListener('click', openBooking));
  bookingModal?.querySelector('.restoplace-modal__close')?.addEventListener('click', () => bookingModal.close());
  bookingModal?.addEventListener('click', (event) => { if (event.target === bookingModal) bookingModal.close(); });

  const modal = document.querySelector('#loyalty-modal');
  const close = modal?.querySelector('.modal-close');
  if (modal && close) {
    const seenKey = 'kaifin-loyalty-modal-seen-v1';
    let timeout;
    let hasSeenModal = false;
    try { hasSeenModal = window.localStorage.getItem(seenKey) === '1'; } catch (_) { /* Storage can be disabled by the visitor. */ }
    const markAsSeen = () => {
      try { window.localStorage.setItem(seenKey, '1'); } catch (_) { /* Keep the modal usable without storage. */ }
    };
    if (!hasSeenModal) {
      timeout = window.setTimeout(() => {
        if (!modal.open) {
          modal.showModal();
          markAsSeen();
        }
      }, 4000);
    }
    close.addEventListener('click', () => modal.close());
    modal.addEventListener('close', () => { if (timeout) window.clearTimeout(timeout); });
  }
};

// WordPress may load this script after DOMContentLoaded (depending on the
// active optimisation plugin). Initialise in both cases so booking, galleries
// and the mobile menu never lose their event handlers.
if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', initKaifinTheme, { once: true });
} else {
  initKaifinTheme();
}

// The document-level handler also covers Gutenberg blocks inserted or refreshed
// after the initial binding pass.
document.addEventListener('click', (event) => {
  const trigger = event.target.closest('.restoplace-click-open');
  if (!trigger) return;
  event.preventDefault();
  const dialog = document.querySelector('.restoplace-modal');
  const frame = dialog?.querySelector('.restoplace-modal__frame');
  if (!dialog || !frame) return;
  if (!frame.getAttribute('src')) frame.src = frame.dataset.src || '';
  if (!dialog.open) dialog.showModal();
});
