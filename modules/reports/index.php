<?php
require_once '../../config/database.php';
require_once '../../includes/header.php';

$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-01');
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-d');
?>

<div class="card-header-action">
    <h2>Laporan Transaksi</h2>
    <form method="GET" style="display: flex; gap: 10px; align-items: center;">
        <input type="date" name="start_date" value="<?= $start_date ?>" class="form-control" style="width: auto;">
        <span style="color: white;">s/d</span>
        <input type="date" name="end_date" value="<?= $end_date ?>" class="form-control" style="width: auto;">
        <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Filter</button>
        <button type="button" class="btn btn-secondary" onclick="window.print()"><i class="fas fa-print"></i> Cetak</button>
    </form>
</div>

<div class="print-area">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tgl Bayar</th>
                    <th>No. Transaksi</th>
                    <th>Member</th>
                    <th>Paket</th>
                    <th>Jumlah</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT p.*, m.nama, pk.nama_paket 
                        FROM payments p 
                        JOIN members m ON p.member_id = m.id 
                        JOIN packages pk ON p.package_id = pk.id 
                        WHERE p.tgl_bayar BETWEEN '$start_date' AND '$end_date'
                        ORDER BY p.tgl_bayar ASC";
                $result = $conn->query($sql);
                $no = 1;
                $total = 0;
                while ($row = $result->fetch_assoc()):
                    $total += $row['jumlah_bayar'];
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= date('d-m-Y', strtotime($row['tgl_bayar'])) ?></td>
                    <td><?= htmlspecialchars($row['no_transaksi']) ?></td>
                    <td><?= htmlspecialchars($row['nama']) ?></td>
                    <td><?= htmlspecialchars($row['nama_paket']) ?></td>
                    <td>Rp <?= number_format($row['jumlah_bayar'], 0, ',', '.') ?></td>
                </tr>
                <?php endwhile; ?>
                <tr>
                    <td colspan="5" style="text-align: right; font-weight: bold;">Total Pendapatan</td>
                    <td style="font-weight: bold; color: var(--success-color);">Rp <?= number_format($total, 0, ',', '.') ?></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<style>
@media print {
    body * {
        visibility: hidden;
    }
    .print-area, .print-area * {
        visibility: visible;
    }
    .print-area {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        color: black;
    }
    .table {
        color: black;
        border: 1px solid #000;
    }
    .table th, .table td {
        border: 1px solid #000;
        color: black;
    }
}
</style>

<?php require_once '../../includes/footer.php'; ?>
