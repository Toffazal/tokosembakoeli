@extends('admin.template')

@section('content')
    <style>
        .category-scroll {
            display: flex;
            overflow-x: auto;
            white-space: nowrap;
            padding: 5px 0;
            gap: 8px;
            -webkit-overflow-scrolling: touch;
        }

        .category-scroll::-webkit-scrollbar {
            height: 4px;
        }

        .category-scroll::-webkit-scrollbar-thumb {
            background-color: #ccc;
            border-radius: 4px;
        }

        .product-card {
            cursor: pointer;
            transition: all 0.2s ease;
            border: 1px solid #eef2f3;
            border-radius: 8px;
            overflow: hidden;
        }

        .product-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            border-color: #2c9faf;
        }

        .product-card.out-of-stock {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .cart-item {
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
            margin-bottom: 10px;
        }

        .cart-list {
            max-height: 280px;
            overflow-y: auto;
            padding-right: 5px;
        }

        .cart-list::-webkit-scrollbar {
            width: 4px;
        }

        .cart-list::-webkit-scrollbar-thumb {
            background-color: #ddd;
            border-radius: 4px;
        }

        .product-list-container {
            max-height: calc(100vh - 100px);
            overflow-y: auto;
            overflow-x: hidden;
            padding-right: 5px;
            padding-top: 10px;
        }

        @media (max-width: 991.98px) {
            .product-list-container {
                max-height: 400px;
            }
        }
    </style>

    <div class="row">
        <!-- Panel Kiri: Katalog Produk (Kamera POS) -->
        <div class="col-lg-7 col-md-12 mb-4">
            <div class="white-box pb-3">
                <div class="row align-items-center mb-3">
                    <div class="col-sm-6">
                        <h3 class="box-title m-0">Katalog Produk</h3>
                    </div>
                    <div class="col-sm-6">
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i
                                    class="fas fa-search text-muted"></i></span>
                            <input type="text" id="search-produk" class="form-control bg-light border-start-0 ps-0"
                                placeholder="Cari produk...">
                        </div>
                    </div>
                </div>

                <!-- Scroll Horizontal Kategori -->
                <div class="category-scroll mb-3">
                    <button type="button" class="btn btn-outline-primary btn-sm active btn-category"
                        data-id="all">Semua</button>
                    @foreach ($kategori as $cat)
                        <button type="button" class="btn btn-outline-primary btn-sm btn-category"
                            data-id="{{ $cat->id }}">{{ $cat->nama }}</button>
                    @endforeach
                </div>

                <!-- Grid Produk -->
                <div class="product-list-container">
                    <div class="row" id="product-grid">
                        @foreach ($produk as $p)
                            <div class="col-6 col-md-4 col-sm-6 mb-3 product-item" data-kategori="{{ $p->kategori_id }}"
                                data-nama="{{ strtolower($p->nama) }}" data-id="{{ $p->id }}"
                                data-stok="{{ $p->stok }}" data-harga="{{ (float) $p->hargajual }}"
                                data-foto="{{ $p->foto ? asset('uploads/produk/' . $p->foto) : '' }}">
                                <div class="card product-card h-100 bg-white {{ $p->stok <= 0 ? 'out-of-stock' : '' }}">
                                    <div style="height: 100px; overflow: hidden; background-color: #f7f9fa; position: relative;"
                                        class="d-flex align-items-center justify-content-center">
                                        @if ($p->foto)
                                            <img src="{{ asset('uploads/produk/' . $p->foto) }}" alt="{{ $p->nama }}"
                                                style="height: 100%; width: 100%; object-fit: cover;">
                                        @else
                                            <i class="fas fa-box fa-3x text-muted opacity-50"></i>
                                        @endif
                                        @if ($p->stok <= 0)
                                            <span class="badge bg-danger text-white position-absolute">Habis</span>
                                        @elseif($p->stok <= $p->stok_minimal)
                                            <span class="badge bg-warning text-dark position-absolute">Limit</span>
                                        @endif
                                    </div>
                                    <div class="card-body p-2 d-flex flex-column justify-content-between">
                                        <div>
                                            <h6 class="card-title text-dark font-bold mb-1 text-truncate"
                                                title="{{ $p->nama }}">{{ $p->nama }}</h6>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span
                                                    class="text-success font-bold text-sm">Rp{{ number_format($p->hargajual, 0, ',', '.') }}</span>
                                                <small class="text-muted">Stok: {{ $p->stok }}</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Panel Kanan: Keranjang & Checkout POS -->
        <div class="col-lg-5 col-md-12">
            <div class="white-box p-3">
                <h3 class="box-title mb-3">Keranjang Kasir</h3>

                <!-- List Item Keranjang -->
                <div class="cart-list mb-3" id="cart-list">
                    <!-- State Kosong -->
                    <div class="text-center py-5 text-muted" id="cart-empty-state">
                        <i class="fas fa-shopping-basket fa-3x mb-2 opacity-50"></i>
                        <p class="m-0">Keranjang belanja kosong</p>
                    </div>
                </div>

                <!-- Form Transaksi Utama -->
                <form action="{{ route('admin.transaksi.store') }}" method="POST" id="checkout-form">
                    @csrf
                    <div id="hidden-cart-inputs"></div>

                    <div class="border-top pt-3">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Total Pembayaran</span>
                            <h4 class="font-bold text-success m-0" id="cart-total-text">Rp0</h4>
                        </div>

                        <div class="mb-3">
                            <label for="tanggal" class="form-label">Tanggal Transaksi</label>
                            <input type="date" class="form-control" id="tanggal" name="tanggal"
                                value="{{ date('Y-m-d') }}" required>
                        </div>

                        <!-- Input Pembayaran & Uang Kembalian -->
                        <div class="row">
                            <div class="col-6 mb-3">
                                <label for="bayar_display" class="form-label">Uang Bayar (Tunai)</label>
                                <input type="text" class="form-control" id="bayar_display" placeholder="Rp 0">
                                <input type="hidden" id="bayar" name="bayar" value="0">
                            </div>
                            <div class="col-6 mb-3">
                                <label class="form-label">Kembalian</label>
                                <h5 class="font-bold text-primary mt-2" id="kembalian-text">Rp0</h5>
                                <input type="hidden" id="kembalian" name="kembalian" value="0">
                            </div>
                        </div>

                        <!-- Collapsible Variabel Musiman untuk ML -->
                        <div class="accordion mb-3" id="accordionML">
                            <div class="accordion-item border rounded">
                                <h2 class="accordion-header" id="headingML">
                                    <button class="accordion-button collapsed py-2 text-sm text-dark font-bold"
                                        type="button" data-bs-toggle="collapse" data-bs-target="#collapseML"
                                        aria-expanded="false" aria-controls="collapseML">
                                        <i class="fas fa-calendar-day text-info me-2"></i> Variabel Hari Libur & Musim (ML)
                                    </button>
                                </h2>
                                <div id="collapseML" class="accordion-collapse collapse" aria-labelledby="headingML"
                                    data-bs-parent="#accordionML">
                                    <div class="accordion-body p-3 bg-light">
                                        <div class="row">
                                            <div class="col-6 mb-2">
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox"
                                                        id="is_libur_nasional" name="is_libur_nasional" value="1">
                                                    <label class="form-check-label text-xs" for="is_libur_nasional">Libur
                                                        Nasional</label>
                                                </div>
                                            </div>
                                            <div class="col-6 mb-2">
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" id="is_ramadhan"
                                                        name="is_ramadhan" value="1">
                                                    <label class="form-check-label text-xs"
                                                        for="is_ramadhan">Ramadhan</label>
                                                </div>
                                            </div>
                                            <div class="col-6 mb-2">
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" id="is_idul_fitri"
                                                        name="is_idul_fitri" value="1">
                                                    <label class="form-check-label text-xs" for="is_idul_fitri">Idul
                                                        Fitri</label>
                                                </div>
                                            </div>
                                            <div class="col-6 mb-2">
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" id="is_idul_adha"
                                                        name="is_idul_adha" value="1">
                                                    <label class="form-check-label text-xs" for="is_idul_adha">Idul
                                                        Adha</label>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" id="is_tahun_baru"
                                                        name="is_tahun_baru" value="1">
                                                    <label class="form-check-label text-xs" for="is_tahun_baru">Tahun
                                                        Baru</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Button Action Submit -->
                        <button type="submit" class="btn btn-success text-white w-100 py-2 fs-5 font-bold shadow-sm"
                            id="btn-submit-checkout" disabled>
                            <i class="fas fa-cash-register me-2"></i> Simpan Transaksi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let cart = [];
            let totalBelanja = 0;

            const searchInput = document.getElementById('search-produk');
            const categoryButtons = document.querySelectorAll('.btn-category');
            const productItems = document.querySelectorAll('.product-item');
            const productGrid = document.getElementById('product-grid');

            const cartList = document.getElementById('cart-list');
            const cartEmptyState = document.getElementById('cart-empty-state');
            const cartTotalText = document.getElementById('cart-total-text');

            const bayarDisplay = document.getElementById('bayar_display');
            const bayarInput = document.getElementById('bayar');
            const kembalianText = document.getElementById('kembalian-text');
            const kembalianInput = document.getElementById('kembalian');
            const btnSubmitCheckout = document.getElementById('btn-submit-checkout');
            const checkoutForm = document.getElementById('checkout-form');
            const hiddenCartInputs = document.getElementById('hidden-cart-inputs');

            // 1. FILTER & PENCARIAN PRODUK
            function filterProduk() {
                const query = searchInput.value.toLowerCase().trim();
                const activeCategory = document.querySelector('.btn-category.active').dataset.id;

                productItems.forEach(item => {
                    const nama = item.dataset.nama;
                    const kategori = item.dataset.kategori;

                    const matchSearch = nama.includes(query);
                    const matchCategory = (activeCategory === 'all' || kategori === activeCategory);

                    if (matchSearch && matchCategory) {
                        item.style.display = 'block';
                    } else {
                        item.style.display = 'none';
                    }
                });
            }

            searchInput.addEventListener('input', filterProduk);

            categoryButtons.forEach(btn => {
                btn.addEventListener('click', function() {
                    categoryButtons.forEach(b => b.classList.remove('active'));
                    this.classList.add('active');
                    filterProduk();
                });
            });

            // 2. KLIK PRODUK KARTU UNTUK MASUK CART
            productItems.forEach(item => {
                item.addEventListener('click', function() {
                    const stok = parseFloat(this.dataset.stok);
                    if (stok <= 0) return; // Stok habis tidak bisa ditambahkan

                    const product = {
                        id: parseInt(this.dataset.id),
                        nama: this.querySelector('.card-title').innerText,
                        harga: parseFloat(this.dataset.harga),
                        stok: stok,
                        foto: this.dataset.foto
                    };

                    addToCart(product);
                });
            });

            // 3. FUNGSI KERANJANG BELANJA
            function addToCart(product) {
                const existingItem = cart.find(item => item.id === product.id);

                if (existingItem) {
                    if (existingItem.jumlah < product.stok) {
                        existingItem.jumlah = parseFloat((existingItem.jumlah + 1).toFixed(2));
                        if (existingItem.jumlah > product.stok) existingItem.jumlah = product.stok;
                    } else {
                        alert(`Stok maksimal '${product.nama}' tercapai.`);
                    }
                } else {
                    cart.push({
                        ...product,
                        jumlah: 1
                    });
                }

                renderCart();
            }

            function updateQty(id, qty) {
                const item = cart.find(i => i.id === id);
                if (!item) return;

                qty = parseFloat(qty);
                if (isNaN(qty) || qty < 0.01) {
                    qty = 0.01;
                } else if (qty > item.stok) {
                    qty = item.stok;
                    alert(`Pembelian dibatasi maksimal stok tersedia: ${item.stok}`);
                }

                item.jumlah = parseFloat(qty.toFixed(2));
                renderCart();
            }

            function removeFromCart(id) {
                cart = cart.filter(item => item.id !== id);
                renderCart();
            }

            function calculateTotal() {
                totalBelanja = cart.reduce((sum, item) => sum + (item.harga * item.jumlah), 0);
                cartTotalText.innerText = 'Rp' + formatRupiah(Math.round(totalBelanja));

                // Kalkulasi Uang Kembalian
                calculateChange();

                // Atur tombol submit
                if (cart.length > 0) {
                    btnSubmitCheckout.removeAttribute('disabled');
                } else {
                    btnSubmitCheckout.setAttribute('disabled', 'true');
                }
            }

            function calculateChange() {
                const bayar = parseFloat(bayarInput.value) || 0;
                if (bayar >= totalBelanja && totalBelanja > 0) {
                    const kembalian = bayar - totalBelanja;
                    kembalianText.innerText = 'Rp' + formatRupiah(Math.round(kembalian));
                    kembalianText.className = "font-bold text-primary mt-2";
                    kembalianInput.value = Math.round(kembalian);
                } else {
                    kembalianText.innerText = 'Rp0';
                    kembalianText.className = "font-bold text-muted mt-2";
                    kembalianInput.value = 0;
                }
            }

            bayarDisplay.addEventListener('input', function(e) {
                let rawValue = this.value.replace(/[^0-9]/g, '');
                
                if (rawValue === '') {
                    this.value = '';
                    bayarInput.value = '0';
                } else {
                    bayarInput.value = rawValue;
                    this.value = formatRupiah(parseInt(rawValue));
                }
                
                calculateChange();
            });

            function formatRupiah(number) {
                return new Intl.NumberFormat('id-ID').format(number);
            }

            // 4. RENDER ELEMENT KERANJANG
            function renderCart() {
                // Bersihkan keranjang
                const oldItems = cartList.querySelectorAll('.cart-item');
                oldItems.forEach(el => el.remove());
                hiddenCartInputs.innerHTML = '';

                if (cart.length === 0) {
                    cartEmptyState.style.display = 'block';
                } else {
                    cartEmptyState.style.display = 'none';

                    cart.forEach((item, index) => {
                        // Render HTML untuk setiap item keranjang
                        const itemHtml = `
                        <div class="cart-item" data-id="${item.id}">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="font-bold text-dark text-truncate" style="max-width: 65%;">${item.nama}</span>
                                <span class="text-success font-bold text-sm">Rp${formatRupiah(Math.round(item.harga * item.jumlah))}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">Rp${formatRupiah(item.harga)}</small>
                                <div class="d-flex align-items-center">
                                    <button type="button" class="btn btn-outline-secondary btn-xs btn-minus" data-id="${item.id}"><i class="fas fa-minus"></i></button>
                                    <input type="number" class="form-control text-center mx-1 input-qty" value="${item.jumlah}" min="0.01" step="0.01" max="${item.stok}" style="width: 60px; height: 26px; padding: 2px;" data-id="${item.id}">
                                    <button type="button" class="btn btn-outline-secondary btn-xs btn-plus" data-id="${item.id}"><i class="fas fa-plus"></i></button>
                                    <button type="button" class="btn btn-link text-danger ms-2 p-0 btn-delete" data-id="${item.id}"><i class="fas fa-trash-alt"></i></button>
                                </div>
                            </div>
                        </div>
                    `;
                        cartList.insertAdjacentHTML('beforeend', itemHtml);

                        // Render input hidden untuk dikirim ke Laravel controller
                        const hiddenId =
                            `<input type="hidden" name="produk[${index}][id]" value="${item.id}">`;
                        const hiddenJumlah =
                            `<input type="hidden" name="produk[${index}][jumlah]" value="${item.jumlah}">`;
                        hiddenCartInputs.insertAdjacentHTML('beforeend', hiddenId + hiddenJumlah);
                    });

                    // Attach Event Listeners ke tombol baru di dalam keranjang
                    attachCartEventListeners();
                }

                calculateTotal();
            }

            function attachCartEventListeners() {
                // Tombol Plus
                cartList.querySelectorAll('.btn-plus').forEach(btn => {
                    btn.addEventListener('click', function() {
                        const id = parseInt(this.dataset.id);
                        const item = cart.find(i => i.id === id);
                        if (item) {
                            if (item.jumlah < item.stok) {
                                item.jumlah = parseFloat((item.jumlah + 1).toFixed(2));
                                if (item.jumlah > item.stok) item.jumlah = item.stok;
                                renderCart();
                            } else {
                                alert(`Stok maksimal tercapai.`);
                            }
                        }
                    });
                });

                // Tombol Minus
                cartList.querySelectorAll('.btn-minus').forEach(btn => {
                    btn.addEventListener('click', function() {
                        const id = parseInt(this.dataset.id);
                        const item = cart.find(i => i.id === id);
                        if (item) {
                            if (item.jumlah > 1) {
                                item.jumlah = parseFloat((item.jumlah - 1).toFixed(2));
                            } else {
                                item.jumlah = 0.01;
                            }
                            renderCart();
                        }
                    });
                });

                // Input manual quantity
                cartList.querySelectorAll('.input-qty').forEach(input => {
                    input.addEventListener('change', function() {
                        const id = parseInt(this.dataset.id);
                        updateQty(id, this.value);
                    });
                });

                // Tombol Hapus item
                cartList.querySelectorAll('.btn-delete').forEach(btn => {
                    btn.addEventListener('click', function() {
                        const id = parseInt(this.dataset.id);
                        removeFromCart(id);
                    });
                });
            }
        });
    </script>
@endsection
