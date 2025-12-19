// Theme toggle
const themeToggle = document.getElementById('themeToggle');
themeToggle?.addEventListener('click', () => {
  const isDark = document.body.classList.contains('theme-dark');
  document.body.classList.toggle('theme-dark', !isDark);
  document.body.classList.toggle('theme-light', isDark);
  localStorage.setItem('theme', isDark ? 'light' : 'dark');
});

// Persist theme
(() => {
  const stored = localStorage.getItem('theme');
  if (stored === 'light') {
    document.body.classList.remove('theme-dark');
    document.body.classList.add('theme-light');
  }
})();

// Mobile nav toggle
const nav = document.querySelector('.nav');
document.querySelector('.nav-toggle')?.addEventListener('click', () => {
  nav?.classList.toggle('open');
});

// Ripple effect for buttons
document.querySelectorAll('[data-ripple]').forEach(btn => {
  btn.addEventListener('click', function (e) {
    const rect = this.getBoundingClientRect();
    const ripple = document.createElement('span');
    const size = Math.max(rect.width, rect.height);
    ripple.style.width = ripple.style.height = `${size}px`;
    ripple.style.position = 'absolute';
    ripple.style.left = `${e.clientX - rect.left - size / 2}px`;
    ripple.style.top = `${e.clientY - rect.top - size / 2}px`;
    ripple.style.background = 'rgba(255,255,255,0.25)';
    ripple.style.borderRadius = '50%';
    ripple.style.pointerEvents = 'none';
    ripple.style.transform = 'scale(0)';
    ripple.style.transition = 'transform 400ms ease, opacity 500ms ease';
    ripple.className = 'ripple';
    this.style.position = 'relative';
    this.appendChild(ripple);
    requestAnimationFrame(() => {
      ripple.style.transform = 'scale(1)';
      ripple.style.opacity = '0';
    });
    setTimeout(() => ripple.remove(), 500);
  });
});

// Scroll reveal
const observer = new IntersectionObserver(entries => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.classList.add('visible');
      observer.unobserve(entry.target);
    }
  });
}, { threshold: 0.15 });

document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

// Repo filtering and search
const tabs = document.querySelectorAll('.tab');
const items = document.querySelectorAll('.repo-item');
let activeFilter = 'all';

tabs.forEach(tab => {
  tab.addEventListener('click', () => {
    tabs.forEach(t => t.classList.remove('active'));
    tab.classList.add('active');
    activeFilter = tab.dataset.filter;
    filterRepos();
  });
});

document.getElementById('repoSearch')?.addEventListener('input', filterRepos);

function filterRepos() {
  const q = (document.getElementById('repoSearch')?.value || '').toLowerCase();
  items.forEach(item => {
    const tags = item.dataset.tags;
    const name = item.querySelector('.repo-name')?.textContent?.toLowerCase() || '';
    const desc = item.querySelector('.repo-desc')?.textContent?.toLowerCase() || '';
    const matchesTag = activeFilter === 'all' || (tags && tags.includes(activeFilter));
    const matchesText = !q || name.includes(q) || desc.includes(q);
    item.style.display = matchesTag && matchesText ? '' : 'none';
  });
}
