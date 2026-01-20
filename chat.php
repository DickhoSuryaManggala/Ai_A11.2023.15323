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
    <title>Chat CS - Moonko Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css?v=6" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg fixed-top" id="mainNavbar" style="transition: top 0.3s ease-in-out;">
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
        <a class="nav-link" href="catalog.php">Katalog</a>
        <a class="nav-link active" href="chat.php">Chat CS</a>
        <?php if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true): ?>
            <a class="nav-link fw-bold text-primary" href="admin.php">Admin Panel</a>
        <?php else: ?>
            <a class="nav-link" href="login.php">Login</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>

<div id="chatContainer" class="container-fluid" style="padding-top: 110px; height: 100vh; transition: padding-top 0.3s ease-in-out;">
    <div class="row h-100 pb-2">
        <div class="col-md-10 col-lg-8 mx-auto h-100">
            <div class="card shadow-lg border-0 overflow-hidden h-100">
                <div class="card-header bg-primary text-white p-3">
                    <div class="d-flex align-items-center">
                        <div class="feature-icon bg-white text-primary mb-0 me-3" style="width: 45px; height: 45px; font-size: 1.3rem;">
                            <i class="fas fa-robot"></i>
                        </div>
                        <div>
                            <h5 class="mb-0 fw-bold">CS Assistant AI</h5>
                            <p class="mb-0 small opacity-75">Siap membantu 24/7</p>
                        </div>
                    </div>
                </div>
                <div class="card-body bg-light d-flex flex-column" style="overflow: hidden;">
                    <div id="chat-box" class="chat-container mb-3 p-3 flex-grow-1" style="overflow-y: auto; min-height: 0;">
                        <div class="message bot fade-in">
                            <div class="bubble shadow-sm">Halo Kak! Selamat datang di Toko Casing! 😊✨<br>Mau cari casing yang keren & aman buat HP apa nih? Yuk cerita, aku siap bantu cariin yang paling cocok!</div>
                        </div>
                    </div>
                    
                    <div class="input-group shadow-sm bg-white rounded-pill p-1">
                        <input type="text" id="user-input" class="form-control border-0 rounded-pill ps-4" placeholder="Ketik pesan... (misal: casing iphone 13)" onkeypress="handleEnter(event)">
                        <button class="btn btn-primary rounded-pill px-4 m-1" onclick="sendMessage()"><i class="fas fa-paper-plane"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Detail Modal -->
<div class="modal fade" id="detailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pb-0">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-start">
                <div class="text-center mb-3 position-relative mx-auto" style="width: 200px; height: 250px;">
                    <img id="modal-img" src="" class="img-fluid rounded shadow-sm w-100 h-100 object-fit-cover">
                </div>
                
                <h5 id="modal-name" class="fw-bold mb-1 text-center"></h5>
                <h4 id="modal-price" class="text-primary fw-bold mb-3 text-center"></h4>
                
                <hr>
                
                <h6 class="fw-bold"><i class="fas fa-list-ul me-2"></i>Spesifikasi Produk</h6>
                <div class="row mb-3 small">
                    <div class="col-4 text-muted">Merek</div>
                    <div class="col-8 fw-bold" id="modal-brand"></div>
                    <div class="col-4 text-muted">Model HP</div>
                    <div class="col-8 fw-bold" id="modal-model"></div>
                    <div class="col-4 text-muted">Stok</div>
                    <div class="col-8 fw-bold" id="modal-stock"></div>
                    <div class="col-4 text-muted">Dikirim Dari</div>
                    <div class="col-8 fw-bold">Jakarta Pusat</div>
                </div>

                <h6 class="fw-bold"><i class="fas fa-align-left me-2"></i>Deskripsi Produk</h6>
                <div id="modal-desc" class="text-muted small mb-3" style="white-space: pre-line;"></div>

                <h6 class="fw-bold"><i class="fas fa-mobile-alt me-2"></i>Kesesuaian</h6>
                <p id="modal-compatibility" class="text-muted small mb-4"></p>

                <div class="d-grid px-2 pb-3">
                    <a id="modal-link" href="#" target="_blank" class="btn btn-primary btn-lg rounded-pill shadow">
                        <i class="fas fa-shopping-bag me-2"></i>Beli Sekarang
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const WHATSAPP_NUMBER = "<?= $whatsapp_number ?>";
    let currentProducts = {};

    // Auto-hide Navbar based on cursor position
    document.addEventListener('mousemove', function(e) {
        const navbar = document.getElementById('mainNavbar');
        const container = document.getElementById('chatContainer');
        
        if (e.clientY < 100) {
            navbar.style.top = '0';
            container.style.paddingTop = '110px';
        } else {
            navbar.style.top = '-120px'; // Hide upwards
            container.style.paddingTop = '20px'; // Move content up
        }
    });

    function handleEnter(e) {
        if (e.key === 'Enter') sendMessage();
    }

    function sendMessage() {
        let input = $('#user-input');
        let msg = input.val().trim();
        if (!msg) return;

        // Add User Message
        $('#chat-box').append(`
            <div class="message user fade-in">
                <div class="bubble shadow-sm">${msg}</div>
            </div>
        `);
        input.val('');
        scrollToBottom();

        // Show typing...
        let typingId = 'typing-' + Date.now();
        $('#chat-box').append(`
            <div class="message bot fade-in" id="${typingId}">
                <div class="bubble shadow-sm text-muted"><i class="fas fa-circle-notch fa-spin"></i> Mengetik...</div>
            </div>
        `);
        scrollToBottom();

        // Call API
        $.post('api.php', { action: 'chat', message: msg }, function(res) {
            $(`#${typingId}`).remove();
            
            // Bot Reply
            // Parse Markdown Bold (**text**) to HTML <b>text</b>
            let content = res.reply
                .replace(/\*\*(.*?)\*\*/g, '<b>$1</b>') // Bold
                .replace(/\*(.*?)\*/g, '<i>$1</i>')     // Italic (optional, just in case)
                .replace(/\n/g, '<br>');                // Newlines

            let html = `
                <div class="message bot fade-in">
                    <div class="bubble shadow-sm">
                        ${content}
            `;
            
            // Append Products if any
            if (res.products && res.products.length > 0) {
                html += `<div class="d-flex flex-wrap gap-2 mt-3">`;
                res.products.forEach(p => {
                    // Store product for detail view
                    currentProducts[p.id] = p;
                    
                    let img = p.image_local ? p.image_local : 'https://via.placeholder.com/150?text=No+Image';
                    img = img.replace(/\\/g, '/'); 
                    let link = p.link_marketplace ? p.link_marketplace : '#';
                    
                    html += `
                        <div class="product-card shadow-sm" style="width: 200px; background: white; border-radius: 10px; overflow: hidden;">
                            <img src="${img}" alt="${p.name}" style="width: 100%; height: 120px; object-fit: cover;">
                            <div class="p-2">
                                <div class="fw-bold small text-truncate">${p.name}</div>
                                <div class="text-primary fw-bold small">Rp${parseInt(p.price).toLocaleString()}</div>
                                <div class="small text-muted mb-2" style="font-size: 0.8rem;">Stok: ${p.stock}</div>
                                <div class="d-grid gap-1">
                                    <button class="btn btn-sm btn-outline-primary rounded-pill" onclick="showDetail(${p.id})">Detail</button>
                                    <a href="${link}" target="_blank" class="btn btn-sm btn-primary rounded-pill"><i class="fas fa-shopping-bag me-1"></i> Beli via Marketplace</a>
                                    <a href="https://wa.me/${WHATSAPP_NUMBER}?text=Halo%20Mimin,%20saya%20mau%20pesan%20${encodeURIComponent(p.name)}%20(ID:${p.id})%20ini%20dong!" target="_blank" class="btn btn-sm btn-success rounded-pill"><i class="fab fa-whatsapp me-1"></i> Beli via WA</a>
                                </div>
                            </div>
                        </div>
                    `;
                });
                html += `</div>`;
            }

            html += `</div></div>`;
            $('#chat-box').append(html);
            scrollToBottom();
        });
    }

    function showDetail(id) {
        let p = currentProducts[id];
        if(!p) return;

        let img = p.image_local ? p.image_local : 'https://via.placeholder.com/150?text=No+Image';
        img = img.replace(/\\/g, '/');

        $('#modal-img').attr('src', img);
        $('#modal-brand').text(p.brand);
        $('#modal-name').text(p.name);
        $('#modal-model').text(p.model_hp);
        $('#modal-price').text('Rp' + parseInt(p.price).toLocaleString());
        $('#modal-stock').text(p.stock + ' buah');
        
        // Description logic
        let desc = p.description;
        if (!desc || desc === 'null' || desc.trim() === '') {
            desc = `Casing premium ${p.name} untuk ${p.model_hp}.\n` +
                   `- Bahan berkualitas tinggi\n` +
                   `- Presisi di setiap lubang dan tombol\n` +
                   `- Melindungi HP dari benturan dan goresan\n` +
                   `- Desain stylish dan modern\n` +
                   `- Nyaman digenggam dan tidak licin`;
        }
        $('#modal-desc').text(desc);

        // Compatibility logic
        $('#modal-compatibility').text(`Produk ini dirancang khusus dan presisi untuk ${p.model_hp}. Pastikan tipe HP Anda sesuai.`);

        $('#modal-link').attr('href', p.link_marketplace ? p.link_marketplace : '#');
        
        let modal = new bootstrap.Modal(document.getElementById('detailModal'));
        modal.show();
    }

    function buyProduct(id) {
        if(!confirm('Kakak yakin mau bungkus produk keren ini? 😍')) return;
        
        $.post('api.php', { action: 'buy', id: id }, function(res) {
            alert(res.message);
        });
    }

    function scrollToBottom() {
        let d = $('#chat-box');
        d.scrollTop(d.prop("scrollHeight"));
    }
</script>

</body>
</html>