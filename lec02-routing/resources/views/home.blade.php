<!DOCTYPE html>
<html lang="ur">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>DevHub — GitHub style landing</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
</head>
<body class="theme-dark">
  <!-- Background decorative blobs -->
  <div class="bg-blob blob-1"></div>
  <div class="bg-blob blob-2"></div>

  <header class="site-header">
    <div class="container header-inner">
      <a href="#" class="logo" aria-label="DevHub Home">
        <svg width="28" height="28" viewBox="0 0 24 24" aria-hidden="true">
          <path d="M12 .5l3.09 6.26 6.91 1.01-5 4.88 1.18 6.85L12 17.77l-6.18 3.23 1.18-6.85-5-4.88 6.91-1.01L12 .5z" fill="currentColor"/>
        </svg>
        <span>DevHub</span>
      </a>

      <nav class="nav">
        <button class="nav-toggle" aria-label="Toggle navigation">
          <span class="bar"></span><span class="bar"></span><span class="bar"></span>
        </button>
        <ul class="nav-links">
          <li><a href="#features">Features</a></li>
          <li><a href="#repos">Repositories</a></li>
          <li><a href="#pricing">Pricing</a></li>
          <li><a href="#contact">Contact</a></li>
        </ul>
        <div class="actions">
          <button class="btn ghost" id="themeToggle" aria-label="Toggle theme">Toggle theme</button>
          <a href="#" class="btn primary">Sign up</a>
        </div>
      </nav>
    </div>
  </header>

  <main>
    <!-- Hero -->
    <section class="hero" id="home">
      <div class="container hero-inner">
        <div class="hero-copy">
          <h1 class="headline">
            Build, collaborate, and ship faster
            <span class="accent-underline"></span>
          </h1>
          <p class="subhead">
            Ek developer-first platform jo simplicity, speed, or trust par focus karta hai.
            Minimal UI, powerful tools, aur aap ke flow ke saath.
          </p>
          <div class="hero-cta">
            <a href="#features" class="btn primary large">Get started</a>
            <a href="#repos" class="btn ghost large">Explore repos</a>
          </div>

          <div class="hero-stats">
            <div class="stat">
              <span class="value">150k+</span>
              <span class="label">Projects</span>
            </div>
            <div class="stat">
              <span class="value">2.3m</span>
              <span class="label">Commits</span>
            </div>
            <div class="stat">
              <span class="value">98%</span>
              <span class="label">Uptime</span>
            </div>
          </div>
        </div>

        <div class="hero-card reveal">
          <div class="card-header">
            <span class="dot red"></span>
            <span class="dot yellow"></span>
            <span class="dot green"></span>
          </div>
          <pre class="code-block"><code>
// quick-start.sh
git clone https://devhub.example/awesome-app
cd awesome-app
gh workflow run deploy
          </code></pre>
          <div class="card-footer">
            <button class="btn tiny ghost" data-ripple>Copy</button>
            <button class="btn tiny ghost" data-ripple>Docs</button>
          </div>
        </div>
      </div>
    </section>

    <!-- Features -->
    <section class="section" id="features">
      <div class="container">
        <h2 class="section-title">Features</h2>
        <p class="section-desc">Clear, familiar patterns inspired by GitHub with modern touches and micro-interactions.</p>
        <div class="grid features-grid">
          <article class="feature-card reveal">
            <div class="feature-icon">🔒</div>
            <h3>Secure by design</h3>
            <p>Secrets scanning, branch protections, aur role-based access ke saath peace of mind.</p>
            <a href="#" class="link">Learn more →</a>
          </article>

          <article class="feature-card reveal">
            <div class="feature-icon">⚡</div>
            <h3>Blazing performance</h3>
            <p>CDN-backed assets, incremental builds, aur smart caching for instant feedback.</p>
            <a href="#" class="link">Learn more →</a>
          </article>

          <article class="feature-card reveal">
            <div class="feature-icon">🤝</div>
            <h3>Collaboration</h3>
            <p>Issues, PR reviews, code owners—sab kuch ek smooth workflow mein.</p>
            <a href="#" class="link">Learn more →</a>
          </article>

          <article class="feature-card reveal">
            <div class="feature-icon">🧩</div>
            <h3>Integrations</h3>
            <p>CI/CD, chat, analytics—plug and play adapters with minimal config.</p>
            <a href="#" class="link">Learn more →</a>
          </article>
        </div>
      </div>
    </section>

    <!-- Repositories -->
    <section class="section" id="repos">
      <div class="container">
        <h2 class="section-title">Popular repositories</h2>
        <div class="repo-toolbar">
          <input type="search" id="repoSearch" placeholder="Search repositories…" aria-label="Search repositories">
          <div class="tabs" role="tablist">
            <button class="tab active" data-filter="all">All</button>
            <button class="tab" data-filter="frontend">Frontend</button>
            <button class="tab" data-filter="backend">Backend</button>
            <button class="tab" data-filter="tooling">Tooling</button>
          </div>
        </div>

        <ul class="repo-list">
          <li class="repo-item reveal" data-tags="frontend">
            <div class="repo-top">
              <a href="#" class="repo-name">devhub/ui-kit</a>
              <span class="chip">TypeScript</span>
            </div>
            <p class="repo-desc">Accessible components with GitHub-like polish and predictable APIs.</p>
            <div class="repo-meta">
              <span>★ 3,412</span>
              <span>Updated 2d ago</span>
            </div>
          </li>

          <li class="repo-item reveal" data-tags="backend">
            <div class="repo-top">
              <a href="#" class="repo-name">devhub/api-gateway</a>
              <span class="chip">Go</span>
            </div>
            <p class="repo-desc">Secure multi-tenant gateway with rate limiting and auth.</p>
            <div class="repo-meta">
              <span>★ 2,127</span>
              <span>Updated 5d ago</span>
            </div>
          </li>

          <li class="repo-item reveal" data-tags="tooling">
            <div class="repo-top">
              <a href="#" class="repo-name">devhub/gh-actions</a>
              <span class="chip">YAML</span>
            </div>
            <p class="repo-desc">Reusable workflows for testing, building, and deployment.</p>
            <div class="repo-meta">
              <span>★ 5,801</span>
              <span>Updated 1d ago</span>
            </div>
          </li>

          <li class="repo-item reveal" data-tags="frontend">
            <div class="repo-top">
              <a href="#" class="repo-name">devhub/docs</a>
              <span class="chip">Markdown</span>
            </div>
            <p class="repo-desc">Clean documentation starter powered by MDX.</p>
            <div class="repo-meta">
              <span>★ 1,043</span>
              <span>Updated 10h ago</span>
            </div>
          </li>
        </ul>
      </div>
    </section>

    <!-- Pricing -->
    <section class="section" id="pricing">
      <div class="container">
        <h2 class="section-title">Simple pricing</h2>
        <div class="pricing-grid">
          <div class="price-card reveal">
            <h3>Free</h3>
            <p class="price"><span class="currency">$</span>0</p>
            <ul class="bullet">
              <li>Public repos</li>
              <li>Issue tracking</li>
              <li>Basic CI</li>
            </ul>
            <a href="#" class="btn outline">Choose Free</a>
          </div>

          <div class="price-card highlight reveal">
            <h3>Pro</h3>
            <p class="price"><span class="currency">$</span>12<span class="unit">/mo</span></p>
            <ul class="bullet">
              <li>Private repos</li>
              <li>Advanced reviews</li>
              <li>Priority builds</li>
            </ul>
            <a href="#" class="btn primary">Choose Pro</a>
          </div>

          <div class="price-card reveal">
            <h3>Team</h3>
            <p class="price"><span class="currency">$</span>29<span class="unit">/mo</span></p>
            <ul class="bullet">
              <li>Role-based access</li>
              <li>SSO & audit logs</li>
              <li>Scaling support</li>
            </ul>
            <a href="#" class="btn outline">Choose Team</a>
          </div>
        </div>
      </div>
    </section>

    <!-- Contact -->
    <section class="section" id="contact">
      <div class="container">
        <h2 class="section-title">Get in touch</h2>
        <form class="contact-form reveal" autocomplete="on">
          <div class="form-row">
            <label for="name">Name</label>
            <input id="name" name="name" type="text" placeholder="Aap ka naam" required />
          </div>
          <div class="form-row">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" placeholder="you@example.com" required />
          </div>
          <div class="form-row">
            <label for="message">Message</label>
            <textarea id="message" name="message" rows="4" placeholder="Kya soch rahe hain?"></textarea>
          </div>
          <button class="btn primary" data-ripple type="submit">Send message</button>
        </form>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <div class="container footer-inner">
      <div class="left">
        <a href="#" class="logo">
          <svg width="24" height="24" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M12 .5l3.09 6.26 6.91 1.01-5 4.88 1.18 6.85L12 17.77l-6.18 3.23 1.18-6.85-5-4.88 6.91-1.01L12 .5z" fill="currentColor"/>
          </svg>
          <span>DevHub</span>
        </a>
        <p class="muted">© 2025 DevHub. Inspired by the spirit of GitHub.</p>
      </div>
      <ul class="footer-links">
        <li><a href="#">Terms</a></li>
        <li><a href="#">Privacy</a></li>
        <li><a href="#">Status</a></li>
      </ul>
    </div>
  </footer>

  <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>
