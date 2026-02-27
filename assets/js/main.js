/* IdleForged, main.js */

// Navbar scroll state
(function() {
  const nav = document.getElementById('mainNav');
  if (!nav) return;
  const onScroll = () => {
    nav.classList.toggle('scrolled', window.scrollY > 20);
  };
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();
})();

// IntersectionObserver reveal
(function() {
  const els = document.querySelectorAll('.reveal');
  if (!els.length) return;
  const io = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        e.target.classList.add('visible');
        io.unobserve(e.target);
      }
    });
  }, { threshold: 0.12 });
  els.forEach(el => io.observe(el));
})();

// Audit scoring
(function() {
  const auditWrap = document.getElementById('auditChecklist');
  if (!auditWrap) return;

  const scoreEl = document.getElementById('scoreNumber');
  const fillEl = document.getElementById('scoreFill');
  const bandEl = document.getElementById('scoreBand');
  const recsEl = document.getElementById('scoreRecs');

  const groups = {
    trust: { label: 'Trust signals', weight: 25, items: [] },
    mobile: { label: 'Mobile speed & clarity', weight: 25, items: [] },
    wa: { label: 'WhatsApp conversion path', weight: 30, items: [] },
    leads: { label: 'Lead capture & follow-up', weight: 20, items: [] }
  };

  // Gather all toggle buttons
  const allItems = document.querySelectorAll('[data-audit-group]');
  allItems.forEach(item => {
    const group = item.dataset.auditGroup;
    if (groups[group]) groups[group].items.push(item);
  });

  function calcScore() {
    let total = 0;
    const groupScores = {};

    Object.keys(groups).forEach(key => {
      const g = groups[key];
      const items = g.items;
      let yes = 0;
      items.forEach(item => {
        const yesBtn = item.querySelector('.toggle-btn.yes');
        if (yesBtn && yesBtn.classList.contains('active')) yes++;
      });
      const ratio = items.length ? yes / items.length : 0;
      const contribution = ratio * g.weight;
      total += contribution;
      groupScores[key] = { ratio, label: g.label, weight: g.weight };
    });

    const score = Math.round(total);
    scoreEl.textContent = score;
    fillEl.style.width = score + '%';

    let band = '';
    let bandClass = '';
    if (score <= 39) { band = 'Needs work'; bandClass = 'text-danger'; }
    else if (score <= 69) { band = 'Good base'; bandClass = 'text-warning'; }
    else { band = 'Strong foundation'; bandClass = 'text-success'; }

    bandEl.textContent = band;
    bandEl.className = 'score-band ' + bandClass;

    // Recommendations: weakest groups
    const sorted = Object.entries(groupScores).sort((a, b) => a[1].ratio - b[1].ratio);
    const recs = [
      'Strengthen your ' + sorted[0][1].label.toLowerCase() + ', it has the biggest impact on conversions.',
      'Improve your ' + sorted[1][1].label.toLowerCase() + ' to reduce drop-off before visitors contact you.',
      'Consider a full audit call to map out quick wins across all four areas.',
    ];
    recsEl.innerHTML = recs.map(r => '<li>' + r + '</li>').join('');
  }

  document.querySelectorAll('.toggle-btn').forEach(btn => {
    btn.addEventListener('click', function() {
      const pair = this.closest('.audit-toggle');
      pair.querySelectorAll('.toggle-btn').forEach(b => b.classList.remove('active'));
      this.classList.add('active');
      calcScore();
    });
  });

  calcScore();
})();

// Simple form spam (honeypot double-check client-side)
document.querySelectorAll('form[data-if-form]').forEach(form => {
  form.addEventListener('submit', function(e) {
    const hp = this.querySelector('[name="website_url_verify"]');
    if (hp && hp.value.trim() !== '') {
      e.preventDefault();
    }
  });
});
