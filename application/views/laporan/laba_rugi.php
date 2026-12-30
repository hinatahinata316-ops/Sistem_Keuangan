
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? html_escape($title) : 'Laporan Laba Rugi'; ?> - Sistem Keuangan Maulida</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: "Segoe UI", Arial, sans-serif; background: #f4f7fb; color: #1e293b; }
        .sidebar { position: fixed; top: 0; left: 0; width: 250px; height: 100vh; background: #111827; color: white; padding: 20px 15px; z-index: 1000; overflow-y: auto; }
        .brand { text-align: center; padding: 10px 5px 25px; border-bottom: 1px solid #273244; margin-bottom: 20px; }
        .brand-icon { width: 55px; height: 55px; margin: auto; border-radius: 14px; background: #2563eb; display: flex; align-items: center; justify-content: center; font-size: 25px; }
        .brand h5 { margin-top: 12px; margin-bottom: 3px; font-weight: 700; }
        .brand small { color: #9ca3af; }
        .menu-title { color: #6b7280; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .8px; margin: 22px 10px 8px; }
        .sidebar a { display: flex; align-items: center; gap: 12px; padding: 11px 13px; margin-bottom: 5px; color: #d1d5db; text-decoration: none; border-radius: 9px; transition: .2s; }
        .sidebar a i { width: 22px; font-size: 18px; }
        .sidebar a:hover { background: #1f2937; color: white; transform: translateX(2px); }
        .sidebar a.active { background: #2563eb; color: white; }
        .logout { margin-top: 20px; padding-top: 15px; border-top: 1px solid #273244; }
        .logout a { color: #fca5a5; }
        .logout a:hover { background: #7f1d1d; color: white; }
        .main { margin-left: 250px; min-height: 100vh; }
        .topbar { min-height: 75px; background: white; padding: 12px 30px; display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #e5e7eb; }
        .topbar-title h5 { margin: 0; font-weight: 700; }
        .topbar-title small { color: #94a3b8; }
        .user-box { display: flex; align-items: center; gap: 11px; }
        .user-icon { width: 43px; height: 43px; border-radius: 50%; background: #eff6ff; color: #2563eb; display: flex; align-items: center; justify-content: center; font-size: 19px; }
        .user-name { font-size: 14px; font-weight: 700; }
        .user-role { font-size: 12px; color: #94a3b8; }
        .content { padding: 30px; }
        .page-heading { margin-bottom: 25px; }
        .page-heading h3 { margin: 0; font-weight: 750; font-size: 26px; }
        .page-heading p { margin: 6px 0 0; color: #64748b; font-size: 14px; }
        .filter-card, .stat-card, .table-card, .summary-card { background: white; border: 1px solid #e5e7eb; border-radius: 15px; box-shadow: 0 5px 18px rgba(15,23,42,.04); }
        .filter-card { padding: 20px; margin-bottom: 25px; }
        .filter-title { display: flex; align-items: center; gap: 10px; font-weight: 700; margin-bottom: 17px; }
        .filter-icon, .summary-icon { width: 38px; height: 38px; background: #eff6ff; color: #2563eb; border-radius: 9px; display: flex; align-items: center; justify-content: center; }
        .form-label { font-size: 13px; font-weight: 600; color: #475569; }
        .form-control { border-radius: 9px; border-color: #dbe2ea; padding: 10px 12px; }
        .btn-modern { border-radius: 9px; padding: 10px 17px; font-weight: 600; }
        .stat-card { padding: 22px; height: 100%; }
        .stat-icon { width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 21px; margin-bottom: 17px; }
        .income-icon { background: #ecfdf5; color: #16a34a; }
        .hpp-icon { background: #fff7ed; color: #ea580c; }
        .expense-icon { background: #fef2f2; color: #dc2626; }
        .profit-icon { background: #eff6ff; color: #2563eb; }
        .stat-label { color: #64748b; font-size: 13px; margin-bottom: 6px; }
        .stat-value { font-size: 21px; font-weight: 750; color: #0f172a; overflow-wrap: anywhere; }
        .table-card { margin-top: 25px; overflow: hidden; }
        .table-header { padding: 21px 22px; border-bottom: 1px solid #edf0f4; display: flex; justify-content: space-between; align-items: center; }
        .table-header h5 { margin: 0; font-size: 17px; font-weight: 700; }
        .table-header small { color: #64748b; }
        .table { margin-bottom: 0; }
        .table thead th { background: #f8fafc; color: #64748b; font-size: 12px; font-weight: 700; text-transform: uppercase; padding: 14px 16px; white-space: nowrap; }
        .table tbody td { padding: 15px 16px; font-size: 14px; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }
        .table tfoot { background: #f8fafc; }
        .table tfoot th { padding: 16px; font-size: 14px; }
        .transaction-code { font-weight: 650; color: #2563eb; }
        .badge-sale { display: inline-flex; align-items: center; gap: 5px; padding: 6px 10px; border-radius: 20px; background: #ecfdf5; color: #15803d; font-size: 11px; font-weight: 700; }
        .empty-state { padding: 45px 20px !important; text-align: center; color: #94a3b8; }
        .summary-card { padding: 25px; margin-top: 25px; }
        .summary-header { display: flex; align-items: center; gap: 11px; margin-bottom: 20px; }
        .summary-header h5 { margin: 0; font-weight: 700; }
        .summary-row { display: flex; justify-content: space-between; gap: 15px; align-items: center; padding: 14px 0; border-bottom: 1px solid #edf0f4; font-size: 14px; }
        .summary-row span { color: #64748b; }
        .summary-row strong { color: #0f172a; text-align: right; }
        .summary-final { margin-top: 8px; padding: 19px 18px; border-radius: 11px; border: none; background: #f8fafc; font-size: 16px; }
        .summary-final span { color: #0f172a; font-weight: 750; }
        .summary-final strong { font-size: 22px; }
        .profit-text { color: #16a34a !important; }
        .loss-text { color: #dc2626 !important; }
        @media (max-width: 900px) { .sidebar { width: 220px; } .main { margin-left: 220px; } .content { padding: 20px; } }
        @media (max-width: 700px) { .sidebar { position: relative; width: 100%; height: auto; } .main { margin-left: 0; } .topbar { padding: 12px 20px; } .content { padding: 18px; } }
        @media print { body { background: white; } .sidebar, .topbar, .filter-card, .no-print { display: none !important; } .main { margin-left: 0; } .content { padding: 0; } .stat-card, .table-card, .summary-card { box-shadow: none; break-inside: avoid; } }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="brand">
        <div class="brand-icon"><i class="bi bi-shop"></i></div>
        <h5>Sistem Keuangan</h5>
        <small>Toko Sembako Maulida</small>
    </div>

    <div class="menu-title">Menu Utama</div>
    <a href="<?= base_url('dashboard'); ?>"><i class="bi bi-speedometer2"></i><span>Dashboard</span></a>
    <a href="<?= base_url('kategori_transaksi'); ?>"><i class="bi bi-tags"></i><span>Kategori Transaksi</span></a>
    <a href="<?= base_url('barang'); ?>"><i class="bi bi-box-seam"></i><span>Barang / Stok</span></a>
    <a href="<?= base_url('transaksi'); ?>"><i class="bi bi-cart-check"></i><span>Transaksi</span></a>
    <a href="<?= base_url('piutang'); ?>"><i class="bi bi-receipt"></i><span>Piutang</span></a>

    <div class="menu-title">Laporan</div>
    <a href="<?= base_url('laporan/laba_rugi'); ?>" class="active"><i class="bi bi-graph-up-arrow"></i><span>Laporan Laba Rugi</span></a>
    <a href="<?= base_url('laporan/arus_kas'); ?>"><i class="bi bi-cash-stack"></i><span>Laporan Arus Kas</span></a>
    <a href="<?= base_url('laporan/neraca'); ?>"><i class="bi bi-bar-chart"></i><span>Neraca</span></a>

    <div class="logout">
        <a href="<?= base_url('auth/logout'); ?>"><i class="bi bi-box-arrow-right"></i><span>Logout</span></a>
    </div>
</div>

<div class="main">
    <div class="topbar">
        <div class="topbar-title">
            <h5>Laporan Laba Rugi</h5>
            <small>Sistem Keuangan Maulida</small>
        </div>
        <div class="user-box">
            <div class="user-icon"><i class="bi bi-person"></i></div>
            <div>
                <div class="user-name"><?= !empty($nama) ? html_escape($nama) : 'Administrator'; ?></div>
                <div class="user-role"><?= !empty($role) ? html_escape($role) : 'Admin'; ?></div>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="page-heading">
            <h3>Laporan Laba Rugi</h3>
            <p>Ringkasan pendapatan, harga pokok penjualan, dan beban operasional.</p>
        </div>

        <div class="filter-card no-print">
            <div class="filter-title">
                <div class="filter-icon"><i class="bi bi-calendar3"></i></div>
                Pilih Periode Laporan
            </div>
            <form method="get" action="<?= base_url('laporan/laba_rugi'); ?>">
                <div class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label">Tanggal Mulai</label>
                        <input type="date" name="tanggal_mulai" class="form-control" value="<?= html_escape($tanggal_mulai); ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Tanggal Akhir</label>
                        <input type="date" name="tanggal_akhir" class="form-control" value="<?= html_escape($tanggal_akhir); ?>" required>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-primary btn-modern"><i class="bi bi-search me-1"></i>Tampilkan</button>
                        <button type="button" onclick="window.print()" class="btn btn-outline-secondary btn-modern"><i class="bi bi-printer me-1"></i>Cetak</button>
                    </div>
                </div>
            </form>
        </div>

        <div class="row g-3">
            <div class="col-md-6 col-xl-3">
                <div class="stat-card">
                    <div class="stat-icon income-icon"><i class="bi bi-cash-stack"></i></div>
                    <div class="stat-label">Total Pendapatan</div>
                    <div class="stat-value">Rp <?= number_format((float)$total_pemasukan, 0, ',', '.'); ?></div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="stat-card">
                    <div class="stat-icon hpp-icon"><i class="bi bi-box-seam"></i></div>
                    <div class="stat-label">Harga Pokok Penjualan (HPP)</div>
                    <div class="stat-value">Rp <?= number_format((float)$hpp, 0, ',', '.'); ?></div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="stat-card">
                    <div class="stat-icon expense-icon"><i class="bi bi-arrow-up-right"></i></div>
                    <div class="stat-label">Beban Operasional</div>
                    <div class="stat-value">Rp <?= number_format((float)$total_pengeluaran, 0, ',', '.'); ?></div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="stat-card">
                    <div class="stat-icon profit-icon"><i class="bi bi-graph-up-arrow"></i></div>
                    <div class="stat-label"><?= $laba_rugi >= 0 ? 'Laba Bersih' : 'Rugi Bersih'; ?></div>
                    <div class="stat-value <?= $laba_rugi >= 0 ? 'profit-text' : 'loss-text'; ?>">Rp <?= number_format(abs((float)$laba_rugi), 0, ',', '.'); ?></div>
                </div>
            </div>
        </div>

        <div class="table-card">
            <div class="table-header">
                <div>
                    <h5><i class="bi bi-list-ul me-2"></i>Detail Transaksi Penjualan</h5>
                    <small><?= date('d-m-Y', strtotime($tanggal_mulai)); ?> s/d <?= date('d-m-Y', strtotime($tanggal_akhir)); ?></small>
                </div>
                <span class="badge text-bg-light"><?= !empty($transaksi) ? count($transaksi) : 0; ?> Transaksi</span>
            </div>

            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>No. Transaksi</th>
                            <th>Tanggal</th>
                            <th>Nama Pelanggan</th>
                            <th>Keterangan</th>
                            <th class="text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (!empty($transaksi)): ?>
                        <?php $no = 1; foreach ($transaksi as $row): ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><span class="transaction-code"><?= !empty($row->no_transaksi) ? html_escape($row->no_transaksi) : '-'; ?></span></td>
                                <td><?= !empty($row->tanggal) ? date('d-m-Y', strtotime($row->tanggal)) : '-'; ?></td>
                                <td><?= !empty($row->nama_pelanggan) ? html_escape($row->nama_pelanggan) : '-'; ?></td>
                                <td><span class="badge-sale"><i class="bi bi-cart-check"></i> Penjualan</span></td>
                                <td class="text-end fw-bold">Rp <?= number_format((float)$row->total, 0, ',', '.'); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="empty-state">
                                <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                <strong>Belum ada transaksi</strong>
                                <div class="small mt-1">Tidak ada transaksi pada periode yang dipilih.</div>
                            </td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                    <?php if (!empty($transaksi)): ?>
                    <tfoot>
                        <tr>
                            <th colspan="5" class="text-end">Total Pendapatan</th>
                            <th class="text-end">Rp <?= number_format((float)$total_pemasukan, 0, ',', '.'); ?></th>
                        </tr>
                    </tfoot>
                    <?php endif; ?>
                </table>
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-header">
                <div class="summary-icon"><i class="bi bi-calculator"></i></div>
                <div>
                    <h5>Ringkasan Laba Rugi</h5>
                    <small class="text-muted">Periode <?= date('d-m-Y', strtotime($tanggal_mulai)); ?> s/d <?= date('d-m-Y', strtotime($tanggal_akhir)); ?></small>
                </div>
            </div>

            <div class="summary-row">
                <span>Total Pendapatan</span>
                <strong>Rp <?= number_format((float)$total_pemasukan, 0, ',', '.'); ?></strong>
            </div>
            <div class="summary-row">
                <span>Harga Pokok Penjualan (HPP)</span>
                <strong>Rp <?= number_format((float)$hpp, 0, ',', '.'); ?></strong>
            </div>
            <div class="summary-row">
                <span>Laba Kotor</span>
                <strong>Rp <?= number_format((float)$laba_kotor, 0, ',', '.'); ?></strong>
            </div>
            <div class="summary-row">
                <span>Beban Operasional</span>
                <strong>Rp <?= number_format((float)$total_pengeluaran, 0, ',', '.'); ?></strong>
            </div>
            <div class="summary-row summary-final">
                <span><?= $laba_rugi >= 0 ? 'LABA BERSIH' : 'RUGI BERSIH'; ?></span>
                <strong class="<?= $laba_rugi >= 0 ? 'profit-text' : 'loss-text'; ?>">
                    <?= $laba_rugi >= 0 ? '+' : '-'; ?> Rp <?= number_format(abs((float)$laba_rugi), 0, ',', '.'); ?>
                </strong>
            </div>
        </div>
    </div>
</div>
</body>
</html>
