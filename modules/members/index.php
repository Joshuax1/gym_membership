<?php
require_once '../../config/database.php';
require_once '../../includes/header.php';

// Handle Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM members WHERE id = $id");
    echo "<script>window.location='index.php';</script>";
}
?>

<div class="card-header-action">
    <h2>Data Member</h2>
    <a href="manage.php" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Member</a>
</div>

<div class="table-responsive">
    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Member</th>
                <th>Nama Lengkap</th>
                <th>L/P</th>
                <th>No Telepon</th>
                <th>Tgl Daftar</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $result = $conn->query("SELECT * FROM members ORDER BY id DESC");
            $no = 1;
            while ($row = $result->fetch_assoc()):
            ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><span class="badge badge-info"><?= htmlspecialchars($row['kode_member']) ?></span></td>
                <td><?= htmlspecialchars($row['nama']) ?></td>
                <td><?= $row['jenis_kelamin'] ?></td>
                <td><?= htmlspecialchars($row['no_telp']) ?></td>
                <td><?= date('d-m-Y', strtotime($row['tgl_daftar'])) ?></td>
                <td>
                    <a href="manage.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                    <a href="index.php?delete=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')"><i class="fas fa-trash"></i></a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php require_once '../../includes/footer.php'; ?>
