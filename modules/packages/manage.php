x<?php
require_once '../../config/database.php';
require_once '../../includes/header.php';

$id = isset($_GET['id']) ? $_GET['id'] : '';
$is_edit = !empty($id);
$nama_paket = '';
$harga = '';
$durasi_hari = '';
$deskripsi = '';

if ($is_edit) {
    $stmt = $conn->prepare("SELECT * FROM packages WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $nama_paket = $row['nama_paket'];
        $harga = $row['harga'];
        $durasi_hari = $row['durasi_hari'];
        $deskripsi = $row['deskripsi'];
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_paket = $_POST['nama_paket'];
    $harga = $_POST['harga'];
    $durasi_hari = $_POST['durasi_hari'];
    $deskripsi = $_POST['deskripsi'];

    if ($is_edit) {
        $stmt = $conn->prepare("UPDATE packages SET nama_paket=?, harga=?, durasi_hari=?, deskripsi=? WHERE id=?");
        $stmt->bind_param("sdisi", $nama_paket, $harga, $durasi_hari, $deskripsi, $id);
    } else {
        $stmt = $conn->prepare("INSERT INTO packages (nama_paket, harga, durasi_hari, deskripsi) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sdis", $nama_paket, $harga, $durasi_hari, $deskripsi);
    }

    if ($stmt->execute()) {
        echo "<script>window.location='index.php';</script>";
    } else {
        echo "<div class='alert-error'>Error: " . $conn->error . "</div>";
    }
}
?>

<div class="form-container">
    <h2><?= $is_edit ? 'Edit' : 'Tambah' ?> Paket Membership</h2>
    <form method="POST" action="" enctype="multipart/form-data">
        <div class="form-group">
            <label>Nama Paket</label>
            <input type="text" name="nama_paket" value="<?= htmlspecialchars($nama_paket) ?>" required>
        </div>
        <div class="form-group">
            <label>Harga (Rp)</label>
            <input type="number" name="harga" value="<?= htmlspecialchars($harga) ?>" required>
        </div>
        <div class="form-group">
            <label>Durasi (Hari)</label>
            <input type="number" name="durasi_hari" value="<?= htmlspecialchars($durasi_hari) ?>" required placeholder="Contoh: 30">
        </div>
        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="deskripsi" rows="3" class="form-control"><?= htmlspecialchars($deskripsi) ?></textarea>
        </div>
        <div class="form-group">
            <label>Gambar Paket (Opsional)</label>
            <input type="file" name="gambar" class="form-control" accept="image/*">
            <?php if ($is_edit && !empty($gambar)): ?>
                <br><img src="../../assets/uploads/packages/<?= $gambar ?>" width="100" class="mt-2">
            <?php endif; ?>
        </div>
        <div class="form-group">
            <label>Video Paket (Opsional)</label>
            <input type="file" name="video" class="form-control" accept="video/*">
             <?php if ($is_edit && !empty($video)): ?>
                <br>
                <video width="200" controls class="mt-2">
                    <source src="../../assets/uploads/packages/<?= $video ?>" type="video/mp4">
                    Browser Anda tidak mendukung tag video.
                </video>
            <?php endif; ?>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary"><?= $is_edit ? 'Simpan Perubahan' : 'Simpan Paket' ?></button>
            <a href="index.php" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

<?php require_once '../../includes/footer.php'; ?>
