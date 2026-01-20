<?php
require_once 'includes/session.php';
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

require_once 'includes/db.php';

$product_id = $_GET['id'] ?? null;
if (!$product_id) {
    header('Location: admin.php');
    exit;
}

// Fetch Product Details
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch();

if (!$product) {
    die("Produk tidak ditemukan!");
}

$message = '';

// Handle Add Color
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_color'])) {
    $color_name = $_POST['color_name'];
    
    // Upload Image
    $image_path = "";
    if (isset($_FILES['color_image']) && $_FILES['color_image']['error'] == 0) {
        $target_dir = "product_images/";
        if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);
        
        $filename = "color_" . time() . "_" . preg_replace("/[^a-zA-Z0-9.]/", "", basename($_FILES['color_image']['name']));
        $target_file = $target_dir . $filename;
        
        if (move_uploaded_file($_FILES['color_image']['tmp_name'], $target_file)) {
            $image_path = $target_file;
            
            // Insert into DB
            $sql = "INSERT INTO product_colors (product_id, name, image_local) VALUES (?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            if ($stmt->execute([$product_id, $color_name, $image_path])) {
                $message = "Varian warna berhasil ditambahkan!";
            } else {
                $message = "Gagal menyimpan ke database.";
            }
        } else {
            $message = "Gagal upload gambar.";
        }
    } else {
        $message = "Pilih gambar terlebih dahulu.";
    }
}

// Handle Delete Color
if (isset($_GET['delete_color'])) {
    $color_id = $_GET['delete_color'];
    // Get image path to delete file
    $stmt = $pdo->prepare("SELECT image_local FROM product_colors WHERE id = ?");
    $stmt->execute([$color_id]);
    $c = $stmt->fetch();
    
    if ($c) {
        if (file_exists($c['image_local'])) unlink($c['image_local']);
        
        $stmt = $pdo->prepare("DELETE FROM product_colors WHERE id = ?");
        $stmt->execute([$color_id]);
        $message = "Warna berhasil dihapus!";
    }
}

// Fetch Colors
$stmt = $pdo->prepare("SELECT * FROM product_colors WHERE product_id = ?");
$stmt->execute([$product_id]);
$colors = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Warna - <?= htmlspecialchars($product['name']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css?v=2" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg fixed-top bg-white">
  <div class="container">
    <a class="navbar-brand" href="admin.php"><i class="fas fa-arrow-left me-2"></i>Kembali ke Admin</a>
  </div>
</nav>

<div class="container" style="margin-top: 100px;">
    <div class="row">
        <div class="col-md-4">
            <div class="card shadow border-0 mb-4">
                <div class="card-body text-center">
                    <?php 
                    $main_img = $product['image_local'] ? str_replace('\\', '/', $product['image_local']) : 'https://via.placeholder.com/300';
                    ?>
                    <img src="<?= $main_img ?>" class="img-fluid rounded mb-3" style="max-height: 200px;">
                    <h5 class="fw-bold"><?= htmlspecialchars($product['name']) ?></h5>
                    <p class="text-muted"><?= htmlspecialchars($product['brand']) ?> - <?= htmlspecialchars($product['model_hp']) ?></p>
                </div>
            </div>
            
            <div class="card shadow border-0">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Tambah Warna Baru</h5>
                </div>
                <div class="card-body">
                    <?php if ($message): ?>
                        <div class="alert alert-info small"><?= $message ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">NAMA WARNA</label>
                            <input type="text" name="color_name" class="form-control rounded-pill bg-light border-0" placeholder="Contoh: Merah, Hitam, Gold" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">GAMBAR WARNA</label>
                            <input type="file" name="color_image" class="form-control rounded-pill bg-light border-0" required>
                        </div>
                        <button type="submit" name="add_color" class="btn btn-primary w-100 rounded-pill fw-bold">Simpan Warna</button>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-8">
            <h4 class="mb-4 fw-bold">Daftar Varian Warna</h4>
            <div class="row g-3">
                <?php if (count($colors) === 0): ?>
                    <div class="col-12 text-center text-muted py-5">
                        <i class="fas fa-palette fa-3x mb-3 opacity-50"></i>
                        <p>Belum ada varian warna untuk produk ini.</p>
                    </div>
                <?php endif; ?>

                <?php foreach ($colors as $c): ?>
                <div class="col-md-4 col-6">
                    <div class="card h-100 shadow-sm border-0 position-relative">
                        <img src="<?= $c['image_local'] ?>" class="card-img-top" style="height: 150px; object-fit: cover;">
                        <div class="card-body text-center p-2">
                            <h6 class="mb-0 fw-bold"><?= htmlspecialchars($c['name']) ?></h6>
                        </div>
                        <a href="product_colors.php?id=<?= $product_id ?>&delete_color=<?= $c['id'] ?>" class="position-absolute top-0 end-0 btn btn-sm btn-danger m-2 rounded-circle shadow" onclick="return confirm('Hapus warna ini?')"><i class="fas fa-trash"></i></a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
