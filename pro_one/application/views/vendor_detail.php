<!DOCTYPE html>
<html>
<head>
    <title>Detail & Verifikasi Tagihan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">
<div class="container">
    <a href="<?= site_url('vendor') ?>" class="btn btn-secondary btn-sm mb-3">&larr; Kembali</a>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger"><?= html_escape($this->session->flashdata('error')) ?></div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success"><?= html_escape($this->session->flashdata('success')) ?></div>
    <?php endif; ?>

    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between">
            <span>Detail Tagihan: <b><?= html_escape($tagihan->nomor_tagihan) ?></b></span>
            <span class="badge bg-<?= $tagihan->status == 'verified' ? 'success' : 'warning text-dark' ?>">
                Status: <?= strtoupper(html_escape($tagihan->status)) ?>
            </span>
        </div>
        <div class="card-body">
            <p>
                <b>Vendor:</b> <?= html_escape($tagihan->nama_vendor) ?> (<?= html_escape($tagihan->kode_vendor) ?>)<br>
                <b>Tanggal Tagihan:</b> <?= html_escape($tagihan->tanggal_tagihan) ?><br>
                <b>Total Tagihan:</b> Rp <?= number_format($tagihan->total_tagihan, 0, ',', '.') ?><br>
                <b>Lampiran:</b>
                <?php if ($tagihan->file_lampiran): ?>
                    <a href="<?= site_url('vendor/download/' . $tagihan->id) ?>">Unduh File (<?= html_escape($tagihan->nama_file_asli ?: $tagihan->file_lampiran) ?>)</a>
                <?php else: ?> Tidak ada <?php endif; ?>
            </p>

            <?php if ($tagihan->status == 'draft'): ?>
                <form action="<?= site_url('vendor/tambah_item/' . $tagihan->id) ?>" method="post" class="row g-2 mb-3">
                    <div class="col-md-6"><input type="text" name="nama_item" class="form-control" placeholder="Tambah Item Baru" required></div>
                    <div class="col-md-4"><input type="number" name="besar_item" min="1" step="any" class="form-control" placeholder="Besar Item (Rp)" required></div>
                    <div class="col-md-2"><button type="submit" class="btn btn-primary w-100">Tambah</button></div>
                </form>
            <?php endif; ?>

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Item yang Ditagih</th>
                        <th>Besar Item</th>
                        <?php if ($tagihan->status == 'draft'): ?><th>Aksi</th><?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($items as $it): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= html_escape($it->nama_item) ?></td>
                        <td>Rp <?= number_format($it->besar_item, 0, ',', '.') ?></td>
                        <?php if ($tagihan->status == 'draft'): ?>
                        <td>
                            <a href="<?= site_url('vendor/hapus_item/' . $it->id . '/' . $tagihan->id) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus item ini?')">Hapus</a>
                        </td>
                        <?php endif; ?>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <?php if ($tagihan->status == 'draft'): ?>
                <div class="alert alert-info">
                    Periksa kembali seluruh item dan lampiran. Setelah dikonfirmasi, data tagihan <b>tidak dapat diubah</b> atau ditambah lagi.
                </div>
                <form action="<?= site_url('vendor/konfirmasi/' . $tagihan->id) ?>" method="post" onsubmit="return confirm('Konfirmasi tagihan ini? Data akan dikunci permanen.')">
                    <button type="submit" class="btn btn-success">Konfirmasi Tagihan Sekarang</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>
