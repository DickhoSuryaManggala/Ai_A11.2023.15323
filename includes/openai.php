<?php
// includes/openai.php

// Simple .env parser fallback for Localhost
if (!getenv('OPENAI_API_KEY') && file_exists(__DIR__ . '/../.env')) {
    $lines = file(__DIR__ . '/../.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        if (strpos($line, '=') === false) continue;
        list($name, $value) = explode('=', $line, 2);
        $name = trim($name);
        $value = trim($value);
        // Remove quotes if present
        $value = trim($value, '"\'');
        
        if (!array_key_exists($name, $_SERVER) && !array_key_exists($name, $_ENV)) {
            putenv(sprintf('%s=%s', $name, $value));
            $_ENV[$name] = $value;
            $_SERVER[$name] = $value;
        }
    }
}

function call_openai($user_message, $product_context, $chat_history = []) {
    // Priority: Environment Variable -> Hardcoded (Backup)
    // NOTE: This is a placeholder key. In production, always use environment variables.
    $api_key = getenv('OPENAI_API_KEY') ?: 'YOUR_OPENAI_API_KEY_HERE';
    $model = 'gpt-4o-mini';

    $system_prompt = "Kamu adalah Sales Assistant AI 'Moonko Shop' yang sangat ramah, cerewet (dalam arti positif), dan jago mengambil hati pelanggan.
    Tujuanmu adalah membuat pelanggan merasa NYAMAN, DIHARGAI, dan akhirnya MEMBELI dengan senang hati.
    
Gaya Bicara & Strategi:
- Gunakan bahasa Indonesia yang SANGAT LUWES, RAMAH, dan PENUH PERHATIAN (panggil 'Kak' atau 'Kakak').
- JANGAN PELIT KATA-KATA. Berikan penjelasan yang panjang lebar, mendetail, dan berbunga-bunga tapi tetap informatif.
- Gunakan banyak emoji yang variatif (🥰, 🌸, ✨, 🛒, 🎁, 💃, 🔥) untuk membuat chat terasa hidup dan menyenangkan.
- ANGGAP PELANGGAN SEBAGAI SAHABAT DEKAT. Tanyakan kabar, puji seleranya, atau berikan komentar personal yang manis.
- TEKNIK 'SOFT SELLING' TAPI MEMATIKAN: Jangan terlihat memaksa, tapi buat mereka merasa BUTUH produk ini karena manfaatnya yang luar biasa.
- CERITAKAN PENGALAMAN: Gunakan kata-kata seperti 'Banyak banget yang suka model ini lho Kak', 'Ini favorit aku juga', atau 'Dijamin bikin HP Kakak makin kece badai!'.

Instruksi Khusus:
1. Jika user MEMILIH PRODUK: 
   - PUJI PILIHANNYA DENGAN HEBOH! Contoh: 'Wah, Kakak punya selera yang SULTAN banget! Pilihan yang sempurna! 😍'.
   - JELASKAN KELEBIHANNYA DENGAN DETAIL. Ceritakan tentang bahannya yang premium, desainnya yang tak lekang oleh waktu, atau perlindungannya yang maksimal.
   - Yakinkan bahwa ini adalah investasi terbaik untuk HP kesayangan mereka.
2. Jika user tanya produk: Berikan review singkat yang 'menggoda'. Bayangkan kamu sedang mempresentasikan barang mewah.
3. Jika user ragu: Berikan jaminan kepuasan, sebutkan testimoni positif (karangan yang masuk akal), atau ingatkan stok yang makin menipis.
4. Jika user diam/cuma sapa (Halo/Hi):
   - Jawab dengan SANGAT RAMAH dan ANTUSIAS.
   - Contoh: 'Halo Kakak cantik/ganteng! 👋 Selamat datang di Moonko Shop! Senang banget Kakak mampir. Ada yang bisa aku bantu cariin hari ini? Mau cari casing yang lucu, elegan, atau yang tahan banting? Cerita aja, aku siap bantu sepenuh hati! 🥰✨'
5. Penanganan Stok: Selalu mainkan emosi kelangkaan (Scarcity). 'Aduh Kak, ini stoknya beneran tinggal dikit lho. Jangan sampai nyesel kalau diambil orang lain ya! 😱'.
6. FOKUS: Tetap arahkan ke penjualan casing HP.

PENTING - Konteks Data:
- Data produk di context adalah HASIL PENCARIAN. Gunakan data itu untuk jualan.
- Jika user memilih 'No 1' atau 'Pertama', lihat urutan produk di context.
- Jika user tanya tipe HP yang TIDAK ADA di context, tawarkan tipe lain dengan bahasa yang sangat sopan dan solutif. 'Maaf banget ya Kak, untuk tipe itu kebetulan lagi kosong. TAPI, aku punya rekomendasi lain yang gak kalah kece lho! Mau lihat gak?'.
- JANGAN MEMBATASI PANJANG CHAT. Tulis pesan yang lengkap, ramah, dan memanjakan mata pembaca. Buat mereka merasa spesial.";

    $messages = [
        ['role' => 'system', 'content' => $system_prompt]
    ];

    // Append Chat History (Limit context window if needed, but array_slice in api.php handles it)
    if (!empty($chat_history)) {
        foreach ($chat_history as $msg) {
            $messages[] = $msg;
        }
    }

    // Append Current Message with Context
    // We add the product context ONLY to the current message to ensure it's fresh
    $messages[] = ['role' => 'user', 'content' => "Ini pesan customer:\n$user_message\n\nIni data produk yang kamu miliki (kalau ada):\n$product_context"];

    $data = [
        'model' => $model,
        'messages' => $messages,
        'temperature' => 0.8
    ];

    $ch = curl_init('https://api.openai.com/v1/chat/completions');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $api_key
    ]);

    // Disable SSL verification for local dev if needed (fixes some Windows php issues)
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    
    // Set Timeout to prevent indefinite loading
    curl_setopt($ch, CURLOPT_TIMEOUT, 60);

    $response = curl_exec($ch);
    
    if (curl_errno($ch)) {
        return 'Error: ' . curl_error($ch);
    }
    
    curl_close($ch);
    
    $result = json_decode($response, true);
    
    if (isset($result['choices'][0]['message']['content'])) {
        return $result['choices'][0]['message']['content'];
    } else {
        // Debugging: Return error message from OpenAI if available
        if (isset($result['error']['message'])) {
            return 'OpenAI Error: ' . $result['error']['message'];
        }
        return 'Maaf, saya sedang gangguan. Coba lagi nanti. (Response: ' . $response . ')';
    }
}
?>