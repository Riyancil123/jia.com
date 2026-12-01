<!-- ==================== VIEW: TESTIMONI SISWA & ORANG TUA ==================== -->
<div id="view-testimoni" class="tab-content">

  <!-- Testimoni Hero Section -->
  <section class="hero-section" style="padding-bottom: 20px;">
    <div class="hero-glow-bg"></div>
    <div class="container">
      <div class="hero-split-grid">
        <div>
          <div class="badge-soft" style="margin-bottom: 16px;">
            <span class="badge-dot"></span>
            <span>HASIL NYATA SELEKSI TKA TERAKHIR</span>
          </div>
          <h1 class="hero-title" style="margin-bottom: 16px;">
            Bukan Testimoni Template.<br>
            <span class="text-orange">Cerita Nyata</span> Siswa &amp; Orang<br>
            Tua JIA.
          </h1>
          <p class="hero-subtitle">
            Transparansi hasil dan perjalanan belajar nyata para pejuang SMA unggulan. Dari ketakutan menghadapi soal sulit hingga sukses lolos dengan pendampingan mentor berpengalaman.
          </p>
        </div>

        <!-- Proportional Verified Rating Summary Card -->
        <div class="hero-stat-aside">
          <div class="aside-card-top">
            <div class="aside-icon-box teal">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                <polyline points="22 4 12 14.01 9 11.01"></polyline>
              </svg>
            </div>
            <div>
              <div class="aside-stat-value">{{ $settings['stat_rating'] ?? '4.9 / 5.0' }}</div>
              <div class="aside-stat-label">Penilaian Siswa &amp; Wali Murid</div>
            </div>
          </div>
          <p class="aside-stat-desc">
            Berdasarkan {{ $settings['stat_students'] ?? '850+' }} ulasan terverifikasi peserta bimbingan intensif dan wali murid yang mengikuti evaluasi mingguan.
          </p>
          <div class="aside-stat-meta">
            <span><strong>+23.4</strong> Kenaikan Skor</span>
            <span><strong>{{ $settings['stat_pass_rate'] ?? '94.8%' }}</strong> Lolos Target</span>
          </div>
        </div>
      </div>

      <!-- 3 Key Impact Stats Cards -->
      <div class="impact-stats-grid">
        <div class="impact-stat-card">
          <div class="impact-tag">RATA-RATA KENAIKAN SKOR TKA</div>
          <div class="impact-val">+23.4 <span style="font-size: 1.2rem; font-weight: 700; color: var(--text-muted);">Poin</span></div>
          <p class="impact-desc">
            Kenaikan rata-rata skor tryout pertama dibanding skor hasil seleksi TKA riil siswa binaan JIA Learning.
          </p>
          <div class="sparkline-bar">
            <div class="sparkline-fill" style="width: 78%;"></div>
          </div>
        </div>

        <div class="impact-stat-card">
          <div class="impact-tag">TINGKAT KELULUSAN TARGET SMA</div>
          <div class="impact-val">{{ $settings['stat_pass_rate'] ?? '94.8%' }} <span style="font-size: 1.2rem; font-weight: 700; color: var(--color-teal);">Lulus</span></div>
          <p class="impact-desc">
            Dari total siswa yang mengikuti bimbingan intensif dan simulasi CBT lengkap JIA angkatan 2026.
          </p>
          <div class="sparkline-bar">
            <div class="sparkline-fill" style="width: 95%; background: var(--color-teal);"></div>
          </div>
        </div>

        <div class="impact-stat-card">
          <div class="impact-tag">KEPUASAN ORANG TUA SISWA</div>
          <div class="impact-val">4.9 <span style="font-size: 1.2rem; font-weight: 700; color: var(--text-muted);">/ 5.0</span></div>
          <p class="impact-desc">
            Rekomendasi dari para orang tua murid terhadap kejelasan laporan perkembangan belajar mingguan.
          </p>
          <div class="sparkline-bar">
            <div class="sparkline-fill" style="width: 98%; background: var(--color-primary);"></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Section: Testimonial Cards Grid -->
  <section class="section-pilar" style="padding-top: 40px; padding-bottom: 40px;">
    <div class="container">
      <div class="section-header-split">
        <div class="section-head-text">
          <div class="section-tag">ULASAN TERVERIFIKASI</div>
          <h2 class="section-title">Dengar Pengalaman Langsung Mereka</h2>
        </div>
      </div>

      <!-- Filter Tabs for Testimoni -->
      <div class="filter-tabs-bar" data-target-group="testi-cards">
        <button type="button" class="filter-tab active" data-filter="all">Semua Cerita</button>
        <button type="button" class="filter-tab" data-filter="siswa">Cerita Siswa</button>
        <button type="button" class="filter-tab" data-filter="ortu">Pengalaman Orang Tua</button>
      </div>

      <!-- Testimonial Grid -->
      <div class="testimonials-grid">
        @forelse ($testimonials as $testi)
          @php
            $roleLower = strtolower($testi->role ?? '');
            $tCat = (str_contains($roleLower, 'wali') || str_contains($roleLower, 'ibu') || str_contains($roleLower, 'orang tua') || str_contains($roleLower, 'ayah')) ? 'ortu' : 'siswa';
          @endphp
          <div class="testi-card" data-group="testi-cards" data-category="{{ $tCat }}">
            <div>
              <div class="testi-card-header">
                <span class="badge-pill-tag {{ $tCat === 'ortu' ? 'purple' : 'orange' }}">{{ $tCat === 'ortu' ? 'WALI MURID JIA' : 'ALUMNI BIMBINGAN JIA' }}</span>
                <span class="testi-verified-pill">Terverifikasi &bull; {{ $testi->rating ?? 5 }}.0/5</span>
              </div>
              <p class="testi-quote">
                "{{ $testi->quote }}"
              </p>
            </div>
            <div class="testi-author-row">
              <div class="testi-avatar" style="background: #FFF7EA; color: #C05600;">{{ $testi->avatar_initial ?? 'FA' }}</div>
              <div>
                <div class="testi-name">{{ $testi->name }}</div>
                <div class="testi-school">{{ $testi->role }}</div>
              </div>
            </div>
          </div>
        @empty
          <div class="testi-card" data-group="testi-cards" data-category="siswa">
            <div>
              <div class="testi-card-header">
                <span class="badge-pill-tag orange">LOLOS SMA PRADITA DIRGANTARA</span>
                <span class="testi-verified-pill">Terverifikasi &bull; 5.0/5</span>
              </div>
              <p class="testi-quote">
                "Dulu aku paling takut sama soal HOTS matematika. Rasanya rumus banyak banget tapi gak tahu kapan dipakainya. Di JIA, Kak Azzam ngajarin konsep intinya sampai paham betul, bukan hafalan!"
              </p>
            </div>
            <div class="testi-author-row">
              <div class="testi-avatar" style="background: #FFF7EA; color: #C05600;">FA</div>
              <div>
                <div class="testi-name">Fadhil Athallah</div>
                <div class="testi-school">Alumni SMPN 1 Surabaya • Lolos SMA Pradita 2026</div>
              </div>
            </div>
          </div>
        @endforelse
      </div>
    </div>
  </section>

  <!-- Consultation Callout Strip -->
  <section class="section-consultation-strip">
    <div class="container">
      <div class="consultation-card">
        <div class="consultation-left">
          <div class="consultation-icon" style="color: #FEA619;">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M3 18v-6a9 9 0 0 1 18 0v6"></path>
              <path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"></path>
            </svg>
          </div>
          <div>
            <div style="font-size: 0.72rem; font-weight: 800; text-transform: uppercase; color: #C05600; letter-spacing: 0.06em; margin-bottom: 2px;">GABUNG ANGKATAN 2027</div>
            <h3 class="consultation-title">Siap Jadi Cerita Sukses Selanjutnya?</h3>
            <p class="consultation-desc">
              Konsultasikan target SMA unggulan impianmu bersama tim akademik JIA Learning dan dapatkan rekomendasi program yang tepat.
            </p>
          </div>
        </div>
        <button type="button" onclick="switchView('paket-bimbingan')" class="btn btn-primary" style="padding: 12px 26px;">
          Pilih Program Belajar &rsaquo;
        </button>
      </div>
    </div>
  </section>

</div>
