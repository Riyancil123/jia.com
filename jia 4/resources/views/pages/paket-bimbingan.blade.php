<!-- ==================== VIEW: PROGRAM BELAJAR & SIMULASI CBT 2027 ==================== -->
<div id="view-paket-bimbingan" class="tab-content">
    
  <!-- Program Hero Section -->
  <section class="hero-section" style="padding-bottom: 40px;">
    <div class="hero-glow-bg"></div>
    <div class="container">
      <div class="hero-split-grid">
        <div>
          <div class="badge-soft" style="margin-bottom: 16px;">
            <span class="badge-dot"></span>
            <span>KURIKULUM TERUPDATE TKA 2027</span>
          </div>
          <h1 class="hero-title" style="margin-bottom: 16px;">
            Pilihan Program Belajar &amp;<br>
            Simulasi CBT Ujian TKA<br>
            SMP/MTs 2027
          </h1>
          <p class="hero-subtitle">
            Pilih jalur persiapan terbaik yang sesuai dengan ritme belajarmu. Dari belajar mandiri terarah, paket modul cetak, hingga bimbingan intensif interaktif bersama mentor juara nasional.
          </p>
        </div>

        <!-- Proportional Highlight Card -->
        <div class="hero-stat-aside">
          <div class="aside-card-top">
            <div class="aside-icon-box orange">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"></path>
                <path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"></path>
                <path d="M4 22h16"></path>
                <path d="M10 14.66V17c0 .55-.45 1-1 1H7"></path>
                <path d="M14 14.66V17c0 .55.45 1 1 1h2"></path>
                <path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"></path>
              </svg>
            </div>
            <div>
              <div class="aside-stat-value">{{ $settings['stat_pass_rate'] ?? '94.8%' }} Lolos</div>
              <div class="aside-stat-label">Tingkat Kelulusan SMA Unggulan</div>
            </div>
          </div>
          <p class="aside-stat-desc">
            Persentase kelulusan siswa binaan JIA Learning ke sekolah target seperti SMA Pradita Dirgantara, Taruna Nusantara, dan SMAN Unggulan MH Thamrin angkatan 2026.
          </p>
          <div class="aside-stat-meta">
            <span><strong>12x</strong> Simulasi CBT Real</span>
            <span><strong>2.500+</strong> Bank Soal HOTS</span>
          </div>
        </div>
      </div>

      <!-- Filter Tabs Bar -->
      <div class="filter-tabs-bar" data-target-group="program-cards">
        <button type="button" class="filter-tab active" data-filter="all">Semua Program</button>
        <button type="button" class="filter-tab" data-filter="mandiri">Paket Belajar Mandiri</button>
        <button type="button" class="filter-tab" data-filter="cbt">Simulasi CBT Online</button>
        <button type="button" class="filter-tab" data-filter="mentoring">Intensif Mentoring</button>
        <button type="button" class="filter-tab" data-filter="buku">Buku &amp; Modul Cetak</button>
      </div>

      @php
        $rawAllPrograms = $programsSchool->merge($programsExam)->sortBy('sort_order')->values();

        // Separate printed book items so the top package grid stays centered with "Paling Diminati" in the middle
        $bookPrograms = $rawAllPrograms->filter(function ($p) {
            return str_contains(strtolower($p->slug), 'buku') || str_contains(strtolower($p->title), 'buku');
        })->values();

        $coursePrograms = $rawAllPrograms->reject(function ($p) {
            return str_contains(strtolower($p->slug), 'buku') || str_contains(strtolower($p->title), 'buku');
        })->values();

        // When 3 course packages exist and one is featured, place featured card dead-center (index 1)
        if ($coursePrograms->count() === 3) {
            $featuredItem = $coursePrograms->firstWhere('is_featured', true);
            if ($featuredItem) {
                $others = $coursePrograms->reject(fn ($p) => $p->id === $featuredItem->id)->values();
                $coursePrograms = collect([$others[0], $featuredItem, $others[1]])->filter()->values();
            }
        }
      @endphp

      <!-- Centered Program Package Cards (3 balanced columns on desktop with Featured centered) -->
      <div class="program-cards-grid">
        @forelse ($coursePrograms as $program)
          @php
            $cat = 'mentoring';
            if (str_contains(strtolower($program->slug), 'starter') || $program->category === 'modul_sekolah') {
              $cat = 'mandiri';
            } elseif (str_contains(strtolower($program->slug), 'cbt')) {
              $cat = 'cbt';
            }
          @endphp
          <div class="program-pkg-card {{ $program->is_featured ? 'popular' : '' }}" data-group="program-cards" data-category="{{ $cat }}">
            @if ($program->is_featured)
              <div class="pkg-popular-badge">PALING DIMINATI</div>
            @endif
            <div>
              <div class="pkg-top-tag">{{ $program->badge_text ?? 'PROGRAM TKA' }}</div>
              <h3 class="pkg-title">{{ $program->title }}</h3>
              <p class="pkg-desc">{{ $program->description }}</p>
              <div class="pkg-price-wrap" {!! $program->is_featured ? 'style="background: #FFF7EA; border-color: var(--color-accent-border);"' : '' !!}>
                @if ($program->price_label)
                  <div class="pkg-price-current" {!! $program->is_featured ? 'style="color: #B45309;"' : '' !!}>{{ $program->price_label }}</div>
                @else
                  <div class="pkg-price-current">Hubungi Kami</div>
                @endif
              </div>
              <ul class="pkg-features-list">
                @foreach ($program->features ?? [] as $feat)
                  <li class="pkg-feature-item">
                    <span class="check-icon" style="display: inline-flex; align-items: center; justify-content: center; width: 16px; height: 16px; border-radius: 50%; background: #E6F4EA; color: #137333; flex-shrink: 0;">
                      <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                    </span>
                    <span>{{ $feat }}</span>
                  </li>
                @endforeach
              </ul>
            </div>
            @php
              $isFreeProgram = str_contains(strtolower($program->price_label ?? ''), 'gratis') || str_contains(strtolower($program->slug ?? ''), 'starter') || ($program->price ?? 1) == 0;
              $programActionUrl = $isFreeProgram
                ? 'https://jialearning.app/'
                : ('https://wa.me/62895382638129?text=' . rawurlencode('Halo Kak Azzam, saya ingin daftar program ' . $program->title));
            @endphp
            <a href="{{ $programActionUrl }}" target="_blank" rel="noopener noreferrer" class="btn {{ $program->is_featured ? 'btn-primary' : 'btn-secondary' }} pkg-action-btn">
              {{ $program->cta_label ?: 'Daftar Sekarang' }} &rsaquo;
            </a>
          </div>
        @empty
          <div class="program-pkg-card popular" data-group="program-cards" data-category="cbt">
            <div class="pkg-popular-badge">PALING DIMINATI</div>
            <div>
              <div class="pkg-top-tag">SIMULASI CBT ADAPTIF</div>
              <h3 class="pkg-title">CBT Pro Target SMA</h3>
              <p class="pkg-desc">Simulasi CBT 100% mirip antarmuka tes seleksi asli dengan analisis kelemahan mendalam.</p>
              <div class="pkg-price-wrap" style="background: #FFF7EA; border-color: var(--color-accent-border);">
                <div class="pkg-price-current" style="color: #B45309;">Rp 449.000 <span class="pkg-price-period">/ paket</span></div>
              </div>
            </div>
            <a href="https://wa.me/62895382638129?text=Halo%20Kak%20Azzam%2C%20saya%20ingin%20daftar%20CBT%20Pro%20Target%20SMA" target="_blank" rel="noopener noreferrer" class="btn btn-primary pkg-action-btn">Daftar CBT Pro &rsaquo;</a>
          </div>
        @endforelse
      </div>

      <!-- Featured Book Showcase Section (Also filterable under Buku & Modul Cetak) -->
      @foreach ($bookPrograms as $book)
        <div class="book-showcase-box" data-group="program-cards" data-category="buku">
          <div class="book-mockup-wrapper">
            <img src="{{ asset('images/book_amazing_tka.jpg') }}" alt="{{ $book->title }}">
          </div>
          <div class="book-showcase-info">
            <div style="display: flex; gap: 8px; flex-wrap: wrap;">
              <span class="badge-pill-tag orange">{{ $book->badge_text ?? 'BUKU FISIK RESMI' }}</span>
              <span class="badge-pill-tag purple">{{ $book->duration_label ?? 'EDISI TERBARU 2027' }}</span>
            </div>
            <h3 class="book-showcase-title">{{ $book->title }}</h3>
            <p class="book-showcase-desc">{{ $book->description }}</p>
            @if ($book->price_label)
              <div class="book-showcase-price">{{ $book->price_label }}</div>
            @endif
            <ul class="check-list" style="margin-bottom: 12px;">
              @foreach ($book->features ?? [] as $bf)
                <li class="check-item">
                  <span class="check-icon">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                  </span>
                  <span>{{ $bf }}</span>
                </li>
              @endforeach
            </ul>
            <div>
              <a href="https://amazingbookstore.id/product/amazing-tka-smp-mts-2027" target="_blank" rel="noopener noreferrer" class="btn btn-dark" style="padding: 12px 26px;">
                Dapatkan bukunya &rsaquo;
              </a>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </section>

  <!-- Liveclass & Program Canva PDF Section (KitaLulus-style Filterable Directory) -->
  <section class="section-pilar" id="kl-program-directory" style="padding-top: 20px; padding-bottom: 40px;">
    <div class="container">
      <div class="kl-dir-header">
        <div>
          <div class="official-eyebrow text-purple">DIREKTORI PROGRAM &amp; LIVECLASS JIA</div>
          <h2 class="section-title">Semua Kelas Gratis, Liveclass &amp; Program Intensif 2027</h2>
        </div>

        <div class="kl-dir-tabs" role="tablist" aria-label="Filter Program JIA">
          <button type="button" class="kl-dir-tab active" data-kl-filter="all" onclick="klSetProgramFilter('all', this)">Semua</button>
          <button type="button" class="kl-dir-tab" data-kl-filter="gratis" onclick="klSetProgramFilter('gratis', this)">100% Gratis</button>
          <button type="button" class="kl-dir-tab" data-kl-filter="intensif" onclick="klSetProgramFilter('intensif', this)">Intensif &amp; CBT</button>
          <button type="button" class="kl-dir-tab" data-kl-filter="liveclass" onclick="klSetProgramFilter('liveclass', this)">Liveclass Mapel</button>
          <button type="button" class="kl-dir-tab" data-kl-filter="buku" onclick="klSetProgramFilter('buku', this)">Buku &amp; Planner</button>
        </div>
      </div>

      <div class="kl-search-bar" style="margin-bottom: 24px;">
        <div class="kl-search-input-wrap" style="border-right: none;">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
          <input type="text" id="klProgramSearchInput" oninput="klFilterProgramPage()" placeholder="Filter cepat program (misal: Intensif, Starter, Trial, Malming, Matematika, Buku)...">
        </div>
      </div>

      <div class="kl-cards-grid" id="klProgramDirectoryGrid">
        <article class="kl-item-card featured" data-kl-cat="intensif" data-kl-keywords="program intensif belajar tka smp 2027 425000 masterclass kuis 2 minutes hack tryout squad">
          <div class="kl-card-top">
            <span class="kl-badge" style="background:#DC2626; color:#FFFFFF;">CLOSED</span>
            <span class="kl-badge badge-gold">6 HARI/MINGGU</span>
            <span class="kl-badge badge-purple">INTENSIF</span>
          </div>
          <h3 class="kl-card-title">Program Intensif Belajar TKA SMP 2027</h3>
          <div class="kl-card-price">Rp 425.000 <span>/ Tahun (Setara Rp 1.600/hari &middot; Promo s.d 31 Juli 2026)</span></div>
          <ul class="kl-card-specs">
            <li>Jia Masterclass 3x/minggu sampai TKA (Online Zoom + Rekaman &amp; Catatan)</li>
            <li>Jia Kuis Pemantapan 3x/minggu (Online Web Ujian Jia)</li>
            <li>Jia 2 Minutes Hack (Trik cepat menjawab soal TKA &ldquo;2 Menit&rdquo;) &amp; TryOut Bulanan</li>
            <li>Jia Squad Belajar (maks. 10 orang) &amp; Battle Squad berhadiah</li>
          </ul>
          <div class="kl-card-actions">
            <a href="https://wa.me/62895382638129?text=Halo%20Kak%20Azzam%2C%20saya%20mau%20daftar%20Program%20Intensif%20TKA%202027" target="_blank" rel="noopener noreferrer" class="btn kl-btn-primary">Hubungi Kak Azzam &rsaquo;</a>
            <a href="https://its.id/m/JiaTKA2027" target="_blank" rel="noopener noreferrer" class="btn kl-btn-ghost">Buku Panduan</a>
          </div>
        </article>

        <article class="kl-item-card" data-kl-cat="gratis" data-kl-keywords="tka starter class gratis eksklusif bedah kisi kisi strategi belajar uji coba token 4 mapel e-planner 29 agustus 2026">
          <div class="kl-card-top">
            <span class="kl-badge badge-pink">GRATIS · EKSKLUSIF</span>
            <span class="kl-badge badge-outline">SABTU, 29 AGUSTUS 2026 · 19.00 WIB</span>
          </div>
          <h3 class="kl-card-title">TKA Starter Class! (Zoom Meeting)</h3>
          <div class="kl-card-price">Rp 0 <span>(Bonus E-Planner Sukses Belajar TKA)</span></div>
          <ul class="kl-card-specs">
            <li>01. Bedah Kisi-Kisi: materi yang keluar &amp; urutan belajar tepat</li>
            <li>02. Strategi Belajar: bagi waktu &amp; jaga konsistensi</li>
            <li>03. Uji Coba TKA: token ujicoba TKA 4 mapel gratis</li>
            <li>Bonus E-Planner digital untuk semua pendaftar (via Kak Jingga)</li>
          </ul>
          <div class="kl-card-actions">
            <a href="https://jialearning.app/" target="_blank" rel="noopener noreferrer" class="btn kl-btn-primary">Daftar Sekarang &rsaquo;</a>
          </div>
        </article>

        <article class="kl-item-card" data-kl-cat="gratis" data-kl-keywords="trial class gratis kuota terbatas 26 juli 3 agustus 2026 masterclass kuis squad battle hadiah">
          <div class="kl-card-top">
            <span class="kl-badge badge-pink">100% GRATIS</span>
            <span class="kl-badge badge-gold">KUOTA TERBATAS · 26 JULI–3 AGT 2026</span>
          </div>
          <h3 class="kl-card-title">Trial Class Belajar TKA SMP 2027</h3>
          <div class="kl-card-price">Rp 0 <span>(Akses Rekaman &amp; Catatan)</span></div>
          <ul class="kl-card-specs">
            <li>Jia Masterclass 3x (Selasa, Kamis, Sabtu) Online via Zoom</li>
            <li>Jia Kuis Pemantapan 3x seminggu (Web Ujian Jia)</li>
            <li>Jia Squad Belajar (maks. 15 orang) &amp; Battle Squad berhadiah</li>
            <li>Syarat: Follow @jialearning &amp; share info Trial Class ke grup kelas 9</li>
          </ul>
          <div class="kl-card-actions">
            <a href="https://jialearning.app/" target="_blank" rel="noopener noreferrer" class="btn kl-btn-primary">Daftar Trial &rsaquo;</a>
          </div>
        </article>

        <article class="kl-item-card" data-kl-cat="gratis liveclass" data-kl-keywords="malming bersama jia learning siap uts asas setiap sabtu minggu gratis umum saluran belajar">
          <div class="kl-card-top">
            <span class="kl-badge badge-purple">GRATIS - UMUM</span>
            <span class="kl-badge badge-outline">SABTU 19.00 &amp; MINGGU 10.00 WIB</span>
          </div>
          <h3 class="kl-card-title">Malming Bersama &amp; Siap UTS/ASAS</h3>
          <div class="kl-card-price">Terbuka Umum <span>(Zoom Meeting + Tersedia Record)</span></div>
          <ul class="kl-card-specs">
            <li>Persiapan TKA / STS / ASAS / Materi Sekolah tingkat SMP</li>
            <li>Syarat: Tonton video pemantik H-3 &amp; kerjakan kuis (bit.ly/AkunUjian)</li>
            <li>Saluran Belajar: its.id/m/BelajarTKA</li>
            <li>Grup Belajar: bit.ly/kelasgratisjia</li>
          </ul>
          <div class="kl-card-actions">
            <a href="https://its.id/m/BelajarTKA" target="_blank" rel="noopener noreferrer" class="btn kl-btn-primary">Gabung Saluran &rsaquo;</a>
          </div>
        </article>

        <article class="kl-item-card" data-kl-cat="liveclass gratis" data-kl-keywords="liveclass matematika bangun ruang bahasa indonesia bahasa inggris ipa kak maica kak jingga kak maia kak dita ugm uny">
          <div class="kl-card-top">
            <span class="kl-badge badge-purple">LIVE-CLASS MAPEL</span>
            <span class="kl-badge badge-outline">ZOOM MEETING</span>
          </div>
          <h3 class="kl-card-title">Jadwal Live-Class TKA &amp; ASAS</h3>
          <div class="kl-card-price">Gratis <span>(its.id/m/LiveClass_Jia)</span></div>
          <ul class="kl-card-specs">
            <li>#3 Bhs Inggris &mdash; Kak Maia (UGM) &middot; Kam, 2 Jul 2026 (19.15)</li>
            <li>#5 IPA &mdash; Kak Dita (UNY) &middot; Kam, 9 Jul 2026 (19.00)</li>
            <li>#8 B. Indonesia &mdash; Kak Maica (UGM) &middot; Kam, 13 Agt 2026 (19.00)</li>
            <li>#9 &amp; #13 Matematika &mdash; Kak Jingga (UGM) &middot; 27 Agt &amp; 14 Nov 2026</li>
          </ul>
          <div class="kl-card-actions">
            <a href="https://its.id/m/LiveClass_Jia" target="_blank" rel="noopener noreferrer" class="btn kl-btn-primary">Link Liveclass &rsaquo;</a>
          </div>
        </article>

        <article class="kl-item-card" data-kl-cat="buku" data-kl-keywords="buku amazing tka e-planner sukses belajar target jadwal checklist">
          <div class="kl-card-top">
            <span class="kl-badge badge-gold">BUKU &amp; E-PLANNER</span>
            <span class="kl-badge badge-pink">REKOMENDASI</span>
          </div>
          <h3 class="kl-card-title">Buku Amazing TKA &amp; E-Planner</h3>
          <div class="kl-card-price">Paket Pendamping <span>(Cetak &amp; Digital)</span></div>
          <ul class="kl-card-specs">
            <li>Buku Amazing TKA SMP/MTs 2027 (Karya Kak Azzam &amp; Kak Jingga)</li>
            <li>E-Planner Sukses Belajar TKA (Target, Jadwal, Checklist)</li>
            <li>Strategi cepat, latihan soal HOTS &amp; TryOut</li>
            <li>Gratis E-Planner untuk pendaftar Starter &amp; Intensif</li>
          </ul>
          <div class="kl-card-actions">
            <a href="https://amazingbookstore.id/product/amazing-tka-smp-mts-2027" target="_blank" rel="noopener noreferrer" class="btn kl-btn-primary">Dapatkan bukunya &rsaquo;</a>
          </div>
        </article>
      </div>
      <div id="klProgramEmptyState" class="kl-empty-state" style="display: none;">
        Tidak ada program yang cocok dengan pencarianmu. <button type="button" onclick="klResetProgramFilter()" class="kl-reset-link">Tampilkan semua program</button>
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
            <div style="font-size: 0.72rem; font-weight: 800; text-transform: uppercase; color: #C05600; letter-spacing: 0.06em; margin-bottom: 2px;">KONSULTASI AKADEMIK</div>
            <h3 class="consultation-title">Bingung Memilih Paket yang Tepat?</h3>
            <p class="consultation-desc">
              Konsultasikan target SMA impian dan kelemahan belajarmu dengan tim kurikulum JIA untuk rekomendasi paket terbaik.
            </p>
          </div>
        </div>
        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $settings['whatsapp_number'] ?? '6285196906349') }}?text=Halo%20Admin%20JIA%2C%20saya%20ingin%20konsultasi%20pemilihan%20paket%20belajar" target="_blank" rel="noopener noreferrer" class="btn btn-primary" style="padding: 12px 26px;">
          Konsultasi Gratis via WhatsApp
        </a>
      </div>
    </div>
  </section>

</div>
