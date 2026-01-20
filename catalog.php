<?php 
require_once 'includes/session.php';
require_once 'includes/db.php';

// Fetch Shop Settings
try {
    $stmt = $pdo->query("SELECT * FROM shop_settings");
    $settings = [];
    while ($row = $stmt->fetch()) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }
    $whatsapp_number = $settings['whatsapp_number'] ?? '6283866940813';
} catch (Exception $e) {
    $whatsapp_number = '6283866940813';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Produk - Moonko Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css?v=5" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg fixed-top">
  <div class="container">
    <a class="navbar-brand" href="index.php">
        <img src="images/logo.png" alt="Moonko Shop" height="70">
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <div class="navbar-nav ms-auto">
        <a class="nav-link" href="index.php">Home</a>
        <a class="nav-link active" href="catalog.php">Katalog</a>
        <a class="nav-link" href="chat.php">Chat CS</a>
        <?php if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true): ?>
            <a class="nav-link fw-bold text-primary" href="admin.php">Admin Panel</a>
        <?php else: ?>
            <a class="nav-link" href="login.php">Login</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>

<div class="container" style="margin-top: 150px;">
    <div class="text-center mb-5">
        <h2 class="fw-bold display-5">🛍️ Katalog Produk</h2>
        <p class="text-muted lead">Jelajahi koleksi casing terbaik kami</p>
    </div>
    
    <div class="row g-4">
        <?php
        try {
            require_once 'includes/db.php';
            $stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");
            $product_count = 0;
            while ($p = $stmt->fetch()) {
                $product_count++;
                $is_new = $product_count <= 3;
                $img = $p['image_local'] ? str_replace('\\', '/', $p['image_local']) : 'https://via.placeholder.com/300?text=No+Image';
            
            // Fetch Colors
            $c_stmt = $pdo->prepare("SELECT * FROM product_colors WHERE product_id = ?");
            $c_stmt->execute([$p['id']]);
            $colors = $c_stmt->fetchAll();
            $has_colors = count($colors) > 0;
            $unique_id = 'prod-' . $p['id'];
            $is_out_of_stock = $p['stock'] <= 0;
        ?>
        <div class="col-md-3">
            <div class="card h-100">
                <div class="position-relative">
                    <img id="img-<?= $unique_id ?>" src="<?= $img ?>" class="card-img-top <?= $is_out_of_stock ? 'grayscale' : '' ?>" alt="<?= htmlspecialchars($p['name']) ?>" style="height: 300px; object-fit: cover; <?= $is_out_of_stock ? 'filter: grayscale(100%);' : '' ?>">
                    <?php if($is_new): ?>
                    <span class="position-absolute top-0 start-0 badge bg-success m-2">Produk Baru!</span>
                    <?php endif; ?>
                    
                    <?php if($is_out_of_stock): ?>
                    <span class="position-absolute top-0 end-0 badge bg-secondary m-2">Stok Habis</span>
                    <?php elseif($p['stock'] < 5): ?>
                    <span class="position-absolute top-0 end-0 badge bg-danger m-2">Stok Menipis!</span>
                    <?php endif; ?>
                </div>
                <div class="card-body d-flex flex-column">
                    <div class="badge bg-light text-primary mb-2 w-auto align-self-start"><?= htmlspecialchars($p['brand']) ?></div>
                    <h5 class="card-title fw-bold text-truncate"><?= htmlspecialchars($p['name']) ?></h5>
                    <p class="card-text text-muted small mb-3"><?= htmlspecialchars($p['model_hp']) ?></p>
                    
                    <?php if($has_colors): ?>
                    <div class="mb-3">
                        <span class="badge bg-light text-dark border"><i class="fas fa-palette me-1"></i> Tersedia <?= count($colors) ?> Varian Warna</span>
                    </div>
                    <?php endif; ?>

                    <div class="mt-auto">
                        <small class="text-muted d-block mb-1" style="font-size: 0.8rem;">Stok: <?= $p['stock'] ?></small>
                        <h5 class="text-primary mb-3 fw-bold">Rp<?= number_format($p['price']) ?></h5>
                        
                        <?php if ($is_out_of_stock): ?>
                            <button type="button" class="btn btn-secondary w-100 rounded-pill" disabled>
                                <i class="fas fa-ban me-2"></i>Habis
                            </button>
                        <?php else: ?>
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-outline-primary rounded-pill flex-grow-1" data-bs-toggle="modal" data-bs-target="#modal-<?= $unique_id ?>">
                                    <i class="fas fa-eye me-1"></i> Detail
                                </button>
                                <?php if ($has_colors): ?>
                                    <button type="button" class="btn btn-primary rounded-pill flex-grow-1" data-bs-toggle="modal" data-bs-target="#modal-<?= $unique_id ?>">
                                        <i class="fas fa-shopping-bag me-1"></i> Marketplace
                                    </button>
                                <?php else: ?>
                                    <a href="<?= htmlspecialchars($p['link_marketplace'] ?? '#') ?>" target="_blank" class="btn btn-primary rounded-pill flex-grow-1 text-white">
                                        <i class="fas fa-shopping-bag me-1"></i> Marketplace
                                    </a>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal for Detail & Color Selection -->
        <div class="modal fade" id="modal-<?= $unique_id ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg rounded-4">
                    <div class="modal-header border-0 pb-0">
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-start">
                        <div class="text-center mb-3 position-relative mx-auto" style="width: 250px; height: 300px;">
                            <img id="modal-img-<?= $unique_id ?>" src="<?= $img ?>" class="img-fluid rounded shadow-sm w-100 h-100 object-fit-cover">
                        </div>

                        <h4 class="fw-bold mb-2 text-center"><?= htmlspecialchars($p['name']) ?></h4>
                        <p class="text-muted mb-4 text-center"><?= $has_colors ? 'Pilih varian warna favoritmu' : 'Detail Produk' ?></p>
                        
                        <h4 class="text-primary fw-bold text-center mb-4">Rp<?= number_format($p['price']) ?></h4>

                        <hr>

                        <h6 class="fw-bold"><i class="fas fa-list-ul me-2"></i>Spesifikasi Produk</h6>
                        <div class="row mb-3 small">
                            <div class="col-4 text-muted">Merek</div>
                            <div class="col-8 fw-bold"><?= htmlspecialchars($p['brand']) ?></div>
                            <div class="col-4 text-muted">Model HP</div>
                            <div class="col-8 fw-bold"><?= htmlspecialchars($p['model_hp']) ?></div>
                            <div class="col-4 text-muted">Stok</div>
                            <div class="col-8 fw-bold"><?= $p['stock'] ?> buah</div>
                            <div class="col-4 text-muted">Dikirim Dari</div>
                            <div class="col-8 fw-bold">Jakarta Pusat</div>
                        </div>

                        <?php
                        $desc = $p['description'];
                        if (empty($desc) || $desc === 'null') {
                            $desc = "Casing premium " . htmlspecialchars($p['name']) . " untuk " . htmlspecialchars($p['model_hp']) . ".\n" .
                                    "- Bahan berkualitas tinggi\n" .
                                    "- Presisi di setiap lubang dan tombol\n" .
                                    "- Melindungi HP dari benturan dan goresan\n" .
                                    "- Desain stylish dan modern\n" .
                                    "- Nyaman digenggam dan tidak licin";
                        }
                        ?>
                        <h6 class="fw-bold"><i class="fas fa-align-left me-2"></i>Deskripsi Produk</h6>
                        <div class="text-muted small mb-3" style="white-space: pre-line;"><?= $desc ?></div>

                        <h6 class="fw-bold"><i class="fas fa-mobile-alt me-2"></i>Kesesuaian</h6>
                        <p class="text-muted small mb-4">Produk ini dirancang khusus dan presisi untuk <?= htmlspecialchars($p['model_hp']) ?>. Pastikan tipe HP Anda sesuai.</p>

                        <?php if ($has_colors): ?>
                        <h6 class="fw-bold mb-3"><i class="fas fa-palette me-2"></i>Pilihan Warna</h6>
                        <!-- Color Options -->
                        <div class="d-flex justify-content-center gap-3 mb-4 flex-wrap">
                            <!-- Original Option -->
                            <div class="text-center">
                                <div class="color-swatch border border-2 border-primary rounded-circle shadow-sm mb-2" 
                                     style="width: 50px; height: 50px; background-image: url('<?= $img ?>'); background-size: cover; cursor: pointer;"
                                     onclick="changeModalImage('<?= $unique_id ?>', '<?= $img ?>', this)">
                                </div>
                                <small class="fw-bold d-block">Default</small>
                            </div>
                            
                            <?php foreach($colors as $c): 
                                $c_img = str_replace('\\', '/', $c['image_local']);
                            ?>
                            <div class="text-center">
                                <div class="color-swatch border rounded-circle shadow-sm mb-2" 
                                     style="width: 50px; height: 50px; background-image: url('<?= $c_img ?>'); background-size: cover; cursor: pointer;"
                                     onclick="changeModalImage('<?= $unique_id ?>', '<?= $c_img ?>', this)"
                                     title="<?= htmlspecialchars($c['name']) ?>">
                                </div>
                                <small class="fw-bold d-block"><?= htmlspecialchars($c['name']) ?></small>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>

                        <div class="d-grid px-2 pb-3">
                            <a href="<?= htmlspecialchars($p['link_marketplace'] ?? '#') ?>" target="_blank" class="btn btn-primary btn-lg rounded-pill shadow">
                                <i class="fas fa-shopping-bag me-2"></i>Lanjut Beli di Marketplace
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php 
            }
        } catch (Throwable $e) {
             echo '<div class="col-12 text-center py-5"><i class="fas fa-exclamation-triangle text-warning display-1 mb-3"></i><h3>Terjadi Kesalahan</h3><p>Gagal memuat katalog produk.</p><small class="text-muted">'.$e->getMessage().'</small></div>';
        }
        ?>
    </div>
</div>

<script>
function changeImage(id, src) {
    document.getElementById('img-' + id).src = src;
}

function changeModalImage(id, src, element) {
    // Change Image
    document.getElementById('modal-img-' + id).src = src;
    
    // Update Active State UI
    const container = element.closest('.d-flex');
    const swatches = container.querySelectorAll('.color-swatch');
    swatches.forEach(el => {
        el.classList.remove('border-primary', 'border-2');
        el.classList.add('border');
    });
    
    element.classList.remove('border');
    element.classList.add('border-primary', 'border-2');
}
</script>
    </div>
</div>

<!-- Floating WhatsApp Button -->
<a href="https://wa.me/<?= $whatsapp_number ?>?text=Halo%20Mimin,%20saya%20mau%20pesan%20casing%20dari%20Katalog%20dong!" target="_blank" class="floating-wa shadow-lg">
    <i class="fab fa-whatsapp"></i>
    <span class="notification-badge">1</span>
</a>

<style>
.floating-wa {
    position: fixed;
    bottom: 30px;
    right: 30px;
    background-color: #25d366;
    color: white;
    width: 60px;
    height: 60px;
    border-radius: 50%;
    text-align: center;
    font-size: 35px;
    line-height: 60px;
    z-index: 9999;
    transition: all 0.3s;
    animation: pulse 2s infinite;
    text-decoration: none;
}
.floating-wa:hover {
    background-color: #128c7e;
    transform: scale(1.1);
    color: white;
}
.notification-badge {
    position: absolute;
    top: -5px;
    right: -5px;
    background: red;
    color: white;
    font-size: 12px;
    width: 20px;
    height: 20px;
    border-radius: 50%;
    line-height: 20px;
    font-weight: bold;
}
@keyframes pulse {
    0% { box-shadow: 0 0 0 0 rgba(37, 211, 102, 0.7); }
    70% { box-shadow: 0 0 0 15px rgba(37, 211, 102, 0); }
    100% { box-shadow: 0 0 0 0 rgba(37, 211, 102, 0); }
}
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>