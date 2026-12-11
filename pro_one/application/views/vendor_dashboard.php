<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Vendor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Portal Vendor: <?= html_escape($this->session->userdata('nama_lengkap')) ?></h3>
        <a href="<?= site_url('auth/logout') ?>" class="btn btn-outline-danger btn-sm">Logout</a>
    </div>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger"><?= html_escape($this->session->flashdata('error')) ?></div>
    <?php endif; ?>

    <div class="card mb-4">
        <div class="card-header bg-primary text-white">Buat Tagihan Baru</div>
        <div class="card-body">
            <form action="<?= site_url('vendor/buat_tagihan') ?>" method="post" enctype="multipart/form-data">
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label>Nomor Tagihan</label>
                        <input type="text" name="nomor_tagihan" class="form-control" placeholder="INV/2026/12/004" required>
                    </div>
                    <div class="col-md-4">
                        <label>Tanggal Tagihan</label>
                        <input type="date" name="tanggal_tagihan" class="form-control" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label>File Lampiran (PDF/Gambar/Office)</label>
                        <input type="file" name="file_lampiran" class="form-control" required>
                    </div>
                </div>

                <h6>Rincian Item Tagihan</h6>
                <div id="item-container">
                    <div class="row mb-2">
                        <div class="col-md-7"><input type="text" name="nama_item[]" class="form-control" placeholder="Nama Item" required></div>
                        <div class="col-md-5"><input type="number" name="besar_item[]" min="1" step="any" class="form-control" placeholder="Besar Tagihan (Rp)" required></div>
                    </div>
                </div>
                <button type="button" class="btn btn-secondary btn-sm mb-3" onclick="tambahBaris()">+ Tambah Baris Item</button>
                <br>
                <button type="submit" class="btn btn-success">Simpan sebagai Draft</button>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">Daftar Tagihan Anda</div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nomor Tagihan</th>
                        <th>Tanggal</th>
                        <th>Total Tagihan</th>
                        <th>Status</th>
                        <th>Lampiran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($tagihan as $t): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= html_escape($t->nomor_tagihan) ?></td>
                        <td><?= html_escape($t->tanggal_tagihan) ?></td>
                        <td>Rp <?= number_format($t->total_tagihan, 0, ',', '.') ?></td>
                        <td>
                            <span class="badge bg-<?= $t->status == 'verified' ? 'success' : 'warning text-dark' ?>">
                                <?= strtoupper(html_escape($t->status)) ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($t->file_lampiran): ?>
                                <a href="<?= site_url('vendor/download/' . $t->id) ?>" class="btn btn-sm btn-outline-info">Unduh Lampiran</a>
                            <?php else: ?> - <?php endif; ?>
                        </td>
                        <td>
                            <a href="<?= site_url('vendor/detail/' . $t->id) ?>" class="btn btn-sm btn-primary">
                                <?= $t->status == 'draft' ? 'Verifikasi / Edit Item' : 'Lihat Detail' ?>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function tambahBaris() {
    const html = `<div class="row mb-2">
        <div class="col-md-7"><input type="text" name="nama_item[]" class="form-control" placeholder="Nama Item" required></div>
        <div class="col-md-5"><input type="number" name="besar_item[]" min="1" step="any" class="form-control" placeholder="Besar Tagihan (Rp)" required></div>
    </div>`;
    document.getElementById('item-container').insertAdjacentHTML('beforeend', html);
}
</script>
</body>
</html>
