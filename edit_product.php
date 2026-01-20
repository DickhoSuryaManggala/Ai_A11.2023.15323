<?php
require_once 'includes/session.php';
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

require_once 'includes/db.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: admin.php');
    exit;
}

// Fetch Product Details
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    die("Produk tidak ditemukan!");
}

$message = '';

// Handle Update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $brand = $_POST['brand'];
    $model = $_POST['model'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $desc = $_POST['description'];
    $link = $_POST['link_marketplace'];
    
    // Handle File Upload
    $image_path = $product['image_local'];
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "product_images/";
        if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);
        
        $filename = "product_" . time() . ".jpg";
        $target_file = $target_dir . $filename;
        
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            $image_path = $target_file;
        }
    }

    $sql = "UPDATE products SET brand=?, model_hp=?, name=?, price=?, stock=?, description=?, image_local=?, link_marketplace=? WHERE id=?";
    $stmt = $pdo->prepare($sql);
    if ($stmt->execute([$brand, $model, $name, $price, $stock, $desc, $image_path, $link, $id])) {
        $message = "Produk berhasil diupdate!";
        // Refresh product data
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$id]);
        $product = $stmt->fetch();
    } else {
        $message = "Gagal update produk.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk - <?= htmlspecialchars($product['name']) ?></title>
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
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow border-0">
                <div class="card-header bg-primary text-white py-3 border-0" style="border-radius: 20px 20px 0 0;">
                    <h5 class="mb-0"><i class="fas fa-edit me-2"></i>Edit Produk</h5>
                </div>
                <div class="card-body">
                    <?php if ($message): ?>
                        <div class="alert alert-success rounded-pill shadow-sm mb-4"><?= $message ?></div>
                    <?php endif; ?>

                    <form method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">BRAND</label>
                            <input type="text" name="brand" class="form-control rounded-pill bg-light border-0" value="<?= htmlspecialchars($product['brand']) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">MODEL HP</label>
                            <input type="text" name="model" class="form-control rounded-pill bg-light border-0" value="<?= htmlspecialchars($product['model_hp']) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">NAMA PRODUK</label>
                            <input type="text" name="name" class="form-control rounded-pill bg-light border-0" value="<?= htmlspecialchars($product['name']) ?>" required>
                        </div>
                        <div class="row">
                            <div class="col-6 mb-3">
                                <label class="form-label small fw-bold text-muted">HARGA</label>
                                <input type="number" name="price" class="form-control rounded-pill bg-light border-0" value="<?= htmlspecialchars($product['price']) ?>" required>
                            </div>
                            <div class="col-6 mb-3">
                                <label class="form-label small fw-bold text-muted">STOK</label>
                                <input type="number" name="stock" class="form-control rounded-pill bg-light border-0" value="<?= htmlspecialchars($product['stock']) ?>" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">LINK MARKETPLACE</label>
                            <input type="url" name="link_marketplace" class="form-control rounded-pill bg-light border-0" value="<?= htmlspecialchars($product['link_marketplace'] ?? '') ?>" placeholder="https://shopee.co.id/..." required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">DESKRIPSI</label>
                            <textarea name="description" class="form-control bg-light border-0" style="border-radius: 15px;" rows="3"><?= htmlspecialchars($product['description']) ?></textarea>
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-bold text-muted">FOTO PRODUK (Biarkan kosong jika tidak diganti)</label>
                            <?php if ($product['image_local']): ?>
                                <div class="mb-2">
                                    <img src="<?= str_replace('\\', '/', $product['image_local']) ?>" class="rounded" width="100">
                                </div>
                            <?php endif; ?>
                            <input type="file" name="image" class="form-control rounded-pill bg-light border-0">
                        </div>
                        <button type="submit" class="btn btn-primary w-100 rounded-pill py-2 fw-bold shadow-sm">Simpan Perubahan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>