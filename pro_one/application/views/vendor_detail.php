<!DOCTYPE html>
<html>
<head>
    <title>Detail & Verifikasi Tagihan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">
<div class="container">
    <a href="<?= site_url('vendor') ?>" class="btn btn-secondary btn-sm mb-3">&larr; Kembali</a>

    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between">
            <span>Detail Tagihan: <b><?= $tagihan->nomor_tagihan ?></b></span>
            <span class="badge bg-<?= $tagihan->status == 'verified' ? 'success' : 'warning text-dark' ?>">
                Status: <?= strtoupper($tagihan->status) ?>
            </span>
        </div>
        <div class="card-body">
            <p>
                <b>Vendor:</b> <?= $tagihan->nama_vendor ?> (<?= $tagihan->kode_vendor ?>)<br>
                <b>Tanggal Tagihan:</b> <?= $tagihan->tanggal_tagihan ?><br>
                <b>Total Tagihan:</b> Rp <?= number_format($tagihan->total_tagihan, 0, ',', '.') ?><br>
                <b>Lampiran:</b>
                <?php if ($tagihan->file_lampiran): ?>
                    <a href="<?= site_url('vendor/download/' . $tagihan->id) ?>">Unduh File (<?= $tagihan->nama_file_asli ?>)</a>
                <?php else: ?> Tidak ada <?php endif; ?>
            </p>

            <?php if ($tagihan->status == 'draft'): ?>
                <form action="<?= site_url('vendor/tambah_item/' . $tagihan->id) ?>" method="post" class="row g-2 mb-3">
                    <div class="col-md-6"><input type="text" name="nama_item" class="form-control" placeholder="Tambah Item Baru" required></div>
                    <div class="col-md-4"><input type="number" name="besar_item" class="form-control" placeholder="Besar Item (Rp)" required></div>
                    <div class="col-md-2"><button type="submit" class="btn btn-primary w-100">Tambah</button></div>
                </form>
            <?php endif; ?>