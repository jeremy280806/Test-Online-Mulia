<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Mulia Industry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-light p-4">
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Dashboard Mulia Industry</h3>
        <a href="<?= site_url('auth/logout') ?>" class="btn btn-outline-danger btn-sm">Logout</a>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <form method="get" action="<?= site_url('mulia') ?>" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label>Tanggal Awal</label>
                    <input type="date" name="tgl_awal" class="form-control" value="<?= html_escape($tgl_awal) ?>">
                </div>
                <div class="col-md-3">
                    <label>Tanggal Akhir</label>
                    <input type="date" name="tgl_akhir" class="form-control" value="<?= html_escape($tgl_akhir) ?>">
                </div>
                <div class="col-md-6">
                    <button type="submit" class="btn btn-primary">Filter Periode</button>
                    <a href="<?= site_url('mulia') ?>" class="btn btn-secondary">Reset</a>
                    <a href="<?= site_url('mulia/export_excel?tgl_awal=' . urlencode((string) $tgl_awal) . '&tgl_akhir=' . urlencode((string) $tgl_akhir)) ?>" class="btn btn-success">
                        Export Excel (.xls)
                    </a>
                    <a href="<?= site_url('mulia/export_csv?tgl_awal=' . urlencode((string) $tgl_awal) . '&tgl_akhir=' . urlencode((string) $tgl_akhir)) ?>" class="btn btn-outline-success">
                        Export CSV (.csv)
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">Perbandingan Total Tagihan Verified per Vendor</div>
        <div class="card-body">
            <div style="max-width: 700px; margin: auto;">
                <canvas id="vendorChart"></canvas>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">Daftar Tagihan Vendor (Sudah Dikonfirmasi)</div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nomor Tagihan</th>
                        <th>Tanggal</th>
                        <th>Kode Vendor</th>
                        <th>Nama Vendor</th>
                        <th>Total Tagihan</th>
                        <th>Lampiran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($tagihan)): ?>
                        <tr><td colspan="8" class="text-center text-muted">Belum ada tagihan terverifikasi pada periode ini.</td></tr>
                    <?php endif; ?>
                    <?php $no = 1; foreach ($tagihan as $t): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= html_escape($t->nomor_tagihan) ?></td>
                        <td><?= html_escape($t->tanggal_tagihan) ?></td>
                        <td><?= html_escape($t->kode_vendor) ?></td>
                        <td><?= html_escape($t->nama_vendor) ?></td>
                        <td>Rp <?= number_format($t->total_tagihan, 0, ',', '.') ?></td>
                        <td>
                            <?php if ($t->file_lampiran): ?>
                                <a href="<?= site_url('mulia/download/' . $t->id) ?>" class="btn btn-sm btn-outline-info">Unduh Lampiran</a>
                            <?php else: ?> - <?php endif; ?>
                        </td>
                        <td>
                            <a href="<?= site_url('mulia/detail/' . $t->id) ?>" class="btn btn-sm btn-primary">Lihat Detail</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
const labels = <?= json_encode(array_column($chart_data, 'nama_vendor')) ?>;
const totals = <?= json_encode(array_map('floatval', array_column($chart_data, 'total'))) ?>;

new Chart(document.getElementById('vendorChart'), {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [{
            label: 'Total Tagihan Verified (Rp)',
            data: totals,
            backgroundColor: ['#0d6efd', '#198754', '#fd7e14', '#6f42c1', '#20c997', '#dc3545']
        }]
    },
    options: {
        scales: { y: { beginAtZero: true } }
    }
});
</script>
</body>
</html>
