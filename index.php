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
    $shop_address = $settings['shop_address'] ?? 'Jakarta';
    $is_online_only = ($settings['is_online_only'] ?? '0') == '1';
    $whatsapp_number = $settings['whatsapp_number'] ?? '6283866940813';
} catch (Exception $e) {
    $shop_address = 'Jakarta';
    $is_online_only = false;
    $whatsapp_number = '6283866940813';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Moonko Shop - Pusat Casing HP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css?v=5" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>

<!-- Top Promo Bar -->
<div class="text-white text-center py-2 fw-bold small fixed-top promo-bar" style="z-index: 2000;">
    <span class="d-inline-block animate-bounce">🔥</span> 
    PROMO HARI INI: Gratis Ongkir se-Indonesia Min. Belanja 100rb! Kode: <span class="badge bg-white text-danger animate-flash">MOONKO100</span>
</div>

<style>
/* Promo Bar Animation */
.promo-bar {
    background: linear-gradient(90deg, #dc3545, #d63384, #fd7e14, #dc3545);
    background-size: 300% 300%;
    animation: gradientMove 5s ease infinite;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

@keyframes gradientMove {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

/* Emoji Bounce */
.animate-bounce {
    animation: bounce 1s infinite alternate;
}

@keyframes bounce {
    from { transform: translateY(0); }
    to { transform: translateY(-3px); }
}

/* Badge Flash */
.animate-flash {
    animation: flash 2s infinite;
}

@keyframes flash {
    0%, 100% { opacity: 1; transform: scale(1); }
    50% { opacity: 0.8; transform: scale(1.05); }
}
</style>

<?php if (isset($_GET['success']) && $_GET['success'] == 'review_submitted'): ?>
<div class="alert alert-success alert-dismissible fade show position-fixed start-50 translate-middle-x shadow-lg" style="z-index: 2000; top: 100px; min-width: 300px; border-radius: 50px;">
    <i class="fas fa-check-circle me-2"></i> <strong>Terima Kasih!</strong> Ulasan Anda berhasil dikirim.
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<?php if (isset($_GET['error']) && $_GET['error'] == 'already_reviewed'): ?>
<div class="alert alert-warning alert-dismissible fade show position-fixed start-50 translate-middle-x shadow-lg" style="z-index: 2000; top: 100px; min-width: 300px; border-radius: 50px;">
    <i class="fas fa-exclamation-circle me-2"></i> <strong>Maaf!</strong> Anda sudah memberikan ulasan sebelumnya.
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<nav class="navbar navbar-expand-lg fixed-top" style="margin-top: 35px; background: white; transition: all 0.3s;">
  <div class="container">
    <a class="navbar-brand" href="index.php">
        <img src="images/logo.png" alt="Moonko Shop" height="50">
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <div class="navbar-nav ms-auto">
        <a class="nav-link active" href="index.php">Home</a>
        <a class="nav-link" href="catalog.php">Katalog</a>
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

<!-- Hero Section -->
<section class="hero-section d-flex align-items-center position-relative overflow-hidden">
    <div class="container position-relative z-1">
        <div class="row align-items-center">
            <div class="col-lg-6 text-center text-lg-start hero-content">
                <h1 class="hero-title fade-in display-4 fw-bold mb-3">Lindungi Gadget<br><span class="text-primary">Kesayanganmu</span></h1>
                <p class="lead mb-4 fade-in text-white-50" style="animation-delay: 0.2s;">Temukan ribuan koleksi casing premium yang trendy, kuat, dan bikin HP kamu makin kece dengan harga terbaik.</p>
                <div class="d-flex justify-content-center justify-content-lg-start gap-3 fade-in flex-wrap" style="animation-delay: 0.4s;">
                    <a href="catalog.php" class="btn btn-primary btn-lg rounded-pill shadow-lg px-5 py-3">
                        <i class="fas fa-shopping-bag me-2"></i>Belanja Sekarang
                    </a>
                    <a href="https://wa.me/<?= $whatsapp_number ?>?text=Halo%20Mimin,%20saya%20mau%20tanya%20stok%20casing%20HP..." target="_blank" class="btn btn-success btn-lg rounded-pill shadow-lg px-4 py-3">
                        <i class="fab fa-whatsapp me-2"></i>Tanya Mimin
                    </a>
                    <a href="chat.php" class="btn btn-outline-light btn-lg rounded-pill px-4 py-3">
                        <i class="fas fa-robot me-2"></i>Tanya CS AI
                    </a>
                </div>
                
                <div class="mt-5 d-flex align-items-center gap-4 justify-content-center justify-content-lg-start fade-in flex-wrap" style="animation-delay: 0.6s;">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-check-circle text-success me-2 fs-4"></i>
                        <span class="fw-bold text-white">Original 100%</span>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="fas fa-check-circle text-success me-2 fs-4"></i>
                        <span class="fw-bold text-white">Kualitas Premium</span>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="fas fa-check-circle text-success me-2 fs-4"></i>
                        <span class="fw-bold text-white">Harga Terjangkau</span>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6 mt-5 mt-lg-0 text-center fade-in" style="animation-delay: 0.4s;">
                <div class="position-relative d-inline-block">
                    <!-- Decorative Elements -->
                    <div class="position-absolute top-0 start-0 translate-middle bg-warning rounded-circle" style="width: 100px; height: 100px; filter: blur(40px); opacity: 0.5;"></div>
                    <div class="position-absolute bottom-0 end-0 translate-middle bg-info rounded-circle" style="width: 150px; height: 150px; filter: blur(50px); opacity: 0.5;"></div>
                    
                    <img src="https://images.unsplash.com/photo-1601593346740-925612772716?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80" 
                         alt="Premium Phone Case" 
                         class="img-fluid rounded-4 shadow-lg position-relative floating-element"
                         style="transform: rotate(-5deg); max-width: 80%;">
                         
                    <!-- Floating Badge -->
                    <div class="position-absolute bottom-0 start-0 bg-white p-3 rounded-4 shadow-lg floating-element" style="animation-delay: 1.5s; transform: rotate(5deg);">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-primary bg-opacity-10 p-2 rounded-circle text-primary">
                                <i class="fas fa-shipping-fast fs-4"></i>
                            </div>
                            <div class="text-start">
                                <small class="text-muted d-block" style="font-size: 0.8rem;">Pengiriman</small>
                                <span class="fw-bold text-dark">Cepat & Aman</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features -->
<div class="container mb-5 py-5">
    <div class="row text-center g-4">
        <div class="col-md-4 fade-in" style="animation-delay: 0.2s;">
            <div class="feature-box h-100">
                <div class="feature-icon floating-element"><i class="fas fa-shipping-fast"></i></div>
                <h4>Pengiriman Kilat</h4>
                <p class="text-muted">Pesan sebelum jam 3 sore, langsung dikirim hari yang sama. Packing aman!</p>
            </div>
        </div>
        <div class="col-md-4 fade-in" style="animation-delay: 0.4s;">
            <div class="feature-box h-100">
                <div class="feature-icon floating-element" style="animation-delay: 1s;"><i class="fas fa-shield-alt"></i></div>
                <h4>Kualitas Premium</h4>
                <p class="text-muted">Garansi bahan tebal, anti-kuning, dan perlindungan maksimal untuk HP kamu.</p>
            </div>
        </div>
        <div class="col-md-4 fade-in" style="animation-delay: 0.6s;">
            <div class="feature-box h-100">
                <div class="feature-icon floating-element" style="animation-delay: 2s;"><i class="fas fa-headset"></i></div>
                <h4>CS AI 24/7</h4>
                <p class="text-muted">Bingung pilih? AI Assistant kami siap merekomendasikan casing terbaik kapanpun.</p>
            </div>
        </div>
    </div>
</div>

<!-- Featured Products -->
<div class="container mb-5">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <h2 class="fw-bold"><i class="fas fa-fire text-danger me-2"></i>Produk Terbaru</h2>
        <a href="catalog.php" class="btn btn-outline-primary rounded-pill px-4">Lihat Semua</a>
    </div>
    
    <div class="row g-4">
        <?php
        try {
            require_once 'includes/db.php';
            $stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC LIMIT 4");
            while ($p = $stmt->fetch()) {
                $img = $p['image_local'] ? str_replace('\\', '/', $p['image_local']) : 'https://via.placeholder.com/300?text=No+Image';
            
            // Fetch Colors
            $c_stmt = $pdo->prepare("SELECT * FROM product_colors WHERE product_id = ?");
            $c_stmt->execute([$p['id']]);
            $colors = $c_stmt->fetchAll();
            $has_colors = count($colors) > 0;
            $unique_id = 'prod-' . $p['id'];
            $is_out_of_stock = $p['stock'] == 0;
        ?>
        <div class="col-md-3">
            <div class="card h-100">
                <div class="position-relative">
                    <?php if (!$is_out_of_stock): ?>
                        <div class="promo-badge">HOT</div>
                    <?php endif; ?>
                    <img id="img-<?= $unique_id ?>" src="<?= $img ?>" class="card-img-top <?= $is_out_of_stock ? 'grayscale' : '' ?>" alt="<?= htmlspecialchars($p['name']) ?>" style="height: 300px; object-fit: cover; <?= $is_out_of_stock ? 'filter: grayscale(100%);' : '' ?>">
                    <?php if ($is_out_of_stock): ?>
                        <div class="position-absolute top-0 end-0 m-2 badge bg-secondary shadow-sm">
                            <i class="fas fa-ban me-1"></i> Stok Habis
                        </div>
                    <?php endif; ?>
                </div>
                <div class="card-body d-flex flex-column">
                    <div class="badge bg-light text-primary mb-2 w-auto align-self-start"><?= htmlspecialchars($p['brand']) ?></div>
                    <h5 class="card-title text-truncate fw-bold"><?= htmlspecialchars($p['name']) ?></h5>
                    <p class="small text-muted mb-2"><?= htmlspecialchars($p['model_hp']) ?></p>
                    
                    <?php if($has_colors): ?>
                    <div class="mb-3">
                        <span class="badge bg-light text-dark border"><i class="fas fa-palette me-1"></i> Tersedia <?= count($colors) ?> Varian Warna</span>
                    </div>
                    <?php endif; ?>

                    <div class="mt-auto">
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
            echo '<div class="col-12 text-center text-muted"><p>Belum ada produk atau terjadi kesalahan database.</p><small>'.$e->getMessage().'</small></div>';
        }
        ?>
    </div>
</div>

<script>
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

<!-- Testimonials -->
<div class="container mb-5 py-5 bg-light rounded-4 position-relative overflow-hidden">
    <div class="text-center mb-5 position-relative z-1">
        <h2 class="fw-bold">Apa Kata Mereka?</h2>
        <p class="text-muted mb-4">Ribuan pelanggan puas dengan kualitas Moonko Shop</p>
        <button class="btn btn-primary rounded-pill shadow-sm px-4" data-bs-toggle="modal" data-bs-target="#reviewModal">
            <i class="fas fa-pen me-2"></i> Tulis Ulasan
        </button>
    </div>
    
    <div class="position-relative">
        <button class="btn btn-dark position-absolute top-50 start-0 translate-middle-y rounded-circle shadow-lg d-none d-md-flex justify-content-center align-items-center" style="width: 50px; height: 50px; z-index: 10; left: 10px;" onclick="document.getElementById('testimonial-slider').scrollBy({left: -350, behavior: 'smooth'})">
            <i class="fas fa-chevron-left"></i>
        </button>
        
        <button class="btn btn-dark position-absolute top-50 end-0 translate-middle-y rounded-circle shadow-lg d-none d-md-flex justify-content-center align-items-center" style="width: 50px; height: 50px; z-index: 10; right: 10px;" onclick="document.getElementById('testimonial-slider').scrollBy({left: 350, behavior: 'smooth'})">
            <i class="fas fa-chevron-right"></i>
        </button>

        <div id="testimonial-slider" class="d-flex overflow-auto gap-4 py-4 px-5 position-relative z-1" style="scroll-snap-type: x mandatory; scroll-behavior: smooth; -ms-overflow-style: none; scrollbar-width: none;">
            <?php
            try {
                $stmt = $pdo->query("SELECT * FROM testimonials ORDER BY created_at DESC LIMIT 10");
                while ($t = $stmt->fetch()) {
            ?>
            <div class="flex-shrink-0 col-10 col-md-4" style="scroll-snap-align: center;">
                <div class="testimonial-card text-center h-100 d-flex flex-column">
                    <img src="<?= htmlspecialchars($t['avatar']) ?>" class="testimonial-avatar mx-auto" alt="<?= htmlspecialchars($t['name']) ?>">
                    <div class="mb-3 text-warning">
                        <?php for($i=1; $i<=5; $i++): ?>
                            <i class="fas fa-star<?= $i <= $t['rating'] ? '' : '-o text-muted opacity-25' ?>"></i>
                        <?php endfor; ?>
                    </div>
                    <p class="fst-italic text-muted flex-grow-1">"<?= htmlspecialchars($t['comment']) ?>"</p>
                    <div class="mt-3">
                        <h5 class="fw-bold fs-6 mb-0">- <?= htmlspecialchars($t['name']) ?></h5>
                        <small class="text-muted"><?= htmlspecialchars($t['location']) ?></small>
                    </div>
                </div>
            </div>
            <?php 
                }
            } catch (Exception $e) {
                echo '<div class="col-12 text-center text-muted">Belum ada ulasan. Jadilah yang pertama!</div>';
            }
            ?>
        </div>
    </div>
    
    <style>
        #testimonial-slider::-webkit-scrollbar {
            display: none;
        }
    </style>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const slider = document.getElementById('testimonial-slider');
            let isPaused = false;
            
            // Auto scroll every 3 seconds
            setInterval(() => {
                if (!isPaused) {
                    // Check if we reached the end
                    if (slider.scrollLeft + slider.clientWidth >= slider.scrollWidth - 10) {
                        slider.scrollTo({left: 0, behavior: 'smooth'});
                    } else {
                        slider.scrollBy({left: 350, behavior: 'smooth'});
                    }
                }
            }, 3000);
            
            // Pause on hover
            slider.addEventListener('mouseenter', () => isPaused = true);
            slider.addEventListener('mouseleave', () => isPaused = false);
        });
    </script>
</div>

<!-- Floating WhatsApp removed (replaced by newer version below) -->

<!-- Review Modal -->
<div class="modal fade" id="reviewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 25px; background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px);">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold ms-2">✨ Tulis Pengalamanmu</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form action="submit_testimonial.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">NAMA LENGKAP</label>
                        <input type="text" name="name" class="form-control rounded-pill bg-light border-0" placeholder="Contoh: Budi Santoso" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">KOTA DOMISILI</label>
                        <input type="text" name="location" class="form-control rounded-pill bg-light border-0" placeholder="Contoh: Jakarta Selatan" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">RATING</label>
                        <select name="rating" class="form-select rounded-pill bg-light border-0" required>
                            <option value="5">⭐⭐⭐⭐⭐ (Sangat Puas)</option>
                            <option value="4">⭐⭐⭐⭐ (Puas)</option>
                            <option value="3">⭐⭐⭐ (Cukup)</option>
                            <option value="2">⭐⭐ (Kurang)</option>
                            <option value="1">⭐ (Kecewa)</option>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-bold text-muted">ULASAN KAMU</label>
                        <textarea name="comment" class="form-control bg-light border-0" rows="3" style="border-radius: 15px;" placeholder="Ceritakan pengalamanmu berbelanja disini..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 rounded-pill py-3 fw-bold shadow-sm">Kirim Ulasan <i class="fas fa-paper-plane ms-2"></i></button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Footer -->
<footer>
    <div class="container">
        <div class="row">
            <div class="col-md-3 mb-4">
                <h4 class="fw-bold mb-3">
                    <img src="images/logo.png" alt="Moonko Shop" height="30" class="me-2" style="filter: brightness(0) invert(1);"> Moonko Shop
                </h4>
                <p class="text-white-50 small">Pusat casing HP terlengkap dengan kualitas terbaik dan harga terjangkau.</p>
            </div>
            <div class="col-md-2 mb-4">
                <h5 class="fw-bold mb-3">Menu</h5>
                <ul class="list-unstyled small">
                    <li class="mb-2"><a href="index.php" class="text-white-50 text-decoration-none">Home</a></li>
                    <li class="mb-2"><a href="catalog.php" class="text-white-50 text-decoration-none">Katalog</a></li>
                    <li class="mb-2"><a href="chat.php" class="text-white-50 text-decoration-none">Chat CS</a></li>
                </ul>
            </div>
            <div class="col-md-2 mb-4">
                <h5 class="fw-bold mb-3">Kontak</h5>
                <ul class="list-unstyled text-white-50 small">
                    <li class="mb-2">
                        <?php if ($is_online_only): ?>
                            <i class="fas fa-store me-2"></i> Online Store
                        <?php else: ?>
                            <i class="fas fa-map-marker-alt me-2"></i> <?= htmlspecialchars($shop_address) ?>
                        <?php endif; ?>
                    </li>
                    <li class="mb-2"><i class="fas fa-envelope me-2"></i> support@tokocasing.id</li>
                    <li class="mb-2"><i class="fab fa-whatsapp me-2"></i> +<?= htmlspecialchars($whatsapp_number) ?></li>
                </ul>
            </div>
            <div class="col-md-2 mb-4">
                <h5 class="fw-bold mb-3">Ikuti Kami</h5>
                <div class="d-flex gap-3">
                    <a href="#" class="text-white fs-5"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="text-white fs-5"><i class="fab fa-facebook"></i></a>
                    <a href="#" class="text-white fs-5"><i class="fab fa-tiktok"></i></a>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <h5 class="fw-bold mb-3">Newsletter</h5>
                <p class="text-white-50 small">Dapatkan info promo & produk terbaru.</p>
                <form action="#" method="POST" class="d-flex gap-2">
                    <input type="email" class="form-control form-control-sm rounded-pill border-0" placeholder="Email kamu...">
                    <button class="btn btn-primary btn-sm rounded-circle shadow-sm"><i class="fas fa-paper-plane"></i></button>
                </form>
            </div>
        </div>
        <hr class="border-secondary my-4">
        <div class="text-center text-white-50">
            <p class="mb-0">&copy; 2025 Toko Casing HP. All rights reserved.</p>
        </div>
    </div>
</footer>

<!-- Floating WhatsApp Button -->
<a href="https://wa.me/<?= $whatsapp_number ?>?text=Halo%20Mimin,%20mau%20tanya%20promo%20hari%20ini%20dong!" target="_blank" class="floating-wa shadow-lg">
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