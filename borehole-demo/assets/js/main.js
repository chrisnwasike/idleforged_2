'use strict';

// ── Navbar scroll ──────────────────────────────────────────
(function () {
  const nav = document.getElementById('siteNav');
  if (!nav) return;
  const update = () => nav.classList.toggle('scrolled', window.scrollY > 28);
  window.addEventListener('scroll', update, { passive: true });
  update();
})();

// ── Scroll reveal ──────────────────────────────────────────
(function () {
  if (!SITE_CFG.scrollReveal) return;
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  const els = document.querySelectorAll('.reveal');
  if (!els.length) return;
  const io = new IntersectionObserver(entries => {
    entries.forEach(e => {
      if (e.isIntersecting) { e.target.classList.add('in-view'); io.unobserve(e.target); }
    });
  }, { threshold: 0.1, rootMargin: '0px 0px -36px 0px' });
  els.forEach(el => io.observe(el));
})();

// ── FAQ accordion ──────────────────────────────────────────
(function () {
  document.querySelectorAll('.faq-btn').forEach(btn => {
    btn.addEventListener('click', function () {
      const expanded = this.getAttribute('aria-expanded') === 'true';
      document.querySelectorAll('.faq-btn').forEach(b => {
        b.setAttribute('aria-expanded', 'false');
        const bd = document.getElementById(b.getAttribute('aria-controls'));
        if (bd) bd.style.maxHeight = '0';
      });
      if (!expanded) {
        this.setAttribute('aria-expanded', 'true');
        const body = document.getElementById(this.getAttribute('aria-controls'));
        if (body) body.style.maxHeight = body.scrollHeight + 'px';
      }
    });
  });
})();

// ── Gallery lightbox ───────────────────────────────────────
(function () {
  const modal = document.getElementById('galleryModal');
  if (!modal) return;
  const img = document.getElementById('lightboxImg');
  const cap = document.getElementById('lightboxCaption');
  document.querySelectorAll('.gallery-item[data-src]').forEach(item => {
    item.addEventListener('click', () => {
      if (img) img.src = item.dataset.src;
      if (cap) cap.textContent = item.dataset.caption || '';
      const bsModal = new bootstrap.Modal(modal);
      bsModal.show();
    });
    item.addEventListener('keydown', e => {
      if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); item.click(); }
    });
  });
})();

// ── Quote form ─────────────────────────────────────────────
(function () {
  const form = document.getElementById('quoteForm');
  if (!form) return;

  function getChecked(name) {
    const vals = [];
    document.querySelectorAll(`input[name="${name}"]:checked`).forEach(el => vals.push(el.value));
    return vals.join(', ') || 'None';
  }

  function validate() {
    let ok = true;
    ['q_name', 'q_phone', 'q_location', 'q_prop_type', 'q_purpose', 'q_water_status', 'q_timeline'].forEach(id => {
      const el = document.getElementById(id);
      const err = document.getElementById(id + '_err');
      if (!el) return;
      if (!el.value.trim()) {
        el.classList.add('error');
        if (err) err.classList.add('show');
        ok = false;
      } else {
        el.classList.remove('error');
        if (err) err.classList.remove('show');
      }
    });
    const ph = document.getElementById('q_phone');
    if (ph && ph.value.trim() && !/^[\d\s+\-()\+]{7,}$/.test(ph.value.trim())) {
      ph.classList.add('error');
      const e = document.getElementById('q_phone_err');
      if (e) { e.textContent = 'Enter a valid phone number.'; e.classList.add('show'); }
      ok = false;
    }
    return ok;
  }

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    if (!validate()) return;

    const data = {
      name:         document.getElementById('q_name')?.value.trim()         || '',
      phone:        document.getElementById('q_phone')?.value.trim()        || '',
      location:     document.getElementById('q_location')?.value.trim()     || '',
      prop_type:    document.getElementById('q_prop_type')?.value.trim()    || '',
      purpose:      document.getElementById('q_purpose')?.value.trim()      || '',
      water_status: document.getElementById('q_water_status')?.value.trim() || '',
      access:       document.getElementById('q_access')?.value.trim()       || '',
      extras:       getChecked('q_extras'),
      timeline:     document.getElementById('q_timeline')?.value.trim()     || '',
      survey_date:  document.getElementById('q_survey_date')?.value.trim()  || 'Not specified',
      notes:        document.getElementById('q_notes')?.value.trim()        || '',
    };

    fetch(form.action, { method: 'POST', body: new FormData(form) })
      .then(r => r.json())
      .then(res => showSuccess(data, res.wa_link || buildWaLocal(data)))
      .catch(() => showSuccess(data, buildWaLocal(data)));
  });

  function buildWaLocal(d) {
    const msg =
      'Hi ' + (SITE_CFG.bizName || 'DeepWell Drillers') + ", I'd like a borehole quote.\n" +
      'Name: ' + d.name + '\nPhone: ' + d.phone + '\nLocation: ' + d.location + '\n' +
      'Property: ' + d.prop_type + '\nPurpose: ' + d.purpose + '\n' +
      'Current water: ' + d.water_status + '\nRig access: ' + d.access + '\n' +
      'Also need: ' + d.extras + '\nTimeline: ' + d.timeline + '\n' +
      'Survey date: ' + d.survey_date + '\nNotes: ' + (d.notes || 'None');
    return 'https://wa.me/' + SITE_CFG.waNumber + '?text=' + encodeURIComponent(msg);
  }

  function showSuccess(data, waLink) {
    form.style.display = 'none';
    const box = document.getElementById('formSuccess');
    if (!box) return;
    box.classList.add('visible');
    const waBtn = document.getElementById('successWaBtn');
    if (waBtn) waBtn.href = waLink;
    box.scrollIntoView({ behavior: 'smooth', block: 'center' });
  }
})();

// ── Mobile nav close on link click ────────────────────────
(function () {
  const collapse = document.getElementById('navCollapse');
  if (!collapse) return;
  collapse.querySelectorAll('a[href]').forEach(a => {
    a.addEventListener('click', () => {
      if (window.innerWidth < 992) {
        const inst = bootstrap.Collapse.getInstance(collapse);
        if (inst) inst.hide();
      }
    });
  });
})();
