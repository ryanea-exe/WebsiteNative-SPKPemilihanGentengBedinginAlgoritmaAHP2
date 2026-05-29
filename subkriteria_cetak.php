<h1>Sub Kriteria</h1>
<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Kriteria</th>
            <th>Kode</th>
            <th>Nama subkriteria</th>
        </tr>
    </thead>
    <?php
    $q = esc_field($_GET['q']);
    $rows = $db->get_results("SELECT * FROM subkriteria s
        INNER JOIN kriteria k ON s.kode_kriteria=k.kode_kriteria 
        WHERE nama_subkriteria LIKE '%$q%' ORDER BY k.kode_kriteria, s.kode_subkriteria");
    $no = 0;
    foreach ($rows as $row) : ?>
        <tr>
            <td><?= ++$no ?></td>
            <td><?= $row->nama_kriteria ?></td>
            <td><?= $row->kode_subkriteria ?></td>
            <td><?= $row->nama_subkriteria ?></td>
        </tr>
    <?php endforeach ?>
</table>