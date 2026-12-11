<table border="1">
    <thead>
        <tr>
            <th>No</th>
            <th>Nomor Tagihan</th>
            <th>Tanggal Tagihan</th>
            <th>Kode Vendor</th>
            <th>Nama Vendor</th>
            <th>Total Tagihan</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1; foreach ($tagihan as $t): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $t->nomor_tagihan ?></td>
            <td><?= $t->tanggal_tagihan ?></td>
            <td><?= $t->kode_vendor ?></td>
            <td><?= $t->nama_vendor ?></td>
            <td><?= $t->total_tagihan ?></td>
            <td><?= strtoupper($t->status) ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>