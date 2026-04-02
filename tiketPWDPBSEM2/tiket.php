<?php
session_start();
if (!isset($_SESSION['username'])) { header('Location: login.php'); exit; }
if (isset($_GET['logout'])) { session_destroy(); header('Location: login.php?logout=1'); exit; }

$harga = [
    'GRD' => ['nama' => 'Garuda Indonesia', 'Eksekutif' => 1500000, 'Bisnis' => 900000, 'Ekonomi' => 500000],
    'MPT' => ['nama' => 'Merpati', 'Eksekutif' => 1200000, 'Bisnis' => 800000, 'Ekonomi' => 400000],
    'BTV' => ['nama' => 'Batavia', 'Eksekutif' => 1000000, 'Bisnis' => 700000, 'Ekonomi' => 300000]
];

$nama = $namaPesawat = $kelas = $kode = '';
$hargaTiket = $jumlah = $totalBayar = 0;

if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'] ?? '';
    $kode = $_POST['kode'] ?? '';
    $kelas = $_POST['kelas'] ?? '';
    $jumlah = (int)($_POST['jumlah'] ?? 0);

    if (isset($harga[$kode])) {
        $namaPesawat = $harga[$kode]['nama'];
        $hargaTiket = $harga[$kode][$kelas] ?? 0;
        $totalBayar = $hargaTiket * $jumlah;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pemesanan Tiket Pesawat</title>
    <style>
        :root {
            --primary: #2563eb;
            --primary-light: #dbeafe;
            --success: #16a34a;
            --bg: #f1f5f9;
            --bg-card: #ffffff;
            --border: #e2e8f0;
            --text: #0f172a;
            --text-muted: #64748b;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background: var(--bg); color: var(--text); min-height: 100vh; display: flex; flex-direction: column; }

        /* Header/Navbar */
        .header {
            background: var(--bg-card);
            border-bottom: 1px solid var(--border);
            padding: 16px 24px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-inner {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header-brand {
            font-size: 20px;
            font-weight: 700;
            color: var(--text);
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .user-badge {
            background: var(--primary-light);
            color: var(--primary);
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .btn-logout {
            background: #dc2626;
            color: white;
            border: none;
            padding: 8px 14px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s;
        }

        .btn-logout:hover {
            background: #b91c1c;
            transform: translateY(-1px);
        }

        /* Main Content */
        .container {
            flex: 1;
            max-width: 1200px;
            margin: 0 auto;
            padding: 32px 24px;
            width: 100%;
        }

        .page-header {
            margin-bottom: 32px;
        }

        .page-title {
            font-size: 28px;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 8px;
        }

        .page-subtitle {
            font-size: 14px;
            color: var(--text-muted);
        }

        .grid {
            display: grid;
            grid-template-columns: 1fr 320px;
            gap: 24px;
            align-items: start;
        }

        .card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 24px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }

        .card-title {
            font-size: 16px;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--text);
            margin-bottom: 6px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-control {
            width: 100%;
            padding: 10px 12px;
            border: 1.5px solid var(--border);
            border-radius: 8px;
            font-size: 14px;
            font-family: inherit;
            background: var(--bg);
            color: var(--text);
            transition: all 0.2s;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            background: white;
            box-shadow: 0 0 0 3px var(--primary-light);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .form-actions {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            margin-top: 24px;
            padding-top: 18px;
            border-top: 1px solid var(--border);
        }

        .btn {
            padding: 10px 18px;
            border: none;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary) 0%, #1e40af 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
        }

        .btn-secondary {
            background: var(--bg);
            color: var(--text);
            border: 1.5px solid var(--border);
        }

        .btn-secondary:hover {
            background: var(--border);
        }

        /* Summary Card */
        .summary-card {
            background: linear-gradient(135deg, var(--primary) 0%, #1e40af 100%);
            color: white;
            border: none;
            display: flex;
            flex-direction: column;
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 13px;
            margin-bottom: 12px;
            padding-bottom: 12px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }

        .summary-item:last-of-type {
            margin-bottom: 0;
            padding-bottom: 0;
            border-bottom: none;
        }

        .summary-label {
            opacity: 0.9;
            font-weight: 500;
        }

        .summary-value {
            font-weight: 600;
            text-align: right;
            max-width: 140px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .summary-total {
            background: rgba(255, 255, 255, 0.15);
            padding: 12px;
            border-radius: 8px;
            margin-top: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: 700;
            font-size: 14px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        /* Success Message */
        .alert {
            padding: 14px 16px;
            border-radius: 8px;
            margin-top: 24px;
            font-size: 13px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-success {
            background: #dcfce7;
            border: 1px solid #bbf7d0;
            color: #166534;
        }

        .alert-icon {
            font-weight: 700;
            font-size: 16px;
        }

        .alert-content { flex: 1; }
        .alert-title { font-weight: 600; margin-bottom: 2px; }
        .alert-detail { font-size: 12px; opacity: 0.9; }

        @media (max-width: 900px) {
            .grid { grid-template-columns: 1fr; }
            .form-row { grid-template-columns: 1fr; }
            .form-actions { flex-direction: column; }
            .btn { width: 100%; }
        }

        @media (max-width: 600px) {
            .container { padding: 20px 16px; }
            .card { padding: 18px; }
            .page-title { font-size: 22px; }
            .header-inner { flex-wrap: wrap; gap: 12px; }
            .header-actions { gap: 10px; }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="header-inner">
            <div class="header-brand">✈️ Tiket Pesawat</div>
            <div class="header-actions">
                <div class="user-badge">👤 <?= htmlspecialchars($_SESSION['username']) ?></div>
                <a href="?logout=1" class="btn-logout">Logout</a>
            </div>
        </div>
    </header>

    <!-- Main -->
    <main class="container">
        <div class="page-header">
            <h1 class="page-title">Pesan Tiket Penerbangan</h1>
            <p class="page-subtitle">Isi form di bawah untuk melakukan pemesanan tiket</p>
        </div>

        <div class="grid">
            <!-- Form Card -->
            <form id="tiketForm" method="post" class="card">
                <h2 class="card-title">📋 Formulir Pemesanan</h2>

                <div class="form-group">
                    <label class="form-label">Nama Penumpang</label>
                    <input 
                        type="text" 
                        class="form-control" 
                        id="nama" 
                        name="nama" 
                        value="<?= htmlspecialchars($nama) ?>" 
                        required
                    >
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Maskapai</label>
                        <select class="form-control" id="kode" name="kode" required>
                            <option value="">-- Pilih --</option>
                            <option value="GRD" <?= $kode=='GRD' ? 'selected' : '' ?>>Garuda Indonesia</option>
                            <option value="MPT" <?= $kode=='MPT' ? 'selected' : '' ?>>Merpati</option>
                            <option value="BTV" <?= $kode=='BTV' ? 'selected' : '' ?>>Batavia</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Kelas</label>
                        <select class="form-control" name="kelas" required>
                            <option value="">-- Pilih --</option>
                            <option value="Eksekutif" <?= $kelas=='Eksekutif' ? 'selected' : '' ?>>Eksekutif</option>
                            <option value="Bisnis" <?= $kelas=='Bisnis' ? 'selected' : '' ?>>Bisnis</option>
                            <option value="Ekonomi" <?= $kelas=='Ekonomi' ? 'selected' : '' ?>>Ekonomi</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Jumlah Penumpang</label>
                    <input 
                        type="number" 
                        class="form-control" 
                        id="jumlah" 
                        name="jumlah" 
                        min="1" 
                        max="9" 
                        value="<?= $jumlah ?: '' ?>" 
                        required
                    >
                </div>

                <div class="form-actions">
                    <button type="reset" class="btn btn-secondary">↺ Reset</button>
                    <button type="submit" name="simpan" class="btn btn-primary">🛫 Pesan Tiket</button>
                </div>
            </form>

            <!-- Summary Card -->
            <div class="card summary-card">
                <h2 class="card-title">💰 Ringkasan</h2>

                <div class="summary-item">
                    <span class="summary-label">Nama</span>
                    <span class="summary-value" id="s_nama">-</span>
                </div>

                <div class="summary-item">
                    <span class="summary-label">Maskapai</span>
                    <span class="summary-value" id="s_maskapai">-</span>
                </div>

                <div class="summary-item">
                    <span class="summary-label">Kelas</span>
                    <span class="summary-value" id="s_kelas">-</span>
                </div>

                <div class="summary-item">
                    <span class="summary-label">Penumpang</span>
                    <span class="summary-value" id="s_jumlah">0</span>
                </div>

                <div class="summary-item">
                    <span class="summary-label">Harga/Orang</span>
                    <span class="summary-value" id="s_harga">-</span>
                </div>

                <div class="summary-total">
                    <span>Total Bayar</span>
                    <span id="s_total">Rp 0</span>
                </div>
            </div>
        </div>

        <!-- Success Alert -->
        <?php if (isset($_POST['simpan']) && $totalBayar > 0): ?>
            <div class="alert alert-success">
                <span class="alert-icon">✓</span>
                <div class="alert-content">
                    <div class="alert-title">Pemesanan Berhasil!</div>
                    <div class="alert-detail">Total pembayaran: <strong>Rp <?= number_format($totalBayar) ?></strong></div>
                </div>
            </div>
        <?php endif; ?>
    </main>

    <script>
        const HARGA = <?= json_encode($harga, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP) ?>;
        const $ = id => document.getElementById(id);

        const fmt = n => 'Rp ' + (n || 0).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');

        const compute = () => {
            const kode = ($('kode')?.value || '');
            const jumlah = parseInt($('jumlah').value) || 0;
            const nama = ($('nama').value || '-');
            const kelas = document.querySelector('select[name=kelas]')?.value || '';

            $('s_nama').textContent = nama;
            $('s_jumlah').textContent = jumlah || '0';
            $('s_kelas').textContent = kelas || '-';

            if (kode && kelas && HARGA[kode]) {
                const hargaTiket = HARGA[kode][kelas] || 0;
                $('s_maskapai').textContent = HARGA[kode].nama;
                $('s_harga').textContent = fmt(hargaTiket);
                $('s_total').textContent = fmt(hargaTiket * jumlah);
            } else {
                $('s_maskapai').textContent = '-';
                $('s_harga').textContent = '-';
                $('s_total').textContent = fmt(0);
            }
        };

        document.addEventListener('input', e => {
            if (['nama', 'kode', 'jumlah'].includes(e.target.id) || e.target.name === 'kelas') compute();
        });

        document.addEventListener('DOMContentLoaded', compute);
        
        const form = document.getElementById('tiketForm');
        if (form) form.addEventListener('reset', () => setTimeout(compute, 0));
    </script>
</body>
</html>