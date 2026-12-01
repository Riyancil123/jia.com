<div id="view-beranda" class="tab-content active">

  <!-- ==================== 1. METTL-STYLE SPLIT HERO + TRUST BAR ==================== -->
  <section class="mettl-hero" aria-label="Hero">
    <div class="mettl-hero-bg" aria-hidden="true"></div>
    <div class="container">
      <div class="mettl-hero-grid">
        <!-- Left Copy & Single Clean CTA -->
        <div class="mettl-hero-left">
          <div class="official-hero-pills">
            <span class="pill-outline-ink">{{ $settings['hero_badge'] ?? 'Persiapan TKA SMP/MTs 2027' }}</span>
          </div>

          <h1 class="mettl-hero-title">
            Solusi Persiapan TKA SMP/MTs 2027
            <span class="official-text-gold">Lebih Terarah &amp; Terukur.</span>
          </h1>

          <p class="mettl-hero-desc">
            {{ $settings['hero_description'] ?? 'PT Jia Academy Center menghadirkan ekosistem persiapan TKA SMP/MTs 2027: Bedah Kisi-Kisi, Strategi Belajar, Web Ujian Jia, E-Planner, dan bimbingan mentor UGM, UNY & ITS.' }}
          </p>

          <div class="mettl-hero-actions">
            <a href="https://jialearning.app/" target="_blank" rel="noopener noreferrer" class="btn mettl-cta-primary" id="heroCtaPrimary">
              Ikuti TKA Starter Class &rarr;
            </a>
          </div>
        </div>

        <!-- Right Visual (Clean without overlapping badge) -->
        <div class="mettl-hero-right">
          <div class="mettl-hero-frame">
            <img src="{{ asset('images/hero_photo.png') }}" alt="Siswa JIA Learning" width="1337" height="1176" class="mettl-hero-photo">
          </div>
        </div>
      </div>

      <!-- Bottom Hero Trust Strip (Mettl style) -->
      <div class="mettl-trust-strip">
        <div class="mettl-trust-item">
          <strong>{{ $settings['stat_students'] ?? '500+' }}</strong>
          <span>Siswa Peserta TryOut #1</span>
        </div>
        <div class="mettl-trust-sep" aria-hidden="true"></div>
        <div class="mettl-trust-item">
          <strong>{{ $settings['stat_schools'] ?? '300+' }}</strong>
          <span>Sekolah Bergabung</span>
        </div>
        <div class="mettl-trust-sep" aria-hidden="true"></div>
        <div class="mettl-trust-item">
          <strong>{{ $settings['stat_pass_rate'] ?? '94.8%' }}</strong>
          <span>Tingkat Kelulusan Target</span>
        </div>
        <div class="mettl-trust-sep" aria-hidden="true"></div>
        <div class="mettl-trust-item">
          <strong>4 Mapel</strong>
          <span>Matematika, B. Indo, IPA, B. Inggris</span>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================== 2. SATU EKOSISTEM BELAJAR (OPSI A: 3 EKOSISTEM UTAMA DARI PDF) ==================== -->
  <section class="mettl-section mettl-bg-white" id="ekosistem-jia">
    <div class="container">
      <div class="section-header-center" style="margin-bottom: 44px;">
        <div class="official-eyebrow text-purple">SATU EKOSISTEM KESIAPAN TKA</div>
        <h2 class="section-title">Ekosistem Belajar JIA Learning</h2>
        <p class="section-desc">
          Mulai dari Liveclass &amp; Malming gratis, jadwal resmi TKA SMP 2027, hingga kompetisi Battle Squad berhadiah.
        </p>
      </div>

      <div class="pilar-cards-grid">
        <!-- 01: Liveclass, Malming & Siap UTS (Gratis) -->
        <article class="official-pillar-card variant-pink">
          <div class="pillar-card-head">
            <div class="pillar-icon-tile">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="23 7 16 12 23 17 23 7"></polygon><rect x="1" y="5" width="15" height="14" rx="2" ry="2"></rect></svg>
            </div>
            <span class="pillar-step-label">Kelas Rutin Gratis</span>
          </div>
          <h3 class="pillar-card-title">Liveclass, Malming &amp; Siap UTS</h3>
          <p class="pillar-card-desc">
            Program kelas gratis terbuka untuk umum dengan materi TKA, STS, ASAS, dan materi sekolah tingkat SMP.
          </p>
          <div class="pillar-card-footer">
            <ul class="pillar-check-list" style="margin-bottom: 0;">
              <li><span class="pillar-check-dot"></span><span><strong>Malming Bersama:</strong> Setiap Sabtu 19.00 WIB (Zoom + Record)</span></li>
              <li><span class="pillar-check-dot"></span><span><strong>Siap UTS:</strong> Minggu pagi 10.00 WIB bersama Kak Jingga</span></li>
              <li><span class="pillar-check-dot"></span><span><strong>Live-Class Mapel:</strong> Kak Maica, Kak Jingga, Kak Maia &amp; Kak Dita</span></li>
              <li><span class="pillar-check-dot"></span><span><strong>Saluran Belajar:</strong> its.id/m/BelajarTKA (Video H-3 &amp; Kuis)</span></li>
            </ul>
          </div>
        </article>

        <!-- 02: Info Resmi Jadwal TKA SMP 2027 -->
        <article class="official-pillar-card variant-purple">
          <div class="pillar-card-head">
            <div class="pillar-icon-tile">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
            </div>
            <span class="pillar-step-label">Jadwal Resmi TKA</span>
          </div>
          <h3 class="pillar-card-title">Jadwal Pelaksanaan TKA SMP 2027</h3>
          <p class="pillar-card-desc">
            Informasi resmi jadwal ujian TKA SMP 2027 lengkap dengan rincian mapel, jumlah soal, durasi, dan sesi.
          </p>
          <div class="pillar-card-footer">
            <ul class="pillar-check-list" style="margin-bottom: 0;">
              <li><span class="pillar-check-dot" style="background:#512778;"></span><span><strong>Tanggal:</strong> 29 Maret &ndash; 1 April 2027</span></li>
              <li><span class="pillar-check-dot" style="background:#512778;"></span><span><strong>Hari Pertama:</strong> Matematika &amp; Numerasi (30 soal &ndash; 75 menit)</span></li>
              <li><span class="pillar-check-dot" style="background:#512778;"></span><span><strong>Hari Kedua:</strong> B. Indonesia &amp; Literasi (30 soal &ndash; 75 menit)</span></li>
              <li><span class="pillar-check-dot" style="background:#512778;"></span><span><strong>Pembagian Sesi:</strong> Sesi 1&ndash;4 (07.00&ndash;15.30 WIB / WITA / WIT)</span></li>
            </ul>
          </div>
        </article>

        <!-- 03: Jia Squad, Battle Squad & Challenge -->
        <article class="official-pillar-card variant-gold">
          <div class="pillar-card-head">
            <div class="pillar-icon-tile">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"></path><path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"></path><path d="M4 22h16"></path><path d="M10 14.66V17c0 .55-.45 1-1 1H7"></path><path d="M14 14.66V17c0 .55.45 1 1 1h2"></path><path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"></path></svg>
            </div>
            <span class="pillar-step-label">Squad &amp; TryOut Nasional</span>
          </div>
          <h3 class="pillar-card-title">Jia Squad, Battle Squad &amp; Hadiah</h3>
          <p class="pillar-card-desc">
            Belajar bareng dalam tim yang saling mendukung dan berkompetisi meraih nilai terbaik di TryOut Nasional.
          </p>
          <div class="pillar-card-footer">
            <ul class="pillar-check-list" style="margin-bottom: 0;">
              <li><span class="pillar-check-dot" style="background:#B87600;"></span><span><strong>Jia Squad Belajar:</strong> Tim suportif berisi maks. 10&ndash;15 orang</span></li>
              <li><span class="pillar-check-dot" style="background:#B87600;"></span><span><strong>Battle Squad:</strong> Persaingan menjadi Squad terbaik berhadiah</span></li>
              <li><span class="pillar-check-dot" style="background:#B87600;"></span><span><strong>TryOut #1 Nasional:</strong> 500+ siswa, 300+ sekolah, skor tertinggi 98</span></li>
              <li><span class="pillar-check-dot" style="background:#B87600;"></span><span><strong>Hadiah Voucher:</strong> Rp 200.000 (3 Besar) &amp; Rp 25.000 (11 Besar)</span></li>
            </ul>
          </div>
        </article>
      </div>
    </div>
  </section>

  <!-- ==================== 3. PERANGKAT BELAJAR (BUKU & E-PLANNER) ==================== -->
  <section class="mettl-section mettl-bg-cream" id="perangkat-belajar">
    <div class="container">
      <div class="section-header-center" style="margin-bottom: 40px;">
        <div class="official-eyebrow text-pink">PERANGKAT BELAJAR &amp; BONUS PESERTA</div>
        <h2 class="section-title">Buku &amp; E-Planner Pendukung Persiapan TKA 2027</h2>
        <p class="section-desc">
          Lengkapi persiapan belajarmu dengan panduan cetak resmi dan E-Planner digital gratis.
        </p>
      </div>

      <div class="official-books-grid">
        <article class="official-book-card eplanner-ref-card">
          <div class="eplanner-notebook-cover" aria-hidden="true">
            <div class="eplanner-rings">
              <span></span><span></span><span></span><span></span><span></span><span></span><span></span>
            </div>
            <div class="eplanner-cover-inner">
              <div class="eplanner-logo-pill">
                <img src="{{ asset('images/jia_logo.png') }}" alt="JIA Learning">
              </div>
              <div class="eplanner-cover-text">
                <span class="ep-line-1">PLANNER</span>
                <span class="ep-line-2">SUKSES</span>
                <span class="ep-line-3">BELAJAR</span>
                <span class="ep-line-4">TKA 2027</span>
              </div>
              <div class="eplanner-dots">
                <span></span><span></span><span></span><span></span>
              </div>
            </div>
          </div>
          <div class="official-book-body">
            <div class="eplanner-gold-banner">GRATIS UNTUK PESERTA</div>
            <h3 class="official-book-title">E-Planner Sukses Belajar TKA</h3>
            <p class="official-book-desc">
              Rencanain, jalanin, dan evaluasi proses belajarmu. Planner mingguan + tracker target + habit log biar konsisten.
            </p>
            <div class="eplanner-cream-tags">
              <span>PDF</span>
              <span>Notion</span>
              <span>Printable</span>
            </div>
            <p class="eplanner-pink-note">Otomatis dikirim via email setelah kamu terdaftar.</p>
          </div>
        </article>

        <article class="official-book-card">
          <img src="{{ asset('images/book_amazing_tka.jpg') }}" alt="Amazing TKA SMP/MTs 2027" class="official-book-cover bordered">
          <div class="official-book-body">
            <span class="official-book-badge">REKOMENDASI BUKU</span>
            <h3 class="official-book-title">Amazing TKA SMP/MTs 2027</h3>
            <p class="official-book-desc">
              Buku pendamping persiapan TKA SMP/MTs 2027 karya Kak Azzam &amp; Kak Jingga: bedah materi, strategi cepat, latihan HOTS, dan tryout.
            </p>
            <div style="margin-top: auto; padding-top: 8px;">
              <a href="https://amazingbookstore.id/product/amazing-tka-smp-mts-2027" target="_blank" rel="noopener noreferrer" class="btn official-book-btn">
                Dapatkan bukunya &rsaquo;
              </a>
            </div>
          </div>
        </article>
      </div>
    </div>
  </section>

  <!-- ==================== 4. KENAPA JIA LEARNING (6-GRID METTL "WHY METTL" STYLE) ==================== -->
  <section class="mettl-section mettl-bg-white">
    <div class="container">
      <div class="section-header-center" style="margin-bottom: 40px;">
        <div class="official-eyebrow text-purple">KENAPA JIA LEARNING</div>
        <h2 class="section-title">Sistem Belajar Teruji untuk Hasil TKA Maksimal</h2>
        <p class="section-desc">
          Enam keunggulan utama yang membuat persiapan TKA SMP/MTs kamu lebih terarah dan konsisten.
        </p>
      </div>

      <div class="mettl-why-grid">
        <article class="mettl-why-card">
          <div class="mettl-why-icon purple">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"></path></svg>
          </div>
          <h3>Bedah Kisi-Kisi Terukur</h3>
          <p>Memetakan materi yang keluar di TKA SMP/MTs beserta bobot topik dan urutan belajar yang efisien.</p>
        </article>

        <article class="mettl-why-card">
          <div class="mettl-why-icon pink">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon></svg>
          </div>
          <h3>Jia 2 Minutes Hack</h3>
          <p>Trik cepat menjawab soal TKA dalam waktu 2 menit sehingga kamu lebih siap menghadapi batas waktu ujian.</p>
        </article>

        <article class="mettl-why-card">
          <div class="mettl-why-icon gold">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2"></rect><line x1="8" y1="21" x2="16" y2="21"></line><line x1="12" y1="17" x2="12" y2="21"></line></svg>
          </div>
          <h3>Web Ujian Jia (CBT)</h3>
          <p>Kuis Pemantapan dan TryOut bulanan berbasis web untuk mengukur sejauh mana kemampuanmu secara real-time.</p>
        </article>

        <article class="mettl-why-card">
          <div class="mettl-why-icon purple">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M22 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
          </div>
          <h3>Jia Squad &amp; Battle Squad</h3>
          <p>Tim belajar kecil yang saling support dan kompetisi antar squad berhadiah voucher hingga Rp 200.000.</p>
        </article>

        <article class="mettl-why-card">
          <div class="mettl-why-icon pink">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polygon points="10 8 16 12 10 16 10 8"></polygon></svg>
          </div>
          <h3>Akses Rekaman &amp; Catatan</h3>
          <p>Berhalangan hadir Liveclass Zoom? Semua materi tersedia rekamannya lengkap dengan catatan pembahasan.</p>
        </article>

        <article class="mettl-why-card">
          <div class="mettl-why-icon gold">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 10v6M2 10l10-5 10 5-10 5z"></path><path d="M6 12v5c3 3 9 3 12 0v-5"></path></svg>
          </div>
          <h3>Mentor UGM, UNY &amp; ITS</h3>
          <p>Dibimbing langsung oleh peraih prestasi nasional, mahasiswa/lulusan PTN top, dan penulis buku Amazing TKA.</p>
        </article>
      </div>
    </div>
  </section>

  <!-- ==================== 5. IMPACT METRICS BANNER (METTL GLOBAL SCALE BANNER) ==================== -->
  <section class="mettl-metrics-banner">
    <div class="container">
      <div class="mettl-metrics-head">
        <h2>Dipercaya Siswa &amp; Sekolah di Seluruh Indonesia</h2>
        <p>Rekam jejak nyata TryOut #1 Nasional dan bimbingan intensif JIA Learning.</p>
      </div>
      <div class="mettl-metrics-grid">
        <div class="mettl-metric-box">
          <div class="mettl-metric-val">{{ $settings['stat_students'] ?? '500+' }}</div>
          <div class="mettl-metric-lbl">Siswa Berpartisipasi</div>
        </div>
        <div class="mettl-metric-box">
          <div class="mettl-metric-val">{{ $settings['stat_schools'] ?? '300+' }}</div>
          <div class="mettl-metric-lbl">Sekolah Bergabung</div>
        </div>
        <div class="mettl-metric-box">
          <div class="mettl-metric-val">{{ $settings['stat_pass_rate'] ?? '94.8%' }}</div>
          <div class="mettl-metric-lbl">Lolos Target SMA</div>
        </div>
        <div class="mettl-metric-box">
          <div class="mettl-metric-val">98</div>
          <div class="mettl-metric-lbl">Skor Tertinggi TryOut #1</div>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================== 6. KENALAN SAMA MENTOR JIA LEARNING ==================== -->
  <section class="mettl-section mettl-bg-lilac" id="mentor">
    <div class="container">
      <div class="section-header-center" style="margin-bottom: 40px;">
        <div class="official-eyebrow text-purple">BERSAMA MENTOR BERPRESTASI</div>
        <h2 class="section-title">Kenalan sama mentor JIA Learning</h2>
      </div>

      <div class="official-mentors-grid">
        @forelse ($berandaMentors as $mentor)
          <article class="official-mentor-card">
            <img src="{{ asset($mentor->photo ?: 'images/mentor_azzam.jpg') }}" alt="{{ $mentor->name }}" class="official-mentor-photo">
            <div class="official-mentor-body">
              <h3 class="official-mentor-name">{{ $mentor->name }}</h3>
              <ul class="official-mentor-list">
                @foreach ($mentor->achievements ?? [] as $ach)
                  <li>
                    <span class="mentor-bullet" aria-hidden="true">&bull;</span>
                    <span>{{ $ach }}</span>
                  </li>
                @endforeach
              </ul>
            </div>
          </article>
        @empty
        @endforelse
      </div>

      <div style="text-align: center; margin-top: 28px;">
        <button type="button" onclick="switchView('pahami-jia')" class="btn kl-btn-ghost">Lihat Semua Mentor Liveclass (UGM, UNY, ITS) &rsaquo;</button>
      </div>
    </div>
  </section>

  <!-- ==================== 7. PREVIEW KELAS (3 VIDEO YOUTUBE) ==================== -->
  <section class="section-video" id="cuplikan">
    <div class="container">
      <div class="section-header-split">
        <div class="section-head-text">
          <div class="official-eyebrow text-purple" style="margin-bottom: 8px;">PREVIEW KELAS</div>
          <h2 class="section-title">Coba nonton dulu sebelum daftar.</h2>
        </div>
        <p class="section-desc" style="max-width: 460px;">
          Tiga video gratis dari live class dan latihan soal TKA. Bikin yakin sebelum join.
        </p>
      </div>

      <div class="video-grid">
        @forelse (collect($allArticles)->take(3) as $art)
          @php
            $ytId = $art->youtube_id ?? 'GsnANfe4UQw';
            $embedUrl = $art->youtube_embed_url ?? "https://www.youtube-nocookie.com/embed/{$ytId}?autoplay=1";
            $thumbUrl = $art->thumbnailUrl();
          @endphp
          <div class="video-card"
               style="cursor: pointer;"
               data-video-id="{{ $ytId }}"
               data-video-embed="{{ $embedUrl }}"
               data-video-title="{{ $art->title }}">
            <div class="video-thumb-container">
              <img src="{{ $thumbUrl }}" alt="{{ $art->title }}" class="video-thumb-img" loading="lazy" onerror="this.src='{{ asset('images/class_2_O35wnoENo.jpg') }}'">
              <div class="video-play-btn" aria-hidden="true">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" stroke="none"><polygon points="6 4 20 12 6 20 6 4"></polygon></svg>
              </div>
              <div class="video-badge-top">
                <span class="badge-pill-tag orange">{{ $art->category_label ?? 'LIVE' }}</span>
              </div>
              <div class="video-duration">{{ $art->read_time ?? 'Bahas Soal' }}</div>
            </div>
            <div class="video-card-body">
              <h4 class="video-card-title">{{ $art->title }}</h4>
              <div class="video-card-mentor">Pemateri: {{ $art->author_name }}</div>
              <div class="video-card-link">
                <span>Tonton Video Gratis</span>
              </div>
            </div>
          </div>
        @empty
        @endforelse
      </div>

      <div style="text-align: center; margin-top: 36px;">
        <a href="https://www.youtube.com/@Jia.Learning/videos" target="_blank" rel="noopener noreferrer" class="btn btn-secondary" style="display: inline-flex; align-items: center; gap: 10px; font-weight: 700; border-radius: 9999px; padding: 12px 28px; box-shadow: 0 4px 14px rgba(0,0,0,0.06);">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="#FF0000"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
          <span>Kunjungi Channel YouTube @Jia.Learning</span>
        </a>
      </div>
    </div>
  </section>

  <!-- ==================== 8. ARTIKEL & WAWASAN TERBARU (CMS BLOG DI BERANDA) ==================== -->
  <section class="mettl-section mettl-bg-white" id="artikel-beranda">
    <div class="container">
      <div class="section-header-split" style="margin-bottom: 32px;">
        <div class="section-head-text">
          <div class="official-eyebrow text-purple" style="margin-bottom: 8px;">BLOG &amp; ARTIKEL EDUKASI</div>
          <h2 class="section-title">Artikel &amp; Strategi Persiapan TKA Terbaru</h2>
        </div>
        <button type="button" onclick="switchView('pahami-materi')" class="btn kl-btn-ghost">
          Lihat Semua Artikel &rsaquo;
        </button>
      </div>

      <div class="mettl-articles-grid">
        @forelse (collect($allArticles)->take(3) as $article)
          <article class="mettl-article-card" onclick="openBlogModal(@json($article->slug))">
            <div class="mettl-article-thumb">
              <img src="{{ $article->thumbnailUrl() }}" alt="{{ $article->title }}" loading="lazy" onerror="this.src='{{ asset('images/blog_thumb_utbk.jpg') }}'">
              <span class="kl-badge badge-gold mettl-article-cat">{{ $article->category_label ?? 'ARTIKEL' }}</span>
            </div>
            <div class="mettl-article-body">
              <div class="mettl-article-meta">
                <span>{{ $article->published_date_label ?? 'Terbaru' }}</span>
                <span>&middot;</span>
                <span>{{ $article->read_time ?? '3 menit baca' }}</span>
              </div>
              <h3 class="mettl-article-title">{{ $article->title }}</h3>
              <p class="mettl-article-excerpt">{{ $article->excerpt }}</p>
              <div class="mettl-article-foot">
                <span class="mettl-article-author">{{ $article->author_name }}</span>
                <span class="pillar-cta-link">Baca Artikel &rsaquo;</span>
              </div>
            </div>
          </article>
        @empty
        @endforelse
      </div>
    </div>
  </section>

  <!-- ==================== 9. MITRA & KOLABORASI KAMPUS (DARI BUKU PANDUAN HAL. 2, DI BAWAH YOUTUBE) ==================== -->
  <section class="mettl-section mettl-bg-cream mettl-partners-section" id="mitra">
    <div class="container">
      <div class="section-header-center" style="margin-bottom: 32px;">
        <div class="official-eyebrow text-purple">KOLABORASI &amp; MITRA AKADEMIK</div>
        <h2 class="section-title">Digagas oleh Kolaborasi Mahasiswa Kampus Terbaik Indonesia</h2>
        <p class="section-desc">
          Bersama <strong>{{ $settings['stat_schools'] ?? '300+' }} Sekolah Bergabung</strong>, <strong>700+ Siswa Aktif</strong>, dan <strong>6 Program</strong> persiapan TKA SMP 2027.
        </p>
      </div>

      <div class="mettl-campus-logos-row">
        <div class="mettl-campus-logo-card">
          <img src="{{ asset('images/mitra_its.png') }}" alt="ITS Surabaya" loading="lazy">
          <span>ITS</span>
        </div>
        <div class="mettl-campus-logo-card">
          <img src="{{ asset('images/mitra_ugm.png') }}" alt="Universitas Gadjah Mada (UGM)" loading="lazy">
          <span>UGM</span>
        </div>
        <div class="mettl-campus-logo-card">
          <img src="{{ asset('images/mitra_uny.png') }}" alt="Universitas Negeri Yogyakarta (UNY)" loading="lazy">
          <span>UNY</span>
        </div>
        <div class="mettl-campus-logo-card">
          <img src="{{ asset('images/mitra_unesa.png') }}" alt="Universitas Negeri Surabaya (UNESA)" loading="lazy">
          <span>UNESA</span>
        </div>
        <div class="mettl-campus-logo-card">
          <img src="{{ asset('images/mitra_upi.png') }}" alt="Universitas Pendidikan Indonesia (UPI)" loading="lazy">
          <span>UPI</span>
        </div>
      </div>

      <div class="mettl-schools-strip">
        <span>PT. Jia Academy Center</span>
        <span>Web Ujian: ujian.jialearning.com</span>
        <span>SMPN 1 Kedungbanteng</span>
        <span>SMPN 2 Temanggung</span>
        <span>SMP Strada Nawar</span>
        <span>SMPN 5 Yogyakarta</span>
        <span>SMPN 17 Surabaya</span>
        <span>MTs Al-Huda Putri Malang</span>
      </div>
    </div>
  </section>

  <!-- ==================== 9. BOTTOM CONVERSION CTA BANNER (METTL STYLE) ==================== -->
  <section class="mettl-bottom-cta">
    <div class="container">
      <div class="mettl-bottom-card">
        <div>
          <h2>Siap Tembus Target TKA SMP/MTs 2027?</h2>
          <p>Gabung ke Saluran Belajar Gratis atau cek jadwal TryOut &amp; Liveclass sekarang juga.</p>
        </div>
        <div class="mettl-bottom-btns">
          <a href="https://its.id/m/BelajarTKA" target="_blank" rel="noopener noreferrer" class="btn mettl-cta-primary">Saluran Belajar Gratis &rsaquo;</a>
          <button type="button" onclick="switchView('panduan-simulasi-faq')" class="btn mettl-cta-outline-white">Lihat FAQ</button>
        </div>
      </div>
    </div>
  </section>

</div>
