@extends('layouts.app')
@section('title', 'Sistem Kasir')

@section('content')
<div x-data="posSystem({{ $products->toJson() }})" class="relative flex flex-col md:flex-row gap-6 h-[calc(100vh-8rem)]">
    
    <div class="w-full md:w-3/5 bg-white rounded-lg shadow flex flex-col h-full">
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
            <h2 class="text-lg font-semibold text-gray-800">Katalog Produk</h2>
            <input type="text" x-model="search" placeholder="Cari barang (Nama atau SKU)..." class="mt-2 w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
        </div>
        
        <div class="p-6 flex-1 overflow-y-auto grid grid-cols-2 lg:grid-cols-3 gap-4 content-start">
            <template x-for="product in filteredProducts" :key="product.id">
                <div @click="addToCart(product)" 
                     class="border border-gray-200 rounded-lg p-4 cursor-pointer hover:shadow-md hover:border-blue-500 transition flex flex-col items-center text-center bg-gray-50 group">
                    <template x-if="product.image_url">
                        <img :src="product.image_url" :alt="product.name" class="w-16 h-16 object-cover rounded-full mb-3 border border-gray-200 shadow-sm">
                    </template>
                    <script>console.log(product.image_url)</script>

                    <template x-if="!product.image_url">
                        <div class="w-16 h-16 bg-gray-200 rounded-full mb-3 flex items-center justify-center text-gray-500 group-hover:bg-blue-100 group-hover:text-blue-600 transition">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                        </div>
                    </template>
                    <h3 class="text-sm font-bold text-gray-800" x-text="product.name"></h3>
                    <p class="text-xs text-gray-500 mt-1" x-text="product.sku"></p>
                    <p class="text-blue-600 font-semibold mt-2" x-text="formatRupiah(product.price)"></p>
                    <p class="text-xs mt-1" :class="product.stock < 10 ? 'text-red-500' : 'text-green-500'" x-text="'Stok: ' + product.stock"></p>
                </div>
            </template>
        </div>
    </div>

    <div class="w-full md:w-2/5 bg-white rounded-lg shadow flex flex-col h-full relative">
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
            <h2 class="text-lg font-semibold text-gray-800">Daftar Belanja (Cart)</h2>
        </div>
        
        <div class="flex-1 overflow-y-auto p-4 space-y-3">
            <template x-if="cart.length === 0">
                <div class="text-center text-gray-400 mt-10">Belum ada barang di keranjang.</div>
            </template>
            <template x-for="(item, index) in cart" :key="item.id">
                <div class="flex justify-between items-center border-b border-gray-100 pb-3 mb-2">
        
        <div class="flex-1">
            <h4 class="text-sm font-bold text-gray-800" x-text="item.name"></h4>
            <div class="text-xs text-gray-500 mt-1 mb-2" x-text="formatRupiah(item.price)"></div>
            
            <div class="flex items-center space-x-2 bg-gray-50 border border-gray-200 w-fit px-1 py-1 rounded-lg">
                <button @click="if(item.qty > 1) item.qty--; else removeFromCart(index)" 
                        class="w-6 h-6 flex items-center justify-center bg-white rounded shadow-sm text-gray-600 hover:text-red-600 hover:bg-red-50 font-bold transition">
                    -
                </button>
                
                <span class="font-bold text-gray-800 w-6 text-center text-sm" x-text="item.qty"></span>
                
                <button @click="if(item.qty < item.stock) item.qty++; else alert('Stok maksimal tercapai!')" 
                        class="w-6 h-6 flex items-center justify-center bg-white rounded shadow-sm text-gray-600 hover:text-green-600 hover:bg-green-50 font-bold transition">
                    +
                </button>
            </div>
        </div>

        <div class="flex flex-col items-end justify-between h-full min-h-[60px]">
            <span class="text-sm font-bold text-blue-600" x-text="formatRupiah(item.price * item.qty)"></span>
            
            <button @click="removeFromCart(index)" class="text-xs text-red-400 hover:text-red-600 font-medium flex items-center gap-1">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                Hapus
            </button>
        </div>
        
    </div>
            </template>
        </div>

        <div class="p-6 border-t border-gray-200 bg-gray-50">
            <div class="flex justify-between mb-4">
                <span class="text-gray-600 font-medium">Total Belanja</span>
                <span class="text-xl font-bold text-blue-600" x-text="formatRupiah(totalAmount)"></span>
            </div>
            
            <div class="flex gap-2">
                <button @click="processCheckout('pending')" :disabled="cart.length === 0 || isProcessing" 
                        class="w-1/3 py-3 rounded-lg bg-yellow-500 text-white font-bold hover:bg-yellow-600 transition disabled:bg-gray-300 disabled:cursor-not-allowed text-sm">
                    Tahan
                </button>
                
                <button @click="showPaymentModal = true" :disabled="cart.length === 0" 
                        class="w-2/3 py-3 rounded-lg bg-blue-600 text-white font-bold text-lg hover:bg-blue-700 transition disabled:bg-gray-300 disabled:cursor-not-allowed">
                    Bayar
                </button>
            </div>
        </div>
    </div>

    <div x-show="showPaymentModal" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-60 backdrop-blur-sm">
        <div @click.away="showPaymentModal = false" class="bg-white rounded-xl shadow-2xl w-full max-w-md p-6 transform transition-all">
            <h3 class="text-2xl font-bold text-gray-800 mb-4 border-b pb-2">Proses Pembayaran</h3>
            
            <div class="mb-4">
                <span class="text-gray-500 text-sm font-medium">Total Tagihan</span>
                <p class="text-3xl font-bold text-blue-600 mt-1" x-text="formatRupiah(totalAmount)"></p>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Metode Pembayaran</label>
                <select x-model="paymentMethod" class="w-full border-2 border-gray-300 rounded-lg px-4 py-2 focus:border-blue-500 focus:outline-none font-medium">
                    <option value="Tunai">Tunai</option>
                    <option value="Debit">Kartu Debit</option>
                    <option value="QRIS">QRIS</option>
                </select>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Uang Dibayar (Rp)</label>
                <input type="number" x-model.number="tenderedAmount" min="0" class="w-full border-2 border-gray-300 rounded-lg px-4 py-3 text-2xl font-bold text-right focus:border-blue-500 focus:outline-none" placeholder="0">
            </div>

            <div class="mb-8 flex justify-between items-center bg-gray-50 p-4 rounded-lg border">
                <span class="text-gray-600 font-medium">Kembalian</span>
                <span class="text-2xl font-bold" :class="changeAmount >= 0 ? 'text-green-600' : 'text-red-500'" x-text="formatRupiah(changeAmount)"></span>
            </div>

            <div class="flex gap-3">
                <button @click="showPaymentModal = false" class="w-1/3 py-3 rounded-lg bg-gray-200 text-gray-800 font-bold hover:bg-gray-300 transition">Batal</button>
                <button @click="processCheckout('success')" :disabled="changeAmount < 0 || isProcessing" 
                        class="w-2/3 py-3 rounded-lg text-white font-bold transition disabled:bg-gray-400 disabled:cursor-not-allowed flex justify-center items-center"
                        :class="isProcessing ? 'bg-gray-400' : 'bg-green-600 hover:bg-green-700'">
                    <span x-show="!isProcessing">Konfirmasi & Cetak</span>
                    <span x-show="isProcessing">Memproses...</span>
                </button>
            </div>
        </div>
    </div>

</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('posSystem', (productsData) => ({
        products: productsData,
        cart: [],
        search: '',
        paymentMethod: 'Tunai',
        tenderedAmount: '',
        isProcessing: false,
        showPaymentModal: false,

        get filteredProducts() {
            if (this.search === '') return this.products;
            return this.products.filter(p => p.name.toLowerCase().includes(this.search.toLowerCase()) || p.sku.toLowerCase().includes(this.search.toLowerCase()));
        },

        get totalAmount() {
            return this.cart.reduce((total, item) => total + (item.price * item.qty), 0);
        },

        get changeAmount() {
            let tendered = parseFloat(this.tenderedAmount) || 0;
            return tendered - this.totalAmount;
        },

        formatRupiah(number) {
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number);
        },

        addToCart(product) {
            // Cari apakah produk sudah ada di keranjang
            let cartItemIndex = this.cart.findIndex(i => i.id === product.id);
            let currentCartQty = cartItemIndex !== -1 ? this.cart[cartItemIndex].qty : 0;
            
            // Validasi Stok: Cegah penambahan jika stok habis
            if (currentCartQty + 1 > product.stock) {
                // Untuk error stok, alert() masih bisa ditoleransi, atau gunakan toast notification jika punya
                alert(`Maaf, stok ${product.name} tidak mencukupi! (Sisa: ${product.stock})`);
                return;
            }
            
            if (cartItemIndex !== -1) {
                // Jika barang sudah ada di keranjang, langsung tambah 1
                this.cart[cartItemIndex].qty += 1;
            } else {
                // Jika belum ada, masukkan sebagai item baru dengan qty 1
                // Catatan: Saya menambahkan 'stock' ke dalam array agar bisa divalidasi nanti
                this.cart.push({ id: product.id, name: product.name, price: product.price, qty: 1, stock: product.stock });
            }
        },

        removeFromCart(index) {
            this.cart.splice(index, 1);
        },

        async processCheckout(status) {
            if (this.cart.length === 0) return;
            // Cegah checkout sukses jika kembalian minus
            if (status === 'success' && this.changeAmount < 0) {
                alert("Uang yang dibayarkan kurang!");
                return;
            }
            
            this.isProcessing = true;

            try {
                const response = await fetch('{{ route('pos.checkout') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        cart: this.cart.map(item => ({ id: item.id, qty: item.qty })),
                        status: status,
                        payment_method: status === 'success' ? this.paymentMethod : null,
                        tendered_amount: status === 'success' ? parseFloat(this.tenderedAmount) : null
                    })
                });

                const result = await response.json();

                if (response.ok && result.success) {
                    // Redirect langsung ke halaman struk
                    window.location.href = result.redirect_url;
                } else {
                    alert('Gagal: ' + (result.message || 'Terjadi kesalahan sistem.'));
                    this.isProcessing = false;
                }
            } catch (error) {
                alert('Gagal terhubung ke server. Periksa koneksi Anda.');
                this.isProcessing = false;
            }
        }
    }));
});
</script>
@endsection