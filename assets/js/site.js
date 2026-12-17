(() => {
  const $ = (s, root = document) => root.querySelector(s);
  const $$ = (s, root = document) => [...root.querySelectorAll(s)];
  const reduceMotion = matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* header shadow */
  const header = $('#siteHeader');
  const onScroll = () => header && header.classList.toggle('scrolled', scrollY > 8);
  addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  /* dropdown menus */
  const menus = $$('.has-menu');
  const closeMenus = except => menus.forEach(item => {
    if (item === except) return;
    item.classList.remove('open');
    $('.nav-link', item).setAttribute('aria-expanded', 'false');
  });
  menus.forEach(item => {
    const button = $('.nav-link', item);
    button.addEventListener('click', () => {
      const open = !item.classList.contains('open');
      closeMenus(item);
      item.classList.toggle('open', open);
      button.setAttribute('aria-expanded', String(open));
    });
  });
  document.addEventListener('click', e => { if (!e.target.closest('.has-menu')) closeMenus(); });

  /* mobile menu with focus trap */
  const toggle = $('#menuToggle'), nav = $('#mainNav');
  const setMenu = open => {
    document.body.classList.toggle('menu-open', open);
    toggle.setAttribute('aria-expanded', String(open));
    toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
    if (open) $('a,button', nav).focus(); else closeMenus();
  };
  if (toggle && nav) {
    toggle.addEventListener('click', () => setMenu(!document.body.classList.contains('menu-open')));
    nav.addEventListener('click', e => { if (e.target.closest('a')) setMenu(false); });
    document.addEventListener('keydown', e => {
      if (e.key === 'Escape') {
        if (document.body.classList.contains('menu-open')) { setMenu(false); toggle.focus(); }
        closeMenus();
      }
      if (e.key === 'Tab' && document.body.classList.contains('menu-open')) {
        const items = [toggle, ...$$('a,button', nav)].filter(el => el.offsetParent !== null);
        const first = items[0], last = items[items.length - 1];
        if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
        else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
      }
    });
  }

  /* reveal on scroll; never leaves content hidden */
  const revealAll = () => $$('.reveal').forEach(el => el.classList.add('in'));
  if (reduceMotion || !('IntersectionObserver' in window)) revealAll();
  else {
    const io = new IntersectionObserver(entries => entries.forEach(entry => {
      if (entry.isIntersecting) { entry.target.classList.add('in'); io.unobserve(entry.target); }
    }), { rootMargin: '0px 0px -8% 0px' });
    $$('.reveal').forEach(el => io.observe(el));
    addEventListener('hashchange', revealAll);
    document.addEventListener('click', e => { if (e.target.closest('a[href*="#"]')) revealAll(); });
    if (location.hash) revealAll();
  }

  /* lightbox for gallery and certificates */
  const box = $('#lightbox'), boxImg = $('#lightboxImage'), boxCap = $('#lightboxCaption');
  if (box && typeof box.showModal === 'function') {
    $$('[data-lightbox]').forEach(trigger => trigger.addEventListener('click', () => {
      boxImg.src = trigger.dataset.lightbox;
      boxImg.alt = trigger.dataset.caption || '';
      boxCap.textContent = trigger.dataset.caption || '';
      box.showModal();
    }));
    $('#lightboxClose').addEventListener('click', () => box.close());
    box.addEventListener('click', e => { if (e.target === box) box.close(); });
  }

  /* RFQ form */
  const form = $('#rfqForm');
  if (form) {
    const status = $('#formStatus'), fileInput = $('#drawing'), fileLabel = $('#drawingName'), zone = $('.dropzone', form);
    const maxBytes = 10 * 1024 * 1024;
    const allowed = /\.(pdf|dwg|dxf|step|stp|igs|iges|jpg|jpeg|png|zip)$/i;
    const showError = (field, message) => {
      const error = $('#' + field.id + 'Error');
      field.setAttribute('aria-invalid', message ? 'true' : 'false');
      if (error) error.textContent = message;
    };
    $$('input,select,textarea', form).forEach(field => field.addEventListener('input', () => showError(field, '')));
    if (fileInput) {
      fileInput.addEventListener('change', () => {
        const file = fileInput.files[0];
        fileLabel.textContent = file ? file.name + ' (' + Math.max(1, Math.round(file.size / 1024)) + ' KB)' : '';
        showError(fileInput, '');
      });
      ['dragenter', 'dragover'].forEach(t => zone.addEventListener(t, () => zone.classList.add('drag')));
      ['dragleave', 'drop'].forEach(t => zone.addEventListener(t, () => zone.classList.remove('drag')));
    }
    form.addEventListener('submit', async e => {
      e.preventDefault();
      status.hidden = true;
      let firstInvalid = null;
      const check = (field, ok, message) => { if (!ok) { showError(field, message); firstInvalid = firstInvalid || field; } };
      const name = $('#name'), email = $('#email'), phone = $('#phone'), details = $('#details');
      check(name, name.value.trim().length > 1, 'Enter your name.');
      check(email, /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim()), 'Enter a valid email address.');
      check(phone, phone.value.replace(/\D/g, '').length >= 8, 'Enter a phone number with at least 8 digits.');
      check(details, details.value.trim().length >= 10, 'Tell us a little about the part or project.');
      const file = fileInput && fileInput.files[0];
      if (file && file.size > maxBytes) check(fileInput, false, 'Drawings must be 10 MB or smaller.');
      else if (file && !allowed.test(file.name)) check(fileInput, false, 'Upload a PDF, DWG, DXF, STEP, IGES, image or ZIP file.');
      if (firstInvalid) { firstInvalid.focus(); return; }

      const button = $('button[type=submit]', form);
      button.disabled = true; button.textContent = 'Sending…';
      try {
        const response = await fetch(form.action, { method: 'POST', body: new FormData(form), headers: { Accept: 'application/json' } });
        const data = await response.json().catch(() => ({}));
        if (!response.ok) throw new Error(data.error || 'send-failed');
        form.reset(); if (fileLabel) fileLabel.textContent = '';
        status.className = 'form-status ok';
        status.textContent = data.message || 'Thanks, your enquiry has been sent. Our team will contact you shortly.';
      } catch (error) {
        const email = form.dataset.email, phone = form.dataset.phone;
        status.className = 'form-status err';
        status.textContent = (error.message && error.message !== 'send-failed' && !/fetch|JSON|Unexpected/i.test(error.message))
          ? error.message
          : 'We couldn’t send your enquiry from this page. Email ' + email + ' or call ' + phone + ' and we’ll help right away.';
      } finally {
        status.hidden = false; status.focus();
        button.disabled = false; button.textContent = 'Send request for quote';
      }
    });
  }

  /* hero 3D: desktop only, after load, skipped for reduced motion */
  const heroCanvas = $('#hero3d');
  if (heroCanvas && !reduceMotion && matchMedia('(min-width: 901px)').matches) {
    const start = () => {
      const three = document.createElement('script');
      three.src = 'https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js';
      three.onload = () => { const s = document.createElement('script'); s.src = 'assets/js/hero3d.js'; document.body.append(s); };
      document.body.append(three);
    };
    if (document.readyState === 'complete') setTimeout(start, 300); else addEventListener('load', () => setTimeout(start, 300));
  }
})();
