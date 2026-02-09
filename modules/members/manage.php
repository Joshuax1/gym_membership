<?php
require_once '../../config/database.php';
require_once '../../includes/header.php';

$id = isset($_GET['id']) ? $_GET['id'] : '';
$is_edit = !empty($id);
$kode_member = '';
$nama = '';
$alamat = '';
$no_telp = '';
$jenis_kelamin = '';
$tgl_daftar = date('Y-m-d');

if ($is_edit) {
    $stmt = $conn->prepare("SELECT * FROM members WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $kode_member = $row['kode_member'];
        $nama = $row['nama'];
        $alamat = $row['alamat'];
        $no_telp = $row['no_telp'];
        $jenis_kelamin = $row['jenis_kelamin'];
        $tgl_daftar = $row['tgl_daftar'];
    }
} else {
    // Generate Kode Member Auto (GM + timestamp random) - Simplification
    $kode_member = "GM" . date("ymd") . rand(100, 999);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode_member = $_POST['kode_member'];
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $no_telp = $_POST['no_telp'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $tgl_daftar = $_POST['tgl_daftar'];

    if ($is_edit) {
        $stmt = $conn->prepare("UPDATE members SET nama=?, alamat=?, no_telp=?, jenis_kelamin=?, tgl_daftar=? WHERE id=?");
        $stmt->bind_param("sssssi", $nama, $alamat, $no_telp, $jenis_kelamin, $tgl_daftar, $id);
    } else {
        $stmt = $conn->prepare("INSERT INTO members (kode_member, nama, alamat, no_telp, jenis_kelamin, tgl_daftar) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $kode_member, $nama, $alamat, $no_telp, $jenis_kelamin, $tgl_daftar);
    }

    if ($stmt->execute()) {
        echo "<script>window.location='index.php';</script>";
    } else {
        echo "<div class='alert-error'>Error: " . $conn->error . "</div>";
    }
}
?>

<div class="form-container">
    <h2><?= $is_edit ? 'Edit' : 'Tambah' ?> Member</h2>
    <form method="POST" action="">
        <div class="form-group">
            <label>Kode Member</label>
            <input type="text" name="kode_member" value="<?= htmlspecialchars($kode_member) ?>" readonly style="background: rgba(0,0,0,0.3); cursor: not-allowed;">
        </div>
        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" value="<?= htmlspecialchars($nama) ?>" required>
        </div>
        <div class="form-group">
            <label>Jenis Kelamin</label>
            <select name="jenis_kelamin" class="form-control" required>
                <option value="">-- Pilih --</option>
                <option value="L" <?= $jenis_kelamin == 'L' ? 'selected' : '' ?>>Laki-laki</option>
                <option value="P" <?= $jenis_kelamin == 'P' ? 'selected' : '' ?>>Perempuan</option>
            </select>
        </div>
        <div class="form-group">
            <label>No. Telepon</label>
            <input type="text" name="no_telp" value="<?= htmlspecialchars($no_telp) ?>" required>
        </div>
        <div class="form-group">
            <label>Alamat</label>
            <textarea name="alamat" rows="3" class="form-control"><?= htmlspecialchars($alamat) ?></textarea>
        </div>
        <div class="form-group">
            <label>Tanggal Daftar</label>
            <input type="date" name="tgl_daftar" value="<?= htmlspecialchars($tgl_daftar) ?>" required>
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn btn-primary"><?= $is_edit ? 'Simpan Perubahan' : 'Simpan Member' ?></button>
            <a href="index.php" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

<?php require_once '../../includes/footer.php'; ?>
