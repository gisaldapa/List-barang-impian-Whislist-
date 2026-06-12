<?php
session_start();
require 'db.php'; 

if (!isset($_SESSION["login"])) {
    header("Location: login.php");
    exit;
}

function handle_upload_photo($file_input_name) {
    if ($_FILES[$file_input_name]['error'] === 4) { return ""; }
    $namaFile   = $_FILES[$file_input_name]['name'];
    $ukuranFile = $_FILES[$file_input_name]['size'];
    $tmpName    = $_FILES[$file_input_name]['tmp_name'];
    $ekstensiGambarValid = ['jpg', 'jpeg', 'png'];
    $ekstensiGambar      = explode('.', $namaFile);
    $ekstensiGambar      = strtolower(end($ekstensiGambar));
    if (!in_array($ekstensiGambar, $ekstensiGambarValid)) { return "ERROR_EKSTENSI"; }
    if ($ukuranFile > 2000000) { return "ERROR_UKURAN"; }
    $namaFileBaru = uniqid() . '-' . time() . '.' . $ekstensiGambar;
    move_uploaded_file($tmpName, 'uploads/' . $namaFileBaru);
    return $namaFileBaru;
}

if (isset($_POST["tambah_data"])) {
    $nama = mysqli_real_escape_string($conn, $_POST["nama"]);
    $kategori = mysqli_real_escape_string($conn, $_POST["kategori"]);
    $harga = mysqli_real_escape_string($conn, $_POST["harga"]);
    $nama_gambar = handle_upload_photo('gambar');
    if ($nama_gambar == "ERROR_EKSTENSI") { echo "<script>alert('Format file harus JPG/PNG!'); window.location='index.php';</script>"; exit; }
    if ($nama_gambar == "ERROR_UKURAN") { echo "<script>alert('Ukuran file maks 2MB!'); window.location='index.php';</script>"; exit; }
    mysqli_query($conn, "INSERT INTO items (nama_barang, kategori, harga, gambar) VALUES ('$nama', '$kategori', '$harga', '$nama_gambar')");
    echo "<script>alert('Data berhasil ditambahkan!'); window.location='index.php';</script>";
}

if (isset($_POST["edit_data"])) {
    $id = $_POST["id"];
    $nama = mysqli_real_escape_string($conn, $_POST["nama"]);
    $kategori = mysqli_real_escape_string($conn, $_POST["kategori"]);
    $harga = mysqli_real_escape_string($conn, $_POST["harga"]);
    $gambar_lama = $_POST["gambar_lama"];
    $gambar_final = $gambar_lama; 
    if ($_FILES['gambar']['error'] !== 4) {
        $nama_gambar_baru = handle_upload_photo('gambar');
        if ($nama_gambar_baru == "ERROR_EKSTENSI") { echo "<script>alert('Format file harus JPG/PNG!'); window.location='index.php';</script>"; exit; }
        if ($nama_gambar_baru == "ERROR_UKURAN") { echo "<script>alert('Ukuran file maks 2MB!'); window.location='index.php';</script>"; exit; }
        else {
            if($gambar_lama != "" && file_exists('uploads/' . $gambar_lama)){ unlink('uploads/' . $gambar_lama); }
            $gambar_final = $nama_gambar_baru;
        }
    }
    mysqli_query($conn, "UPDATE items SET nama_barang='$nama', kategori='$kategori', harga='$harga', gambar='$gambar_final' WHERE id='$id'");
    echo "<script>alert('Data berhasil diubah!'); window.location='index.php';</script>";
}

if (isset($_GET["hapus"])) {
    $id = $_GET["hapus"];
    $result_ambil = mysqli_query($conn, "SELECT gambar FROM items WHERE id = '$id'");
    $row_ambil = mysqli_fetch_assoc($result_ambil);
    if($row_ambil['gambar'] != "" && file_exists('uploads/' . $row_ambil['gambar'])){ unlink('uploads/' . $row_ambil['gambar']); }
    mysqli_query($conn, "DELETE FROM items WHERE id = '$id'");
    echo "<script>alert('Data berhasil dihapus!'); window.location='index.php';</script>";
}

$result = mysqli_query($conn, "SELECT * FROM items ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Fancy Wishlist App - Kelola Data</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.3.6/css/buttons.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css"> 
</head>
<body style="background-color: #f4f6f9;">

    <?php include 'navbar.php'; ?>

    <div class="container-fluid px-4 py-2">
        <div class="row">
            <div class="col-12">
                <div class="card card-fancy p-4 shadow-sm border-0" style="background: #fff; border-radius: 15px;">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="m-0" style="color: #2c3e50; font-weight: 700;">
                            <i class="fa-solid fa-list-check text-primary me-2"></i> Kelola Daftar Wishlist kamu
                        </h4>
                        <button class="btn btn-primary rounded-pill px-4 shadow-sm fw-bold" data-bs-toggle="modal" data-bs-target="#tambahModal">
                            <i class="fa-solid fa-plus-circle me-2"></i> Tambah Data Baru
                        </button>
                    </div>
                    
                    <div class="table-responsive">
                        <table id="wishlistTable" class="table table-hover align-middle w-100">
                            <thead class="table-light">
                                <tr class="small text-muted text-uppercase">
                                    <th>No</th>
                                    <th>Nama Barang</th>
                                    <th>Kategori</th>
                                    <th>Harga</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $modals_edit_html = ""; 
                                $i = 1; 
                                while($row = mysqli_fetch_assoc($result)) : 
                                ?>
                                <tr>
                                    <td><?= $i++; ?></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <?php if($row['gambar'] != ""): ?>
                                                <img src="uploads/<?= $row['gambar']; ?>" class="rounded-circle shadow-sm" style="width: 50px; height: 50px; object-fit: cover; border: 2px solid #ebf5fb;">
                                            <?php else: ?>
                                                <div class="rounded-circle text-muted d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background: #ebf5fb; border: 2px dashed #3498db;">
                                                    <i class="fa-solid fa-image"></i>
                                                </div>
                                            <?php endif; ?>
                                            <span style="color: #2c3e50; font-weight: 600;"><?= $row["nama_barang"]; ?></span>
                                        </div>
                                    </td>
                                    <td><span class="badge bg-primary rounded-pill px-3"><?= $row["kategori"]; ?></span></td>
                                    <td><strong class="text-success">Rp <?= number_format($row["harga"], 0, ',', '.'); ?></strong></td>
                                    <td>
                                        <button class="btn btn-sm btn-warning rounded-circle text-white shadow-sm me-1" data-bs-toggle="modal" data-bs-target="#editModal<?= $row['id']; ?>"><i class="fa-solid fa-pen"></i></button>
                                        <a href="index.php?hapus=<?= $row["id"]; ?>" class="btn btn-sm btn-danger rounded-circle shadow-sm" onclick="return confirm('Yakin hapus data ini?');"><i class="fa-solid fa-trash"></i></a>
                                    </td>
                                </tr>

                                <?php 
                                ob_start(); 
                                ?>
                                <div class="modal fade" id="editModal<?= $row['id']; ?>" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered modal-lg">
                                        <div class="modal-content" style="border-radius: 15px;">
                                            <div class="modal-header border-0">
                                                <h5 class="modal-title fw-bold" style="color: #2c3e50;">
                                                    <i class="fa-solid fa-pen text-warning me-2"></i> Edit Data Barang
                                                </h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <form action="index.php" method="POST" enctype="multipart/form-data">
                                                <div class="modal-body">
                                                    <input type="hidden" name="id" value="<?= $row['id']; ?>">
                                                    <input type="hidden" name="gambar_lama" value="<?= $row['gambar']; ?>">

                                                    <div class="mb-3">
                                                        <label class="form-label text-muted small">Nama Barang</label>
                                                        <input type="text" name="nama" class="form-control" value="<?= $row['nama_barang']; ?>" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label text-muted small">Kategori</label>
                                                        <select name="kategori" class="form-control" required>
                                                            <option value="Penting" <?= ($row['kategori'] == 'Penting') ? 'selected' : ''; ?>>Penting</option>
                                                            <option value="Nanti-nanti" <?= ($row['kategori'] == 'Nanti-nanti') ? 'selected' : ''; ?>>Nanti-nanti</option>
                                                            <option value="Terserah" <?= ($row['kategori'] == 'Terserah') ? 'selected' : ''; ?>>Terserah</option>
                                                        </select>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label text-muted small">Harga</label>
                                                        <input type="number" name="harga" class="form-control" value="<?= $row['harga']; ?>" required>
                                                    </div>

                                                    <div class="mb-3 border-top pt-3">
                                                        <label class="form-label text-muted small d-block">Foto Barang</label>
                                                        <div class="row align-items-center">
                                                            <div class="col-3 text-center">
                                                                <?php if($row['gambar'] != ""): ?>
                                                                    <img src="uploads/<?= $row['gambar']; ?>" class="rounded-circle shadow-sm" style="width: 60px; height: 60px; object-fit: cover;">
                                                                <?php else: ?>
                                                                    <div class="rounded-circle text-muted d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; background: #ebf5fb; border: 2px dashed #3498db;">
                                                                        <i class="fa-solid fa-image fa-2x"></i>
                                                                    </div>
                                                                <?php endif; ?>
                                                            </div>
                                                            <div class="col-9">
                                                                <p class="text-muted small mb-1">Ganti Foto Baru? (Maks 2MB):</p>
                                                                <input class="form-control form-control-sm" type="file" name="gambar" accept="image/*">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer border-0">
                                                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" name="edit_data" class="btn btn-warning rounded-pill text-white px-4">
                                                        <i class="fa-solid fa-save me-2"></i>Simpan Perubahan
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <?php 
                                $modals_edit_html .= ob_get_clean(); 
                                endwhile; 
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?= $modals_edit_html; ?>

    <div class="modal fade" id="tambahModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content" style="border-radius: 15px;">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold" style="color: #2c3e50;"><i class="fa-solid fa-plus-circle text-primary me-2"></i> Form Barang Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form action="index.php" method="POST" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label text-muted small">Nama Barang</label>
                                <input type="text" name="nama" class="form-control" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label text-muted small">Kategori</label>
                                <select name="kategori" class="form-control" required>
                                    <option value="Penting">Penting</option>
                                    <option value="Nanti-nanti">Nanti-nanti</option>
                                    <option value="Terserah">Terserah</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label text-muted small">Harga</label>
                                <input type="number" name="harga" class="form-control" required>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label text-muted small d-block">Upload Foto Barang (Maks 2MB)</label>
                                <input class="form-control" type="file" name="gambar" accept="image/*">
                            </div>
                            <div class="col-12 mb-3 text-center border-top pt-3">
                                <label class="form-label d-block text-start text-muted small">Tanda Tangan Komitmen</label>
                                <canvas id="signature-pad" width="400" height="150" style="border: 2px dashed #3498db; border-radius: 10px; width: 100%; max-width: 400px; background: #fff;"></canvas>
                                <div class="mt-2 text-start">
                                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="clearCanvas()"><i class="fa-solid fa-eraser me-2"></i>Hapus TTD</button>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer border-0">
                            <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" name="tambah_data" class="btn btn-primary rounded-pill px-4"><i class="fa-solid fa-save me-2"></i>Simpan Data</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    
    <script src="https://cdn.datatables.net/buttons/2.3.6/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.bootstrap5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.html5.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#wishlistTable').DataTable({
                dom: '<"row align-items-center mb-3"<"col-md-6"B><"col-md-6 text-end"f>>rt<"row align-items-center mt-3"<"col-md-6"i><"col-md-6"p>>',
                buttons: [
                    {
                        extend: 'pdfHtml5',
                        text: '<i class="fa-solid fa-file-pdf me-1"></i> Ekspor PDF',
                        className: 'btn btn-danger btn-sm shadow-sm rounded-pill px-3',
                        exportOptions: { columns: [0, 1, 2, 3] }
                    }
                ],
                language: {
                    search: "Cari Barang:",
                    lengthMenu: "Tampilkan _MENU_ data",
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data"
                }
            });
        });

        // CANVAS TTD
        const canvas = document.getElementById('signature-pad');
        const ctx = canvas.getContext('2d');
        let isDrawing = false;
        ctx.lineWidth = 3; ctx.lineJoin = 'round'; ctx.lineCap = 'round'; ctx.strokeStyle = '#21618c'; 

        canvas.addEventListener('mousedown', (e) => { isDrawing = true; ctx.beginPath(); ctx.moveTo(e.offsetX, e.offsetY); });
        canvas.addEventListener('mousemove', (e) => { if (isDrawing) { ctx.lineTo(e.offsetX, e.offsetY); ctx.stroke(); } });
        canvas.addEventListener('mouseup', () => isDrawing = false);
        canvas.addEventListener('mouseout', () => isDrawing = false);

        function clearCanvas() { ctx.clearRect(0, 0, canvas.width, canvas.height); }
        document.getElementById('tambahModal').addEventListener('shown.bs.modal', function () { clearCanvas(); });
    </script>
</body>
</html>