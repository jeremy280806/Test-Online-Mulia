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
                    <input type="date" name="tgl_awal" class="form-control" value="<?= $tgl_awal ?>">
                </div>
                <div class="col-md-3">
                    <label>Tanggal Akhir</label>
                    <input type="date" name="tgl_akhir" class="form-control" value="<?= $tgl_akhir ?>">
                </div>
                <div class="col-md-6">
                    <button type="submit" class="btn btn-primary">Filter Periode</button>
                    <a href="<?= site_url('mulia') ?>" class="btn btn-secondary">Reset</a>
                    <a href="<?= site_url('mulia/export_excel?tgl_awal=' . $tgl_awal . '&tgl_akhir=' . $tgl_akhir) ?>" class="btn btn-success">
                        Export ke Excel (.xls)
                    </a>
                </div>
            </form>
        </div>
    </div>