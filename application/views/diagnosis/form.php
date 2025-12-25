<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Mulai Diagnosis - MyPadi</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
:root {
    --primary: #1B5E20;
    --primary-dark: #0F3D13;
    --accent: #43a047;
    --light: #f9fafb;
    --border: #e5e7eb;
    --text: #111827;
    --text-muted: #6b7280;
    --shadow-sm: 0 1px 2px rgba(0,0,0,0.05);
    --shadow-md: 0 4px 6px -1px rgba(0,0,0,0.1), 0 2px 4px -1px rgba(0,0,0,0.06);
    --shadow-lg: 0 10px 15px -3px rgba(0,0,0,0.1), 0 4px 6px -2px rgba(0,0,0,0.05);
    --radius: 16px;
    --transition: all 0.25s cubic-bezier(0.25, 0.46, 0.45, 0.94);
}

* { box-sizing: border-box; }

body {
    margin: 0;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    background-color: #ffffff;
    color: var(--text);
    line-height: 1.5;
}

.container {
    max-width: 960px;
    margin: 0 auto;
    padding: 24px;
    animation: fadeInUp 0.7s ease forwards;
    opacity: 0;
}

.card {
    background: #ffffff;
    border-radius: var(--radius);
    padding: 28px;
    border: 1px solid var(--border);
    box-shadow: var(--shadow-md);
    position: relative;
}

h1 {
    margin: 0 0 8px;
    color: var(--primary-dark);
    font-size: 24px;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 12px;
}

h1::before {
    content: "🌾";
    font-size: 26px;
}

.muted {
    color: var(--text-muted);
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 12px;
}

.muted::before {
    content: "📝";
    font-size: 18px;
}

label {
    display: block;
    font-weight: 600;
    color: var(--primary-dark);
    margin-bottom: 8px;
    font-size: 15px;
    display: flex;
    align-items: center;
    gap: 10px;
}

label::before {
    content: "👨‍🌾";
    font-size: 18px;
}

input[type="text"],
select {
    width: 100%;
    max-width: 280px;
    padding: 10px 14px;
    border-radius: 12px;
    border: 1px solid var(--border);
    background-color: #ffffff;
    font-size: 15px;
    transition: var(--transition);
    font-family: inherit;
}

input[type="text"]:focus,
select:focus {
    outline: none;
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(27, 94, 32, 0.2);
}

select {
    cursor: pointer;
    font-weight: 500;
}

.grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 16px;
    margin: 18px 0 24px;
}

.row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 14px 16px 14px 48px;
    border-radius: 14px;
    background: #ffffff;
    border: 1px solid var(--border);
    box-shadow: var(--shadow-sm);
    transition: var(--transition);
    position: relative;
    animation: fadeInRight 0.5s ease forwards;
    opacity: 0;
}

.row::before {
    content: "🦠";
    position: absolute;
    left: 16px;
    font-size: 18px;
}

.row strong {
    color: var(--primary);
    font-weight: 600;
}

.actions {
    display: flex;
    gap: 16px;
    margin-top: 24px;
    flex-wrap: wrap;
}

.btn {
    padding: 12px 24px 12px 44px;
    border-radius: 14px;
    font-weight: 700;
    cursor: pointer;
    border: 2px solid transparent;
    transition: var(--transition);
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    position: relative;
    font-size: 15px;
}

.btn::before {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 18px;
}

.btn-primary {
    background: linear-gradient(135deg, var(--primary), var(--accent));
    color: white;
    box-shadow: var(--shadow-lg);
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 20px rgba(27, 94, 32, 0.4);
}

.btn-outline {
    border-color: var(--primary);
    color: var(--primary);
    background: transparent;
}

.btn-outline:hover {
    background-color: rgba(27, 94, 32, 0.06);
    transform: translateY(-2px);
}

/* Responsive */
@media (max-width: 720px) {
    .grid { grid-template-columns: 1fr; }
    input[type="text"],
    select {
        max-width: 100%;
    }
}

/* Animations */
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

@keyframes fadeInRight {
    from {
        opacity: 0;
        transform: translateX(-12px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

/* Delay stagger for rows */
.row:nth-child(1) { animation-delay: 0.1s; }
.row:nth-child(2) { animation-delay: 0.15s; }
.row:nth-child(3) { animation-delay: 0.2s; }
.row:nth-child(4) { animation-delay: 0.25s; }
.row:nth-child(5) { animation-delay: 0.3s; }
.row:nth-child(6) { animation-delay: 0.35s; }
.row:nth-child(7) { animation-delay: 0.4s; }
.row:nth-child(8) { animation-delay: 0.45s; }
.row:nth-child(9) { animation-delay: 0.5s; }
.row:nth-child(10) { animation-delay: 0.55s; }
/* tambahkan lebih banyak jika perlu */
</style>

</head>

<body>
<div class="container">
    <div class="card">
        <h1>Mulai Diagnosis</h1>
        <p class="muted">Isi nama Anda dan pilih tingkat kemunculan gejala pada tanaman padi.</p>

        <form method="post" action="<?php echo site_url('diagnosis/process'); ?>">
            <div style="margin-bottom:12px;">
                <label for="nama_petani" style="display:block; font-weight:600; margin-bottom:6px;">Nama Petani</label>
                <input type="text" id="nama_petani" name="nama_petani" placeholder="cth: Budi" />
            </div>

            <div class="grid">
                <?php if (!empty($gejala)) : foreach ($gejala as $g) : ?>
                    <div class="row">
                        <div>
                            <strong><?php echo htmlspecialchars($g->kode_gejala); ?></strong> -
                            <?php echo htmlspecialchars($g->nama_gejala); ?>
                        </div>
                        <div>
                            <select name="gejala[<?php echo (int)$g->id_gejala; ?>]">
                                <option value="0">Tidak muncul (0.0)</option>
                                <option value="0.2">Sedikit (0.2)</option>
                                <option value="0.4">Ringan (0.4)</option>
                                <option value="0.6">Sedang (0.6)</option>
                                <option value="0.8">Berat (0.8)</option>
                                <option value="1">Sangat berat (1.0)</option>
                            </select>
                        </div>
                    </div>
                <?php endforeach; else: ?>
                    <p class="muted">Data gejala belum tersedia.</p>
                <?php endif; ?>
            </div>

            <div class="actions">
                <button type="submit" class="btn btn-primary">Proses Diagnosis</button>
                <a class="btn btn-outline" href="<?php echo site_url(); ?>">Kembali</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>
