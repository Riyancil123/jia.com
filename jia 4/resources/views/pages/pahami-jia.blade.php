<!-- ==================== VIEW: MENTOR JUARA & TIM AKADEMIK ==================== -->
<div id="view-pahami-jia" class="tab-content">

  <!-- Hero Section -->
  <section class="hero-section" style="padding-bottom: 20px;">
    <div class="hero-glow-bg"></div>
    <div class="container">
      <div class="hero-split-grid">
        <div>
          <div class="badge-soft" style="margin-bottom: 16px;">
            <span class="badge-dot"></span>
            <span>MENTOR BERPENGALAMAN &amp; BERPRESTASI NASIONAL</span>
          </div>
          <h1 class="hero-title" style="margin-bottom: 16px;">
            Belajar Langsung dari <span class="text-orange">Mentor Juara</span><br>
            Kompetisi Nasional &amp; Pakar Kurikulum<br>
            TKA
          </h1>
          <p class="hero-subtitle">
            Tim pengajar kami bukan sekadar pengajar biasa, melainkan para peraih medali olimpiade sains/matematika nasional, alumni perguruan tinggi ternama, dan praktisi pembuat modul seleksi TKA berpengalaman.
          </p>
        </div>

        <!-- Proportional Verified Mentor Card -->
        <div class="hero-stat-aside">
          <div class="aside-card-top">
            <div class="avatar-stack">
              <img src="{{ asset('images/mentor_azzam.jpg') }}" alt="Kak Azzam">
              <img src="{{ asset('images/mentor_jingga.jpg') }}" alt="Kak Jingga">
            </div>
            <div>
              <div class="aside-stat-value">100% Mentor</div>
              <div class="aside-stat-label">Terverifikasi &amp; Alumni PTN Top</div>
            </div>
          </div>
          <p class="aside-stat-desc">
            Dipercaya lebih dari {{ $settings['stat_students'] ?? '850+' }} siswa dan orang tua di seluruh Indonesia untuk bimbingan intensif masuk SMA unggulan nasional.
          </p>
          <div class="aside-stat-meta">
            <span><strong>8+ Tahun</strong> Pengalaman</span>
            <span><strong>OSN</strong> Medalis Nasional</span>
          </div>
        </div>
      </div>

      <!-- 4 Stats Cards Row -->
      <div class="stats-cards-row">
        <div class="stat-metric-card">
          <div class="stat-metric-icon">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"></path><path d="M6 12v5c3 3 9 3 12 0v-5"></path></svg>
          </div>
          <div>
            <div class="stat-metric-val">10+</div>
            <div class="stat-metric-label">Pakar Kurikulum</div>
            <div class="stat-metric-sub">Yang telah meriset ribuan soal seleksi SMA</div>
          </div>
        </div>

        <div class="stat-metric-card">
          <div class="stat-metric-icon" style="background: #EFE4F5; color: var(--color-primary);">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="7"></circle><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"></polyline></svg>
          </div>
          <div>
            <div class="stat-metric-val">100%</div>
            <div class="stat-metric-label">Juara OSN &amp; Prestasi</div>
            <div class="stat-metric-sub">Peraih medali olimpiade &amp; alumni PTN Top</div>
          </div>
        </div>

        <div class="stat-metric-card">
          <div class="stat-metric-icon" style="background: #FEF3C7; color: #D97706;">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 14 14"></polyline></svg>
          </div>
          <div>
            <div class="stat-metric-val">8+ Thn</div>
            <div class="stat-metric-label">Pengalaman Mengajar</div>
            <div class="stat-metric-sub">Spesialis bimbingan masuk SMA Unggulan</div>
          </div>
        </div>

        <div class="stat-metric-card">
          <div class="stat-metric-icon" style="background: #D1FAE5; color: #065F46;">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><circle cx="12" cy="12" r="6"></circle><circle cx="12" cy="12" r="2"></circle></svg>
          </div>
          <div>
            <div class="stat-metric-val">{{ $settings['stat_students'] ?? '850+' }}</div>
            <div class="stat-metric-label">Alumni Tembus Target</div>
            <div class="stat-metric-sub">Siswa sukses masuk SMA impian binaan mentor</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Section: Mentor Ahli & Pengembang Modul (CMS-Connected) -->
  <section class="section-pilar" style="padding-top: 50px;">
    <div class="container">
      <div class="section-header-split">
        <div class="section-head-text">
          <div class="section-tag">TIM AKADEMIK JIA</div>
          <h2 class="section-title">Mentor Ahli &amp; Pengembang Modul</h2>
        </div>
        <p class="section-desc" style="max-width: 480px;">
          Setiap materi disusun, direvisi, dan diajarkan langsung oleh mentor yang memiliki rekam jejak terbukti di bidangnya.
        </p>
      </div>

      <div class="mentor-grid">
        @php
          $allDisplayMentors = $berandaMentors->isNotEmpty() ? $berandaMentors : \App\Models\Mentor::where('is_active', true)->orderBy('sort_order')->get();
        @endphp

        @forelse ($allDisplayMentors as $mentor)
          <div class="mentor-card">
            <div class="mentor-avatar-col">
              <img src="{{ asset($mentor->photo ?: 'images/mentor_azzam.jpg') }}" alt="{{ $mentor->name }}" class="mentor-avatar-img">
              <span class="mentor-tag-subtes">{{ strtoupper($mentor->subject) }}</span>
            </div>
            <div class="mentor-info-col">
              <h3 class="mentor-name">{{ $mentor->name }}</h3>
              <div class="mentor-role">{{ $mentor->campus }}</div>
              
              <div class="mentor-achievement-box">
                <ul>
                  @foreach ($mentor->achievements ?? [] as $ach)
                    <li style="display: flex; align-items: flex-start; gap: 8px;">
                      <span style="color: #0D9488; flex-shrink: 0; margin-top: 3px;">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                      </span>
                      <span>{{ $ach }}</span>
                    </li>
                  @endforeach
                </ul>
              </div>

              @if ($mentor->quote)
                <div class="mentor-quote-box">
                  "{{ $mentor->quote }}"
                </div>
              @endif

              <div class="mentor-actions-row">
                <a href="javascript:void(0)" onclick="switchView('beranda')" class="mentor-action-link">Lihat Video Mengajar</a>
                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $settings['whatsapp_number'] ?? '6285196906349') }}?text={{ urlencode('Halo Admin JIA, saya ingin tanya tentang bimbingan ' . $mentor->name) }}" target="_blank" rel="noopener noreferrer" class="mentor-action-link" style="color: var(--color-accent-text);">
                  Tanya {{ explode(',', $mentor->name)[0] }} &rsaquo;
                </a>
              </div>
            </div>
          </div>
        @empty
          <div class="mentor-card">
            <div class="mentor-avatar-col">
              <img src="{{ asset('images/mentor_azzam.jpg') }}" alt="Kak Azzam, S.Si." class="mentor-avatar-img">
              <span class="mentor-tag-subtes">MATEMATIKA &amp; LOGIKA</span>
            </div>
            <div class="mentor-info-col">
              <h3 class="mentor-name">Kak Azzam, S.Si.</h3>
              <div class="mentor-role">Head Mentor Matematika &amp; Penalaran Logis</div>
              <div class="mentor-achievement-box">
                <ul>
                  <li style="display: flex; align-items: flex-start; gap: 8px;">
                    <span style="color: #0D9488; flex-shrink: 0; margin-top: 3px;"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg></span>
                    <span>Peraih Medali Emas OSN Matematika Nasional</span>
                  </li>
                  <li style="display: flex; align-items: flex-start; gap: 8px;">
                    <span style="color: #0D9488; flex-shrink: 0; margin-top: 3px;"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg></span>
                    <span>Alumnus Matematika ITB dengan predikat Cumlaude</span>
                  </li>
                </ul>
              </div>
              <div class="mentor-actions-row">
                <a href="javascript:void(0)" onclick="switchView('beranda')" class="mentor-action-link">Lihat Video Mengajar</a>
                <a href="https://wa.me/6285196906349" class="mentor-action-link" style="color: var(--color-accent-text);">Tanya Kak Azzam &rsaquo;</a>
              </div>
            </div>
          </div>
        @endforelse
      </div>

      <!-- Agenda Live Class & Q&A Terbuka Bersama Mentor (CMS-Connected) -->
      @if (isset($liveClasses) && $liveClasses->isNotEmpty())
        <div class="qa-session-box">
          <div class="qa-left-info">
            <span class="badge-pill-tag orange" style="width: fit-content;">JADWAL LIVE CLASS MENTOR</span>
            <h2 style="font-size: 1.9rem; font-weight: 800; color: #FFFFFF; line-height: 1.2;">
              Sesi Live Bedah Soal &amp;<br>Tanya Mentor Interaktif
            </h2>
            <p style="font-size: 0.92rem; opacity: 0.88; line-height: 1.6;">
              Diskusikan langsung soal-soal HOTS TKA yang masih membingungkan bersama mentor juara di jadwal live class mingguan.
            </p>
          </div>
          <div class="qa-schedule-list">
            @foreach ($liveClasses as $live)
              <div class="qa-schedule-item">
                <div>
                  <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
                    <span class="badge-pill-tag orange" style="font-size: 0.65rem; padding: 2px 8px;">{{ $live->day_badge }}</span>
                    <span style="font-size: 0.72rem; opacity: 0.85;">{{ $live->quota_label }}</span>
                  </div>
                  <div class="qa-item-title">{{ $live->title }}</div>
                  <div class="qa-item-time">{{ $live->mentor_name }} &bull; {{ $live->time_label }}</div>
                </div>
                <a href="{{ $live->cta_url ?: 'https://jialearning.app/' }}" target="_blank" rel="noopener noreferrer" class="qa-item-btn">
                  {{ $live->cta_label ?: 'Daftar Sesi' }} &rsaquo;
                </a>
              </div>
            @endforeach
          </div>
        </div>
      @endif
    </div>
  </section>

  <!-- Section: Update Platform & Catatan Rilis (CMS-Connected) -->
  @if (isset($platformUpdates) && $platformUpdates->count())
  <section class="section-pilar" style="padding-top: 20px; padding-bottom: 30px;">
    <div class="container">
      <div class="section-header-split">
        <div class="section-head-text">
          <div class="section-tag">CATATAN RILIS RESMI</div>
          <h2 class="section-title">Pembaruan &amp; Inovasi Platform</h2>
        </div>
      </div>
      <div style="display: grid; gap: 16px; margin-top: 20px;">
        @foreach ($platformUpdates as $update)
          <div class="release-update-card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
              <span class="badge-pill-tag purple">{{ $update->version_badge }}</span>
              <span style="font-size: 0.75rem; color: var(--text-muted);">{{ $update->release_date_label }}</span>
            </div>
            <h3 style="font-size: 1.1rem; font-weight: 800; color: var(--color-primary); margin-bottom: 6px;">{{ $update->title }}</h3>
            <p style="font-size: 0.85rem; color: var(--text-muted); line-height: 1.5;">{{ $update->summary }}</p>
          </div>
        @endforeach
      </div>
    </div>
  </section>
  @endif

  <!-- Mentor Liveclass JIA Learning (Canva PDF Pages 1-4, 13-14) -->
  <section class="official-mentors-section" style="padding: 52px 0;">
    <div class="container">
      <div class="section-header-center" style="margin-bottom: 32px;">
        <div class="official-eyebrow text-purple">MENTOR LIVECLASS &amp; PENGEMBANG MATERI</div>
        <h2 class="section-title">Tim Pengajar dari UGM, UNY &amp; ITS</h2>
      </div>

      <div class="kl-cards-grid">
        <article class="kl-item-card">
          <div style="display:flex; gap:14px; align-items:center; margin-bottom:10px;">
            <img src="{{ asset('images/maica.jpg') }}" alt="Kak Maica" style="width:56px; height:56px; border-radius:14px; object-fit:cover;">
            <div>
              <span class="kl-badge badge-pink">B. INDONESIA</span>
              <h3 class="kl-card-title" style="margin:4px 0 0;">Kak Maica</h3>
              <div style="font-size:13px; color:var(--text-muted);">Mentor B. Indonesia &middot; Mahasiswa UGM</div>
            </div>
          </div>
        </article>

        <article class="kl-item-card">
          <div style="display:flex; gap:14px; align-items:center; margin-bottom:10px;">
            <img src="{{ asset('images/mentor_jingga.jpg') }}" alt="Kak Jingga" style="width:56px; height:56px; border-radius:14px; object-fit:cover;">
            <div>
              <span class="kl-badge badge-purple">MATEMATIKA</span>
              <h3 class="kl-card-title" style="margin:4px 0 0;">Kak Jingga</h3>
              <div style="font-size:13px; color:var(--text-muted);">Co-Founder &amp; Mentor Matematika &middot; Mahasiswa UGM</div>
            </div>
          </div>
          <ul class="kl-card-specs" style="margin-bottom:0;">
            <li>UN SMP: Matematika 100, B. Indonesia 90, IPA 97.5, B. Inggris 98</li>
            <li>Penulis Buku Amazing TKA SMP/MTs 2027</li>
          </ul>
        </article>

        <article class="kl-item-card">
          <div style="display:flex; gap:14px; align-items:center; margin-bottom:10px;">
            <img src="{{ asset('images/mentor_azzam.jpg') }}" alt="Kak Azzam" style="width:56px; height:56px; border-radius:14px; object-fit:cover;">
            <div>
              <span class="kl-badge badge-gold">CO-FOUNDER</span>
              <h3 class="kl-card-title" style="margin:4px 0 0;">Kak Azzam</h3>
              <div style="font-size:13px; color:var(--text-muted);">Co-Founder JIA Learning &middot; Lulusan ITS</div>
            </div>
          </div>
          <ul class="kl-card-specs" style="margin-bottom:0;">
            <li>Juara 10+ Kompetisi Nasional &amp; Pendanaan Riset Ratusan Juta</li>
            <li>Penulis Buku Amazing TKA SMP/MTs 2027</li>
          </ul>
        </article>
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
            <div style="font-size: 0.72rem; font-weight: 800; text-transform: uppercase; color: #C05600; letter-spacing: 0.06em; margin-bottom: 2px;">KONSULTASI BELAJAR</div>
            <h3 class="consultation-title">Ingin Dibimbing Langsung oleh Mentor Juara?</h3>
            <p class="consultation-desc">
              Daftarkan diri di program Master Class VIP dan dapatkan sesi pendampingan tanya jawab tugas sekolah maupun soal HOTS setiap hari.
            </p>
          </div>
        </div>
        <a href="https://jialearning.app/" target="_blank" rel="noopener noreferrer" class="btn btn-primary" style="padding: 12px 26px;">
          Daftar Bimbingan Mentor &rsaquo;
        </a>
      </div>
    </div>
  </section>

</div>
