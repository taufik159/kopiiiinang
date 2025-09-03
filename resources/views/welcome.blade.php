<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kopi Nang!! - Pesan Kopi Favoritmu</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        body {
            font-family: 'Poppins', sans-serif; background-color: #f4f4f5; color: #333;
            margin: 0; padding: 0 0 100px 0; transition: background-color 0.3s;
        }
        .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        header {
            text-align: center; padding: 40px 20px; background-color: #fff;
            border-bottom: 1px solid #e5e5e5;
        }
        header img.header-logo { height: 100px; margin-bottom: 10px; }
        header h1 { font-size: 2.5rem; color: #1a1a1a; font-weight: 700; margin: 0; }
        header p { font-size: 1.1rem; color: #666; margin-top: 8px; }
        header .subtitle { font-size: 1rem; color: #777; }
        main { margin-top: 30px; }
        .menu-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; }
        .menu-item {
            background: #fff; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            overflow: hidden; transition: transform 0.2s, box-shadow 0.2s;
            display: flex; flex-direction: column;
        }
        .menu-item:hover { transform: translateY(-5px); box-shadow: 0 8px 20px rgba(0,0,0,0.08); }
        .menu-item img { width: 100%; height: 220px; object-fit: cover; }
        .menu-item-content { padding: 15px; display: flex; flex-direction: column; flex-grow: 1; }
        .menu-item h3 { margin: 0 0 10px 0; font-size: 1.1rem; font-weight: 600; }
        .menu-item .description { color: #666; font-size: 0.85rem; flex-grow: 1; margin-bottom: 15px; }
        .menu-item-footer { display: flex; justify-content: space-between; align-items: center; gap: 10px; }
        .price { font-size: 1rem; font-weight: 600; color: #2563eb; white-space: nowrap; }
        .add-to-cart-btn {
            background-color: #2563eb; color: white; border: none; padding: 8px 12px;
            border-radius: 8px; cursor: pointer; font-weight: 500; font-size: 0.9rem;
            transition: background-color 0.2s;
        }
        .add-to-cart-btn:hover { background-color: #1d4ed8; }
        .cart-fab {
            position: fixed; bottom: 30px; right: 30px; width: 60px; height: 60px;
            background-color: #2563eb; color: white; border-radius: 50%; display: flex;
            align-items: center; justify-content: center; font-size: 1.8rem; cursor: pointer;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2); z-index: 999; transition: transform 0.2s;
        }
        .cart-fab:hover { transform: scale(1.1); }
        .cart-badge {
            position: absolute; top: -5px; right: -5px; background-color: #ef4444;
            color: white; border-radius: 50%; width: 24px; height: 24px; font-size: 0.8rem;
            font-weight: 600; display: flex; align-items: center; justify-content: center;
            border: 2px solid white;
        }
        .modal {
            display: none; position: fixed; z-index: 1000; left: 0; top: 0;
            width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.5);
            animation: fadeIn 0.3s;
        }
        .modal-content {
            background-color: #fefefe; margin: 10% auto; padding: 25px;
            border: 1px solid #888; width: 90%; max-width: 500px;
            border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.3);
            animation: slideIn 0.3s;
        }
        .modal-header {
            display: flex; justify-content: space-between; align-items: center;
            padding-bottom: 15px; border-bottom: 1px solid #eee;
        }
        .modal-header h2 { margin: 0; font-size: 1.5rem; }
        .modal-close-btn { font-size: 1.8rem; border: none; background: none; cursor: pointer; color: #888;}
        .modal-body { padding: 20px 0; }
        .modal-footer { padding-top: 15px; border-top: 1px solid #eee; }
        #cart-items { list-style: none; padding: 0; max-height: 250px; overflow-y: auto; }
        .cart-item {
            display: flex; justify-content: space-between; align-items: center;
            padding: 10px 0; font-size: 0.95rem;
        }
        .cart-item .item-name { flex: 2; }
        .cart-item .item-price { flex: 1; text-align: right; }
        .quantity-control { display: flex; align-items: center; justify-content: center; flex: 1; }
        .quantity-control button {
            background-color: #e5e7eb; border: none; width: 28px; height: 28px;
            border-radius: 50%; cursor: pointer; font-size: 1.2rem; font-weight: bold;
            display: flex; align-items: center; justify-content: center;
        }
        .quantity-control span { padding: 0 10px; font-weight: 500; }
        #cart-total, #cart-empty { font-weight: 600; margin-top: 15px; }
        #cart-total { text-align: right; font-size: 1.2rem; }
        #cart-empty { color: #888; text-align: center; }
        .form-group-name { margin-top: 20px; margin-bottom: 20px; }
        .form-control-name {
            width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;
            font-size: 1rem; font-family: 'Poppins', sans-serif; box-sizing: border-box;
        }
        #checkout-btn {
            width: 100%; padding: 15px; background-color: #16a34a; color: white;
            border: none; border-radius: 8px; font-size: 1.1rem; font-weight: 600;
            cursor: pointer; transition: background-color 0.2s;
        }
        #checkout-btn:disabled { background-color: #ccc; cursor: not-allowed; }
        #checkout-btn:not(:disabled):hover { background-color: #15803d; }
        @keyframes fadeIn { from {opacity: 0;} to {opacity: 1;} }
        @keyframes slideIn { from {transform: translateY(-50px);} to {transform: translateY(0);} }
        @media (min-width: 768px) {
            .menu-grid { grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 20px; }
            .menu-item-content { padding: 20px; }
            .menu-item h3 { font-size: 1.25rem; }
            .menu-item .description { font-size: 0.9rem; }
            .price { font-size: 1.1rem; }
            .add-to-cart-btn { padding: 10px 15px; font-size: 1rem; }
        }
        @media (min-width: 992px) {
            .menu-grid { grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); }
        }
    </style>
</head>
<body>

    <header>
        <img src="{{ asset('img/logo_kopinang-removebg-preview.png') }}" alt="Kopi Nang Logo" class="header-logo">
        <h1>Kopi Nang!!</h1>
        <p>Pilih menu favoritmu di bawah ini dan pesan sekarang!</p>
    </header>

    <div class="container">
        <main>
            <section id="menu-container">
                <div class="menu-grid">
                    @forelse($menuItems as $item)
                    <div class="menu-item">
                        <img src="{{ $item->image ? asset('storage/' . $item->image) : 'https://placehold.co/600x400/EFEFEF/AAAAAA?text=Kopi' }}" alt="{{ $item->name }}">
                        <div class="menu-item-content">
                            <h3>{{ $item->name }}</h3>
                            <p class="description">{{ $item->description ?? 'Deskripsi belum tersedia.' }}</p>
                            <div class="menu-item-footer">
                                <span class="price">Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                                <button class="add-to-cart-btn" onclick="addToCart({{ $item->id }}, '{{ $item->name }}', {{ $item->price }})">
                                    <i class="fas fa-cart-plus"></i> Tambah
                                </button>
                            </div>
                        </div>
                    </div>
                    @empty
                    <p>Saat ini belum ada menu yang tersedia.</p>
                    @endforelse
                </div>
            </section>
        </main>
    </div>

    <!-- Tombol Keranjang Mengambang -->
    <div class="cart-fab" onclick="openCartModal()">
        <i class="fas fa-shopping-cart"></i>
        <span class="cart-badge" id="cart-badge" style="display: none;">0</span>
    </div>

    <!-- Modal Keranjang -->
    <div id="cartModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2><i class="fas fa-shopping-cart"></i> Keranjang Anda</h2>
                <button class="modal-close-btn" onclick="closeCartModal()">&times;</button>
            </div>
            <div class="modal-body">
                <ul id="cart-items"></ul>
                <div id="cart-empty">Keranjang Anda masih kosong.</div>
                <div id="cart-total" style="display: none;">Total: <span id="total-price">Rp 0</span></div>
            </div>
            <div class="modal-footer">
                <div class="form-group-name">
                    <input type="text" id="customer_name" class="form-control-name" placeholder="Tulis nama Anda di sini...">
                </div>
                <button id="checkout-btn" disabled>Pesan Sekarang</button>
            </div>
        </div>
    </div>

    {{-- MODAL SUKSES TELAH DIHAPUS KARENA TIDAK DIPERLUKAN LAGI --}}
    
    <script>
        let cart = [];

        function addToCart(id, name, price) {
            const existingItem = cart.find(item => item.id === id);
            if (existingItem) {
                existingItem.quantity++;
            } else {
                cart.push({ id, name, price, quantity: 1 });
            }
            updateCart();
        }

        function increaseQuantity(id) {
            const item = cart.find(i => i.id === id);
            if (item) item.quantity++;
            updateCart();
        }

        function decreaseQuantity(id) {
            const item = cart.find(i => i.id === id);
            if (item) {
                item.quantity--;
                if (item.quantity <= 0) {
                    cart = cart.filter(i => i.id !== id);
                }
            }
            updateCart();
        }

        function updateCart() {
            const cartItemsEl = document.getElementById('cart-items');
            const cartEmptyEl = document.getElementById('cart-empty');
            const cartTotalEl = document.getElementById('cart-total');
            const checkoutBtn = document.getElementById('checkout-btn');
            const cartBadge = document.getElementById('cart-badge');
            
            cartItemsEl.innerHTML = '';
            let total = 0;
            let totalItems = 0;

            if (cart.length === 0) {
                cartEmptyEl.style.display = 'block';
                cartTotalEl.style.display = 'none';
                checkoutBtn.disabled = true;
                cartBadge.style.display = 'none';
            } else {
                cartEmptyEl.style.display = 'none';
                cartTotalEl.style.display = 'block';
                checkoutBtn.disabled = false;
                cartBadge.style.display = 'flex';

                cart.forEach(item => {
                    const li = document.createElement('li');
                    li.className = 'cart-item';
                    li.innerHTML = `
                        <span class="item-name">${item.name}</span>
                        <div class="quantity-control">
                            <button onclick="decreaseQuantity(${item.id})">-</button>
                            <span>${item.quantity}</span>
                            <button onclick="increaseQuantity(${item.id})">+</button>
                        </div>
                        <span class="item-price">Rp ${formatRupiah(item.price * item.quantity)}</span>
                    `;
                    cartItemsEl.appendChild(li);
                    total += item.price * item.quantity;
                    totalItems += item.quantity;
                });
            }
            document.getElementById('total-price').innerText = `Rp ${formatRupiah(total)}`;
            cartBadge.textContent = totalItems;
        }
        
        function formatRupiah(number) {
            return new Intl.NumberFormat('id-ID').format(number);
        }

        document.getElementById('checkout-btn').addEventListener('click', function() {
            const customerName = document.getElementById('customer_name').value.trim();
            if (!customerName) {
                alert('Harap masukkan nama Anda sebelum memesan.');
                document.getElementById('customer_name').focus();
                return;
            }

            const checkoutButton = this;
            checkoutButton.disabled = true;
            checkoutButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
            
            fetch("{{ route('order.place') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ 
                    cart: cart,
                    customer_name: customerName
                })
            })
            .then(response => {
                if (!response.ok) {
                    return response.json().then(err => { throw err; });
                }
                return response.json();
            })
            .then(data => {
                if(data.struk_url) {
                    // LANGSUNG ARAHKAN KE HALAMAN STRUK
                    window.location.href = data.struk_url;
                } else {
                    throw new Error(data.message || 'Respon tidak valid dari server.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert(error.message || 'Tidak dapat terhubung ke server. Silakan coba lagi.');
                // Aktifkan kembali tombol jika terjadi error
                checkoutButton.disabled = false;
                checkoutButton.innerHTML = 'Pesan Sekarang';
            });
        });

        // Modal Controls
        const cartModal = document.getElementById('cartModal');
        
        function openCartModal() { cartModal.style.display = 'block'; }
        function closeCartModal() { cartModal.style.display = 'none'; }

        window.onclick = function(event) {
            if (event.target == cartModal) {
                closeCartModal();
            }
        }
    </script>
</body>
</html>

