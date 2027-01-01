<?php

return [

    'brand' => [
        'name' => 'Klinik RUKUN Medika Sentul',
        'logo' => 'logo-rsh-klinik.png',
    ],

    'seo' => [
        'title' => 'Klinik RUKUN Medika Sentul | Dokter Umum, Gigi & Fisioterapi',
        'description' => 'Klinik RUKUN Medika di Sentul menyediakan dokter umum, dokter gigi, IGD, vaksinasi, infus, fisioterapi dan farmasi. Senin–Sabtu 08.00–20.00.',
        'keywords' => 'Klinik Sentul, Klinik Babakan Madang, Klinik RUKUN Medika, Klinik Ramah Lansia Sentul, dokter umum Sentul, dokter gigi Sentul, fisioterapi lansia Sentul, klinik CCRC RUKUN',
    ],

    'contact' => [
        'phone_display' => '0813-1088-2505',
        'phone_tel' => '081310882505',
        'whatsapp_number' => '6281310882505',
        'address' => 'Kawasan Darmawan Park, Jl. Babakan Madang No. 99, Sentul Selatan, Bogor 16810',
        'parking' => 'Tersedia Area Drop-Off Lansia & Parkir Luas',
        'instagram_handle' => '@klinik_rukunmedika',
        'instagram_url' => 'https://instagram.com/klinik_rukunmedika',
        'maps_url' => 'https://maps.google.com/?q=Klinik+Rukun+Medika+Sentul',
        'map_embed_url' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3963.6303673819675!2d106.86253147499336!3d-6.5682500934250765!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69c11c513a9c55%3A0x1913aa9725192c18!2sKlinik%20RUKUN%20Medika!5e0!3m2!1sen!2sid!4v1790936903410!5m2!1sen!2sid',
    ],

    'hours' => [
        'timezone' => 'Asia/Jakarta',
        'days_iso' => [1, 2, 3, 4, 5, 6],
        'open' => '08:00',
        'close' => '20:00',
        'hero_label' => 'Senin–Sabtu | 08.00–20.00',
        'location_label' => 'Senin – Sabtu | 08.00 – 20.00 WIB',
    ],

    'nav' => [
        'links' => [
            ['id' => 'layanan', 'label' => 'Layanan'],
            ['id' => 'dokter', 'label' => 'Dokter'],
            ['label' => 'Informasi', 'children' => [
                ['id' => 'tentang-kami', 'label' => 'Tentang Kami'],
                ['id' => 'faq', 'label' => 'FAQ'],
                ['route' => 'articles.index', 'label' => 'Artikel'],
            ]],
        ],
        'cta' => [
            'label' => 'Kontak Kami',
            'icon' => 'message-circle',
            'type' => 'whatsapp',
            'message' => 'Halo Klinik RUKUN Medika, saya ingin menanyakan informasi lebih lanjut tentang layanan klinik.',
        ],
    ],

    'hero' => [
        'title' => 'Klinik RUKUN Medika Sentul',
        'tagline' => 'Layanan Kesehatan untuk Anda dan Keluarga',
        'paragraphs' => [
            'Klinik RUKUN Medika menyediakan layanan kesehatan yang nyaman dan mudah diakses bagi masyarakat Sentul, Babakan Madang, dan sekitarnya.',
            'Mulai dari dokter umum, dokter gigi, tindakan medis, IGD, vaksinasi, infus, fisioterapi hingga layanan farmasi, kami hadir untuk membantu kebutuhan kesehatan Anda dan keluarga dalam satu lokasi.',
        ],
        'image' => 'keluarga-3-generasi.jpg',
        'image_alt' => 'Keluarga 3 generasi di Klinik RUKUN Medika',
        'badge' => [
            'label' => 'Terjamin',
            'text' => 'Akreditasi Paripurna',
        ],
        'cta' => [
            'label' => 'Kontak Kami',
            'icon' => 'message-circle',
            'type' => 'whatsapp',
        ],
    ],

    'trust' => [
        'title' => 'Klinik Keluarga di Sentul dengan Pelayanan yang Nyaman',
        'paragraphs' => [
            'Berada di kawasan Darmawan Park, Sentul, Klinik RUKUN Medika melayani masyarakat umum dan keluarga dengan pendekatan pelayanan yang ramah, personal, dan efisien.',
            'Klinik kami didukung oleh dokter berpengalaman serta fasilitas yang dirancang agar pasien dapat menjalani pemeriksaan dan perawatan dengan lebih nyaman.',
            'Klinik RUKUN Medika juga mendukung kebutuhan kesehatan penghuni kawasan RUKUN Senior Living, sehingga fasilitas klinik memiliki akses yang ramah bagi senior dan pengguna kursi roda.',
        ],
        'accreditation' => [
            'icon' => 'award',
            'title' => 'Akreditasi Paripurna',
            'text' => 'Klinik RUKUN Medika telah memperoleh Akreditasi Paripurna, memastikan standar mutu keselamatan pasien terjamin secara resmi.',
            'image' => 'sertifikat-akreditasi-klinik-rukun-medika.jpg',
            'image_alt' => 'Sertifikat Akreditasi Paripurna Klinik RUKUN Medika',
        ],
    ],

    'services' => [
        [
            'id' => 'umum',
            'tab' => 'Dokter Umum',
            'title' => 'Dokter Umum',
            'icon' => 'stethoscope',
            'tone' => 'brand',
            'intro' => [
                'Konsultasikan berbagai keluhan kesehatan Anda bersama dokter umum Klinik RUKUN Medika.',
            ],
            'items' => [
                'Konsultasi dan pemeriksaan kesehatan',
                'Pemeriksaan tekanan darah',
                'Pemeriksaan gula darah',
                'Pemeriksaan kondisi kesehatan umum',
                'Penanganan keluhan demam, batuk, flu dan gangguan kesehatan umum',
            ],
            'cta' => [
                'label' => 'Buat Janji Dokter Umum',
                'icon' => 'calendar-plus',
                'type' => 'whatsapp',
                'variant' => 'brand',
                'message' => 'Halo Klinik RUKUN Medika, saya ingin konsultasi/buat janji Dokter Umum.',
            ],
        ],
        [
            'id' => 'gigi',
            'tab' => 'Poli Gigi',
            'title' => 'Poli Gigi',
            'icon' => 'smile',
            'tone' => 'brand',
            'intro' => [
                'Jaga kesehatan gigi dan mulut melalui pemeriksaan dan perawatan bersama dokter gigi Klinik RUKUN Medika di Sentul. Pemeriksaan berkala membantu menemukan masalah gigi sejak dini sebelum berkembang menjadi kondisi yang lebih kompleks.',
            ],
            'items' => [
                'Pemeriksaan gigi rutin',
                'Pembersihan karang gigi',
                'Penambalan gigi',
                'Pencabutan gigi',
                'Pembuatan gigi tiruan',
                'Konsultasi kesehatan gigi dan mulut',
            ],
            'cta' => [
                'label' => 'Reservasi Dokter Gigi',
                'icon' => 'calendar-plus',
                'type' => 'whatsapp',
                'variant' => 'brand',
                'message' => 'Halo Klinik RUKUN Medika, saya ingin reservasi pemeriksaan Poli Gigi.',
            ],
        ],
        [
            'id' => 'igd',
            'tab' => 'IGD & Tindakan Medis',
            'title' => 'IGD & Tindakan Medis',
            'icon' => 'activity',
            'tone' => 'danger',
            'intro' => [
                'Klinik RUKUN Medika menyediakan layanan IGD dan tindakan medis selama jam operasional klinik untuk membantu menangani kondisi yang membutuhkan pemeriksaan dan penanganan segera.',
            ],
            'items' => [
                'Penanganan awal kondisi medis',
                'Perawatan luka',
                'Infus, suntik, nebulizer, pemeriksaan tanda-tanda vital, observasi kondisi pasien, & tindakan medis sesuai indikasi dokter',
            ],
            'note' => [
                'title' => 'Catatan Penting:',
                'text' => 'Untuk kondisi kegawatdaruratan berat yang membutuhkan fasilitas rumah sakit, pasien dapat diarahkan ke fasilitas kesehatan yang sesuai.',
            ],
            'cta' => [
                'label' => 'Hubungi IGD Sekarang',
                'icon' => 'phone-call',
                'type' => 'phone',
                'variant' => 'danger',
            ],
        ],
        [
            'id' => 'fisio',
            'tab' => 'Fisioterapi',
            'title' => 'Fisioterapi',
            'icon' => 'person-standing',
            'tone' => 'brand',
            'intro' => [
                'Layanan fisioterapi Klinik RUKUN Medika membantu pasien menjaga dan meningkatkan fungsi gerak, mobilitas, serta kemampuan menjalankan aktivitas sehari-hari. Program fisioterapi disesuaikan dengan kondisi dan kebutuhan setiap pasien.',
            ],
            'items' => [
                'Pemulihan setelah cedera',
                'Nyeri otot dan sendi',
                'Gangguan mobilitas',
                'Pemulihan pasca operasi, pasca stroke, penurunan kekuatan dan keseimbangan, & kebutuhan latihan gerak pada senior',
            ],
            'cta' => [
                'label' => 'Konsultasi Fisioterapi',
                'icon' => 'message-circle',
                'type' => 'whatsapp',
                'variant' => 'brand',
                'message' => 'Halo Klinik RUKUN Medika, saya ingin konsultasi layanan Fisioterapi.',
            ],
        ],
        [
            'id' => 'vaksin',
            'tab' => 'Vaksinasi',
            'title' => 'Vaksin Influenza & Pneumonia',
            'icon' => 'shield',
            'tone' => 'brand',
            'intro' => [
                'Klinik RUKUN Medika menyediakan layanan vaksin influenza dan vaksin pneumonia untuk membantu melindungi Anda dan keluarga dari infeksi saluran pernapasan.',
            ],
            'items' => [
                'Vaksin influenza untuk perlindungan dari virus influenza musiman',
                'Vaksin pneumonia (pneumokokus) untuk perlindungan dari bakteri penyebab pneumonia',
            ],
            'outro' => 'Konsultasikan terlebih dahulu dengan tim kami untuk mengetahui jenis vaksin, jadwal, dan ketersediaannya. Pemberian vaksin disesuaikan dengan kondisi dan indikasi dokter.',
            'cta' => [
                'label' => 'Tanyakan Ketersediaan Vaksin',
                'icon' => 'message-circle',
                'type' => 'whatsapp',
                'variant' => 'brand',
                'message' => 'Halo Klinik RUKUN Medika, saya ingin menanyakan ketersediaan vaksin influenza dan pneumonia.',
            ],
        ],
        [
            'id' => 'farmasi',
            'tab' => 'Farmasi',
            'title' => 'Obat dan Kebutuhan Kesehatan Lebih Mudah Diakses',
            'icon' => 'pill',
            'tone' => 'brand',
            'intro' => [
                'Layanan farmasi Klinik RUKUN Medika tersedia tidak hanya bagi pasien klinik, tetapi juga untuk masyarakat umum.',
                'Kami menyediakan pilihan obat dan kebutuhan kesehatan dasar. Karena ragam obat yang tersedia masih terbatas, silakan menghubungi kami terlebih dahulu apabila Anda mencari obat tertentu.',
            ],
            'items' => [],
            'cta' => [
                'label' => 'Cek Ketersediaan Obat',
                'icon' => 'search',
                'type' => 'whatsapp',
                'variant' => 'brand',
                'message' => 'Halo Klinik RUKUN Medika, saya ingin menanyakan ketersediaan obat.',
            ],
        ],
    ],

    'doctors' => [
        'title' => 'Jadwal Dokter Klinik RUKUN Medika',
        'note' => 'Jadwal dokter dapat berubah. Disarankan melakukan konfirmasi sebelum berkunjung.',
        'cta' => [
            'label' => 'Konfirmasi Jadwal & Reservasi',
            'type' => 'whatsapp',
            'message' => 'Halo Klinik RUKUN Medika, saya ingin konfirmasi jadwal dan melakukan reservasi.',
        ],
        'items' => [
            ['name' => 'dr. Susy Theresia, MMRs.', 'image' => 'dr-susy-theresia.png', 'schedule' => 'Senin–Sabtu, 08.00–14.00'],
            ['name' => 'dr. Sumina Saleh', 'image' => 'dr-sumina.png', 'schedule' => 'Senin–Sabtu, 14.00–20.00'],
            ['name' => 'drg. Sinka Puji Yuninda, M.T.Kes', 'image' => 'drg-sinka-puji.png', 'schedule' => 'Senin–Rabu, 08.00–14.00'],
            ['name' => 'drg. Anggita Prawesti W', 'image' => 'drg-anggita.png', 'schedule' => 'Kamis–Jumat, 14.00–20.00'],
        ],
    ],

    'why_us' => [
        'title' => 'Pelayanan Kesehatan yang Lebih Nyaman di Sentul',
        'subtitle' => 'Pemeriksaan dan perawatan dilakukan oleh tenaga medis profesional sesuai kebutuhan pasien.',
        'pillars' => [
            ['emoji' => '👨‍⚕️', 'title' => 'Dokter Berpengalaman', 'text' => 'Pemeriksaan dan perawatan dilakukan oleh tenaga medis profesional sesuai kebutuhan pasien.'],
            ['emoji' => '⏳', 'title' => 'Antrean Lebih Singkat', 'text' => 'Kami berupaya memberikan proses pelayanan yang efisien agar waktu tunggu pasien lebih nyaman.'],
            ['emoji' => '❤️', 'title' => 'Pelayanan Ramah', 'text' => 'Tim kami mengutamakan komunikasi yang baik dan pelayanan personal kepada pasien dan keluarga.'],
            ['emoji' => '🏥', 'title' => 'Fasilitas Nyaman', 'text' => 'Lingkungan klinik dirancang agar kunjungan kesehatan terasa lebih nyaman.'],
            ['emoji' => '♿', 'title' => 'Akses Ramah Kursi Roda', 'text' => 'Mendukung pasien dengan keterbatasan mobilitas serta pasien senior.'],
            ['emoji' => '🚗', 'title' => 'Area Parkir Tersedia', 'text' => 'Memberikan kemudahan bagi pasien dan keluarga yang datang menggunakan kendaraan.'],
            ['emoji' => '🏥', 'title' => 'Beragam Layanan dalam Satu Lokasi', 'text' => 'Dokter umum, dokter gigi, tindakan medis, IGD, fisioterapi, vaksinasi dan farmasi tersedia dalam satu fasilitas.', 'wide' => true],
        ],
        'ccrc' => [
            'title' => 'Aksesibilitas & Fasilitas Senior',
            'highlights' => [
                ['icon' => 'accessibility', 'label' => 'Ramp Kursi Roda Luas'],
                ['icon' => 'car', 'label' => 'Drop-off Depan Pintu'],
                ['icon' => 'door-open', 'label' => 'Pintu Wide-Opening'],
                ['icon' => 'heart-handshake', 'label' => 'Pemeriksaan Tanpa Tergesa'],
            ],
        ],
    ],

    'faq' => [
        'title' => 'Pertanyaan Sering Diajukan (FAQ)',
        'items' => [
            ['question' => 'Apakah Klinik RUKUN Medika menerima pasien umum?', 'answer' => 'Ya. Klinik RUKUN Medika terbuka untuk masyarakat umum dan keluarga di Sentul, Babakan Madang, Bogor dan sekitarnya.'],
            ['question' => 'Apakah Klinik RUKUN Medika menerima BPJS?', 'answer' => 'Ya. Klinik RUKUN Medika melayani pasien BPJS Kesehatan.'],
            ['question' => 'Apakah tersedia dokter umum setiap hari?', 'answer' => 'Dokter umum tersedia Senin sampai Sabtu pukul 08.00–20.00, terbagi dalam dua jadwal dokter.'],
            ['question' => 'Apakah tersedia dokter gigi di Klinik RUKUN Medika?', 'answer' => 'Ya. Poli gigi menyediakan pemeriksaan gigi, pembersihan karang gigi, penambalan, pencabutan, pembuatan gigi tiruan dan layanan kesehatan gigi lainnya.'],
            ['question' => 'Apakah bisa melakukan fisioterapi di Klinik RUKUN Medika?', 'answer' => 'Ya. Klinik RUKUN Medika menyediakan layanan fisioterapi untuk membantu pemulihan fungsi gerak, mobilitas dan berbagai kondisi yang membutuhkan rehabilitasi fisik.'],
            ['question' => 'Apakah tersedia vaksin influenza dan pneumonia?', 'answer' => 'Ya. Klinik RUKUN Medika menyediakan vaksin influenza dan vaksin pneumonia sesuai kebutuhan dan ketersediaan stok. Hubungi klinik untuk menanyakan jadwal dan ketersediaan vaksin.'],
            ['question' => 'Apakah farmasi Klinik RUKUN Medika bisa digunakan masyarakat umum?', 'answer' => 'Ya. Farmasi terbuka untuk masyarakat umum. Namun, karena pilihan obat masih terbatas, sebaiknya konfirmasi ketersediaan obat terlebih dahulu melalui WhatsApp.'],
            ['question' => 'Apakah klinik ramah untuk lansia dan pengguna kursi roda?', 'answer' => 'Ya. Klinik memiliki akses kursi roda dan juga mendukung kebutuhan kesehatan penghuni kawasan RUKUN Senior Living.'],
        ],
    ],

    'location' => [
        'title' => 'Klinik RUKUN Medika',
        'maps_label' => 'Buka Maps',
    ],

];
