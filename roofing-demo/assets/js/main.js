/* =====================================================
   ProRoof Nigeria — main.js
   ===================================================== */

'use strict';

// ── Navbar scroll effect ──────────────────────────────────
(function () {
  const nav = document.getElementById('siteNav');
  if (!nav) return;
  const update = () => nav.classList.toggle('scrolled', window.scrollY > 30);
  window.addEventListener('scroll', update, { passive: true });
  update();
})();

// ── Clock for top bar ─────────────────────────────────────
(function () {
  const el = document.getElementById('topClock');
  if (!el) return;
  // not needed for production; placeholder
})();

// ── Scroll reveal ─────────────────────────────────────────
(function () {
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  const els = document.querySelectorAll('.reveal');
  if (!els.length) return;
  const io = new IntersectionObserver(entries => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        e.target.classList.add('in-view');
        io.unobserve(e.target);
      }
    });
  }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });
  els.forEach(el => io.observe(el));
})();

// ── Parallax-lite on hero image ───────────────────────────
(function () {
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  const img = document.getElementById('heroImgWrap');
  if (!img) return;
  let ticking = false;
  const update = () => {
    const scrolled = window.scrollY;
    if (scrolled < window.innerHeight) {
      img.style.transform = `translateY(${scrolled * 0.06}px)`;
    }
    ticking = false;
  };
  window.addEventListener('scroll', () => {
    if (!ticking) { requestAnimationFrame(update); ticking = true; }
  }, { passive: true });
})();

// ── Before/After sliders ─────────────────────────────────
(function () {
  document.querySelectorAll('.ba-wrap').forEach(wrap => {
    const afterImg  = wrap.querySelector('.ba-img.after');
    const divider   = wrap.querySelector('.ba-divider');
    const handle    = wrap.querySelector('.ba-handle');
    if (!afterImg || !divider) return;

    let active = false;

    function setPos(pct) {
      pct = Math.max(5, Math.min(95, pct));
      const px = pct + '%';
      afterImg.style.clipPath  = `inset(0 ${100 - pct}% 0 0)`;
      divider.style.left  = px;
      if (handle) handle.style.left = px;
    }

    setPos(50);

    function getPos(e) {
      const rect = wrap.getBoundingClientRect();
      const clientX = e.touches ? e.touches[0].clientX : e.clientX;
      return ((clientX - rect.left) / rect.width) * 100;
    }

    wrap.addEventListener('mousedown',  e => { active = true; setPos(getPos(e)); });
    window.addEventListener('mouseup',  () => { active = false; });
    window.addEventListener('mousemove', e => { if (active) setPos(getPos(e)); });

    wrap.addEventListener('touchstart', e => { active = true; setPos(getPos(e)); }, { passive: true });
    window.addEventListener('touchend', () => { active = false; });
    window.addEventListener('touchmove', e => { if (active) setPos(getPos(e)); }, { passive: true });
  });
})();

// ── FAQ accordion ─────────────────────────────────────────
(function () {
  document.querySelectorAll('.faq-btn').forEach(btn => {
    btn.addEventListener('click', function () {
      const expanded = this.getAttribute('aria-expanded') === 'true';
      const body = document.getElementById(this.getAttribute('aria-controls'));
      if (!body) return;

      // Close all
      document.querySelectorAll('.faq-btn').forEach(b => {
        b.setAttribute('aria-expanded', 'false');
        const bd = document.getElementById(b.getAttribute('aria-controls'));
        if (bd) bd.style.maxHeight = '0';
      });

      // Toggle this
      if (!expanded) {
        this.setAttribute('aria-expanded', 'true');
        body.style.maxHeight = body.scrollHeight + 'px';
      }
    });
  });
})();

// ── Quote form — client-side validation + WA deeplink ────
(function () {
  const form = document.getElementById('quoteForm');
  if (!form) return;

  function validate() {
    let ok = true;
    ['q_name','q_phone','q_location','q_job','q_rooftype','q_urgency'].forEach(id => {
      const el = document.getElementById(id);
      const err = document.getElementById(id + '_err');
      if (!el) return;
      const val = el.value.trim();
      if (!val) {
        el.classList.add('error');
        if (err) err.classList.add('visible');
        ok = false;
      } else {
        el.classList.remove('error');
        if (err) err.classList.remove('visible');
      }
    });
    // phone basic check
    const ph = document.getElementById('q_phone');
    if (ph && ph.value.trim() && !/^[\d\s+\-()]{7,}$/.test(ph.value.trim())) {
      ph.classList.add('error');
      const err = document.getElementById('q_phone_err');
      if (err) { err.textContent = 'Enter a valid phone number.'; err.classList.add('visible'); }
      ok = false;
    }
    return ok;
  }

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    if (!validate()) return;

    const data = {
      name:      document.getElementById('q_name')?.value.trim()     || '',
      phone:     document.getElementById('q_phone')?.value.trim()    || '',
      location:  document.getElementById('q_location')?.value.trim() || '',
      job_type:  document.getElementById('q_job')?.value.trim()      || '',
      roof_type: document.getElementById('q_rooftype')?.value.trim() || '',
      urgency:   document.getElementById('q_urgency')?.value.trim()  || '',
      notes:     document.getElementById('q_notes')?.value.trim()    || '',
    };

    // POST to handler
    const fd = new FormData(form);

    fetch(form.action, {
      method: 'POST',
      body: fd,
    })
    .then(r => r.json())
    .then(res => {
      if (res.ok) {
        showSuccess(data, res.wa_link || '');
      } else {
        showSuccess(data, ''); // still show success to user
      }
    })
    .catch(() => showSuccess(data, '')); // graceful degradation
  });

  function buildWaLink(data) {
    const WA_NUM = document.getElementById('waNumber')?.value || '';
    const msg =
      "Hi ProRoof, I'd like a roofing quote.\n" +
      `Name: ${data.name}\nPhone: ${data.phone}\nLocation: ${data.location}\n` +
      `Job: ${data.job_type}\nRoof type: ${data.roof_type}\nUrgency: ${data.urgency}\n` +
      `Notes: ${data.notes || 'None'}`;
    return `https://wa.me/${WA_NUM}?text=${encodeURIComponent(msg)}`;
  }

  function showSuccess(data, serverWaLink) {
    form.style.display = 'none';
    const box = document.getElementById('formSuccess');
    if (!box) return;
    box.classList.add('visible');
    const waBtn = document.getElementById('successWaBtn');
    if (waBtn) {
      waBtn.href = serverWaLink || buildWaLink(data);
    }
    box.scrollIntoView({ behavior: 'smooth', block: 'center' });
  }
})();

// ── Mobile nav close on link click ───────────────────────
(function () {
  const toggler = document.querySelector('.navbar-toggler');
  const collapse = document.getElementById('navCollapse');
  if (!toggler || !collapse) return;
  collapse.querySelectorAll('a[href]').forEach(a => {
    a.addEventListener('click', () => {
      if (window.innerWidth < 992) {
        const bsCollapse = bootstrap.Collapse.getInstance(collapse);
        if (bsCollapse) bsCollapse.hide();
      }
    });
  });
})();
