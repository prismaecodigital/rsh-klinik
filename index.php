<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- SEO Setup -->
  <title>Klinik RUKUN Medika Sentul | Dokter Umum, Gigi & Fisioterapi</title>
  <meta name="description"
    content="Klinik RUKUN Medika di Sentul menyediakan dokter umum, dokter gigi, IGD, vaksinasi, infus, fisioterapi dan farmasi. Senin–Sabtu 08.00–20.00.">
  <meta name="keywords"
    content="Klinik Sentul, Klinik Babakan Madang, Klinik RUKUN Medika, Klinik Ramah Lansia Sentul, dokter umum Sentul, dokter gigi Sentul, fisioterapi lansia Sentul, klinik CCRC RUKUN">

  <!-- Fonts & Icons -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
    rel="stylesheet">
  <script src="https://unpkg.com/lucide@latest"></script>

  <!-- Tailwind CSS (CDN) -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            brand: {
              DEFAULT: '#2E99A3',
              light: '#EAF5F6',
              hover: '#247A83',
              dark: '#1C5E65'
            }
          },
          fontFamily: {
            sans: ['"Plus Jakarta Sans"', 'sans-serif'],
          },
          boxShadow: {
            'soft': '0 4px 40px -2px rgba(46, 153, 163, 0.08)',
          }
        }
      }
    }
  </script>
  <style>
    /* Smooth font resizing transition */
    html {
      transition: font-size 0.3s ease;
      font-size: 16px;
    }

    /* Modern details/summary styling */
    details>summary {
      list-style: none;
    }

    details>summary::-webkit-details-marker {
      display: none;
    }

    /* Tab transitions */
    .tab-content {
      display: none;
      opacity: 0;
      transition: opacity 0.3s ease-in-out;
    }

    .tab-content.active {
      display: block;
      opacity: 1;
    }

    /* Ensure big touch targets on mobile (WCAG AAA Inspired) */
    button,
    a.btn {
      min-height: 48px;
      min-width: 48px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
    }
  </style>
</head>

<body class="bg-white text-slate-800 font-sans antialiased relative">

  <!-- Gradient Background Elements -->
  <div class="fixed inset-0 overflow-hidden pointer-events-none -z-10">
    <div class="absolute top-[-10%] left-[-10%] w-[500px] h-[500px] bg-brand opacity-10 blur-[120px] rounded-full">
    </div>
    <div class="absolute top-[40%] right-[-5%] w-[400px] h-[400px] bg-brand opacity-[0.08] blur-[100px] rounded-full">
    </div>
  </div>

  <!-- Sticky Navigation -->
  <nav class="sticky top-0 z-50 bg-white/80 backdrop-blur-lg border-b border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex justify-between items-center h-20">
        <!-- Logo -->
        <div class="flex-shrink-0 flex items-center">
          <img src="./logo-rsh-klinik.png" alt="Klinik RUKUN Medika Sentul" class="h-12 w-auto">
        </div>

        <!-- Desktop Menu -->
        <div class="hidden md:flex items-center space-x-8">
          <a href="#beranda" class="text-slate-600 hover:text-brand font-medium">Beranda</a>
          <a href="#layanan" class="text-slate-600 hover:text-brand font-medium">Layanan</a>
          <a href="#dokter" class="text-slate-600 hover:text-brand font-medium">Dokter</a>
          <a href="#tentang-kami" class="text-slate-600 hover:text-brand font-medium">Tentang Kami</a>
          <a href="#faq" class="text-slate-600 hover:text-brand font-medium">FAQ</a>
          <a href="#lokasi" class="text-slate-600 hover:text-brand font-medium">Lokasi</a>
        </div>

        <!-- Accessibility & Actions -->
        <div class="hidden md:flex items-center space-x-4">
          <a href="https://wa.me/6281310882505?text=Halo%20Klinik%20RUKUN%20Medika,%20saya%20ingin%20menanyakan%20informasi%20lebih%20lanjut%20tentang%20layanan%20klinik."
            class="btn bg-brand hover:bg-brand-hover text-white px-6 rounded-full font-semibold transition-colors shadow-lg shadow-brand/30 flex gap-2">
            <i data-lucide="message-circle"></i> Kontak Kami
          </a>
        </div>

        <!-- Mobile Menu Button -->
        <div class="md:hidden flex items-center gap-4">
          <button id="mobile-menu-btn" class="text-slate-900">
            <i data-lucide="menu" class="w-8 h-8"></i>
          </button>
        </div>
      </div>
    </div>
    <!-- Mobile Menu Dropdown -->
    <div id="mobile-menu" class="hidden md:hidden bg-white border-b border-slate-100 p-4 absolute w-full shadow-lg">
      <div class="flex flex-col space-y-4 text-lg">
        <a href="#beranda" class="font-medium text-slate-700">Beranda</a>
        <a href="#layanan" class="font-medium text-slate-700">Layanan</a>
        <a href="#dokter" class="font-medium text-slate-700">Dokter</a>
        <a href="#tentang-kami" class="font-medium text-slate-700">Tentang Kami</a>
        <a href="#faq" class="font-medium text-slate-700">FAQ</a>
        <a href="#lokasi" class="font-medium text-slate-700">Lokasi</a>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <section id="beranda" class="pt-16 pb-24 lg:pt-24 lg:pb-32 overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid lg:grid-cols-2 gap-8 lg:gap-12 items-center">
        <!-- Content -->
        <div class="max-w-2xl">
          <div
            class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-brand-light text-brand font-semibold text-sm mb-6 border border-brand/20">
            <i data-lucide="clock" class="w-4 h-4 text-brand"></i> Senin–Sabtu | 08.00–20.00
          </div>
          <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold text-slate-900 leading-tight mb-6">
            Klinik RUKUN Medika Sentul
          </h1>
          <p class="text-2xl font-bold text-brand mb-5 leading-tight">
            Layanan Kesehatan untuk Anda dan Keluarga
          </p>
          <!-- Image/Visual -->
          <div class="relative block lg:hidden mb-12">
            <div
              class="absolute inset-0 bg-gradient-to-tr from-brand to-teal-300 rounded-[2rem] transform rotate-3 scale-105 opacity-20 blur-lg">
            </div>
            <img src="./keluarga-3-generasi.jpg" alt="Keluarga 3 generasi di Klinik RUKUN Medika"
              class="relative rounded-[2rem] shadow-2xl object-cover h-[350px] sm:h-[400px] lg:h-[500px] w-full border-4 border-white">

            <!-- Floating Badge -->
            <div
              class="absolute -bottom-4 sm:-bottom-6 -left-4 sm:-left-6 bg-white p-3 sm:p-4 rounded-2xl shadow-xl border border-slate-100 flex items-center gap-3 sm:gap-4">
              <div
                class="w-10 h-10 sm:w-12 sm:h-12 bg-green-100 rounded-full flex items-center justify-center text-green-600 shrink-0">
                <i data-lucide="shield-check" class="w-5 h-5 sm:w-6 sm:h-6"></i>
              </div>
              <div>
                <p class="text-xs text-slate-500 font-semibold uppercase tracking-wider">Terjamin</p>
                <p class="font-bold text-slate-900 text-sm">Akreditasi Paripurna</p>
              </div>
            </div>
          </div>
          <p class="text-lg text-slate-600 mb-5 leading-relaxed">
            Klinik RUKUN Medika menyediakan layanan kesehatan yang nyaman dan mudah diakses bagi masyarakat Sentul,
            Babakan Madang, dan sekitarnya.
          </p>
          <p class="text-lg text-slate-600 mb-8 leading-relaxed">
            Mulai dari dokter umum, dokter gigi, tindakan medis, IGD, vaksinasi, infus, fisioterapi hingga layanan
            farmasi, kami hadir untuk membantu kebutuhan kesehatan Anda dan keluarga dalam satu lokasi.
          </p>

          <div class="flex flex-col sm:flex-row gap-4 mb-8">
            <a href="https://wa.me/6281310882505"
              class="btn bg-brand hover:bg-brand-hover text-white px-8 rounded-full font-bold text-lg transition-all shadow-lg shadow-brand/30 flex gap-2 w-full sm:w-auto">
              <i data-lucide="message-circle"></i> Kontak Kami
            </a>
          </div>
        </div>

        <!-- Image/Visual -->
        <div class="relative hidden lg:block">
          <div
            class="absolute inset-0 bg-gradient-to-tr from-brand to-teal-300 rounded-[2rem] transform rotate-3 scale-105 opacity-20 blur-lg">
          </div>
          <img src="./keluarga-3-generasi.jpg" alt="Keluarga 3 generasi di Klinik RUKUN Medika"
            class="relative rounded-[2rem] shadow-2xl object-cover h-[350px] sm:h-[400px] lg:h-[500px] w-full border-4 border-white">

          <!-- Floating Badge -->
          <div
            class="absolute -bottom-4 sm:-bottom-6 -left-4 sm:-left-6 bg-white p-3 sm:p-4 rounded-2xl shadow-xl border border-slate-100 flex items-center gap-3 sm:gap-4">
            <div
              class="w-10 h-10 sm:w-12 sm:h-12 bg-green-100 rounded-full flex items-center justify-center text-green-600 shrink-0">
              <i data-lucide="shield-check" class="w-5 h-5 sm:w-6 sm:h-6"></i>
            </div>
            <div>
              <p class="text-xs text-slate-500 font-semibold uppercase tracking-wider">Terjamin</p>
              <p class="font-bold text-slate-900 text-sm">Akreditasi Paripurna</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Trust & CCRC Section -->
  <section id="tentang-kami" class="py-20 bg-slate-50 border-y border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center max-w-3xl mx-auto mb-16">
        <h2 class="text-3xl font-bold text-slate-900 mb-4">Klinik Keluarga di Sentul dengan Pelayanan yang Nyaman</h2>
        <p class="text-lg text-slate-600">Berada di kawasan Darmawan Park, Sentul, Klinik RUKUN Medika melayani
          masyarakat umum dan keluarga dengan pendekatan pelayanan yang ramah, personal, dan efisien.</p>
        <p class="mt-4 text-lg text-slate-600">Klinik kami didukung oleh dokter berpengalaman serta fasilitas yang
          dirancang agar pasien dapat menjalani pemeriksaan dan perawatan dengan lebih nyaman.</p>
        <p class="mt-4 text-lg text-slate-600">Klinik RUKUN Medika juga mendukung kebutuhan kesehatan penghuni kawasan
          RUKUN Senior Living, sehingga fasilitas klinik memiliki akses yang ramah bagi senior dan pengguna kursi roda.
        </p>
      </div>

      <div class="grid md:grid-cols-2 gap-12 items-center">
        <!-- Content -->
        <div>
          <div class="bg-white p-8 rounded-3xl shadow-soft border border-slate-100">
            <div class="w-14 h-14 bg-brand-light rounded-2xl flex items-center justify-center text-brand mb-6">
              <i data-lucide="award" class="w-7 h-7"></i>
            </div>
            <h3 class="text-2xl font-bold text-slate-900 mb-3">Akreditasi Paripurna</h3>
            <p class="text-slate-600 leading-relaxed text-lg">Klinik RUKUN Medika telah memperoleh Akreditasi Paripurna, memastikan standar mutu keselamatan pasien terjamin secara resmi.</p>
          </div>
        </div>

        <!-- Certificate Image -->
        <div>
          <div class="rounded-3xl overflow-hidden shadow-soft border border-slate-100">
            <img src="./sertifikat-akreditasi-klinik-rukun-medika.jpg" alt="Sertifikat Akreditasi Paripurna Klinik RUKUN Medika" class="w-full h-auto object-cover">
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Services Section (Interactive Tabs) -->
  <section id="layanan" class="py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <h2 class="text-3xl md:text-4xl font-bold text-slate-900 mb-12 text-center">Layanan Klinik RUKUN Medika</h2>

      <div class="grid md:grid-cols-2 gap-8 lg:gap-12">
        <!-- Service List -->
        <div class="flex flex-col gap-2" id="service-tabs">
          <button
            class="tab-btn active w-full text-left px-6 py-4 rounded-2xl font-bold text-lg transition-colors bg-brand text-white shadow-md"
            data-target="tab-umum">
            Dokter Umum
          </button>
          <button
            class="tab-btn w-full text-left px-6 py-4 rounded-2xl font-semibold text-lg text-slate-600 hover:bg-slate-50 transition-colors"
            data-target="tab-gigi">
            Poli Gigi
          </button>
          <button
            class="tab-btn w-full text-left px-6 py-4 rounded-2xl font-semibold text-lg text-slate-600 hover:bg-slate-50 transition-colors"
            data-target="tab-igd">
            IGD & Tindakan Medis
          </button>
          <button
            class="tab-btn w-full text-left px-6 py-4 rounded-2xl font-semibold text-lg text-slate-600 hover:bg-slate-50 transition-colors"
            data-target="tab-fisio">
            Fisioterapi
          </button>
          <button
            class="tab-btn w-full text-left px-6 py-4 rounded-2xl font-semibold text-lg text-slate-600 hover:bg-slate-50 transition-colors"
            data-target="tab-vaksin">
            Vaksinasi
          </button>
          <button
            class="tab-btn w-full text-left px-6 py-4 rounded-2xl font-semibold text-lg text-slate-600 hover:bg-slate-50 transition-colors"
            data-target="tab-farmasi">
            Farmasi
          </button>
        </div>

        <!-- Service Description -->
        <div>

          <!-- Dokter Umum -->
          <div id="tab-umum" class="tab-content active bg-slate-50 p-8 md:p-10 rounded-3xl border border-slate-100">
            <div class="flex items-center gap-4 mb-6">
              <div class="p-3 bg-brand text-white rounded-xl"><i data-lucide="stethoscope" class="w-8 h-8"></i></div>
              <h3 class="text-2xl font-bold text-slate-900">Dokter Umum</h3>
            </div>
            <p class="text-lg text-slate-600 mb-6">Konsultasikan berbagai keluhan kesehatan Anda bersama dokter umum
              Klinik RUKUN Medika.</p>
            <ul class="space-y-3 mb-8">
              <li class="flex items-start gap-3 text-slate-700 font-medium"><i data-lucide="check"
                  class="w-5 h-5 text-brand shrink-0 mt-0.5"></i> Konsultasi dan pemeriksaan kesehatan</li>
              <li class="flex items-start gap-3 text-slate-700 font-medium"><i data-lucide="check"
                  class="w-5 h-5 text-brand shrink-0 mt-0.5"></i> Pemeriksaan tekanan darah</li>
              <li class="flex items-start gap-3 text-slate-700 font-medium"><i data-lucide="check"
                  class="w-5 h-5 text-brand shrink-0 mt-0.5"></i> Pemeriksaan gula darah</li>
              <li class="flex items-start gap-3 text-slate-700 font-medium"><i data-lucide="check"
                  class="w-5 h-5 text-brand shrink-0 mt-0.5"></i> Pemeriksaan kondisi kesehatan umum</li>
              <li class="flex items-start gap-3 text-slate-700 font-medium"><i data-lucide="check"
                  class="w-5 h-5 text-brand shrink-0 mt-0.5"></i> Penanganan keluhan demam, batuk, flu dan gangguan
                kesehatan umum</li>
            </ul>
            <a href="https://wa.me/6281310882505?text=Halo%20Klinik%20RUKUN%20Medika,%20saya%20ingin%20konsultasi/buat%20janji%20Dokter%20Umum."
              class="btn bg-brand hover:bg-brand-hover text-white px-8 rounded-full font-bold text-lg inline-flex gap-2 w-full sm:w-auto shadow-md">
              <i data-lucide="calendar-plus"></i> Buat Janji Dokter Umum
            </a>
          </div>

          <!-- Poli Gigi -->
          <div id="tab-gigi" class="tab-content bg-slate-50 p-8 md:p-10 rounded-3xl border border-slate-100">
            <div class="flex items-center gap-4 mb-6">
              <div class="p-3 bg-brand text-white rounded-xl"><i data-lucide="smile" class="w-8 h-8"></i></div>
              <h3 class="text-2xl font-bold text-slate-900">Poli Gigi</h3>
            </div>
            <p class="text-lg text-slate-600 mb-6">Jaga kesehatan gigi dan mulut melalui pemeriksaan dan perawatan
              bersama dokter gigi Klinik RUKUN Medika di Sentul. Pemeriksaan berkala membantu menemukan masalah gigi
              sejak dini sebelum berkembang menjadi kondisi yang lebih kompleks.</p>
            <ul class="space-y-3 mb-8">
              <li class="flex items-start gap-3 text-slate-700 font-medium"><i data-lucide="check"
                  class="w-5 h-5 text-brand shrink-0 mt-0.5"></i> Pemeriksaan gigi rutin</li>
              <li class="flex items-start gap-3 text-slate-700 font-medium"><i data-lucide="check"
                  class="w-5 h-5 text-brand shrink-0 mt-0.5"></i> Pembersihan karang gigi</li>
              <li class="flex items-start gap-3 text-slate-700 font-medium"><i data-lucide="check"
                  class="w-5 h-5 text-brand shrink-0 mt-0.5"></i> Penambalan gigi</li>
              <li class="flex items-start gap-3 text-slate-700 font-medium"><i data-lucide="check"
                  class="w-5 h-5 text-brand shrink-0 mt-0.5"></i> Pencabutan gigi</li>
              <li class="flex items-start gap-3 text-slate-700 font-medium"><i data-lucide="check"
                  class="w-5 h-5 text-brand shrink-0 mt-0.5"></i> Pembuatan gigi tiruan</li>
              <li class="flex items-start gap-3 text-slate-700 font-medium"><i data-lucide="check"
                  class="w-5 h-5 text-brand shrink-0 mt-0.5"></i> Konsultasi kesehatan gigi dan mulut</li>
            </ul>
            <a href="https://wa.me/6281310882505?text=Halo%20Klinik%20RUKUN%20Medika,%20saya%20ingin%20reservasi%20pemeriksaan%20Poli%20Gigi."
              class="btn bg-brand hover:bg-brand-hover text-white px-8 rounded-full font-bold text-lg inline-flex gap-2 w-full sm:w-auto shadow-md">
              <i data-lucide="calendar-plus"></i> Reservasi Dokter Gigi
            </a>
          </div>

          <!-- IGD & Tindakan -->
          <div id="tab-igd" class="tab-content bg-slate-50 p-8 md:p-10 rounded-3xl border border-slate-100">
            <div class="flex items-center gap-4 mb-6">
              <div class="p-3 bg-red-500 text-white rounded-xl"><i data-lucide="activity" class="w-8 h-8"></i></div>
              <h3 class="text-2xl font-bold text-slate-900">IGD & Tindakan Medis</h3>
            </div>
            <p class="text-lg text-slate-600 mb-6">Klinik RUKUN Medika menyediakan layanan IGD dan tindakan medis selama
              jam operasional klinik untuk membantu menangani kondisi yang membutuhkan pemeriksaan dan penanganan
              segera.</p>
            <ul class="space-y-3 mb-6">
              <li class="flex items-start gap-3 text-slate-700 font-medium"><i data-lucide="check"
                  class="w-5 h-5 text-brand shrink-0 mt-0.5"></i> Penanganan awal kondisi medis</li>
              <li class="flex items-start gap-3 text-slate-700 font-medium"><i data-lucide="check"
                  class="w-5 h-5 text-brand shrink-0 mt-0.5"></i> Perawatan luka</li>
              <li class="flex items-start gap-3 text-slate-700 font-medium"><i data-lucide="check"
                  class="w-5 h-5 text-brand shrink-0 mt-0.5"></i> Infus, suntik, nebulizer, pemeriksaan tanda-tanda
                vital, observasi kondisi pasien, & tindakan medis sesuai indikasi dokter</li>
            </ul>
            <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-r-lg mb-8">
              <p class="text-sm text-red-800 font-medium"><strong>Catatan Penting:</strong> Untuk kondisi
                kegawatdaruratan berat yang membutuhkan fasilitas rumah sakit, pasien dapat diarahkan ke fasilitas
                kesehatan yang sesuai.</p>
            </div>
            <a href="tel:081310882505"
              class="btn bg-red-600 hover:bg-red-700 text-white px-8 rounded-full font-bold text-lg inline-flex gap-2 w-full sm:w-auto shadow-md shadow-red-500/30">
              <i data-lucide="phone-call"></i> Hubungi IGD Sekarang
            </a>
          </div>

          <!-- Fisioterapi -->
          <div id="tab-fisio" class="tab-content bg-slate-50 p-8 md:p-10 rounded-3xl border border-slate-100">
            <div class="flex items-center gap-4 mb-6">
              <div class="p-3 bg-brand text-white rounded-xl"><i data-lucide="person-standing" class="w-8 h-8"></i>
              </div>
              <h3 class="text-2xl font-bold text-slate-900">Fisioterapi</h3>
            </div>
            <p class="text-lg text-slate-600 mb-6">Layanan fisioterapi Klinik RUKUN Medika membantu pasien menjaga dan
              meningkatkan fungsi gerak, mobilitas, serta kemampuan menjalankan aktivitas sehari-hari. Program
              fisioterapi disesuaikan dengan kondisi dan kebutuhan setiap pasien.</p>
            <ul class="space-y-3 mb-8">
              <li class="flex items-start gap-3 text-slate-700 font-medium"><i data-lucide="check"
                  class="w-5 h-5 text-brand shrink-0 mt-0.5"></i> Pemulihan setelah cedera</li>
              <li class="flex items-start gap-3 text-slate-700 font-medium"><i data-lucide="check"
                  class="w-5 h-5 text-brand shrink-0 mt-0.5"></i> Nyeri otot dan sendi</li>
              <li class="flex items-start gap-3 text-slate-700 font-medium"><i data-lucide="check"
                  class="w-5 h-5 text-brand shrink-0 mt-0.5"></i> Gangguan mobilitas</li>
              <li class="flex items-start gap-3 text-slate-700 font-medium"><i data-lucide="check"
                  class="w-5 h-5 text-brand shrink-0 mt-0.5"></i> Pemulihan pasca operasi, pasca stroke, penurunan
                kekuatan dan keseimbangan, & kebutuhan latihan gerak pada senior</li>
            </ul>
            <a href="https://wa.me/6281310882505?text=Halo%20Klinik%20RUKUN%20Medika,%20saya%20ingin%20konsultasi%20layanan%20Fisioterapi."
              class="btn bg-brand hover:bg-brand-hover text-white px-8 rounded-full font-bold text-lg inline-flex gap-2 w-full sm:w-auto shadow-md">
              <i data-lucide="message-circle"></i> Konsultasi Fisioterapi
            </a>
          </div>

          <!-- Vaksinasi -->
          <div id="tab-vaksin" class="tab-content bg-slate-50 p-8 md:p-10 rounded-3xl border border-slate-100">
            <div class="flex items-center gap-4 mb-6">
              <div class="p-3 bg-brand text-white rounded-xl"><i data-lucide="shield" class="w-8 h-8"></i></div>
              <h3 class="text-2xl font-bold text-slate-900">Vaksin Influenza &amp; Pneumonia</h3>
            </div>
            <p class="text-lg text-slate-600 mb-6">Klinik RUKUN Medika menyediakan layanan vaksin influenza dan vaksin
              pneumonia untuk membantu melindungi Anda dan keluarga dari infeksi saluran pernapasan.</p>
            <ul class="space-y-3 mb-6">
              <li class="flex items-start gap-3 text-slate-700 font-medium"><i data-lucide="check"
                  class="w-5 h-5 text-brand shrink-0 mt-0.5"></i> Vaksin influenza untuk perlindungan dari virus influenza musiman</li>
              <li class="flex items-start gap-3 text-slate-700 font-medium"><i data-lucide="check"
                  class="w-5 h-5 text-brand shrink-0 mt-0.5"></i> Vaksin pneumonia (pneumokokus) untuk perlindungan dari bakteri penyebab pneumonia</li>
            </ul>
            <p class="text-lg text-slate-600 mb-8">Konsultasikan terlebih dahulu dengan tim kami untuk mengetahui jenis
              vaksin, jadwal, dan ketersediaannya. Pemberian vaksin disesuaikan dengan kondisi dan indikasi dokter.</p>
            <a href="https://wa.me/6281310882505?text=Halo%20Klinik%20RUKUN%20Medika,%20saya%20ingin%20menanyakan%20ketersediaan%20vaksin%20influenza%20dan%20pneumonia."
              class="btn bg-brand hover:bg-brand-hover text-white px-8 rounded-full font-bold text-lg inline-flex gap-2 w-full sm:w-auto shadow-md">
              <i data-lucide="message-circle"></i> Tanyakan Ketersediaan Vaksin
            </a>
          </div>

          <!-- Farmasi -->
          <div id="tab-farmasi" class="tab-content bg-slate-50 p-8 md:p-10 rounded-3xl border border-slate-100">
            <div class="flex items-center gap-4 mb-6">
              <div class="p-3 bg-brand text-white rounded-xl"><i data-lucide="pill" class="w-8 h-8"></i></div>
              <h3 class="text-2xl font-bold text-slate-900">Obat dan Kebutuhan Kesehatan Lebih Mudah Diakses</h3>
            </div>
            <p class="text-lg text-slate-600 mb-6">Layanan farmasi Klinik RUKUN Medika tersedia tidak hanya bagi pasien
              klinik, tetapi juga untuk masyarakat umum.</p>
            <p class="text-lg text-slate-600 mb-8">Kami menyediakan pilihan obat dan kebutuhan kesehatan dasar. Karena
              ragam obat yang tersedia masih terbatas, silakan menghubungi kami terlebih dahulu apabila Anda mencari
              obat tertentu.</p>
            <a href="https://wa.me/6281310882505?text=Halo%20Klinik%20RUKUN%20Medika,%20saya%20ingin%20menanyakan%20ketersediaan%20obat."
              class="btn bg-brand hover:bg-brand-hover text-white px-8 rounded-full font-bold text-lg inline-flex gap-2 w-full sm:w-auto shadow-md">
              <i data-lucide="search"></i> Cek Ketersediaan Obat
            </a>
          </div>

        </div>
      </div>
    </div>
  </section>

  <!-- Doctor Schedule -->
  <section id="dokter" class="py-20 bg-brand-light">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <h2 class="text-3xl font-bold text-slate-900 mb-10 text-center">Jadwal Dokter Klinik RUKUN Medika</h2>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Doctor Card 1 -->
        <div class="group relative rounded-3xl shadow-soft overflow-hidden border border-brand/10 hover:-translate-y-1 transition-transform bg-white">
          <img src="./dr-susy-theresia.png" alt="dr. Susy Theresia, MMRs." class="w-full h-auto block">
          <!-- Popup Indicator -->
          <div class="absolute top-3 right-3 w-8 h-8 bg-white/90 backdrop-blur-sm rounded-full flex items-center justify-center text-brand shadow-sm border border-brand/10 group-hover:scale-110 transition-transform">
            <i data-lucide="clock" class="w-4 h-4"></i>
          </div>
          <!-- Popup Schedule -->
          <div class="absolute bottom-4 left-4 right-4 opacity-0 translate-y-4 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-300 pointer-events-none">
            <div class="bg-brand text-white p-3 rounded-2xl shadow-xl text-center">
              <p class="text-[10px] font-bold">Senin–Sabtu, 08.00–14.00</p>
            </div>
          </div>
        </div>

        <!-- Doctor Card 2 -->
        <div class="group relative rounded-3xl shadow-soft overflow-hidden border border-brand/10 hover:-translate-y-1 transition-transform bg-white">
          <img src="./dr-sumina.png" alt="dr. Sumina Saleh" class="w-full h-auto block">
          <!-- Popup Indicator -->
          <div class="absolute top-3 right-3 w-8 h-8 bg-white/90 backdrop-blur-sm rounded-full flex items-center justify-center text-brand shadow-sm border border-brand/10 group-hover:scale-110 transition-transform">
            <i data-lucide="clock" class="w-4 h-4"></i>
          </div>
          <!-- Popup Schedule -->
          <div class="absolute bottom-4 left-4 right-4 opacity-0 translate-y-4 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-300 pointer-events-none">
            <div class="bg-brand text-white p-3 rounded-2xl shadow-xl text-center">
              <p class="text-[10px] font-bold">Senin–Sabtu, 14.00–20.00</p>
            </div>
          </div>
        </div>

        <!-- Doctor Card 3 -->
        <div class="group relative rounded-3xl shadow-soft overflow-hidden border border-brand/10 hover:-translate-y-1 transition-transform bg-white">
          <img src="./drg-sinka-puji.png" alt="drg. Sinka Puji Yuninda, M.T.Kes" class="w-full h-auto block">
          <!-- Popup Indicator -->
          <div class="absolute top-3 right-3 w-8 h-8 bg-white/90 backdrop-blur-sm rounded-full flex items-center justify-center text-brand shadow-sm border border-brand/10 group-hover:scale-110 transition-transform">
            <i data-lucide="clock" class="w-4 h-4"></i>
          </div>
          <!-- Popup Schedule -->
          <div class="absolute bottom-4 left-4 right-4 opacity-0 translate-y-4 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-300 pointer-events-none">
            <div class="bg-brand text-white p-3 rounded-2xl shadow-xl text-center">
              <p class="text-[10px] font-bold">Senin–Rabu, 08.00–14.00</p>
            </div>
          </div>
        </div>

        <!-- Doctor Card 4 -->
        <div class="group relative rounded-3xl shadow-soft overflow-hidden border border-brand/10 hover:-translate-y-1 transition-transform bg-white">
          <img src="./drg-anggita.png" alt="drg. Anggita Prawesti W" class="w-full h-auto block">
          <!-- Popup Indicator -->
          <div class="absolute top-3 right-3 w-8 h-8 bg-white/90 backdrop-blur-sm rounded-full flex items-center justify-center text-brand shadow-sm border border-brand/10 group-hover:scale-110 transition-transform">
            <i data-lucide="clock" class="w-4 h-4"></i>
          </div>
          <!-- Popup Schedule -->
          <div class="absolute bottom-4 left-4 right-4 opacity-0 translate-y-4 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-300 pointer-events-none">
            <div class="bg-brand text-white p-3 rounded-2xl shadow-xl text-center">
              <p class="text-[10px] font-bold">Kamis–Jumat, 14.00–20.00</p>
            </div>
          </div>
        </div>
      </div>

      <div class="mt-8 text-center">
        <p class="text-sm text-slate-500 font-medium mb-4">Jadwal dokter dapat berubah. Disarankan melakukan konfirmasi sebelum berkunjung.</p>
        <a href="https://wa.me/6281310882505?text=Halo%20Klinik%20RUKUN%20Medika,%20saya%20ingin%20konfirmasi%20jadwal%20dan%20melakukan%20reservasi."
          target="_blank" rel="noopener noreferrer"
          class="btn inline-flex items-center justify-center gap-2 rounded-xl bg-brand hover:bg-brand-hover text-white px-8 py-3 font-bold transition-colors">
          Konfirmasi Jadwal & Reservasi
        </a>
      </div>
    </div>
  </section>

  <!-- Mengapa Memilih Kami & Fasilitas Senior -->
  <section id="fasilitas" class="py-24 relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-b from-white to-slate-50 -z-10"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="mb-16">
        <h2 class="text-3xl md:text-4xl font-bold text-slate-900 mb-4 text-center">Pelayanan Kesehatan yang Lebih Nyaman
          di Sentul</h2>
        <p class="text-lg text-slate-600 text-center">Pemeriksaan dan perawatan dilakukan oleh tenaga medis profesional
          sesuai kebutuhan pasien.</p>
      </div>

      <!-- 7 Pillars Grid -->
      <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-16">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100"><span
            class="text-3xl block mb-3">👨‍⚕️</span>
          <h4 class="font-bold text-slate-900 mb-1">Dokter Berpengalaman</h4>
          <p class="text-sm text-slate-600">Pemeriksaan dan perawatan dilakukan oleh tenaga medis profesional sesuai
            kebutuhan pasien.</p>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100"><span
            class="text-3xl block mb-3">⏳</span>
          <h4 class="font-bold text-slate-900 mb-1">Antrean Lebih Singkat</h4>
          <p class="text-sm text-slate-600">Kami berupaya memberikan proses pelayanan yang efisien agar waktu tunggu
            pasien lebih nyaman.</p>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100"><span
            class="text-3xl block mb-3">❤️</span>
          <h4 class="font-bold text-slate-900 mb-1">Pelayanan Ramah</h4>
          <p class="text-sm text-slate-600">Tim kami mengutamakan komunikasi yang baik dan pelayanan personal kepada
            pasien dan keluarga.</p>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100"><span
            class="text-3xl block mb-3">🏥</span>
          <h4 class="font-bold text-slate-900 mb-1">Fasilitas Nyaman</h4>
          <p class="text-sm text-slate-600">Lingkungan klinik dirancang agar kunjungan kesehatan terasa lebih nyaman.
          </p>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100"><span
            class="text-3xl block mb-3">♿</span>
          <h4 class="font-bold text-slate-900 mb-1">Akses Ramah Kursi Roda</h4>
          <p class="text-sm text-slate-600">Mendukung pasien dengan keterbatasan mobilitas serta pasien senior.</p>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100"><span
            class="text-3xl block mb-3">🚗</span>
          <h4 class="font-bold text-slate-900 mb-1">Area Parkir Tersedia</h4>
          <p class="text-sm text-slate-600">Memberikan kemudahan bagi pasien dan keluarga yang datang menggunakan
            kendaraan.</p>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 sm:col-span-2 lg:col-span-2"><span
            class="text-3xl block mb-3">🏥</span>
          <h4 class="font-bold text-slate-900 mb-1">Beragam Layanan dalam Satu Lokasi</h4>
          <p class="text-sm text-slate-600">Dokter umum, dokter gigi, tindakan medis, IGD, fisioterapi, vaksinasi dan
            farmasi tersedia dalam satu fasilitas.</p>
        </div>
      </div>

      <!-- CCRC Highlights -->
      <div class="bg-brand text-white rounded-[2rem] p-8 md:p-12 shadow-xl shadow-brand/20">
        <h3 class="text-2xl font-bold mb-8 text-center border-b border-white/20 pb-6">Aksesibilitas & Fasilitas Senior
        </h3>
        <div class="grid sm:grid-cols-2 md:grid-cols-4 gap-6 text-center">
          <div class="flex flex-col items-center">
            <div class="bg-white/20 p-4 rounded-full mb-4"><i data-lucide="accessibility" class="w-8 h-8"></i></div><span
              class="font-semibold text-lg">Ramp Kursi Roda Luas</span>
          </div>
          <div class="flex flex-col items-center">
            <div class="bg-white/20 p-4 rounded-full mb-4"><i data-lucide="car" class="w-8 h-8"></i></div><span
              class="font-semibold text-lg">Drop-off Depan Pintu</span>
          </div>
          <div class="flex flex-col items-center">
            <div class="bg-white/20 p-4 rounded-full mb-4"><i data-lucide="door-open" class="w-8 h-8"></i></div><span
              class="font-semibold text-lg">Pintu Wide-Opening</span>
          </div>
          <div class="flex flex-col items-center">
            <div class="bg-white/20 p-4 rounded-full mb-4"><i data-lucide="heart-handshake" class="w-8 h-8"></i></div>
            <span class="font-semibold text-lg">Pemeriksaan Tanpa Tergesa</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- FAQ Section -->
  <section id="faq" class="py-20 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
      <h2 class="text-3xl font-bold text-slate-900 mb-10 text-center">Pertanyaan Sering Diajukan (FAQ)</h2>
      <div class="space-y-4">

        <details class="group bg-slate-50 border border-slate-100 rounded-2xl open:bg-brand-light transition-colors">
          <summary
            class="flex justify-between items-center font-bold cursor-pointer list-none p-6 text-slate-900 group-open:text-brand">
            <span>Apakah Klinik RUKUN Medika menerima pasien umum?</span>
            <span class="transition group-open:rotate-180"><i data-lucide="chevron-down" class="w-5 h-5"></i></span>
          </summary>
          <div class="text-slate-600 pb-6 px-6 leading-relaxed">
            Ya. Klinik RUKUN Medika terbuka untuk masyarakat umum dan keluarga di Sentul, Babakan Madang, Bogor dan
            sekitarnya.
          </div>
        </details>

        <details class="group bg-slate-50 border border-slate-100 rounded-2xl open:bg-brand-light transition-colors">
          <summary
            class="flex justify-between items-center font-bold cursor-pointer list-none p-6 text-slate-900 group-open:text-brand">
            <span>Apakah Klinik RUKUN Medika menerima BPJS?</span>
            <span class="transition group-open:rotate-180"><i data-lucide="chevron-down" class="w-5 h-5"></i></span>
          </summary>
          <div class="text-slate-600 pb-6 px-6 leading-relaxed">
            Saat ini Klinik RUKUN Medika belum melayani pasien BPJS Kesehatan.
          </div>
        </details>

        <details class="group bg-slate-50 border border-slate-100 rounded-2xl open:bg-brand-light transition-colors">
          <summary
            class="flex justify-between items-center font-bold cursor-pointer list-none p-6 text-slate-900 group-open:text-brand">
            <span>Apakah tersedia dokter umum setiap hari?</span>
            <span class="transition group-open:rotate-180"><i data-lucide="chevron-down" class="w-5 h-5"></i></span>
          </summary>
          <div class="text-slate-600 pb-6 px-6 leading-relaxed">
            Dokter umum tersedia Senin sampai Sabtu pukul 08.00–20.00, terbagi dalam dua jadwal dokter.
          </div>
        </details>

        <details class="group bg-slate-50 border border-slate-100 rounded-2xl open:bg-brand-light transition-colors">
          <summary
            class="flex justify-between items-center font-bold cursor-pointer list-none p-6 text-slate-900 group-open:text-brand">
            <span>Apakah tersedia dokter gigi di Klinik RUKUN Medika?</span>
            <span class="transition group-open:rotate-180"><i data-lucide="chevron-down" class="w-5 h-5"></i></span>
          </summary>
          <div class="text-slate-600 pb-6 px-6 leading-relaxed">
            Ya. Poli gigi menyediakan pemeriksaan gigi, pembersihan karang gigi, penambalan, pencabutan, pembuatan gigi
            tiruan dan layanan kesehatan gigi lainnya.
          </div>
        </details>

        <details class="group bg-slate-50 border border-slate-100 rounded-2xl open:bg-brand-light transition-colors">
          <summary
            class="flex justify-between items-center font-bold cursor-pointer list-none p-6 text-slate-900 group-open:text-brand">
            <span>Apakah bisa melakukan fisioterapi di Klinik RUKUN Medika?</span>
            <span class="transition group-open:rotate-180"><i data-lucide="chevron-down" class="w-5 h-5"></i></span>
          </summary>
          <div class="text-slate-600 pb-6 px-6 leading-relaxed">
            Ya. Klinik RUKUN Medika menyediakan layanan fisioterapi untuk membantu pemulihan fungsi gerak, mobilitas dan
            berbagai kondisi yang membutuhkan rehabilitasi fisik.
          </div>
        </details>

        <details class="group bg-slate-50 border border-slate-100 rounded-2xl open:bg-brand-light transition-colors">
          <summary
            class="flex justify-between items-center font-bold cursor-pointer list-none p-6 text-slate-900 group-open:text-brand">
            <span>Apakah tersedia vaksin influenza dan pneumonia?</span>
            <span class="transition group-open:rotate-180"><i data-lucide="chevron-down" class="w-5 h-5"></i></span>
          </summary>
          <div class="text-slate-600 pb-6 px-6 leading-relaxed">
            Ya. Klinik RUKUN Medika menyediakan vaksin influenza dan vaksin pneumonia sesuai kebutuhan dan ketersediaan
            stok. Hubungi klinik untuk menanyakan jadwal dan ketersediaan vaksin.
          </div>
        </details>

        <details class="group bg-slate-50 border border-slate-100 rounded-2xl open:bg-brand-light transition-colors">
          <summary
            class="flex justify-between items-center font-bold cursor-pointer list-none p-6 text-slate-900 group-open:text-brand">
            <span>Apakah farmasi Klinik RUKUN Medika bisa digunakan masyarakat umum?</span>
            <span class="transition group-open:rotate-180"><i data-lucide="chevron-down" class="w-5 h-5"></i></span>
          </summary>
          <div class="text-slate-600 pb-6 px-6 leading-relaxed">
            Ya. Farmasi terbuka untuk masyarakat umum. Namun, karena pilihan obat masih terbatas, sebaiknya konfirmasi
            ketersediaan obat terlebih dahulu melalui WhatsApp.
          </div>
        </details>

        <details class="group bg-slate-50 border border-slate-100 rounded-2xl open:bg-brand-light transition-colors">
          <summary
            class="flex justify-between items-center font-bold cursor-pointer list-none p-6 text-slate-900 group-open:text-brand">
            <span>Apakah klinik ramah untuk lansia dan pengguna kursi roda?</span>
            <span class="transition group-open:rotate-180"><i data-lucide="chevron-down" class="w-5 h-5"></i></span>
          </summary>
          <div class="text-slate-600 pb-6 px-6 leading-relaxed">
            Ya. Klinik memiliki akses kursi roda dan juga mendukung kebutuhan kesehatan penghuni kawasan RUKUN Senior
            Living.
          </div>
        </details>
      </div>
    </div>
  </section>

  <!-- Location & Map -->
  <section id="lokasi" class="py-20 bg-slate-50 border-t border-slate-100 pb-32 md:pb-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div
        class="grid lg:grid-cols-2 gap-8 items-center bg-white rounded-3xl p-4 md:p-8 shadow-soft border border-slate-100">
        <!-- Map iframe placeholder (replace src with real embed link) -->
        <div class="rounded-2xl overflow-hidden h-[400px] bg-slate-200">
          <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3963.6303673819675!2d106.86253147499336!3d-6.5682500934250765!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69c11c513a9c55%3A0x1913aa9725192c18!2sKlinik%20RUKUN%20Medika!5e0!3m2!1sen!2sid!4v1790936903410!5m2!1sen!2sid"
            width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
        <!-- Contact Info -->
        <div class="p-4 md:p-8">
          <h2 class="text-3xl font-bold text-slate-900 mb-6">Klinik RUKUN Medika</h2>

          <div class="space-y-6 mb-8">
            <div class="flex gap-4 items-start">
              <div class="mt-1 text-brand"><i data-lucide="map-pin" class="w-6 h-6"></i></div>
              <div>
                <h4 class="font-bold text-slate-900">Alamat Lengkap</h4>
                <p class="text-slate-600 mt-1">Kawasan Darmawan Park, Jl. Babakan Madang No. 99, Sentul Selatan, Bogor
                  16810</p>
              </div>
            </div>
            <div class="flex gap-4 items-start">
              <div class="mt-1 text-brand"><i data-lucide="clock" class="w-6 h-6"></i></div>
              <div>
                <h4 class="font-bold text-slate-900">Jam Operasional</h4>
                <p class="text-slate-600 mt-1">Senin – Sabtu | 08.00 – 20.00 WIB</p>
              </div>
            </div>
            <div class="flex gap-4 items-start">
              <div class="mt-1 text-brand"><i data-lucide="car" class="w-6 h-6"></i></div>
              <div>
                <h4 class="font-bold text-slate-900">Info Area Parkir</h4>
                <p class="text-slate-600 mt-1">Tersedia Area Drop-Off Lansia & Parkir Luas</p>
              </div>
            </div>
            <div class="flex gap-4 items-start">
              <div class="mt-1 text-brand"><i data-lucide="camera" class="w-6 h-6"></i></div>
              <div>
                <h4 class="font-bold text-slate-900">Instagram</h4>
                <p class="text-slate-600 mt-1"><a href="https://instagram.com/klinik_rukunmedika" target="_blank" rel="noopener noreferrer" class="text-brand hover:text-slate-900 transition-colors font-semibold">@klinik_rukunmedika</a></p>
              </div>
            </div>
          </div>

          <div class="flex flex-col sm:flex-row gap-4">
            <a href="https://maps.google.com/?q=Klinik+Rukun+Medika+Sentul" target="_blank" rel="noopener noreferrer"
              class="btn bg-slate-900 hover:bg-slate-800 text-white px-6 py-3 rounded-xl font-bold text-center transition-colors flex justify-center gap-2">
              <i data-lucide="navigation"></i> Buka Maps
            </a>
            <a href="tel:081310882505"
              class="btn bg-white hover:bg-slate-50 text-slate-800 border-2 border-slate-200 px-6 py-3 rounded-xl font-bold text-center transition-colors flex justify-center gap-2">
              <i data-lucide="phone"></i> 0813-1088-2505
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="bg-slate-900 text-slate-400 py-10 text-center pb-32 md:pb-10">
    <div class="max-w-7xl mx-auto px-4">
      <p>&copy; 2026 Klinik RUKUN Medika Sentul. All rights reserved.</p>
    </div>
  </footer>

  <!-- Mobile Floating Action Bar -->
  <div
    class="md:hidden fixed bottom-0 left-0 w-full z-50 bg-white border-t border-slate-200 shadow-[0_-4px_20px_rgba(0,0,0,0.05)] p-2">
    <div class="grid grid-cols-2 gap-2">
      <a href="tel:081310882505"
        class="btn flex flex-col items-center justify-center bg-slate-50 text-slate-800 rounded-xl py-2 active:bg-slate-100">
        <i data-lucide="phone" class="w-5 h-5 mb-1"></i>
        <span class="text-xs font-bold">Telepon</span>
      </a>
      <a href="https://wa.me/6281310882505"
        class="btn flex flex-col items-center justify-center bg-brand text-white rounded-xl py-2 active:bg-brand-hover shadow-md">
        <i data-lucide="message-circle" class="w-5 h-5 mb-1"></i>
        <span class="text-xs font-bold">WhatsApp</span>
      </a>
    </div>
  </div>

  <!-- Initialization Scripts -->
  <script>
    // Initialize Lucide Icons
    if (window.lucide) lucide.createIcons();

    // Font Size Accessibility Toggle Logic
    let fontMultiplier = 1;
    function changeFontSize(step) {
      fontMultiplier += (step * 0.1);
      if (fontMultiplier < 0.9) fontMultiplier = 0.9;
      if (fontMultiplier > 1.3) fontMultiplier = 1.3;
      document.documentElement.style.fontSize = `${16 * fontMultiplier}px`;
    }

    // Mobile Menu Toggle
    const menuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    menuBtn.addEventListener('click', () => {
      mobileMenu.classList.toggle('hidden');
    });

    // Tabs Logic for Services
    const tabBtns = document.querySelectorAll('.tab-btn');
    const tabContents = document.querySelectorAll('.tab-content');

    tabBtns.forEach(btn => {
      btn.addEventListener('click', () => {
        // Remove active classes
        tabBtns.forEach(b => {
          b.classList.remove('bg-brand', 'text-white', 'shadow-md');
          b.classList.add('text-slate-600', 'hover:bg-slate-50');
        });
        tabContents.forEach(c => c.classList.remove('active'));

        // Add active to clicked
        btn.classList.remove('text-slate-600', 'hover:bg-slate-50');
        btn.classList.add('bg-brand', 'text-white', 'shadow-md');

        // Show content
        const targetId = btn.getAttribute('data-target');
        document.getElementById(targetId).classList.add('active');
      });
    });
  </script>
</body>

</html>