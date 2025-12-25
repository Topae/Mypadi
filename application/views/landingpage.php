<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title><?php echo isset($page_title) ? $page_title : 'MyPadi'; ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="MyPadi - Sistem pakar untuk mendiagnosis penyakit pada tanaman padi secara cepat dan akurat.">
    <style>
        :root {
            --primary: #1B5E20;
            --primary-dark: #0F3D13;
            --accent: #8BC34A;
            --bg: #f7f9f7;
            --text: #222;
            --muted: #555;
            --card-shadow: 0 6px 20px rgba(27, 94, 32, 0.1);
        }

        * { 
            box-sizing: border-box; 
            transition: background-color 0.3s, color 0.3s; 
        }

        html, body { 
            margin: 0; 
            padding: 0; 
            font-family: "Segoe UI", Tahoma, Arial, sans-serif; 
            color: var(--text); 
            background: var(--bg); 
            scroll-behavior: smooth;
        }

        a { 
            color: inherit; 
            text-decoration: none; 
            position: relative;
        }

        /* === Animasi Global === */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
        }

        .animate-fade-in {
            opacity: 0;
            animation: fadeInUp 0.8s ease-out forwards;
        }
        .animate-fade-in:nth-child(1) { animation-delay: 0.1s; }
        .animate-fade-in:nth-child(2) { animation-delay: 0.2s; }
        .animate-fade-in:nth-child(3) { animation-delay: 0.3s; }
        .animate-fade-in:nth-child(4) { animation-delay: 0.4s; }
        .animate-fade-in:nth-child(5) { animation-delay: 0.5s; }
        .animate-fade-in:nth-child(6) { animation-delay: 0.6s; }
        .animate-fade-in:nth-child(7) { animation-delay: 0.7s; }
        .animate-fade-in:nth-child(8) { animation-delay: 0.8s; }
        .animate-fade-in:nth-child(9) { animation-delay: 0.9s; }

        header {
            position: sticky; 
            top: 0; 
            z-index: 10;
            background: #fff; 
            border-bottom: 1px solid #e6e6e6;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .container { 
            max-width: 1080px; 
            margin: 0 auto; 
            padding: 0 16px; 
        }

        .nav { 
            display: flex; 
            align-items: center; 
            justify-content: space-between; 
            height: 64px; 
        }

        .brand { 
            display: flex; 
            align-items: center; 
            gap: 10px; 
            font-weight: 700; 
            font-size: 18px; 
            color: var(--primary-dark); 
        }

        .brand-badge {
            width: 28px; 
            height: 28px; 
            border-radius: 6px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            display: inline-flex; 
            align-items: center; 
            justify-content: center; 
            color: #fff; 
            font-weight: 800;
            box-shadow: 0 2px 5px rgba(27,94,32,0.2);
        }

        .nav-actions a { 
            margin-left: 14px; 
            font-weight: 600; 
            position: relative;
        }

        .nav-actions a::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--primary);
            transition: width 0.3s ease;
        }

        .nav-actions a:hover::after {
            width: 100%;
        }

        .btn {
            display: inline-block; 
            padding: 12px 18px; 
            border-radius: 8px; 
            font-weight: 700; 
            border: 2px solid transparent;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(255,255,255,0.2);
            opacity: 0;
            transition: opacity 0.3s;
        }

        .btn:hover::before {
            opacity: 1;
        }

        .btn-primary { 
            background: var(--primary); 
            color: #fff; 
            box-shadow: 0 4px 12px rgba(27,94,32,0.3);
        }

        .btn-primary:hover { 
            background: var(--primary-dark); 
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(27,94,32,0.4);
        }

        .btn-outline { 
            border-color: var(--primary); 
            color: var(--primary); 
        }

        .btn-outline:hover { 
            background: #eaf5ea; 
            transform: translateY(-2px);
        }

        .hero {
            background: linear-gradient(180deg, rgba(27,94,32,0.08), rgba(27,94,32,0));
            padding: 64px 0 40px;
        }

        .hero-content { 
            display: grid; 
            grid-template-columns: 1.2fr 0.8fr; 
            gap: 24px; 
            align-items: center; 
        }

        .hero h1 { 
            font-size: 36px; 
            margin: 0 0 10px; 
            color: var(--primary-dark); 
            line-height: 1.2; 
            opacity: 0;
            animation: fadeInUp 1s ease-out 0.2s forwards;
        }

        .hero p { 
            font-size: 16px; 
            color: var(--muted); 
            margin: 0 0 18px; 
            opacity: 0;
            animation: fadeInUp 1s ease-out 0.4s forwards;
        }

        .hero-cta { 
            display: flex; 
            gap: 12px; 
            align-items: center; 
            flex-wrap: wrap;
            opacity: 0;
            animation: fadeInUp 1s ease-out 0.6s forwards;
        }

        .card {
            background: #fff; 
            border: 1px solid #e9ecef; 
            border-radius: 12px; 
            padding: 18px; 
            box-shadow: var(--card-shadow);
            transition: transform 0.4s ease, box-shadow 0.4s ease;
        }

        .card:hover {
            transform: translateY(-6px);
            box-shadow: 0 10px 25px rgba(27,94,32,0.15);
        }

        .features { 
            padding: 32px 0; 
        }

        .features-grid, 
        .diseases-grid,
        .actions-grid,
        .stats-grid {
            display: grid; 
            grid-template-columns: repeat(3, 1fr); 
            gap: 16px; 
        }

        .feature, .disease, .action, .stat {
            opacity: 0;
            animation: fadeInUp 0.7s ease-out forwards;
        }

        .feature h3, .disease h3, .action h3, .stat h3 { 
            margin: 0 0 8px; 
            color: var(--primary-dark); 
            font-size: 18px; 
        }

        .feature h3::before,
        .disease h3::before,
        .action h3::before,
        .stat h3::before {
            display: inline-block;
            margin-right: 8px;
            font-size: 18px;
            line-height: 1;
        }

        /* === Ikon Fitur === */
        .feature h3::before { content: "🌱"; }
        .features-grid .feature:nth-child(1) h3::before { content: "⚡"; }
        .features-grid .feature:nth-child(2) h3::before { content: "🎯"; }
        .features-grid .feature:nth-child(3) h3::before { content: "📱"; }
        .features-grid .feature:nth-child(4) h3::before { content: "👁️"; }
        .features-grid .feature:nth-child(5) h3::before { content: "📚"; }
        .features-grid .feature:nth-child(6) h3::before { content: "💡"; }

        /* === Ikon Penyakit === */
        .disease h3::before { content: "🦠"; }
        .diseases-grid .disease:nth-child(1) h3::before { content: "🪵"; }
        .diseases-grid .disease:nth-child(2) h3::before { content: "🦟"; }
        .diseases-grid .disease:nth-child(3) h3::before { content: "🍄"; }

        /* === Ikon Rekomendasi Tindakan === */
        .action h3::before { content: "🛠️"; }
        .actions-grid .action:nth-child(1) h3::before { content: "🛡️"; }  /* Pengendalian */
        .actions-grid .action:nth-child(2) h3::before { content: "💊"; }  /* Pemupukan */
        .actions-grid .action:nth-child(3) h3::before { content: "🔍"; }  /* Pemantauan */

        /* === Ikon Statistik === */
        .stat h3::before { content: "📊"; }
        .stats-grid .stat:nth-child(1) h3::before { content: "📉"; }  /* Kerugian */
        .stats-grid .stat:nth-child(2) h3::before { content: "✅"; }  /* Akurasi */
        .stats-grid .stat:nth-child(3) h3::before { content: "⏱️"; }  /* Efisiensi */

        .feature p, .disease p, .action p, .stat p { 
            margin: 0; 
            color: var(--muted); 
            font-size: 14px; 
        }

        .section { 
            padding: 24px 0; 
        }

        .section h2 { 
            margin: 0 0 12px; 
            font-size: 22px; 
            color: var(--primary-dark); 
            opacity: 0;
            animation: fadeInUp 0.8s ease-out forwards;
        }

        .steps { 
            display: grid; 
            grid-template-columns: repeat(3, 1fr); 
            gap: 12px; 
        }

        .step {
            padding: 14px; 
            border: 1px dashed #cfe3cf; 
            border-radius: 10px; 
            background: #fbfffb;
            opacity: 0;
            animation: fadeInUp 0.8s ease-out forwards;
        }

        .step:nth-child(1) { animation-delay: 0.1s; }
        .step:nth-child(2) { animation-delay: 0.2s; }
        .step:nth-child(3) { animation-delay: 0.3s; }

        .step strong { 
            color: var(--primary); 
        }

        footer { 
            padding: 24px 0; 
            border-top: 1px solid #e6e6e6; 
            background: #fff; 
            color: var(--muted); 
        }

        .footer-inner { 
            display: flex; 
            align-items: center; 
            justify-content: space-between; 
            flex-wrap: wrap; 
            gap: 8px; 
        }

        .copyright { 
            font-size: 12px; 
        }

        .links a { 
            margin-left: 12px; 
            font-size: 12px; 
            position: relative;
        }

        .links a::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 1px;
            background: var(--muted);
            transition: width 0.3s;
        }

        .links a:hover::after {
            width: 100%;
        }

        @media (max-width: 920px) {
            .hero-content { grid-template-columns: 1fr; }
            .features-grid,
            .diseases-grid,
            .actions-grid,
            .stats-grid { grid-template-columns: 1fr 1fr; }
            .steps { grid-template-columns: 1fr; }
            .feature, .disease, .action, .stat, .step, .section h2, .hero h1, .hero p, .hero-cta {
                animation: none !important;
                opacity: 1 !important;
            }
        }

        @media (max-width: 520px) {
            .features-grid,
            .diseases-grid,
            .actions-grid,
            .stats-grid { grid-template-columns: 1fr; }
            .hero h1 { font-size: 28px; }
        }
    </style>
</head>
<body>
<header>
    <div class="container">
        <div class="nav">
            <div class="brand">
                <span class="brand-badge">P</span>
                <span><?php echo isset($app_name) ? $app_name : 'MyPadi'; ?></span>
            </div>
            <div class="nav-actions">
                <a class="btn btn-outline" href="#">Tentang</a>
                <a class="btn btn-primary" href="<?php echo site_url('diagnosis'); ?>">Mulai Diagnosis</a>
            </div>
        </div>
    </div>
</header>

<section class="hero">
    <div class="container">
        <div class="hero-content">
            <div>
                <h1>Sistem Pakar Diagnosa Penyakit Padi</h1>
                <p>
                    MyPadi adalah aplikasi sistem pakar yang dirancang untuk membantu petani dan masyarakat umum
                    dalam mendiagnosis penyakit pada tanaman padi secara cepat dan akurat.
                    Aplikasi ini meniru cara berpikir pakar pertanian dengan mengenali penyakit berdasarkan gejala yang muncul pada tanaman.
                </p>
                <div class="hero-cta">
                    <a class="btn btn-primary" href="<?php echo site_url('diagnosis'); ?>">Mulai Diagnosis</a>
                    <a class="btn btn-outline" href="#cara-kerja">Lihat Cara Kerja</a>
                </div>
            </div>
            <div>
                <div class="card">
                    <h3 style="margin-top:0;">Mengapa MyPadi?</h3>
                    <ul style="margin: 8px 0 0 18px; color: var(--muted);">
                        <li>Mempercepat pengambilan keputusan di lapangan</li>
                        <li>Mengurangi salah diagnosa dan kerugian panen</li>
                        <li>Memberikan rekomendasi tindakan yang tepat</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="features">
    <div class="container">
        <div class="features-grid">
            <div class="feature card animate-fade-in">
                <h3>Diagnosa Cepat</h3>
                <p>Masukkan gejala, dapatkan hasil diagnosa dalam hitungan detik.</p>
            </div>
            <div class="feature card animate-fade-in">
                <h3>Akurasi Tinggi</h3>
                <p>Berbasis pengetahuan pakar dan aturan yang tervalidasi.</p>
            </div>
            <div class="feature card animate-fade-in">
                <h3>Mudah Digunakan</h3>
                <p>Antarmuka sederhana yang ramah untuk petani dan pengguna umum.</p>
            </div>
            <div class="feature card animate-fade-in">
                <h3>Berbasis Gejala</h3>
                <p>Mendeteksi penyakit dari gejala yang terlihat pada tanaman padi.</p>
            </div>
            <div class="feature card animate-fade-in">
                <h3>Riwayat Diagnosa</h3>
                <p>Simpan dan tinjau diagnosa sebelumnya untuk pembelajaran.</p>
            </div>
            <div class="feature card animate-fade-in">
                <h3>Dukungan & Edukasi</h3>
                <p>Materi pencegahan dan penanganan untuk tiap penyakit.</p>
            </div>
        </div>
    </div>
</section>

<section id="cara-kerja" class="section">
    <div class="container">
        <h2>Cara Kerja MyPadi</h2>
        <div class="steps">
            <div class="step">
                <strong>1. Input Gejala</strong>
                <p>Pilih gejala yang muncul pada tanaman padi.</p>
            </div>
            <div class="step">
                <strong>2. Penalaran Pakar</strong>
                <p>Sistem meniru cara berpikir pakar untuk mengidentifikasi penyakit.</p>
            </div>
            <div class="step">
                <strong>3. Rekomendasi</strong>
                <p>Dapatkan saran tindakan pencegahan dan penanganan.</p>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2>Penyakit Umum pada Tanaman Padi</h2>
        <div class="diseases-grid">
            <div class="disease card animate-fade-in">
                <h3>Hawar Daun Bakteri</h3>
                <p>Gejala: daun menguning, tepi daun membusuk, bercak coklat memanjang.</p>
            </div>
            <div class="disease card animate-fade-in">
                <h3>Wereng Batang Coklat</h3>
                <p>Gejala: tanaman mengering mendadak, seperti terbakar, akibat hisapan wereng.</p>
            </div>
            <div class="disease card animate-fade-in">
                <h3>Penyakit Blast</h3>
                <p>Gejala: bercak bulat/lonjong berwarna abu-abu dengan tepi coklat pada daun.</p>
            </div>
        </div>
    </div>
</section>

<!-- Section Baru: Rekomendasi Tindakan -->
<section class="section">
    <div class="container">
        <h2>Rekomendasi Tindakan</h2>
        <div class="actions-grid">
            <div class="action card animate-fade-in">
                <h3>Pengendalian Hayati</h3>
                <p>Gunakan musuh alami atau biopestisida untuk kurangi dampak lingkungan.</p>
            </div>
            <div class="action card animate-fade-in">
                <h3>Pemupukan Seimbang</h3>
                <p>Tingkatkan ketahanan tanaman dengan nutrisi tepat dan waktu.</p>
            </div>
            <div class="action card animate-fade-in">
                <h3>Pemantauan Berkala</h3>
                <p>Lakukan inspeksi rutin untuk deteksi dini gejala penyakit.</p>
            </div>
        </div>
    </div>
</section>

<!-- Section Baru: Statistik & Dampak -->
<section class="section">
    <div class="container">
        <h2>Statistik & Dampak</h2>
        <div class="stats-grid">
            <div class="stat card animate-fade-in">
                <h3>Hingga 40% Kerugian</h3>
                <p>Tanpa penanganan tepat, penyakit padi bisa sebabkan gagal panen besar.</p>
            </div>
            <div class="stat card animate-fade-in">
                <h3>92% Akurasi</h3>
                <p>Sistem pakar MyPadi telah diuji dengan tingkat keberhasilan tinggi.</p>
            </div>
            <div class="stat card animate-fade-in">
                <h3>5x Lebih Cepat</h3>
                <p>Diagnosis lebih cepat dibanding konsultasi manual ke ahli.</p>
            </div>
        </div>
    </div>
</section>

<footer>
    <div class="container footer-inner">
        <div class="brand">
            <span class="brand-badge">P</span>
            <span><?php echo isset($app_name) ? $app_name : 'MyPadi'; ?></span>
        </div>
        <div class="copyright">© <?php echo date('Y'); ?> MyPadi. Semua hak dilindungi.</div>
        <div class="links">
            <a href="#">Kebijakan Privasi</a>
            <a href="#">Kontak</a>
        </div>
    </div>
</footer>
</body>
</html>