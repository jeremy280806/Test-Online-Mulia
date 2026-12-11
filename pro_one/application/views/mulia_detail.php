<!DOCTYPE html>
<html>
<head>
    <title>Detail Tagihan Verified - Mulia Industry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">
<div class="container">
    <a href="<?= site_url('mulia') ?>" class="btn btn-secondary btn-sm mb-3">&larr; Kembali ke Dashboard</a>

    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Detail Tagihan: <b><?= html_escape($tagihan->nomor_tagihan) ?></b></span>
            <span class="badge bg-success">Status: <?= strtoupper(html_escape($tagihan->status)) ?></span>
        </div>
        <div class="card-body">
            <p>
                <b>Vendor:</b> <?= html_escape($tagihan->nama_vendor) ?> (<?= html_escape($tagihan->kode_vendor) ?>)<br>
                <b>Alamat Vendor:</b> <?= html_escape($tagihan->alamat_vendor) ?><br>
                <b>Tanggal Tagihan:</b> <?= html_escape($tagihan->tanggal_tagihan) ?><br>
                <b>Waktu Verifikasi:</b> <?= html_escape($tagihan->verified_at) ?><br>
                <b>Total Tagihan:</b> Rp <?= number_format($tagihan->total_tagihan, 0, ',', '.') ?><br>
                <b>Lampiran:</b>
                <?php if ($tagihan->file_lampiran): ?>
                    <a href="<?= site_url('mulia/download/' . $tagihan->id) ?>">Unduh File (<?= html_escape($tagihan->nama_file_asli ?: $tagihan->file_lampiran) ?>)</a>
                <?php else: ?> Tidak ada <?php endif; ?>
            </p>

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Item yang Ditagih</th>
                        <th>Besar Item</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($items as $it): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= html_escape($it->nama_item) ?></td>
                        <td>Rp <?= number_format($it->besar_item, 0, ',', '.') ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
