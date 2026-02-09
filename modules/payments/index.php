<?php
require_once '../../config/database.php';
require_once '../../includes/header.php';
?>

<div class="card-header-action">
    <h2>Riwayat Pembayaran</h2>
    <a href="entry.php" class="btn btn-primary"><i class="fas fa-plus"></i> Input Pembayaran Baru</a>
</div>

<div class="table-responsive">
    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>No. Transaksi</th>
                <th>Member</th>
                <th>Paket</th>
                <th>Tgl Bayar</th>
                <th>Jumlah</th>
                <th>Cetak</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sql = "SELECT p.*, m.nama, pk.nama_paket 
                    FROM payments p 
                    JOIN members m ON p.member_id = m.id 
                    JOIN packages pk ON p.package_id = pk.id 
                    ORDER BY p.tgl_bayar DESC";
            $result = $conn->query($sql);
            $no = 1;
            while ($row = $result->fetch_assoc()):
            ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><span class="badge badge-success"><?= htmlspecialchars($row['no_transaksi']) ?></span></td>
                <td><?= htmlspecialchars($row['nama']) ?></td>
                <td><?= htmlspecialchars($row['nama_paket']) ?></td>
                <td><?= date('d-m-Y', strtotime($row['tgl_bayar'])) ?></td>
                <td>Rp <?= number_format($row['jumlah_bayar'], 0, ',', '.') ?></td>
                <td>
                    <a href="#" class="btn btn-secondary btn-sm" onclick="alert('Fitur cetak belum tersedia di demo ini')"><i class="fas fa-print"></i></a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php require_once '../../includes/footer.php'; ?>
