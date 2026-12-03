<?php
declare(strict_types=1);
$title = isset($pageTitle) ? $pageTitle : 'KrishnaHound';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#080d18">
  <meta name="description" content="KrishnaHound local-first cybersecurity learning dashboard">
  <title><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="app-shell">
    <aside class="sidebar" id="sidebar">
      <a class="brand" href="#overview" aria-label="KrishnaHound home">
        <span class="brand-mark">K</span>
        <span><strong>KrishnaHound</strong><small>SECURITY LAB</small></span>
      </a>
      <nav class="nav" aria-label="Main navigation">
        <a class="nav-link active" href="#overview"><span>◈</span> Overview</a>
        <a class="nav-link" href="#device"><span>▣</span> Device info</a>
        <a class="nav-link" href="#location"><span>◎</span> Location demo</a>
        <a class="nav-link" href="#activity"><span>≋</span> Activity</a>
        <a class="nav-link" href="index_chat.html"><span>✳</span> Help assistant</a>
        <a class="nav-link" href="#privacy"><span>◇</span> Privacy</a>
      </nav>
      <div class="sidebar-bottom">
        <span class="online-dot"></span> Local demo mode
        <small>Version 1.0.0</small>
      </div>
    </aside>

    <main class="main-content">
      <header class="topbar">
        <button class="menu-button" id="menuButton" aria-label="Toggle navigation">☰</button>
        <div>
          <p class="eyebrow">CYBERSECURITY LEARNING ENVIRONMENT</p>
          <h1>Security overview</h1>
        </div>
        <div class="topbar-right"><span class="status-pill"><i></i> SYSTEM READY</span><span class="avatar">KK</span></div>
      </header>

      <section class="welcome-panel" id="overview">
        <div>
          <p class="eyebrow">WELCOME BACK</p>
          <h2>Explore your digital environment.</h2>
          <p class="muted">A privacy-first dashboard for learning browser security and device awareness.</p>
          <a class="button button-primary" href="#device">Explore device info <span>→</span></a>
        </div>
        <div class="welcome-orb" aria-hidden="true"><div class="orb-inner">KH</div></div>
      </section>

      <section class="section-block">
        <div class="section-heading"><div><p class="eyebrow">AT A GLANCE</p><h2>Dashboard metrics</h2></div><span class="muted small" id="currentTime">Loading time…</span></div>
        <div class="metric-grid">
          <article class="metric-card"><span class="metric-icon cyan">▣</span><p class="muted">Browser</p><h3 id="browserCard">Detecting…</h3><small>Detected locally</small></article>
          <article class="metric-card"><span class="metric-icon purple">⌘</span><p class="muted">Platform</p><h3 id="platformCard">Detecting…</h3><small>Browser-reported value</small></article>
          <article class="metric-card"><span class="metric-icon green">◷</span><p class="muted">Local time zone</p><h3 id="timezoneCard">Detecting…</h3><small>From your browser</small></article>
          <article class="metric-card"><span class="metric-icon amber">◇</span><p class="muted">Privacy mode</p><h3>Local only</h3><small>No telemetry enabled</small></article>
        </div>
      </section>

      <section class="section-block" id="device">
        <div class="section-heading"><div><p class="eyebrow">CLIENT-SIDE DETAILS</p><h2>Device information</h2></div><span class="tag">BROWSER ONLY</span></div>
        <div class="content-card info-grid">
          <div><span class="field-label">User agent</span><p id="userAgent">Not available</p></div>
          <div><span class="field-label">Platform</span><p id="platformInfo">Not available</p></div>
          <div><span class="field-label">Screen size</span><p id="screenInfo">Not available</p></div>
          <div><span class="field-label">Language</span><p id="languageInfo">Not available</p></div>
          <div><span class="field-label">Time zone</span><p id="timezoneInfo">Not available</p></div>
          <div><span class="field-label">Cookies enabled</span><p id="cookiesInfo">Not available</p></div>
        </div>
      </section>

      <section class="section-block" id="location">
        <div class="section-heading"><div><p class="eyebrow">OPTIONAL PERMISSION</p><h2>Location demonstration</h2></div><span class="tag tag-safe">CONSENT REQUIRED</span></div>
        <div class="content-card location-card">
          <div class="location-symbol">◎</div>
          <div class="location-copy"><h3>Your choice, your data.</h3><p class="muted">Press the button and approve your browser's permission prompt to display your coordinates on this device. Nothing is transmitted to the server.</p><p id="locationResult" class="result-text" aria-live="polite">Location has not been requested.</p></div>
          <button class="button button-primary" id="locationButton">Share my location</button>
        </div>
      </section>

      <section class="section-block" id="activity">
        <div class="section-heading"><div><p class="eyebrow">SESSION</p><h2>Activity log</h2></div><button class="button button-quiet" id="clearLog">Clear log</button></div>
        <div class="content-card"><ul class="activity-list" id="activityList"><li><span class="activity-dot"></span><span>Dashboard loaded in local demo mode.</span><time>Now</time></li></ul></div>
      </section>

      <section class="section-block" id="privacy">
        <div class="privacy-banner"><span class="privacy-icon">◇</span><div><h3>Privacy by design</h3><p class="muted">This project does not collect visitor IP addresses, send coordinates, run hidden payloads, or forward information to webhooks. Browser details stay in this page.</p></div></div>
      </section>
      <footer class="footer">KrishnaHound <span>•</span> Educational cybersecurity project <span>•</span> © 2026</footer>
    </main>
  </div>
  <script src="script.js"></script>
</body>
</html>
