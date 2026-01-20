<?php
require_once 'includes/session.php';
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: index.php');
    exit;
}

require_once 'includes/db.php';

$message = '';

// Fetch Settings
$stmt = $pdo->query("SELECT * FROM shop_settings");
$settings = [];
while ($row = $stmt->fetch()) {
    $settings[$row['setting_key']] = $row['setting_value'];
}
$shop_address = $settings['shop_address'] ?? '';
$is_online_only = ($settings['is_online_only'] ?? '0') == '1';
$whatsapp_number = $settings['whatsapp_number'] ?? '6283866940813';

// Handle Form Submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['save_settings'])) {
        $addr = $_POST['shop_address'];
        $online = isset($_POST['is_online_only']) ? '1' : '0';
        $wa = $_POST['whatsapp_number'];
        $wa = preg_replace('/[^0-9]/', '', $wa); // Clean number
        
        $pdo->prepare("REPLACE INTO shop_settings (setting_key, setting_value) VALUES ('shop_address', ?)")->execute([$addr]);
        $pdo->prepare("REPLACE INTO shop_settings (setting_key, setting_value) VALUES ('is_online_only', ?)")->execute([$online]);
        $pdo->prepare("REPLACE INTO shop_settings (setting_key, setting_value) VALUES ('whatsapp_number', ?)")->execute([$wa]);
        
        $message = "Pengaturan berhasil disimpan!";
        // Refresh vars
        $shop_address = $addr;
        $is_online_only = $online == '1';
        $whatsapp_number = $wa;
    }

    if (isset($_POST['add_product'])) {
        $brand = $_POST['brand'];
        $model = $_POST['model'];
        $name = $_POST['name'];
        $price = $_POST['price'];
        $stock = $_POST['stock'];
        $desc = $_POST['description'];
        $link = $_POST['link_marketplace'];
        
        // Handle File Upload
        $image_path = "";
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $target_dir = "product_images/";
            if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);
            
            $filename = "product_" . time() . ".jpg";
            $target_file = $target_dir . $filename;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
                $image_path = $target_file;
            }
        }

        $sql = "INSERT INTO products (brand, model_hp, name, price, stock, description, image_local, link_marketplace) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        if ($stmt->execute([$brand, $model, $name, $price, $stock, $desc, $image_path, $link])) {
            $message = "Produk berhasil ditambahkan!";
        } else {
            $message = "Gagal menambah produk.";
        }
    }
    
    if (isset($_POST['update_stock'])) {
        $id = $_POST['id'];
        $new_stock = $_POST['stock'];
        $stmt = $pdo->prepare("UPDATE products SET stock = ? WHERE id = ?");
        $stmt->execute([$new_stock, $id]);
        $message = "Stok berhasil diupdate!";
    }

    if (isset($_POST['delete_product'])) {
        $id = $_POST['id'];
        // Optional: Delete image file
        $stmt = $pdo->prepare("SELECT image_local FROM products WHERE id = ?");
        $stmt->execute([$id]);
        $p = $stmt->fetch();
        if ($p && $p['image_local'] && file_exists($p['image_local'])) {
            // unlink($p['image_local']); // Uncomment to delete file from server
        }

        $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([$id]);
        $message = "Produk berhasil dihapus!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Moonko Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css?v=5" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg fixed-top bg-white">
  <div class="container">
    <a class="navbar-brand" href="index.php"><i class="fas fa-lock me-2"></i>Admin Panel</a>
    <div class="navbar-nav ms-auto">
      <a class="nav-link" href="index.php">Home</a>
      <a class="nav-link" href="catalog.php">Katalog</a>
      <a class="nav-link" href="chat.php">Chat CS</a>
      <a class="nav-link btn btn-danger btn-sm text-white ms-2 rounded-pill px-3" href="admin.php?logout=true">Logout</a>
    </div>
  </div>
</nav>

<div class="container" style="margin-top: 100px;">
    <?php if ($message): ?>
        <div class="alert alert-success rounded-pill shadow-sm"><?= $message ?></div>
    <?php endif; ?>

    <ul class="nav nav-tabs mb-4" id="adminTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="products-tab" data-bs-toggle="tab" data-bs-target="#products" type="button" role="tab">Manajemen Produk</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="settings-tab" data-bs-toggle="tab" data-bs-target="#settings" type="button" role="tab">Pengaturan Toko</button>
        </li>
    </ul>

    <div class="tab-content" id="adminTabContent">
        <div class="tab-pane fade show active" id="products" role="tabpanel">

    <div class="row g-4">
        <!-- Form Tambah Produk -->
        <div class="col-md-4">
            <div class="card shadow border-0 h-100">
                <div class="card-header bg-primary text-white py-3 border-0" style="border-radius: 20px 20px 0 0;">
                    <h5 class="mb-0"><i class="fas fa-plus-circle me-2"></i>Tambah Produk</h5>
                </div>
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">BRAND</label>
                            <input type="text" name="brand" class="form-control rounded-pill bg-light border-0" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">MODEL HP</label>
                            <input type="text" name="model" class="form-control rounded-pill bg-light border-0" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">NAMA PRODUK</label>
                            <input type="text" name="name" class="form-control rounded-pill bg-light border-0" required>
                        </div>
                        <div class="row">
                            <div class="col-6 mb-3">
                                <label class="form-label small fw-bold text-muted">HARGA</label>
                                <input type="number" name="price" class="form-control rounded-pill bg-light border-0" required>
                            </div>
                            <div class="col-6 mb-3">
                                <label class="form-label small fw-bold text-muted">STOK</label>
                                <input type="number" name="stock" class="form-control rounded-pill bg-light border-0" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">LINK MARKETPLACE</label>
                            <input type="url" name="link_marketplace" class="form-control rounded-pill bg-light border-0" placeholder="https://shopee.co.id/..." required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">DESKRIPSI</label>
                            <textarea name="description" class="form-control bg-light border-0" style="border-radius: 15px;" rows="3"></textarea>
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-bold text-muted">FOTO PRODUK</label>
                            <input type="file" name="image" class="form-control rounded-pill bg-light border-0">
                        </div>
                        <button type="submit" name="add_product" class="btn btn-primary w-100 rounded-pill py-2 fw-bold shadow-sm">Simpan Produk</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Tabel Stok -->
        <div class="col-md-8">
            <div class="card shadow border-0 h-100">
                <div class="card-header bg-white py-3 border-bottom">
                    <h5 class="mb-0 text-primary fw-bold"><i class="fas fa-boxes me-2"></i>Manajemen Stok</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">Produk</th>
                                    <th>Harga</th>
                                    <th>Stok</th>
                                    <th class="pe-4 text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");
                                while ($row = $stmt->fetch()) {
                                    $img = $row['image_local'] ? str_replace('\\', '/', $row['image_local']) : 'https://via.placeholder.com/50';
                                ?>
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <img src="<?= $img ?>" class="rounded me-3" width="50" height="50" style="object-fit: cover;">
                                            <div>
                                                <div class="fw-bold text-dark"><?= htmlspecialchars($row['name']) ?></div>
                                                <div class="small text-muted"><?= htmlspecialchars($row['brand']) ?> <?= htmlspecialchars($row['model_hp']) ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="fw-bold text-primary">Rp<?= number_format($row['price']) ?></td>
                                    <td>
                                        <form method="POST" class="d-flex align-items-center">
                                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                            <input type="number" name="stock" value="<?= $row['stock'] ?>" class="form-control form-control-sm rounded-pill text-center border-0 bg-light fw-bold" style="width: 70px;">
                                            <button type="submit" name="update_stock" class="btn btn-sm btn-light text-success ms-2 rounded-circle" title="Simpan"><i class="fas fa-check"></i></button>
                                        </form>
                                    </td>
                                    <td class="pe-4 text-end">
                                        <div class="d-flex justify-content-end gap-1">
                                            <a href="product_colors.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-light text-primary rounded-circle" title="Kelola Warna"><i class="fas fa-palette"></i></a>
                                            <a href="edit_product.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-light text-warning rounded-circle" title="Edit"><i class="fas fa-edit"></i></a>
                                            <form method="POST" onsubmit="return confirm('Yakin hapus produk ini?');" style="display:inline;">
                                                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                                <button type="submit" name="delete_product" class="btn btn-sm btn-light text-danger rounded-circle" title="Hapus"><i class="fas fa-trash"></i></button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Manajemen Ulasan -->
    <div class="row g-4 mt-2">
        <div class="col-12">
            <div class="card shadow border-0">
                <div class="card-header bg-white py-3 border-bottom">
                    <h5 class="mb-0 text-primary fw-bold"><i class="fas fa-comments me-2"></i>Manajemen Ulasan</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">Nama</th>
                                    <th>Rating</th>
                                    <th>Komentar</th>
                                    <th>Tanggal</th>
                                    <th class="pe-4 text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $stmt_testi = $pdo->query("SELECT * FROM testimonials ORDER BY created_at DESC");
                                while ($testi = $stmt_testi->fetch()) {
                                ?>
                                <tr>
                                    <td class="ps-4 fw-bold"><?= htmlspecialchars($testi['name']) ?></td>
                                    <td>
                                        <div class="text-warning">
                                            <?php for($i=0; $i<$testi['rating']; $i++) echo '<i class="fas fa-star"></i>'; ?>
                                        </div>
                                    </td>
                                    <td><?= htmlspecialchars(substr($testi['comment'], 0, 100)) . (strlen($testi['comment']) > 100 ? '...' : '') ?></td>
                                    <td><?= date('d M Y H:i', strtotime($testi['created_at'])) ?></td>
                                    <td class="pe-4 text-end">
                                        <a href="delete_testimonial.php?id=<?= $testi['id'] ?>" class="btn btn-sm btn-light text-danger rounded-circle" title="Hapus" onclick="return confirm('Yakin hapus ulasan ini?');"><i class="fas fa-trash"></i></a>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
        </div>

        <div class="tab-pane fade" id="settings" role="tabpanel">
            <div class="card shadow-sm rounded-4 border-0">
                <div class="card-body p-4">
                    <h5 class="card-title fw-bold mb-4">Pengaturan Alamat Toko</h5>
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Alamat Fisik Toko</label>
                            <textarea name="shop_address" class="form-control" rows="3"><?= htmlspecialchars($shop_address) ?></textarea>
                            <div class="form-text">Alamat ini akan ditampilkan di footer website.</div>
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="is_online_only" name="is_online_only" <?= $is_online_only ? 'checked' : '' ?>>
                            <label class="form-check-label" for="is_online_only">Hanya Toko Online (Sembunyikan Alamat)</label>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nomor WhatsApp</label>
                            <input type="text" name="whatsapp_number" class="form-control" value="<?= htmlspecialchars($whatsapp_number) ?>">
                            <div class="form-text">Format: 628xxxxxxxx (Gunakan kode negara, tanpa + atau spasi).</div>
                        </div>
                        <button type="submit" name="save_settings" class="btn btn-primary rounded-pill px-4">Simpan Pengaturan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>