<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Hasil Diagnosis - MyPadi</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        :root {
            --primary: #1B5E20;
            --primary-dark: #0F3D13;
            --bg: #f6faf6;
            --muted: #555;
            --card-shadow: 0 10px 32px rgba(27,94,32,0.18);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: "Segoe UI", Tahoma, Arial, sans-serif;
            background: linear-gradient(180deg, #f1faf2, #ffffff);
            color: #222;
        }

        .container {
            max-width: 980px;
            margin: 0 auto;
            padding: 24px;
        }

        .card {
            background: linear-gradient(180deg, #ffffff, #f4fbf5);
            border-radius: 18px;
            padding: 28px;
            box-shadow: var(--card-shadow);
            border: 1px solid rgba(27,94,32,.08);
            animation: fadeUp .6s ease forwards;
        }

        h1 {
            margin: 0 0 12px;
            color: var(--primary-dark);
        }

        h3 {
            margin-top: 26px;
            color: var(--primary);
            position: relative;
            padding-left: 14px;
        }

        h3::before {
            content: "";
            position: absolute;
            left: 0;
            top: 6px;
            width: 6px;
            height: 22px;
            background: linear-gradient(180deg, var(--primary), #43a047);
            border-radius: 4px;
        }

        p {
            line-height: 1.65;
        }

        .muted {
            color: var(--muted);
        }

        .confidence {
            margin-top: 6px;
            font-weight: 800;
            color: var(--primary);
            font-size: 16px;
        }

        /* ===== Result Layout ===== */
        .result-grid {
            display: grid;
            grid-template-columns: 1fr 220px;
            gap: 26px;
            align-items: center;
            margin-top: 18px;
            padding: 18px;
            background: #f8fdf9;
            border-radius: 14px;
            border: 1px dashed rgba(27,94,32,.15);
        }

        @media (max-width: 720px) {
            .result-grid {
                grid-template-columns: 1fr;
                text-align: center;
            }
        }

        /* ===== Circular Chart ===== */
        .chart-wrap {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .circle-chart {
            width: 180px;
            height: 180px;
            border-radius: 50%;
            background:
                conic-gradient(
                    var(--primary) calc(var(--percent) * 1%),
                    #e2efe4 0
                );
            display: flex;
            justify-content: center;
            align-items: center;
            box-shadow:
                inset 0 0 0 14px #fff,
                0 10px 28px rgba(27,94,32,.28);
            animation: rotateIn .9s ease;
        }

        .circle-inner {
            text-align: center;
        }

        .circle-inner span {
            font-size: 34px;
            font-weight: 900;
            color: var(--primary-dark);
        }

        .circle-inner small {
            display: block;
            font-size: 13px;
            color: var(--muted);
            margin-top: 4px;
        }

        /* ===== Comparison ===== */
        .compare-box {
            margin-top: 34px;
            padding: 22px;
            background: #f8fdf9;
            border-radius: 16px;
            border: 1px solid rgba(27,94,32,.1);
        }

        .compare-item {
            margin-bottom: 18px;
        }

        .compare-title {
            display: flex;
            justify-content: space-between;
            font-weight: 700;
            font-size: 14px;
            margin-bottom: 6px;
        }

        .compare-bar {
            width: 100%;
            height: 12px;
            background: #e2efe4;
            border-radius: 20px;
            overflow: hidden;
        }

        .compare-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--primary), #43a047);
            border-radius: 20px;
            animation: growBar 1s ease forwards;
        }

        /* ===== Info Card Effect (tanpa ubah struktur) ===== */
        .card h3 + p.muted {
            background: #ffffff;
            padding: 18px 20px;
            margin-top: 10px;
            border-radius: 14px;
            border: 1px solid rgba(27,94,32,.1);
            box-shadow: 0 8px 22px rgba(27,94,32,.12);
            animation: infoFadeUp .7s ease both;
        }

        .card h3:nth-of-type(1) + p { animation-delay: .1s; }
        .card h3:nth-of-type(2) + p { animation-delay: .25s; }
        .card h3:nth-of-type(3) + p { animation-delay: .4s; }

        /* ===== Buttons ===== */
        .actions {
            display: flex;
            gap: 14px;
            margin-top: 30px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 12px 20px;
            border-radius: 12px;
            font-weight: 800;
            cursor: pointer;
            border: 2px solid transparent;
            text-decoration: none;
            transition: all .3s ease;
        }

        .btn-primary {
            background: var(--primary);
            color: #fff;
            box-shadow: 0 6px 18px rgba(27,94,32,.35);
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
        }

        .btn-outline {
            border-color: var(--primary);
            color: var(--primary);
            background: #fff;
        }

        .btn-outline:hover {
            background: #eef6ee;
            transform: translateY(-2px);
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(24px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes rotateIn {
            from { opacity: 0; transform: scale(.8) rotate(-120deg); }
            to { opacity: 1; transform: scale(1) rotate(0); }
        }

        @keyframes growBar {
            from { width: 0; }
            to { width: var(--percent); }
        }

        @keyframes infoFadeUp {
            from { opacity: 0; transform: translateY(16px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>

<body>
<div class="container">
    <div class="card">
        <h1>Hasil Diagnosis</h1>

        <?php if (!empty($best)) : ?>

            <?php $percent = number_format((float)($best['nilai_keyakinan'] ?? 0), 2); ?>

            <div class="result-grid">
                <div>
                    <p>
                        Penyakit teridentifikasi:
                        <strong><?php echo htmlspecialchars($best['nama_penyakit'] ?? '-'); ?></strong>
                    </p>
                    <p class="confidence">Tingkat keyakinan: <?php echo $percent; ?>%</p>
                </div>

                <div class="chart-wrap">
                    <div class="circle-chart" style="--percent: <?php echo $percent; ?>;">
                        <div class="circle-inner">
                            <span><?php echo $percent; ?>%</span>
                            <small>Akurasi Diagnosis</small>
                        </div>
                    </div>
                </div>
            </div>

            <?php if (!empty($ranked_penyakit) && is_array($ranked_penyakit)) : ?>
                <div class="compare-box">
                    <h3>Perbandingan Penyakit Lain</h3>

                    <?php foreach ($ranked_penyakit as $item) :
                        $val = number_format((float)($item['nilai_keyakinan'] ?? 0), 2);
                    ?>
                        <div class="compare-item">
                            <div class="compare-title">
                                <span><?php echo htmlspecialchars($item['nama_penyakit']); ?></span>
                                <span><?php echo $val; ?>%</span>
                            </div>
                            <div class="compare-bar">
                                <div class="compare-fill" style="--percent: <?php echo $val; ?>%;"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($detail_penyakit) && is_array($detail_penyakit)) : ?>

                <h3>Deskripsi</h3>
                <p class="muted"><?php echo nl2br(htmlspecialchars($detail_penyakit['deskripsi'] ?? '-')); ?></p>

                <h3>Penyebab</h3>
                <p class="muted"><?php echo nl2br(htmlspecialchars($detail_penyakit['penyebab'] ?? '-')); ?></p>

                <h3>Solusi / Rekomendasi</h3>
                <p class="muted"><?php echo nl2br(htmlspecialchars($detail_penyakit['solusi'] ?? '-')); ?></p>

            <?php endif; ?>

        <?php else: ?>

            <p class="muted">
                Sistem belum dapat menentukan penyakit berdasarkan gejala yang dipilih.
                Silakan ulangi proses diagnosis.
            </p>

        <?php endif; ?>

        <div class="actions">
            <a href="<?php echo site_url('diagnosis'); ?>" class="btn btn-primary">Ulangi Diagnosis</a>
            <a href="<?php echo site_url('/'); ?>" class="btn btn-outline">Kembali ke Beranda</a>
        </div>
    </div>
</div>
</body>
</html>
