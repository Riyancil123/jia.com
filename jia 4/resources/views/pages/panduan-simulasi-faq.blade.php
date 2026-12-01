<!-- ==================== VIEW: FAQ & PUSAT BANTUAN ==================== -->
<div id="view-panduan-simulasi-faq" class="tab-content">

  <!-- FAQ Hero Section -->
  <section class="hero-section" id="faq-section" style="padding-bottom: 24px;">
    <div class="hero-glow-bg"></div>
    <div class="container">
      <div style="max-width: 760px;">
        <div class="badge-soft" style="margin-bottom: 16px;">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
          <span>PUSAT BANTUAN RESMI JIA LEARNING</span>
        </div>
        <h1 class="hero-title" style="margin-bottom: 14px;">
          Pertanyaan yang Sering Ditanyakan<br>
          (FAQ)
        </h1>
        <p class="hero-subtitle">
          Temukan jawaban seputar program belajar, simulasi CBT, jadwal bimbingan, hingga fasilitas modul dan pendampingan oleh JIA Learning.
        </p>

        <!-- Live Search Box -->
        <div class="faq-search-box">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#8E8699" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 10px; flex-shrink: 0;">
            <circle cx="11" cy="11" r="8"></circle>
            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
          </svg>
          <input type="text" id="faqSearchInput" class="faq-search-input" placeholder="Ketik kata kunci (misal: simulasi CBT, cara daftar, jadwal mentoring)...">
          <button type="button" class="faq-search-btn" onclick="document.getElementById('faqSearchInput')?.dispatchEvent(new Event('input'))">Cari Solusi</button>
        </div>
      </div>
    </div>
  </section>

  <!-- Two Column Layout: FAQ Accordion + Help Sidebar -->
  <section class="section-pilar" style="padding-top: 10px; padding-bottom: 40px;">
    <div class="container faq-layout-grid">
      <!-- Left: Accordion List -->
      <div class="accordion-list" id="faqAccordionList">
        @php
          $allFaqItems = \App\Models\Faq::where('is_active', true)->orderBy('sort_order')->get();
        @endphp

        @forelse ($allFaqItems as $idx => $f)
          <div class="accordion-item {{ $idx === 0 ? 'active' : '' }}" data-group="faq-items">
            <div class="accordion-header">
              <div class="accordion-question-wrap">
                <span class="accordion-num">{{ sprintf('%02d', $idx + 1) }}</span>
                <span class="accordion-question">{{ $f->question }}</span>
              </div>
              <div class="accordion-icon-toggle">+</div>
            </div>
            <div class="accordion-body">
              <div class="accordion-answer">
                {{ $f->answer }}
              </div>
            </div>
          </div>
        @empty
          <div class="accordion-item active">
            <div class="accordion-header">
              <div class="accordion-question-wrap">
                <span class="accordion-num">01</span>
                <span class="accordion-question">Apa saja yang didapatkan di program TKA Master Class?</span>
              </div>
              <div class="accordion-icon-toggle">+</div>
            </div>
            <div class="accordion-body">
              <div class="accordion-answer">
                Siswa mendapatkan modul materi digital &amp; cetak lengkap, akses simulasi CBT 1 tahun, 40+ sesi kelas live intensif, bank 2.500+ soal HOTS berstandar seleksi SMA Unggulan, serta grup pendampingan bersama mentor.
              </div>
            </div>
          </div>
        @endforelse

        <!-- Extra FAQ from Canva PDF Page 11 (TKA Starter Class) -->
        <div class="accordion-item" data-group="faq-items">
          <div class="accordion-header">
            <div class="accordion-question-wrap">
              <span class="accordion-num">+1</span>
              <span class="accordion-question">Gratis kak untuk TKA Starter Class?</span>
            </div>
            <div class="accordion-icon-toggle">+</div>
          </div>
          <div class="accordion-body">
            <div class="accordion-answer">
              Gratis 100% untuk TKA Starter Class! Selain itu ada juga Trial Class dan Malming Bersama JIA Learning yang terbuka gratis untuk umum.
            </div>
          </div>
        </div>
        <div class="accordion-item" data-group="faq-items">
          <div class="accordion-header">
            <div class="accordion-question-wrap">
              <span class="accordion-num">+2</span>
              <span class="accordion-question">E-Planner Sukses Belajar TKA itu apa?</span>
            </div>
            <div class="accordion-icon-toggle">+</div>
          </div>
          <div class="accordion-body">
            <div class="accordion-answer">
              E-Planner itu planner belajar digital khusus TKA. Isinya ada target, jadwal, checklist materi, dan tracking progres belajar kamu sehingga belajarnya lebih terarah dan tidak asal belajar.
            </div>
          </div>
        </div>
        <div class="accordion-item" data-group="faq-items">
          <div class="accordion-header">
            <div class="accordion-question-wrap">
              <span class="accordion-num">+3</span>
              <span class="accordion-question">Cara daftarnya gimana?</span>
            </div>
            <div class="accordion-icon-toggle">+</div>
          </div>
          <div class="accordion-body">
            <div class="accordion-answer">
              Langsung chat Kak Jingga di WhatsApp 0895-4219-85368 (untuk Starter Class / Trial Class) atau Kak Azzam di +62 895 3826 38129 (untuk Program Intensif) nanti langsung dibantu daftar.
            </div>
          </div>
        </div>
        <div class="accordion-item" data-group="faq-items">
          <div class="accordion-header">
            <div class="accordion-question-wrap">
              <span class="accordion-num">+4</span>
              <span class="accordion-question">Kapan pelaksanaannya dan berapa kali?</span>
            </div>
            <div class="accordion-icon-toggle">+</div>
          </div>
          <div class="accordion-body">
            <div class="accordion-answer">
              TKA Starter Class dilaksanakan 1 kali pada Sabtu, 29 Agustus 2026 pukul 19.00 WIB–selesai via Zoom Meeting. Sedangkan Program Intensif berjalan 6 hari belajar per minggu.
            </div>
          </div>
        </div>
        <div class="accordion-item" data-group="faq-items">
          <div class="accordion-header">
            <div class="accordion-question-wrap">
              <span class="accordion-num">+5</span>
              <span class="accordion-question">Kalau berhalangan hadir Zoom Liveclass bagaimana?</span>
            </div>
            <div class="accordion-icon-toggle">+</div>
          </div>
          <div class="accordion-body">
            <div class="accordion-answer">
              Tenang, ada rekaman (record) dan Zoom-nya santai, yang penting kamu sudah terdaftar dulu.
            </div>
          </div>
        </div>
      </div>

      <!-- Right: Sidebar Help Cards (Matches benchmark_faq.html layout cleanly) -->
      <aside class="faq-sidebar">
        <div class="faq-help-card">
          <div class="faq-help-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M3 18v-6a9 9 0 0 1 18 0v6"></path>
              <path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"></path>
            </svg>
          </div>
          <h3 class="faq-help-title">Masih Punya Pertanyaan?</h3>
          <p class="faq-help-desc">
            Jika pertanyaanmu belum terjawab di sini, tim konsultan pendidikan JIA siap membantu menjelaskan detail program dan proses pendaftaran.
          </p>
          <div class="faq-help-info-pill">
            <div>Waktu Konsultasi Aktif:</div>
            <strong>Senin - Minggu (08.00 - 20.00 WIB)</strong>
          </div>
          <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $settings['whatsapp_number'] ?? '6285196906349') }}?text=Halo%20Admin%20JIA%2C%20saya%20punya%20pertanyaan%20seputar%20bimbingan" target="_blank" rel="noopener noreferrer" class="btn btn-primary" style="width: 100%; padding: 12px 18px;">
            Chat via WhatsApp Admin
          </a>
        </div>

        <div class="faq-demo-cbt-card">
          <div style="margin-bottom: 10px; color: #FEA619;">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
              <line x1="8" y1="21" x2="16" y2="21"></line>
              <line x1="12" y1="17" x2="12" y2="21"></line>
            </svg>
          </div>
          <h4 class="demo-cbt-title">Pilihan Paket &amp; Simulasi CBT</h4>
          <p class="demo-cbt-desc">
            Siap mencoba simulasi Computer Based Test atau melihat rincian paket belajar kami?
          </p>
          <button type="button" onclick="switchView('paket-bimbingan')" class="btn btn-white" style="font-size: 0.82rem; padding: 9px 16px; width: 100%;">
            Lihat Program Belajar &rsaquo;
          </button>
        </div>
      </aside>
    </div>
  </section>

</div>
