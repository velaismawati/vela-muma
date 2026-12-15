<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Karya &amp; Mesin Nusantara — E-Commerce</title>
  <style>
    :root {
      --bg: #f6f7f9;
      --surface: #ffffff;
      --text: #18202c;
      --muted: #5c687a;
      --primary: #1b6b4b;
      --primary-hover: #14533a;
      --accent: #d97706;
      --border: #e2e8f0;
      --radius: 12px;
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
      background: var(--bg);
      color: var(--text);
      line-height: 1.5;
    }

    header {
      position: sticky;
      top: 0;
      z-index: 20;
      background: var(--surface);
      border-bottom: 1px solid var(--border);
      padding: 14px 20px;
    }

    .nav-wrap {
      max-width: 1160px;
      margin: 0 auto;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      flex-wrap: wrap;
    }

    .brand {
      font-size: 1.2rem;
      font-weight: 800;
      color: var(--primary);
      text-decoration: none;
    }

    .search-box {
      flex: 1;
      min-width: 220px;
      max-width: 420px;
    }

    .search-box input {
      width: 100%;
      padding: 9px 14px;
      border: 1px solid var(--border);
      border-radius: 999px;
      font-size: 0.95rem;
      outline: none;
    }

    .search-box input:focus {
      border-color: var(--primary);
    }

    .cart-btn {
      background: var(--primary);
      color: #fff;
      border: none;
      padding: 10px 16px;
      border-radius: 999px;
      font-weight: 600;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }

    .cart-btn:hover {
      background: var(--primary-hover);
    }

    .hero {
      max-width: 1160px;
      margin: 20px auto 0;
      padding: 0 20px;
    }

    .hero-card {
      background: linear-gradient(120deg, #14533a 0%, #1b6b4b 60%, #2b8a63 100%);
      color: #fff;
      border-radius: var(--radius);
      padding: 28px;
      display: flex;
      flex-direction: column;
      gap: 10px;
    }

    .hero-card h1 {
      font-size: 1.65rem;
    }

    .hero-card p {
      max-width: 680px;
      color: #ecfdf5;
      font-size: 0.98rem;
    }

    .container {
      max-width: 1160px;
      margin: 24px auto 60px;
      padding: 0 20px;
    }

    .filters {
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
      margin-bottom: 20px;
    }

    .filter-btn {
      padding: 8px 16px;
      border-radius: 999px;
      border: 1px solid var(--border);
      background: var(--surface);
      color: var(--text);
      font-weight: 600;
      cursor: pointer;
      font-size: 0.9rem;
    }

    .filter-btn.active {
      background: var(--text);
      color: #fff;
      border-color: var(--text);
    }

    .grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(270px, 1fr));
      gap: 20px;
    }

    .card {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      overflow: hidden;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }

    .thumb {
      height: 170px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 3.2rem;
      background: #eef2f6;
      position: relative;
    }

    .badge {
      position: absolute;
      top: 10px;
      left: 10px;
      background: rgba(24, 32, 44, 0.85);
      color: #fff;
      font-size: 0.75rem;
      font-weight: 600;
      padding: 4px 10px;
      border-radius: 999px;
    }

    .card-body {
      padding: 16px;
      display: flex;
      flex-direction: column;
      gap: 8px;
      flex: 1;
    }

    .card-title {
      font-size: 1.05rem;
      font-weight: 700;
    }

    .card-desc {
      font-size: 0.88rem;
      color: var(--muted);
      flex: 1;
    }

    .card-footer {
      padding: 0 16px 16px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
    }

    .price {
      font-weight: 800;
      font-size: 1rem;
      color: var(--primary);
    }

    .add-btn {
      background: var(--text);
      color: #fff;
      border: none;
      padding: 8px 14px;
      border-radius: 8px;
      font-weight: 600;
      font-size: 0.88rem;
      cursor: pointer;
    }

    .add-btn:hover {
      background: var(--primary);
    }

    /* Drawer Keranjang */
    .overlay {
      position: fixed;
      inset: 0;
      background: rgba(15, 23, 42, 0.5);
      display: none;
      justify-content: flex-end;
      z-index: 50;
    }

    .overlay.open {
      display: flex;
    }

    .drawer {
      width: 100%;
      max-width: 400px;
      background: var(--surface);
      height: 100%;
      display: flex;
      flex-direction: column;
      padding: 20px;
    }

    .drawer-head {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding-bottom: 14px;
      border-bottom: 1px solid var(--border);
    }

    .close-btn {
      background: none;
      border: 1px solid var(--border);
      border-radius: 8px;
      padding: 6px 10px;
      cursor: pointer;
      font-weight: 700;
    }

    .cart-items {
      flex: 1;
      overflow-y: auto;
      padding: 14px 0;
      display: flex;
      flex-direction: column;
      gap: 12px;
    }

    .cart-item {
      border: 1px solid var(--border);
      border-radius: 10px;
      padding: 12px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 10px;
    }

    .qty-controls {
      display: flex;
      align-items: center;
      gap: 6px;
    }

    .qty-btn {
      width: 26px;
      height: 26px;
      border: 1px solid var(--border);
      background: var(--bg);
      border-radius: 6px;
      font-weight: 700;
      cursor: pointer;
    }

    .drawer-foot {
      border-top: 1px solid var(--border);
      padding-top: 14px;
      display: flex;
      flex-direction: column;
      gap: 12px;
    }

    .total-row {
      display: flex;
      justify-content: space-between;
      font-size: 1.05rem;
      font-weight: 800;
    }

    .checkout-btn {
      background: var(--primary);
      color: #fff;
      border: none;
      padding: 12px;
      border-radius: 10px;
      font-weight: 700;
      font-size: 1rem;
      cursor: pointer;
    }

    .checkout-btn:disabled {
      background: #94a3b8;
      cursor: not-allowed;
    }

    /* Modal Checkout */
    .modal-backdrop {
      position: fixed;
      inset: 0;
      background: rgba(15, 23, 42, 0.55);
      display: none;
      align-items: center;
      justify-content: center;
      padding: 16px;
      z-index: 60;
    }

    .modal-backdrop.open {
      display: flex;
    }

    .modal {
      background: var(--surface);
      border-radius: var(--radius);
      max-width: 440px;
      width: 100%;
      padding: 24px;
      display: flex;
      flex-direction: column;
      gap: 14px;
    }

    .field {
      display: flex;
      flex-direction: column;
      gap: 6px;
    }

    .field label {
      font-size: 0.88rem;
      font-weight: 600;
    }

    .field input,
    .field textarea {
      padding: 9px 12px;
      border: 1px solid var(--border);
      border-radius: 8px;
      font-family: inherit;
      font-size: 0.92rem;
    }

    .modal-actions {
      display: flex;
      justify-content: flex-end;
      gap: 10px;
      margin-top: 6px;
    }
  </style>
</head>
<body>
  <header>
    <div class="nav-wrap">
      <a href="#" class="brand">Karya &amp; Mesin Nusantara</a>
      <div class="search-box">
        <input id="searchInput" type="search" placeholder="Cari mesin pencacah, kaos sablon, hiasan besi..." />
      </div>
      <button class="cart-btn" id="openCartBtn" type="button">
        Keranjang (<span id="cartCount">0</span>)
      </button>
    </div>
  </header>

  <section class="hero">
    <div class="hero-card">
      <h1>Mesin Peternakan, Kaos Sablon Custom &amp; Hiasan Besi</h1>
      <p>
        Belanja langsung kebutuhan pakan ternak dengan mesin pencacah rumput tangguh, kaos katun sablon tajam, serta hiasan dinding besi potongan presisi.
      </p>
    </div>
  </section>

  <main class="container">
    <div class="filters" id="filterBar">
      <button class="filter-btn active" data-category="all" type="button">Semua Produk</button>
      <button class="filter-btn" data-category="Mesin Pencacah" type="button">Mesin Pencacah</button>
      <button class="filter-btn" data-category="Kaos Sablon" type="button">Kaos Sablon</button>
      <button class="filter-btn" data-category="Hiasan Besi" type="button">Hiasan Besi</button>
    </div>

    <div class="grid" id="productGrid"></div>
  </main>

  <!-- Drawer Keranjang -->
  <div class="overlay" id="cartOverlay">
    <aside class="drawer" aria-label="Keranjang Belanja">
      <div class="drawer-head">
        <h2>Keranjang Belanja</h2>
        <button class="close-btn" id="closeCartBtn" type="button">✕</button>
      </div>
      <div class="cart-items" id="cartItems"></div>
      <div class="drawer-foot">
        <div class="total-row">
          <span>Total</span>
          <span id="cartTotal">Rp0</span>
        </div>
        <button class="checkout-btn" id="openCheckoutBtn" type="button" disabled>Lanjut ke Checkout</button>
      </div>
    </aside>
  </div>

  <!-- Modal Checkout -->
  <div class="modal-backdrop" id="checkoutModal">
    <div class="modal">
      <h3>Ringkasan Pesanan</h3>
      <form id="checkoutForm">
        <div class="field">
          <label for="customerName">Nama Lengkap</label>
          <input id="customerName" type="text" required placeholder="Contoh: Budi Santoso" />
        </div>
        <div class="field" style="margin-top: 10px;">
          <label for="customerPhone">No. WhatsApp</label>
          <input id="customerPhone" type="tel" required placeholder="0812xxxxxxxx" />
        </div>
        <div class="field" style="margin-top: 10px;">
          <label for="customerAddress">Alamat Pengiriman</label>
          <textarea id="customerAddress" rows="3" required placeholder="Jalan, Kecamatan, Kabupaten/Kota"></textarea>
        </div>
        <div class="modal-actions">
          <button type="button" class="close-btn" id="cancelCheckoutBtn">Batal</button>
          <button type="submit" class="add-btn" style="padding: 9px 16px;">Konfirmasi Pesanan</button>
        </div>
      </form>
    </div>
  </div>

  <script>
    const PRODUCTS = [
      {
        id: 1,
        name: "Mesin Pencacah Rumput Chopper 6.5 PK",
        category: "Mesin Pencacah",
        price: 450000,
        icon: "⚙️",
        desc: "Rangka baja tebal dengan mata pisau baja tajam untuk odot, gajah, dan jerami. Kapasitas cacah hingga 400 kg/jam."
      },
      {
        id: 2,
        name: "Mesin Pencacah Serbaguna Dinamo 1 HP",
        category: "Mesin Pencacah",
        price: 550000,
        icon: "🔧",
        desc: "Motor listrik hemat daya untuk skala rumahan dan peternakan kecil, minim getaran serta mudah perawatan."
      },
      {
        id: 3,
        name: "Kaos Sablon Plastisol — Peternak Modern",
        category: "Kaos Sablon",
        price: 95000,
        icon: "👕",
        desc: "Bahan Cotton Combed 24s adem dan tebal, sablon plastisol awet tidak mudah retak. Tersedia ukuran M, L, XL."
      },
      {
        id: 4,
        name: "Kaos Sablon DTF — Seni Garis Minimalis",
        category: "Kaos Sablon",
        price: 85000,
        icon: "🧥",
        desc: "Cetakan warna tajam dengan potongan regular fit nyaman dipakai harian maupun saat santai."
      },
      {
        id: 5,
        name: "Hiasan Dinding Besi Laser Cut — Pohon Hayat",
        category: "Hiasan Besi",
        price: 75000,
        icon: "🖼️",
        desc: "Plat besi 1,5 mm finishing cat powder coating hitam doff anti karat, siap pasang di ruang tamu atau kafe."
      },
      {
        id: 6,
        name: "Hiasan Dinding Besi — Siluet Pegunungan",
        category: "Hiasan Besi",
        price: 90000,
        icon: "🏔️",
        desc: "Desain geometris modern dengan jarak bayangan dinding agar efek pencahayaan lampu lebih berdimensi."
      }
    ];

    let activeCategory = "all";
    let searchQuery = "";
    let cart = [];

    const productGrid = document.getElementById("productGrid");
    const filterBar = document.getElementById("filterBar");
    const searchInput = document.getElementById("searchInput");
    const cartOverlay = document.getElementById("cartOverlay");
    const openCartBtn = document.getElementById("openCartBtn");
    const closeCartBtn = document.getElementById("closeCartBtn");
    const cartItemsEl = document.getElementById("cartItems");
    const cartCountEl = document.getElementById("cartCount");
    const cartTotalEl = document.getElementById("cartTotal");
    const openCheckoutBtn = document.getElementById("openCheckoutBtn");
    const checkoutModal = document.getElementById("checkoutModal");
    const cancelCheckoutBtn = document.getElementById("cancelCheckoutBtn");
    const checkoutForm = document.getElementById("checkoutForm");

    const formatRupiah = (amount) =>
      new Intl.NumberFormat("id-ID", {
        style: "currency",
        currency: "IDR",
        maximumFractionDigits: 0
      }).format(amount);

    function renderProducts() {
      const filtered = PRODUCTS.filter((item) => {
        const matchCat = activeCategory === "all" || item.category === activeCategory;
        const matchText =
          item.name.toLowerCase().includes(searchQuery) ||
          item.desc.toLowerCase().includes(searchQuery) ||
          item.category.toLowerCase().includes(searchQuery);
        return matchCat && matchText;
      });

      if (!filtered.length) {
        productGrid.innerHTML = `<p style="color: var(--muted);">Produk tidak ditemukan. Coba kata kunci atau kategori lain.</p>`;
        return;
      }

      productGrid.innerHTML = filtered
        .map(
          (p) => `
          <article class="card">
            <div class="thumb">
              <span class="badge">${p.category}</span>
              <span aria-hidden="true">${p.icon}</span>
            </div>
            <div class="card-body">
              <h2 class="card-title">${p.name}</h2>
              <p class="card-desc">${p.desc}</p>
            </div>
            <div class="card-footer">
              <span class="price">${formatRupiah(p.price)}</span>
              <button class="add-btn" type="button" onclick="addToCart(${p.id})">+ Keranjang</button>
            </div>
          </article>
        `
        )
        .join("");
    }

    function addToCart(productId) {
      const existing = cart.find((i) => i.id === productId);
      if (existing) {
        existing.qty += 1;
      } else {
        const product = PRODUCTS.find((p) => p.id === productId);
        if (product) cart.push({ ...product, qty: 1 });
      }
      renderCart();
    }

    function changeQty(productId, delta) {
      const item = cart.find((i) => i.id === productId);
      if (!item) return;
      item.qty += delta;
      if (item.qty <= 0) {
        cart = cart.filter((i) => i.id !== productId);
      }
      renderCart();
    }

    function renderCart() {
      const totalQty = cart.reduce((sum, item) => sum + item.qty, 0);
      const totalPrice = cart.reduce((sum, item) => sum + item.price * item.qty, 0);

      cartCountEl.textContent = totalQty;
      cartTotalEl.textContent = formatRupiah(totalPrice);
      openCheckoutBtn.disabled = cart.length === 0;

      if (!cart.length) {
        cartItemsEl.innerHTML = `<p style="color: var(--muted); text-align: center; margin-top: 24px;">Keranjang masih kosong.</p>`;
        return;
      }

      cartItemsEl.innerHTML = cart
        .map(
          (item) => `
          <div class="cart-item">
            <div>
              <div style="font-weight: 700; font-size: 0.92rem;">${item.name}</div>
              <div style="color: var(--muted); font-size: 0.84rem;">${formatRupiah(item.price)}</div>
            </div>
            <div class="qty-controls">
              <button class="qty-btn" type="button" onclick="changeQty(${item.id}, -1)">−</button>
              <span>${item.qty}</span>
              <button class="qty-btn" type="button" onclick="changeQty(${item.id}, 1)">+</button>
            </div>
          </div>
        `
        )
        .join("");
    }

    filterBar.addEventListener("click", (e) => {
      const btn = e.target.closest(".filter-btn");
      if (!btn) return;
      document.querySelectorAll(".filter-btn").forEach((b) => b.classList.remove("active"));
      btn.classList.add("active");
      activeCategory = btn.dataset.category;
      renderProducts();
    });

    searchInput.addEventListener("input", (e) => {
      searchQuery = e.target.value.trim().toLowerCase();
      renderProducts();
    });

    openCartBtn.addEventListener("click", () => cartOverlay.classList.add("open"));
    closeCartBtn.addEventListener("click", () => cartOverlay.classList.remove("open"));
    cartOverlay.addEventListener("click", (e) => {
      if (e.target === cartOverlay) cartOverlay.classList.remove("open");
    });

    openCheckoutBtn.addEventListener("click", () => {
      cartOverlay.classList.remove("open");
      checkoutModal.classList.add("open");
    });

    cancelCheckoutBtn.addEventListener("click", () => checkoutModal.classList.remove("open"));

    checkoutForm.addEventListener("submit", (e) => {
      e.preventDefault();
      const name = document.getElementById("customerName").value.trim();
      const total = cart.reduce((sum, item) => sum + item.price * item.qty, 0);
      alert(`Terima kasih, ${name}! Pesanan senilai ${formatRupiah(total)} telah dicatat (simulasi).`);
      cart = [];
      renderCart();
      checkoutForm.reset();
      checkoutModal.classList.remove("open");
    });

    renderProducts();
    renderCart();
  </script>
</body>
</html>