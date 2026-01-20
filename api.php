<?php
// api.php - Backend for Chat & Search
// Suppress warnings/errors from breaking JSON
error_reporting(E_ALL);
ini_set('display_errors', 0);

require_once 'includes/session.php';

try {
    require_once 'includes/db.php';
    require_once 'includes/openai.php';

    header('Content-Type: application/json');

    $action = $_POST['action'] ?? '';


if ($action === 'chat') {
    $message = $_POST['message'] ?? '';
    
    // Clean message: Remove punctuation/symbols, keep letters, numbers, and spaces
    $clean_message = preg_replace('/[^\w\s]/', '', $message);
    
    // 0.5 Check for selection intent (e.g., "mau yang no 1", "pilih yang pertama", or just "1")
    // Pattern to catch explicit selection OR single number selection
    $selection_pattern = '/(mau|pilih|ambil|bungkus|beli)\s+(yang\s+)?(no|nomor|urutan|ke)?\s*(\d+|satu|pertama|dua|kedua|tiga|ketiga)|^\s*(\d+)\s*$/i';
    $is_selection = false;
    $selected_index = -1;

    if (preg_match($selection_pattern, $message, $matches)) {
        $is_selection = true;
        
        // Determine which group caught the number
        // Group 4: Number after keywords (e.g., "mau yang 1")
        // Group 5: Standalone number (e.g., "1")
        $num_str = '';
        if (!empty($matches[4])) {
            $num_str = strtolower($matches[4]);
        } elseif (!empty($matches[5])) {
            $num_str = strtolower($matches[5]);
        }
        
        if ($num_str == 'satu' || $num_str == 'pertama') $selected_index = 0;
        elseif ($num_str == 'dua' || $num_str == 'kedua') $selected_index = 1;
        elseif ($num_str == 'tiga' || $num_str == 'ketiga') $selected_index = 2;
        elseif (is_numeric($num_str)) $selected_index = (int)$num_str - 1; // 1-based to 0-based
    }

    // 1. Simple Keyword Search in DB
    $keywords = explode(' ', strtolower($clean_message));
    $found_products = [];
    
    // Special handling for selection: If user is selecting, try to retrieve from session first!
    if ($is_selection && isset($_SESSION['last_products']) && !empty($_SESSION['last_products'])) {
        if (isset($_SESSION['last_products'][$selected_index])) {
            $found_products = [$_SESSION['last_products'][$selected_index]]; // Focus on the selected product
        } else {
            // Fallback if index out of bound, just use the whole list
            $found_products = $_SESSION['last_products'];
        }
    } else {
        
        // 0.6 Check for Price Constraints (e.g. "harga 50000", "dibawah 100000", "murah")
        $max_price = 0;
        
        // Logic to extract price:
        // 1. Check for suffix (e.g. 50rb, 50k)
        if (preg_match('/\b(\d+)(rb|k)\b/i', $message, $m)) {
            $max_price = (int)$m[1] * 1000;
        } 
        // 2. Check for explicit keywords (harga, rp, budget, etc) followed by number
        elseif (preg_match('/(harga|budget|dana|dibawah|kurang dari|maksimal|max|sampai|rp|idr)\s*\.?\s*(\d+)(000)?/i', $message, $m)) {
            $val = (int)$m[2];
            // If explicit "000" suffix exists in group 3
            if (!empty($m[3])) {
                // It's already full number
            } 
            // Heuristic: if number < 1000 and NO explicit 000 suffix, likely meant "k" (e.g. "harga 50") -> 50000
            elseif ($val < 1000) {
                $val *= 1000;
            }
            $max_price = $val;
        }

        // Construct SQL for search
        $sql = "SELECT * FROM products WHERE ";
        $params = [];
        $conditions = [];
        
        // Words to ignore in search
        $stop_words = [
            // Basic
            'saya', 'ingin', 'mau', 'beli', 'casing', 'min', 'kak', 'dong', 'yang', 'untuk', 'buat', 'ada', 'gak', 'bisa', 'minta', 'cari',
            'adakah', 'apa', 'apakah', 'lain', 'nya', 'dan', 'di', 'ke', 'dari', 'itu', 'ini', 'masih', 'tersedia', 'tolong', 'terima', 'kasih',
            'harga', 'berapa', 'mana', 'kapan', 'siapa', 'kenapa', 'mengapa', 'bagaimana', 'halo', 'hai', 'pagi', 'siang', 'sore', 'malam',
            'model', 'modelnya', 'tipe', 'tipenya', 'kayak', 'gitu', 'seperti', 'mirip', 'sama', 'yan', 'gan', 'sis', 'bro', 'om', 'tante',
            // Conversational / Fillers / Common Words
            'kenap', 'malah', 'keluarkan', 'kan', 'pemebeli', 'hanya', 'tetapi', 'namun', 'kok', 'loh', 'deh', 'sih', 'tuh', 'nih', 'wah', 'yah', 
            'waduh', 'gimana', 'gini', 'juga', 'pula', 'pun', 'saja', 'cuma', 'baru', 'lama', 'tapi', 'soalnya', 'karena', 'sebab', 
            'jika', 'kalau', 'misal', 'andai', 'bila', 'supaya', 'agar', 'biar', 'lalu', 'kemudian', 'terus', 'pas', 'waktu', 'saat', 'ketika', 
            'sekarang', 'besok', 'lusa', 'kemarin', 'tadi', 'nanti', 'belum', 'sudah', 'telah', 'sedang', 'akan', 'pernah', 'boleh', 'harus', 
            'mesti', 'perlu', 'butuh', 'hendak', 'jangan', 'tidak', 'enggak', 'bukan', 'tak', 'tiada', 'tanpa', 'selain', 'kecuali', 
            'coba', 'mohon', 'silakan', 'harap', 'ayo', 'mari', 'yuk', 'kuy', 'buruan', 'cepat', 'segera', 'langsung', 'dulu', 'sebentar', 
            'barusan', 'sekali', 'banget', 'sangat', 'terlalu', 'lumayan', 'cukup', 'agak', 'kurang', 'lebih', 'paling', 'ter', 'pasti', 
            'tentu', 'yakin', 'mungkin', 'barangkali', 'kira', 'kayaknya', 'sepertinya', 'rupanya', 'nyatanya', 'padahal', 'walau', 'meski', 
            'biarpun', 'walaupun', 'meskipun', 'bagaimanapun', 'setiap', 'tiap', 'masing', 'semua', 'seluruh', 'segala', 'segenap', 'para', 
            'banyak', 'sedikit', 'beberapa', 'sebagian', 'separuh', 'setengah', 'bagian', 'sendiri', 'orang',
            'rekomendasi', 'saran', 'info', 'tolong', 'minta', // Added 'rekomendasi'
            'hp', 'handphone', 'ponsel', 'telepon', 'hape',
            'hi', 'hello', 'tes', 'cek', 'ping', 'p', 'woi', 'min', 'admin', // Greeting fillers
            'ya', 'iya', 'yup', 'yep', 'oke', 'ok', 'sip', 'kak', 'bang', 'sis', 'gan', 'bro', 'pak', 'bu', // More fillers
            // FAQ / Non-Product Intent
            'kirim', 'pengiriman', 'ongkir', 'ekspedisi', 'jne', 'jnt', 'sicepat', 'antar',
            'bayar', 'pembayaran', 'transfer', 'rekening', 'cod', 'cash',
            'lokasi', 'alamat', 'toko', 'buka', 'tutup', 'jam', 'operasional',
            'retur', 'garansi', 'kembali', 'tukar', 'refund'
        ];

        // Search Aliases
        $aliases = [
            'ip' => 'iphone',
            'sam' => 'samsung',
            'samsul' => 'samsung',
            'op' => 'oppo',
            'viv' => 'vivo',
            'xi' => 'xiaomi',
            'redmi' => 'xiaomi',
            'real' => 'realme',
            'case' => 'casing' // Normalized: casing is more common in ID, but let's handle bidirectional
        ];

        // High Priority Keywords Pattern (Brands & Models)
        $brand_pattern = '/^(iphone|samsung|oppo|vivo|xiaomi|realme|infinix|asus|google|pixel)$/i';
        $model_pattern = '/^(\d+|pro|max|plus|ultra|note|mini|fe|lite|prime|[a-z]\d+)$/i'; // e.g., 11, pro, a54

        // Extract valid keywords
        $search_groups = []; 
        $strong_groups = [];
        $needs_clarification = false; // Initialize to avoid undefined variable warning

        // 0.7 Check for FAQ Intent
        $faq_keywords = [
            'kirim', 'pengiriman', 'ongkir', 'ekspedisi', 'jne', 'jnt', 'sicepat', 'antar',
            'bayar', 'pembayaran', 'transfer', 'rekening', 'cod', 'cash',
            'lokasi', 'alamat', 'toko', 'buka', 'tutup', 'jam', 'operasional',
            'retur', 'garansi', 'kembali', 'tukar', 'refund'
        ];
        $is_faq_intent = false;
        
        foreach ($keywords as $k) {
            $stemmed = $k;
            if (strlen($stemmed) > 3) {
                $stemmed = preg_replace('/(nya|kah|lah|pun|ku|mu)$/', '', $stemmed);
            }
            if (in_array($stemmed, $faq_keywords)) {
                $is_faq_intent = true;
            }
        }

        foreach ($keywords as $word) {
            $word = trim($word);
            
            // Remove common suffixes (nya, kah, lah) from the end of word if word length > 3
            if (strlen($word) > 3) {
                $word = preg_replace('/(nya|kah|lah|pun|ku|mu)$/', '', $word);
            }

            // Apply alias if exists
            if (isset($aliases[$word])) {
                $word = $aliases[$word];
            }
            
            // Skip short words AND stop words AND exact price matches
            if (strlen($word) >= 2 && !in_array($word, $stop_words)) { 
                if ($max_price > 0 && ($word == $max_price || $word == ($max_price/1000) . 'k' || $word == ($max_price/1000) . 'rb')) {
                    continue; // Skip price keyword
                }

                // Build Synonyms Group (OR Logic within group)
                $current_group = [$word];
                if ($word == 'case') $current_group[] = 'casing';
                if ($word == 'casing') $current_group[] = 'case';
                $current_group = array_unique($current_group);

                $search_groups[] = $current_group;
                
                // Check if it's a strong keyword (Brand/Model)
                if (preg_match($brand_pattern, $word) || preg_match($model_pattern, $word)) {
                    $strong_groups[] = [$word]; // Strong keywords usually don't have synonyms here
                }
            }
        }
        
        // Check if clarification is needed (Product intent BUT No Brand/Model)
        // Keywords indicating product intent
        $intent_keywords = ['casing', 'case', 'tutup', 'pelindung', 'cari', 'beli', 'rekomendasi', 'info', 'spill', 'lucu', 'keren', 'murah', 'mahal', 'bagus', 'motif', 'polos'];
        $has_intent = false;
        foreach ($keywords as $k) {
            if (in_array($k, $intent_keywords)) {
                $has_intent = true;
                break;
            }
        }

        // If we have intent BUT NO strong keywords (Brand/Model)
        $needs_clarification = false;
        if ($has_intent && empty($strong_groups)) {
             $needs_clarification = true;
        }

        if (!empty($search_groups) && !$needs_clarification) {
             // Helper function to execute search
                if (!function_exists('execute_search')) {
                    function execute_search($pdo, $search_groups, $operator = 'AND', $max_price = 0) {
                        $sql = "SELECT * FROM products WHERE (";
                        $conditions = [];
                        $params = [];
    
                        foreach ($search_groups as $group) {
                            // $group is array of synonyms. We join them with OR.
                            $group_conditions = [];
                            foreach ($group as $term) {
                                $group_conditions[] = "(LOWER(brand) LIKE ? OR LOWER(model_hp) LIKE ? OR LOWER(name) LIKE ?)";
                                $term_wildcard = "%$term%";
                                $params[] = $term_wildcard;
                                $params[] = $term_wildcard;
                                $params[] = $term_wildcard;
                            }
                            $conditions[] = "(" . implode(" OR ", $group_conditions) . ")";
                        }
                        $sql .= implode(" $operator ", $conditions) . ")";
                        
                        // Add Price Filter
                        if ($max_price > 0) {
                            $sql .= " AND price <= ?";
                            $params[] = $max_price;
                        }
                        
                        $sql .= " AND stock > 0 LIMIT 20";
                        
                        $stmt = $pdo->prepare($sql);
                        $stmt->execute($params);
                        return $stmt->fetchAll();
                    }
                }
    
                // Attempt 1: Strict Search (AND) - All keyword groups must match
                $found_products = execute_search($pdo, $search_groups, 'AND', $max_price);
    
                // Attempt 2: Smart Strict Search (AND) with ONLY Strong Keywords
                if (empty($found_products) && !empty($strong_groups) && count($strong_groups) < count($search_groups)) {
                    $found_products = execute_search($pdo, $strong_groups, 'AND', $max_price);
                }
    
                // Attempt 3: Relaxed Search (OR) - If strict searches fail OR return too few results
                // If we found fewer than 3 products in strict search, let's try to find more via OR
                // BUT: If we have Strong Keywords (Brand/Model) and we found AT LEAST 1 match, DO NOT backfill with unrelated items.
                // Example: "iphone 12" -> strict finds 1. If we backfill, we get iphone 11, 15 etc. User doesn't want that.
                
                $should_backfill = false;
                if (empty($found_products)) {
                    $should_backfill = true;
                } elseif (count($found_products) < 3 && empty($strong_groups)) {
                    // Only backfill for vague queries (no brand/model specified)
                    $should_backfill = true;
                }
    
                if ($should_backfill) {
                    $relaxed_products = execute_search($pdo, $search_groups, 'OR', $max_price);
                    
                    // Merge unique products
                    $existing_ids = array_column($found_products, 'id');
                    foreach ($relaxed_products as $rp) {
                        if (!in_array($rp['id'], $existing_ids)) {
                            $found_products[] = $rp;
                            $existing_ids[] = $rp['id'];
                        }
                        if (count($found_products) >= 10) break; // Limit total results
                    }
            }
        }
    }

    // 1.5 Smart Fallback (Upselling)
    // If no products found (or generic chat), fetch random "Best Seller" products to recommend
    // NEW: Respect Price Filter in Fallback too!
    
    // DECISION LOGIC: Should we show fallback?
    // 1. If we ATTEMPTED a search (search_groups not empty) but found nothing -> YES (e.g. "Casing XZY" -> Not found -> Show others)
    // 2. If we DID NOT attempt search (e.g. "Halo", "Apa kabar") -> NO, unless explicit request.
    
    $search_attempted = !empty($search_groups) && !$needs_clarification; // If clarification needed, we pretend search wasn't attempted to avoid "not found" message
    $explicit_ask = preg_match('/(rekomendasi|saran|spill|lihat|kasih|info|best|seller|laris|bagus|murah|mahal|promo|diskon|menu|bantuan|catalog|katalog|daftar|list)/i', $message);
    
    $should_fallback = false;
    // Only fallback if NOT asking for clarification AND NOT FAQ intent
    if (empty($found_products) && !$needs_clarification && !$is_faq_intent) {
        if ($search_attempted) {
             $should_fallback = true;
        } elseif ($explicit_ask) {
             $should_fallback = true;
        }
    }

    $is_recommendation = false;
    if ($should_fallback) {
        $is_recommendation = true;
        
        $sql_fallback = "SELECT * FROM products WHERE stock > 0";
        $params_fallback = [];
        
        if (isset($max_price) && $max_price > 0) {
            $sql_fallback .= " AND price <= ?";
            $params_fallback[] = $max_price;
        }
        
        $sql_fallback .= " ORDER BY RAND() LIMIT 10";
        
        $stmt = $pdo->prepare($sql_fallback);
        $stmt->execute($params_fallback);
        $found_products = $stmt->fetchAll();
    }

    // Save to session for next turn reference
    $_SESSION['last_products'] = $found_products;

    // 2. Build Context
    $product_context = "";
    if (!empty($found_products)) {
        if ($is_recommendation) {
            $product_context .= "INFO: Produk yang dicari user TIDAK DITEMUKAN. Tapi sistem memberikan 3 REKOMENDASI PRODUK LAIN (Best Seller) di bawah ini. Tawarkan produk ini sebagai alternatif dengan antusias!\n";
        }
        foreach ($found_products as $p) {
            $product_context .= "ID {$p['id']}: {$p['brand']} {$p['model_hp']} - {$p['name']}. Harga: Rp{$p['price']}. Stok: {$p['stock']}.\n";
        }
    } else {
        // Distinguish between "Product Not Found" and "Just Chatting"
        if ($needs_clarification) {
             $product_context = "INFO: User ingin mencari produk (ada kata kunci beli/casing/rekomendasi) tapi TIDAK MENYEBUTKAN MEREK/TIPE HP secara spesifik. JANGAN BERIKAN REKOMENDASI DULU. JANGAN JUALAN DULU. Tugasmu: Tanya balik ke user dengan ramah dan sopan, 'Boleh tau tipe HP Kakak apa? Biar aku cariin yang pas!'. Tunjukkan antusiasme.";
        } elseif ($is_faq_intent) {
             $product_context = "INFO: User bertanya hal umum (FAQ) seperti pengiriman, pembayaran, atau lokasi. Jawablah dengan informatif sesuai pengetahuanmu tentang toko online pada umumnya (atau Moonko Shop). TIDAK PERLU membahas stok produk kosong.";
        } elseif ($search_attempted) {
             $product_context = "INFO: User mencari produk spesifik tapi TIDAK DITEMUKAN di database. Stok rekomendasi juga kosong/tidak cocok. Sampaikan permintaan maaf.";
        } else {
             $product_context = "INFO: User hanya menyapa atau mengobrol biasa (Chatting). TIDAK ADA DATA PRODUK. Jawablah sapaan user dengan ramah, kenalkan diri sebagai asisten toko, dan tawarkan bantuan untuk mencarikan casing HP.";
        }
    }

    // Manage Chat History
    if (!isset($_SESSION['chat_history'])) {
        $_SESSION['chat_history'] = [];
    }

    // Fetch Shop Settings for AI Context
    try {
        $shop_settings_stmt = $pdo->query("SELECT * FROM shop_settings");
        $shop_info = [];
        while ($row = $shop_settings_stmt->fetch()) {
            $shop_info[$row['setting_key']] = $row['setting_value'];
        }
        
        $shop_address = $shop_info['shop_address'] ?? 'Jakarta Pusat';
        $whatsapp_number = $shop_info['whatsapp_number'] ?? '6283866940813';
        $is_online_only = ($shop_info['is_online_only'] ?? '0') == '1';
        
        $shop_context_str = "\n\n[INFORMASI TOKO PENTING]\n";
        $shop_context_str .= "Gunakan informasi ini jika user bertanya tentang lokasi atau kontak:\n";
        if ($is_online_only) {
            $shop_context_str .= "- Status: Toko Online (Tidak ada toko fisik untuk belanja langsung).\n";
            $shop_context_str .= "- Lokasi Gudang: $shop_address (Hanya untuk pengiriman).\n";
        } else {
            $shop_context_str .= "- Alamat Toko Fisik: $shop_address\n";
        }
        $shop_context_str .= "- Kontak WhatsApp Admin: $whatsapp_number\n";
        
        $product_context .= $shop_context_str;
    } catch (Exception $e) {
        // Ignore settings fetch error, proceed with defaults
    }

    // Retrieve history (up to last 6 messages / 3 turns to keep context relevant but token usage low)
    $history_limit = 6;
    $chat_history_for_api = array_slice($_SESSION['chat_history'], -$history_limit);

    // 3. Call OpenAI
    $reply = call_openai($message, $product_context, $chat_history_for_api);

    // Save current interaction to history
    $_SESSION['chat_history'][] = ['role' => 'user', 'content' => $message];
    $_SESSION['chat_history'][] = ['role' => 'assistant', 'content' => $reply];
    
    // Keep session history from growing infinitely (keep last 20)
    if (count($_SESSION['chat_history']) > 20) {
        $_SESSION['chat_history'] = array_slice($_SESSION['chat_history'], -20);
    }

    echo json_encode([
        'reply' => $reply,
        'products' => $found_products
    ]);
    exit;
}

if ($action === 'buy') {
    $id = $_POST['id'] ?? 0;
    
    // Check stock
    $stmt = $pdo->prepare("SELECT stock, name FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch();
    
    if ($product && $product['stock'] > 0) {
        $new_stock = $product['stock'] - 1;
        $update = $pdo->prepare("UPDATE products SET stock = ? WHERE id = ?");
        $update->execute([$new_stock, $id]);
        echo json_encode(['status' => 'success', 'message' => "Yeay! Berhasil membeli {$product['name']}. Terima kasih sudah belanja, Kak! 😊", 'new_stock' => $new_stock]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Yah, sayang sekali stoknya habis Kak... 😢 Coba cek model lain ya!']);
    }
    exit;
}
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['reply' => 'Maaf, sistem sedang sibuk. (Error: ' . $e->getMessage() . ')', 'status' => 'error']);
}
?>