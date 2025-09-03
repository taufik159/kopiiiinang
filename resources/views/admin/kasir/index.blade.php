@extends('layouts.admin')

@section('title', 'Halaman Kasir')

@section('content')
<style>
    /* Menggunakan variabel warna dari SB Admin 2 untuk konsistensi */
    :root {
        --primary-color: #4e73df;
        --secondary-color: #858796;
        --success-color: #1cc88a;
        --info-color: #36b9cc;
        --warning-color: #f6c23e;
        --danger-color: #e74a3b;
        --light-color: #f8f9fc;
        --dark-color: #5a5c69;
    }

    .kasir-container {
        display: flex;
        gap: 20px;
        flex-direction: column;
    }

    @media (min-width: 992px) {
        .kasir-container {
            flex-direction: row;
        }
    }

    #menu-container {
        flex: 3;
    }

    #cart-container {
        flex: 2;
        position: sticky;
        top: 20px;
        height: fit-content;
    }

    .menu-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 15px;
    }

    @media (min-width: 1200px) {
        .menu-grid {
            grid-template-columns: repeat(5, 1fr);
        }
    }

    .menu-item {
        background: #fff;
        border-radius: 0.75rem;
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        overflow: hidden;
        cursor: pointer;
        transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
        display: flex;
        flex-direction: column;
        border: 1px solid #e3e6f0;
    }

    .menu-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 0.5rem 1.75rem 0 rgba(58, 59, 69, 0.2);
    }

    .menu-item img {
        width: 100%;
        height: 120px;
        object-fit: cover;
    }

    .menu-item-content {
        padding: 1rem;
        text-align: center;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .menu-item h5 {
        margin: 0 0 5px 0;
        font-size: 0.9rem;
        font-weight: 700;
        color: var(--dark-color);
    }

    .menu-item .price {
        font-size: 0.9rem;
        font-weight: 700;
        color: var(--primary-color);
    }
    
    .cart-card {
        background-color: #fff;
        border-radius: 0.75rem;
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        border: 1px solid #e3e6f0;
    }

    .cart-header {
        padding: 1rem 1.5rem;
        border-bottom: 1px solid #e3e6f0;
    }
    
    .cart-header h4 {
        margin: 0;
        font-weight: 700;
        color: var(--primary-color);
    }

    .cart-body { padding: 1.5rem; }

    #cart-items {
        list-style: none; padding: 0; max-height: 250px; overflow-y: auto;
    }
    
    .cart-item {
        display: flex; justify-content: space-between; align-items: center;
        padding: 10px 0; font-size: 0.9rem; border-bottom: 1px solid #f0f1f3;
    }

    .cart-item:last-child { border-bottom: none; }

    .cart-item .item-name { flex-grow: 1; font-weight: 500; }
    .quantity-control { display: flex; align-items: center; margin: 0 10px; }
    
    .quantity-control button {
        background-color: #f1f3f5; border: none; width: 28px; height: 28px;
        border-radius: 50%; cursor: pointer; font-size: 1.2rem; font-weight: bold;
        display: flex; align-items: center; justify-content: center;
        color: var(--secondary-color);
    }

    .quantity-control span { padding: 0 10px; font-weight: 700; font-size: 1rem; }
    #cart-total {
        font-weight: 700; margin-top: 15px; text-align: right; font-size: 1.5rem;
        padding-top: 15px; border-top: 2px solid var(--primary-color); color: var(--primary-color);
    }

    /* CSS BARU UNTUK PEMBAYARAN */
    .payment-details {
        margin-top: 20px;
        border-top: 1px solid #e3e6f0;
        padding-top: 20px;
    }
    .payment-details .form-group {
        margin-bottom: 15px;
    }
    .payment-details label {
        font-weight: 600;
        color: var(--dark-color);
        margin-bottom: .5rem;
        display: block;
    }
    .payment-details .form-control {
        display: block;
        width: 100%;
        padding: .75rem 1rem;
        font-size: 1rem;
        font-weight: 400;
        line-height: 1.5;
        color: #6e707e;
        background-color: #fff;
        background-clip: padding-box;
        border: 1px solid #d1d3e2;
        border-radius: .35rem;
        transition: border-color .15s ease-in-out,box-shadow .15s ease-in-out;
    }
    .payment-details .form-control:focus {
        color: #6e707e;
        background-color: #fff;
        border-color: #bac8f3;
        outline: 0;
        box-shadow: 0 0 0 .2rem rgba(78,115,223,.25);
    }
    .change-display {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background-color: var(--light-color);
        padding: 1rem;
        border-radius: .35rem;
        margin-top: 1rem;
    }
    .change-display span {
        font-size: 1rem;
        font-weight: 600;
        color: var(--secondary-color);
    }
    .change-display strong {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--success-color);
    }
    /* AKHIR DARI CSS BARU */

    #checkout-btn {
        width: 100%;
        padding: 15px;
        background-color: var(--success-color);
        border-color: var(--success-color);
        color: white;
        border-radius: 8px;
        font-size: 1.1rem;
        font-weight: 700;
    }
</style>

<div class="kasir-container">
    <section id="menu-container">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Pilih Menu</h6>
            </div>
            <div class="card-body">
                <div class="menu-grid">
                    @forelse($menuItems as $item)
                    <div class="menu-item" onclick="addToCart({{ $item->id }}, '{{ $item->name }}', {{ $item->price }})">
                        <img src="{{ $item->image ? asset('storage/' . $item->image) : 'https://placehold.co/300x240/EFEFEF/AAAAAA?text=Kopi' }}" alt="{{ $item->name }}">
                        <div class="menu-item-content">
                            <h5>{{ $item->name }}</h5>
                            <span class="price">Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                        </div>
                    </div>
                    @empty
                    <p>Tidak ada menu yang tersedia.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </section>
    
    <aside id="cart-container">
        <div class="cart-card">
            <div class="cart-header">
                <h4><i class="fas fa-shopping-cart fa-sm"></i> Pesanan</h4>
            </div>
            <div class="cart-body">
                <ul id="cart-items"></ul>
                <div id="cart-empty" class="text-center text-muted">Keranjang masih kosong</div>
                <div id="cart-total" style="display: none;">
                    <span>Total:</span>
                    <span id="total-price">Rp 0</span>
                </div>

                <!-- FORM PEMBAYARAN BARU -->
                <div id="payment-section" style="display: none;">
                    <div class="form-group mt-3">
                        <label for="customer_name">Nama Pelanggan</label>
                        <input type="text" id="customer_name" class="form-control" placeholder="Nama Pelanggan...">
                    </div>
                    <div class="payment-details">
                        <div class="form-group">
                            <label for="amount_paid">Uang Dibayar</label>
                            <input type="text" id="amount_paid" class="form-control" placeholder="Rp 0">
                        </div>
                        <div class="change-display">
                            <span>Kembalian:</span>
                            <strong id="change_amount">Rp 0</strong>
                        </div>
                    </div>
                </div>
                <!-- AKHIR DARI FORM PEMBAYARAN -->

                <button id="checkout-btn" class="btn btn-success btn-lg btn-block mt-4" disabled>
                    <i class="fas fa-cash-register"></i> Buat Pesanan
                </button>
            </div>
        </div>
    </aside>
</div>

{{-- Script tetap sama, hanya beberapa penyesuaian --}}
<script>
    let cart = [];
    let total = 0; // Jadikan variabel total global di scope script ini

    function formatRupiah(number) {
        return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number);
    }

    // Fungsi baru untuk memformat input angka
    function formatNumberInput(input) {
        let value = input.value.replace(/[^,\d]/g, '').toString();
        let split = value.split(',');
        let sisa = split[0].length % 3;
        let rupiah = split[0].substr(0, sisa);
        let ribuan = split[0].substr(sisa).match(/\d{3}/gi);

        if (ribuan) {
            let separator = sisa ? '.' : '';
            rupiah += separator + ribuan.join('.');
        }

        rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
        input.value = rupiah;
        return parseInt(value.replace(/\./g, '')) || 0;
    }

    // Fungsi baru untuk menghitung kembalian
    function calculateChange() {
        const amountPaidEl = document.getElementById('amount_paid');
        const changeAmountEl = document.getElementById('change_amount');
        
        const paidAmount = formatNumberInput(amountPaidEl);
        const change = paidAmount - total;

        if (change >= 0) {
            changeAmountEl.textContent = formatRupiah(change);
        } else {
            changeAmountEl.textContent = formatRupiah(0);
        }
        validateCheckout();
    }
    
    document.getElementById('amount_paid').addEventListener('input', calculateChange);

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

    // Fungsi baru untuk validasi tombol checkout
    function validateCheckout() {
        const checkoutBtn = document.getElementById('checkout-btn');
        const customerName = document.getElementById('customer_name').value.trim();
        const paidAmountValue = document.getElementById('amount_paid').value.replace(/\./g, '');
        const paidAmount = parseInt(paidAmountValue) || 0;
        
        if (cart.length > 0 && customerName && paidAmount >= total) {
            checkoutBtn.disabled = false;
        } else {
            checkoutBtn.disabled = true;
        }
    }

    document.getElementById('customer_name').addEventListener('input', validateCheckout);


    function updateCart() {
        const cartItemsEl = document.getElementById('cart-items');
        const cartEmptyEl = document.getElementById('cart-empty');
        const cartTotalEl = document.getElementById('cart-total');
        const paymentSection = document.getElementById('payment-section');
        
        cartItemsEl.innerHTML = '';
        total = 0; // Reset total global

        if (cart.length === 0) {
            cartEmptyEl.style.display = 'block';
            cartTotalEl.style.display = 'none';
            paymentSection.style.display = 'none';
        } else {
            cartEmptyEl.style.display = 'none';
            cartTotalEl.style.display = 'block';
            paymentSection.style.display = 'block';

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
                `;
                cartItemsEl.appendChild(li);
                total += item.price * item.quantity;
            });
        }
        document.getElementById('total-price').innerText = formatRupiah(total);
        calculateChange(); // Panggil calculateChange setiap kali cart diupdate
    }

    document.getElementById('checkout-btn').addEventListener('click', function() {
        const customerName = document.getElementById('customer_name').value.trim();
        
        this.disabled = true;
        this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
        
        fetch("{{ route('admin.kasir.order') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ cart: cart, customer_name: customerName })
        })
        .then(response => {
            if (!response.ok) { throw new Error('Network response was not ok'); }
            return response.json();
        })
        .then(data => {
            if(data.order_number) {
                // Buka struk di tab baru
                window.open(data.struk_url, '_blank');
                // Reset halaman kasir
                cart = [];
                document.getElementById('customer_name').value = '';
                document.getElementById('amount_paid').value = '';
                updateCart();
            } else {
                alert(data.message || 'Terjadi kesalahan.');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Tidak dapat memproses pesanan. Silakan coba lagi.');
        })
        .finally(() => {
            this.disabled = false;
            this.innerHTML = '<i class="fas fa-cash-register"></i> Buat Pesanan';
        });
    });

    // Panggil updateCart sekali saat halaman dimuat
    updateCart();
</script>
@endsection

