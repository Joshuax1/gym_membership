<?php
require_once '../../config/database.php';
require_once '../../includes/header.php';

// Generate Transaction Number (TRX + timestamp)
$no_transaksi = "TRX" . date("YmdHis");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $no_transaksi = $_POST['no_transaksi'];
    $member_id = $_POST['member_id'];
    $package_id = $_POST['package_id'];
    $jumlah_bayar = $_POST['jumlah_bayar']; // In real app, verify against package price
    $tgl_bayar = date('Y-m-d');
    
    $stmt = $conn->prepare("INSERT INTO payments (no_transaksi, member_id, package_id, tgl_bayar, jumlah_bayar) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssisd", $no_transaksi, $member_id, $package_id, $tgl_bayar, $jumlah_bayar);
    
    if ($stmt->execute()) {
         echo "<script>window.location='index.php';</script>";
    } else {
        echo "<div class='alert-error'>Error: " . $conn->error . "</div>";
    }
}
?>

<div class="form-container">
    <h2>Input Pembayaran</h2>
    <form method="POST" action="">
        <div class="form-group">
            <label>No. Transaksi</label>
            <input type="text" name="no_transaksi" value="<?= $no_transaksi ?>" readonly style="background: rgba(0,0,0,0.3); cursor: not-allowed;">
        </div>
        
        <div class="form-group">
            <label>Pilih Member</label>
            <select name="member_id" class="form-control" required>
                <option value="">-- Pilih Member --</option>
                <?php
                $members = $conn->query("SELECT * FROM members ORDER BY nama ASC");
                while ($m = $members->fetch_assoc()) {
                    echo "<option value='{$m['id']}'>{$m['kode_member']} - {$m['nama']}</option>";
                }
                ?>
            </select>
        </div>

        <div class="form-group">
            <label>Pilih Paket</label>
            <select name="package_id" id="package_select" class="form-control" required onchange="updatePrice()">
                <option value="" data-price="0">-- Pilih Paket --</option>
                <?php
                $packages = $conn->query("SELECT * FROM packages ORDER BY nama_paket ASC");
                while ($p = $packages->fetch_assoc()) {
                    echo "<option value='{$p['id']}' data-price='{$p['harga']}'>{$p['nama_paket']} - Rp " . number_format($p['harga'],0,',','.') . "</option>";
                }
                ?>
            </select>
        </div>

        <div class="form-group">
            <label>Total Bayar</label>
            <input type="number" name="jumlah_bayar" id="jumlah_bayar" class="form-control" readonly style="background: rgba(0,0,0,0.3);">
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-success">Proses Pembayaran</button>
            <a href="index.php" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

<script>
function updatePrice() {
    var select = document.getElementById('package_select');
    var price = select.options[select.selectedIndex].getAttribute('data-price');
    document.getElementById('jumlah_bayar').value = price;
}
</script>
<?php require_once '../../includes/footer.php'; ?>
