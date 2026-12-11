<table border="1">
    <thead>
        <tr>
            <th>No</th>
            <th>Nomor Tagihan</th>
            <th>Tanggal Tagihan</th>
            <th>Kode Vendor</th>
            <th>Nama Vendor</th>
            <th>Rincian Item</th>
            <th>Total Tagihan</th>
            <th>Status</th>
            <th>Waktu Verifikasi</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1; foreach ($tagihan as $t): ?>
        <?php
            $items = isset($items_map[$t->id]) ? $items_map[$t->id] : [];
            $rincian = [];
            foreach ($items as $it) {
                $rincian[] = $it->nama_item . ' (Rp ' . number_format($it->besar_item, 0, ',', '.') . ')';
            }
        ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= html_escape($t->nomor_tagihan) ?></td>
            <td><?= html_escape($t->tanggal_tagihan) ?></td>
            <td><?= html_escape($t->kode_vendor) ?></td>
            <td><?= html_escape($t->nama_vendor) ?></td>
            <td><?= html_escape(implode('; ', $rincian)) ?></td>
            <td><?= html_escape($t->total_tagihan) ?></td>
            <td><?= strtoupper(html_escape($t->status)) ?></td>
            <td><?= html_escape($t->verified_at) ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
