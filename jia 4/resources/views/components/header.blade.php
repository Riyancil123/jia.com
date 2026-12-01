@if (($settings['promo_active'] ?? '1') === '1' && !empty($settings['topbar_text']))
<!-- Promo Topbar Strip -->
<div class="site-promo-topbar" style="background: var(--color-accent, #FEA619); color: var(--color-primary, #370052); font-size: 0.75rem; font-weight: 700; padding: 6px 16px; text-align: center; border-bottom: 1px solid var(--color-accent-border, #FDE68A);">
  <div class="container" style="display: flex; align-items: center; justify-content: center; gap: 8px; flex-wrap: wrap;">
    <span style="background: var(--color-primary, #370052); color: #fff; padding: 2px 8px; border-radius: 9999px; font-size: 0.68rem; font-weight: 800; text-transform: uppercase;">{{ $settings['topbar_badge'] ?? 'PROMO' }}</span>
    <span>{{ $settings['topbar_text'] }}</span>
  </div>
</div>
@endif

<!-- Site Header (Exact Match with Reference Benchmark, Clean & Professional) -->
<header class="site-header" id="header-utama">
  <div class="container navbar">
    <!-- Brand Logo (Official jialearning.com 154x60) -->
    <a href="javascript:void(0)" onclick="switchView('beranda')" class="brand-logo" id="headerLogo" aria-label="JIA Learning Beranda">
      <img src="{{ asset('images/jia_logo.png') }}" alt="JIA Learning" width="154" height="60" class="brand-logo-img">
    </a>

    <!-- Floating Nav Pills (KitaLulus-style Portal Navigation) -->
    <nav class="nav-pill-container" aria-label="Main Navigation">
      <button type="button" onclick="switchView('beranda')" class="nav-link active" id="nav-btn-beranda">Beranda</button>
      <button type="button" onclick="switchView('paket-bimbingan')" class="nav-link" id="nav-btn-program">Program</button>
      <button type="button" onclick="switchView('adaptive-test')" class="nav-link" id="nav-btn-misi">Misi &amp; TryOut</button>
      <button type="button" onclick="switchView('pahami-jia')" class="nav-link" id="nav-btn-mentor">Mentor</button>
      <button type="button" onclick="switchView('testimoni')" class="nav-link" id="nav-btn-testimoni">Testimoni</button>
      <button type="button" onclick="switchView('panduan-simulasi-faq')" class="nav-link" id="nav-btn-faq">FAQ</button>
    </nav>

    <!-- Right Actions -->
    <div class="header-actions">
      <a href="https://jialearning.app/" target="_blank" rel="noopener noreferrer" class="btn btn-header-cta" id="ctaHeaderBtn">
        Daftar Sekarang &rsaquo;
      </a>
      <button type="button" class="theme-toggle-btn" id="themeToggleBtn" aria-label="Ganti Tema Gelap atau Terang" title="Ganti Tema Gelap / Terang">
        <svg class="icon-moon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
        </svg>
        <svg class="icon-sun" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="12" cy="12" r="5"></circle>
          <line x1="12" y1="1" x2="12" y2="3"></line>
          <line x1="12" y1="21" x2="12" y2="23"></line>
          <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line>
          <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line>
          <line x1="1" y1="12" x2="3" y2="12"></line>
          <line x1="21" y1="12" x2="23" y2="12"></line>
          <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line>
          <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>
        </svg>
      </button>
      <button type="button" class="mobile-toggle" id="mobileMenuToggle" aria-label="Buka Menu Navigasi">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
          <line x1="3" y1="6" x2="21" y2="6"></line>
          <line x1="3" y1="12" x2="21" y2="12"></line>
          <line x1="3" y1="18" x2="21" y2="18"></line>
        </svg>
      </button>
    </div>
  </div>

  <!-- Mobile Drawer Menu -->
  <div class="mobile-menu-drawer" id="mobileDrawer">
    <a href="javascript:void(0)" onclick="switchView('beranda'); toggleMobileMenu(false);" class="mobile-nav-link active" id="mobile-nav-beranda">Beranda</a>
    <a href="javascript:void(0)" onclick="switchView('paket-bimbingan'); toggleMobileMenu(false);" class="mobile-nav-link" id="mobile-nav-program">Program &amp; Liveclass</a>
    <a href="javascript:void(0)" onclick="switchView('adaptive-test'); toggleMobileMenu(false);" class="mobile-nav-link" id="mobile-nav-misi">Misi Seru &amp; TryOut</a>
    <a href="javascript:void(0)" onclick="switchView('pahami-jia'); toggleMobileMenu(false);" class="mobile-nav-link" id="mobile-nav-mentor">Mentor Juara</a>
    <a href="javascript:void(0)" onclick="switchView('testimoni'); toggleMobileMenu(false);" class="mobile-nav-link" id="mobile-nav-testimoni">Testimoni Siswa & Orang Tua</a>
    <a href="javascript:void(0)" onclick="switchView('panduan-simulasi-faq'); toggleMobileMenu(false);" class="mobile-nav-link" id="mobile-nav-faq">FAQ & Pusat Bantuan</a>
    <a href="https://jialearning.app/" target="_blank" rel="noopener noreferrer" class="btn btn-primary" style="margin-top: 10px;">Daftar Sekarang &rsaquo;</a>
  </div>
</header>
