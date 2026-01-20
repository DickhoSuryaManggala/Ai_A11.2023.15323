import streamlit as st
import sqlite3
import os
from contextlib import closing
from dotenv import load_dotenv
from openai import OpenAI
import logging
import re

# ================== CONFIG ==================
# Load from parent directory .env
load_dotenv(dotenv_path="../.env")

# Adjust paths to parent directory
DB_PATH = "../products.db"
IMAGES_DIR = "../product_images"

OPENAI_API_KEY = os.getenv("OPENAI_API_KEY")
OPENAI_MODEL = os.getenv("OPENAI_MODEL", "gpt-4o-mini")

if not OPENAI_API_KEY:
    st.error("OPENAI_API_KEY not found in .env")
    st.stop()

client = OpenAI(api_key=OPENAI_API_KEY)

# ================== DATABASE LAYER ==================
def get_conn():
    conn = sqlite3.connect(DB_PATH, timeout=10.0)
    conn.row_factory = sqlite3.Row
    return conn

def get_all_products():
    with closing(get_conn()) as conn, conn:
        cur = conn.execute("SELECT * FROM products ORDER BY brand, model_hp, price")
        return cur.fetchall()

def get_product_by_id(pid: int):
    with closing(get_conn()) as conn, conn:
        cur = conn.execute("SELECT * FROM products WHERE id = ?", (pid,))
        return cur.fetchone()

def get_product_colors(product_id: int):
    with closing(get_conn()) as conn, conn:
        cur = conn.execute("SELECT * FROM product_colors WHERE product_id = ? ORDER BY id", (product_id,))
        return cur.fetchall()

def clean_search_keyword(text: str) -> str:
    text_clean = text.strip()
    while True:
        old_text = text_clean
        text_clean = re.sub(r'\s+(min|kak|kakak|mbak|mba|mas|om|teh|cak|pak|bapak|bu|ibu|adek|abang|ade)(\s|$)', ' ', text_clean, flags=re.IGNORECASE)
        text_clean = re.sub(r'\s+(ya|nih|sih|dong|deh|lah|kok|tuh)(\s|$)', ' ', text_clean, flags=re.IGNORECASE)
        text_clean = text_clean.strip()
        if old_text == text_clean:
            break
    return text_clean.strip()

def search_products(keyword: str):
    keyword_clean = clean_search_keyword(keyword)
    kw = f"%{keyword_clean}%"
    with closing(get_conn()) as conn, conn:
        cur = conn.execute(
            """
            SELECT * FROM products
            WHERE LOWER(brand) LIKE LOWER(?)
               OR LOWER(model_hp) LIKE LOWER(?)
               OR LOWER(name) LIKE LOWER(?)
               OR LOWER(supported_models) LIKE LOWER(?)
            ORDER BY brand, model_hp, price
            """,
            (kw, kw, kw, kw),
        )
        return cur.fetchall()

def decrease_stock(pid: int, qty: int = 1) -> bool:
    with closing(get_conn()) as conn, conn:
        cur = conn.execute(
            "UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?",
            (qty, pid, qty),
        )
        return cur.rowcount > 0

# ================== LOGIC LAYER ==================
def is_generic_query(text: str) -> bool:
    text_low = text.lower().strip()
    generic_keywords = [
        'apa saja ada', 'ada apa saja', 'lihat semua', 'list', 'semua produk',
        'ada produk apa', 'casing apa saja', 'punya apa saja',
        'pilihan lain', 'yang ready apa', 'ready apa saja',
        'yang tersedia apa', 'ada stok apa', 'stok apa saja',
    ]
    for keyword in generic_keywords:
        if keyword in text_low:
            return True
            
    variant_keywords = [
        'warna', 'color', 'material', 'bahan', 'tipis', 'tebal', 'thickness',
        'perlindungan', 'protection', 'shockproof', 'anti', 'anti jatuh',
        'kamera', 'layar', 'screen', 'camera', 'fingerprint', 'magsafe',
        'kesan', 'bumper', 'edge', 'finish', 'tekstur', 'pattern', 'motif',
        'garansi', 'warranty', 'retur', 'return', 'tukar', 'exchange',
        'pengiriman', 'ongkir', 'cod', 'promo', 'diskon', 'harga',
        'berbeda', 'lain', 'pilihan', 'pilih', 'varian', 'variant',
    ]
    for keyword in variant_keywords:
        if keyword in text_low:
            if any(g_kw in text_low for g_kw in ['lihat semua', 'semua ada', 'semua produk', 'list semua']):
                return True
            else:
                return False
                
    truly_generic_responses = [
        'ok', 'baik', 'siap', 'okey', 'oke', 'setuju', 'ya', 'iya', 'yes',
        'terima kasih', 'thanks', 'thanks you', 'makasih', 'trims',
        'bagus', 'mantap', 'keren', 'sipp', 'sip', 'good', 'great',
        'mengerti', 'paham', 'gotcha', 'roger', 'understood',
        'halo', 'hai', 'hello', 'hii', 'assalamu', 'pagi', 'sore', 'malam',
        'informasi', 'info', 'bantuan', 'help', 'ulang', 'ulangi',
    ]
    if text_low in truly_generic_responses or len(text_low.split()) <= 2:
        product_related_keywords = [
            'iphone', 'samsung', 'xiaomi', 'oppo', 'vivo', 'realme', 'poco', 'asus',
            'casing', 'case', 'cover', 'protector', 'screen', 'tempered', 'glass',
            'brand', 'tipe', 'model', 'type', 'warna', 'color', 'stok', 'stock',
        ]
        if not any(kw in text_low for kw in product_related_keywords):
            return True
    return False

def build_product_context_rich(rows):
    if not rows:
        return "Tidak ada produk yang cocok di database."
    lines = []
    for r in rows:
        details = []
        details.append(f"ID {r['id']}: {r['brand']} {r['model_hp']} - {r['name']}")
        details.append(f"Harga: Rp{r['price']:,}")
        details.append(f"Stok: {r['stock']} pcs")
        
        if r['supported_models']: details.append(f"Cocok untuk: {r['supported_models']}")
        if r['material']: details.append(f"Material: {r['material']}")
        if r['color']: details.append(f"Warna: {r['color']}")
        
        # Colors
        try:
            colors = get_product_colors(r['id'])
            if colors:
                color_names = [c['name'] for c in colors]
                details.append(f"Varian warna tersedia: {', '.join(color_names)}")
            else:
                details.append("Varian warna: TIDAK ADA (produk ini hanya 1 warna)")
        except:
            pass
            
        if r['shockproof']: details.append("shockproof")
        if r['magsafe_compatible']: details.append("magsafe-compatible")
        if r['description']: details.append(f"Deskripsi: {r['description']}")
        
        lines.append(" | ".join(details))
    return "\n\n".join(lines)

SYSTEM_PROMPT = """
Kamu adalah customer service toko online yang menjual casing HP. Ramah, helpful, santai, tapi JELAS & FOKUS.
PENTING: Jawab SINGKAT (1-2 baris), ramah, natural. Pakai emoji kalau cocok. Gunakan "kak", "min".
Jika user bertanya tentang produk, gunakan data yang diberikan. Jika tidak ada data produk yang cocok, tanyakan detail HP user.
Jangan berhalusinasi tentang stok atau produk yang tidak ada di data context.
"""

def call_llm(user_message: str, product_context: str) -> str:
    messages = [
        {"role": "system", "content": SYSTEM_PROMPT},
        {"role": "user", "content": f"Ini pesan customer:\n{user_message}\n\nIni data produk yang kamu miliki (kalau ada):\n{product_context}"},
    ]
    completion = client.chat.completions.create(
        model=OPENAI_MODEL,
        messages=messages,
        temperature=0.6,
    )
    return completion.choices[0].message.content.strip()

# ================== UI ==================
st.set_page_config(page_title="Toko Casing Web", page_icon="📱", layout="wide")

st.title("📱 Toko Casing Online")

# Sidebar navigation
page = st.sidebar.selectbox("Menu", ["Chat & Belanja", "Katalog Produk", "Admin Panel"])

if page == "Chat & Belanja":
    st.subheader("💬 Tanya CS & Cari Produk")
    # Chat State
    if "messages" not in st.session_state:
        st.session_state.messages = [{"role": "assistant", "content": "Halo kak! Cari casing buat HP apa nih? 😊"}]

    # Display Chat
    for msg in st.session_state.messages:
        with st.chat_message(msg["role"]):
            st.write(msg["content"])

    # User Input
    if prompt := st.chat_input("Tulis pesan..."):
        # Add user message
        st.session_state.messages.append({"role": "user", "content": prompt})
        with st.chat_message("user"):
            st.write(prompt)

        # Process Logic
        with st.spinner("Sedang mengetik..."):
            # 1. Cek Generic
            if is_generic_query(prompt):
                # Generic response without search
                reply = call_llm(prompt, "")
                products_found = []
            else:
                # 2. Search Products
                products = search_products(prompt)
                products_found = products
                if not products:
                    product_context = "Tidak ditemukan produk dengan keyword tersebut."
                else:
                    product_context = build_product_context_rich(products[:5]) # Limit 5 for context
                
                reply = call_llm(prompt, product_context)
        
        # Add assistant response
        st.session_state.messages.append({"role": "assistant", "content": reply})
        with st.chat_message("assistant"):
            st.write(reply)
            
            # Show product cards if found in this turn
            if products_found:
                st.info("💡 Produk yang mungkin kakak cari:")
                cols = st.columns(3)
                for i, p in enumerate(products_found[:3]):
                    with cols[i]:
                        st.markdown(f"**{p['brand']} {p['model_hp']}**")
                        st.caption(f"{p['name']}")
                        if p['image_local'] and os.path.exists(p['image_local']):
                            st.image(p['image_local'], use_container_width=True)
                        st.write(f"**Rp{p['price']:,}**")
                        if st.button(f"Beli", key=f"buy_chat_{p['id']}_{len(st.session_state.messages)}"):
                             if p['stock'] > 0:
                                decrease_stock(p['id'], 1)
                                st.toast(f"✅ Berhasil beli {p['name']}!", icon="🎉")
                             else:
                                st.error("Stok habis!")

elif page == "Katalog Produk":
    st.header("🛍️ Katalog Semua Produk")
    
    # Filter
    search = st.text_input("Cari produk...", placeholder="Ketik nama HP atau brand...")
    if search:
        products = search_products(search)
    else:
        products = get_all_products()
    
    if not products:
        st.warning("Produk tidak ditemukan.")
    else:
        # Grid Layout
        cols = st.columns(3)
        for i, p in enumerate(products):
            with cols[i % 3]:
                with st.container(border=True):
                    if p['image_local'] and os.path.exists(p['image_local']):
                        st.image(p['image_local'], use_container_width=True)
                    else:
                        st.markdown("🖼️ *No Image*")
                        
                    st.subheader(f"{p['brand']} {p['model_hp']}")
                    st.write(p['name'])
                    st.write(f"**Harga:** Rp{p['price']:,}")
                    st.caption(f"Stok: {p['stock']}")
                    
                    if st.button("Beli Sekarang", key=f"cat_buy_{p['id']}"):
                        if p['stock'] > 0:
                            decrease_stock(p['id'], 1)
                            st.toast(f"✅ Berhasil beli {p['name']}!", icon="🛒")
                            st.rerun()
                        else:
                            st.error("Stok habis!")

elif page == "Admin Panel":
    st.header("🔒 Admin Dashboard")
    st.warning("Halaman ini untuk admin mengelola stok dan produk.")
    
    tab1, tab2 = st.tabs(["📦 Kelola Stok", "➕ Tambah Produk"])
    
    with tab1:
        st.subheader("Update Stok Cepat")
        products = get_all_products()
        for p in products:
            col1, col2, col3 = st.columns([3, 1, 1])
            with col1:
                st.write(f"**{p['brand']} {p['model_hp']}** - {p['name']}")
            with col2:
                current_stock = st.number_input("Stok", value=p['stock'], key=f"stock_input_{p['id']}", label_visibility="collapsed")
            with col3:
                if st.button("Update", key=f"update_{p['id']}"):
                    with closing(get_conn()) as conn, conn:
                        conn.execute("UPDATE products SET stock = ? WHERE id = ?", (current_stock, p['id']))
                    st.toast("Stok updated!", icon="✅")
                    st.rerun()

    with tab2:
        st.subheader("Tambah Produk Baru")
        with st.form("add_product_form"):
            new_brand = st.text_input("Brand (e.g. Samsung)")
            new_model = st.text_input("Model HP (e.g. A51)")
            new_name = st.text_input("Nama Produk")
            new_price = st.number_input("Harga (Rp)", min_value=0, step=1000)
            new_stock = st.number_input("Stok Awal", min_value=0, step=1)
            new_desc = st.text_area("Deskripsi")
            
            submitted = st.form_submit_button("Simpan Produk")
            if submitted:
                if new_brand and new_model and new_name:
                    with closing(get_conn()) as conn, conn:
                        conn.execute(
                            "INSERT INTO products (brand, model_hp, name, price, stock, description) VALUES (?, ?, ?, ?, ?, ?)",
                            (new_brand, new_model, new_name, int(new_price), int(new_stock), new_desc)
                        )
                    st.success("Produk berhasil ditambahkan!")
                else:
                    st.error("Mohon isi Brand, Model, dan Nama Produk.")
