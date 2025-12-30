

<?php $__env->startSection('title', 'Kasir / POS - Toko Amira'); ?>

<?php $__env->startSection('content'); ?>
<div class="h-screen flex">
    <!-- Product Selection Area -->
    <div class="flex-1 p-8 overflow-auto">
        <div class="mb-6">
            <h1 class="text-2xl font-semibold text-gray-900 mb-4">Kasir / POS</h1>
            
            <!-- Search -->
            <div class="relative">
                <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400"></i>
                <input
                    type="text"
                    id="searchInput"
                    placeholder="Cari produk..."
                    class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500"
                    oninput="filterProducts()"
                >
            </div>
        </div>

        <!-- Product Grid -->
        <div id="productGrid" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
            <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <button
                onclick="addToCart('<?php echo e($product->sku); ?>', '<?php echo e($product->name); ?>', <?php echo e($product->price); ?>, <?php echo e($product->stock); ?>)"
                class="product-card bg-white border border-gray-200 rounded-lg p-4 hover:shadow-lg transition-shadow text-left"
                data-name="<?php echo e(strtolower($product->name)); ?>"
            >
                <div class="w-full h-32 bg-gray-100 rounded-lg mb-3 flex items-center justify-center overflow-hidden">
                    <?php if($product->image): ?>
                    <img src="<?php echo e($product->image); ?>" alt="<?php echo e($product->name); ?>" class="w-full h-full object-cover rounded-lg">
                    <?php else: ?>
                    <i data-lucide="package" class="w-12 h-12 text-gray-300"></i>
                    <?php endif; ?>
                </div>
                <p class="text-sm font-medium text-gray-900 mb-1"><?php echo e($product->name); ?></p>
                <p class="text-emerald-600 font-semibold mb-2">Rp <?php echo e(number_format($product->price, 0, ',', '.')); ?></p>
                <p class="text-xs text-gray-500">Stok: <?php echo e($product->stock); ?></p>
            </button>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>

    <!-- Cart Area -->
    <div class="w-96 bg-white border-l border-gray-200 flex flex-col">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">Keranjang</h2>
        </div>

        <!-- Cart Items -->
        <div id="cartItems" class="flex-1 overflow-auto p-6">
            <div id="emptyCart" class="flex flex-col items-center justify-center h-full text-gray-400">
                <i data-lucide="shopping-cart" class="w-16 h-16 mb-4"></i>
                <p>Keranjang kosong</p>
            </div>
            <div id="cartList" class="space-y-4 hidden"></div>
        </div>

        <!-- Total & Checkout -->
        <div id="checkoutSection" class="p-6 border-t border-gray-200 hidden">
            <div class="space-y-2 mb-4">
                <div class="flex justify-between text-gray-600">
                    <span>Subtotal</span>
                    <span id="subtotalDisplay">Rp 0</span>
                </div>
                <div class="flex justify-between text-gray-600">
                    <span>PPN (11%)</span>
                    <span id="taxDisplay">Rp 0</span>
                </div>
                <div class="flex justify-between text-lg font-semibold pt-2 border-t border-gray-200">
                    <span>Total</span>
                    <span id="totalDisplay" class="text-emerald-600">Rp 0</span>
                </div>
            </div>
            <button
                onclick="handleCheckout()"
                class="w-full py-3 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 flex items-center justify-center gap-2 font-medium"
            >
                <i data-lucide="credit-card" class="w-5 h-5"></i>
                Bayar Sekarang
            </button>
        </div>
    </div>
</div>

<!-- Checkout Modal -->
<div id="checkoutModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
    <div class="bg-white rounded-xl p-6 w-96 max-w-full mx-4">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Konfirmasi Pembayaran</h3>
        <div class="space-y-3 mb-6">
            <div class="flex justify-between">
                <span class="text-gray-600">Total Tagihan:</span>
                <span id="modalTotal" class="font-semibold text-emerald-600">Rp 0</span>
            </div>
            <div>
                <label class="block text-sm text-gray-600 mb-2">Jumlah Bayar</label>
                <input
                    type="number"
                    id="paymentAmount"
                    class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500"
                    placeholder="Masukkan jumlah bayar"
                    oninput="calculateChange()"
                >
            </div>
            <div class="flex justify-between pt-2 border-t border-gray-200">
                <span class="text-gray-600">Kembalian:</span>
                <span id="changeDisplay" class="font-semibold text-gray-900">Rp 0</span>
            </div>
        </div>
        <div class="flex gap-3">
            <button
                onclick="closeCheckoutModal()"
                class="flex-1 py-2 border border-gray-200 text-gray-700 rounded-lg hover:bg-gray-50"
            >
                Batal
            </button>
            <button
                onclick="completeTransaction()"
                class="flex-1 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700"
            >
                Konfirmasi
            </button>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    lucide.createIcons();

    // Cart state
    let cart = [];

    // Format currency
    function formatRupiah(amount) {
        return 'Rp ' + amount.toLocaleString('id-ID');
    }

    // Filter products
    function filterProducts() {
        const query = document.getElementById('searchInput').value.toLowerCase();
        const products = document.querySelectorAll('.product-card');
        
        products.forEach(product => {
            const name = product.dataset.name;
            if (name.includes(query)) {
                product.classList.remove('hidden');
            } else {
                product.classList.add('hidden');
            }
        });
    }

    // Add to cart
    function addToCart(id, name, price, stock) {
        const existingItem = cart.find(item => item.id === id);
        
        if (existingItem) {
            if (existingItem.quantity < stock) {
                existingItem.quantity += 1;
            }
        } else {
            cart.push({ id, name, price, stock, quantity: 1 });
        }
        
        updateCartDisplay();
    }

    // Update quantity
    function updateQuantity(id, change) {
        const item = cart.find(i => i.id === id);
        if (item) {
            const newQuantity = item.quantity + change;
            if (newQuantity <= 0) {
                removeFromCart(id);
            } else if (newQuantity <= item.stock) {
                item.quantity = newQuantity;
                updateCartDisplay();
            }
        }
    }

    // Remove from cart
    function removeFromCart(id) {
        cart = cart.filter(item => item.id !== id);
        updateCartDisplay();
    }

    // Update cart display
    function updateCartDisplay() {
        const emptyCart = document.getElementById('emptyCart');
        const cartList = document.getElementById('cartList');
        const checkoutSection = document.getElementById('checkoutSection');
        
        if (cart.length === 0) {
            emptyCart.classList.remove('hidden');
            cartList.classList.add('hidden');
            checkoutSection.classList.add('hidden');
        } else {
            emptyCart.classList.add('hidden');
            cartList.classList.remove('hidden');
            checkoutSection.classList.remove('hidden');
            
            // Render cart items
            cartList.innerHTML = cart.map(item => `
                <div class="bg-gray-50 rounded-lg p-4">
                    <div class="flex justify-between items-start mb-3">
                        <p class="text-sm font-medium text-gray-900 flex-1">${item.name}</p>
                        <button onclick="removeFromCart('${item.id}')" class="text-red-500 hover:text-red-700 ml-2">
                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                        </button>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <button onclick="updateQuantity('${item.id}', -1)" class="w-8 h-8 rounded-lg bg-white border border-gray-200 flex items-center justify-center hover:bg-gray-50">
                                <i data-lucide="minus" class="w-4 h-4"></i>
                            </button>
                            <span class="w-8 text-center">${item.quantity}</span>
                            <button onclick="updateQuantity('${item.id}', 1)" class="w-8 h-8 rounded-lg bg-white border border-gray-200 flex items-center justify-center hover:bg-gray-50">
                                <i data-lucide="plus" class="w-4 h-4"></i>
                            </button>
                        </div>
                        <p class="text-emerald-600 font-semibold">${formatRupiah(item.price * item.quantity)}</p>
                    </div>
                </div>
            `).join('');
            
            // Re-initialize lucide icons
            lucide.createIcons();
            
            // Update totals
            const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
            const tax = subtotal * 0.11;
            const total = subtotal + tax;
            
            document.getElementById('subtotalDisplay').textContent = formatRupiah(subtotal);
            document.getElementById('taxDisplay').textContent = formatRupiah(Math.round(tax));
            document.getElementById('totalDisplay').textContent = formatRupiah(Math.round(total));
        }
    }

    // Handle checkout
    function handleCheckout() {
        const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
        const tax = subtotal * 0.11;
        const total = Math.round(subtotal + tax);
        
        document.getElementById('modalTotal').textContent = formatRupiah(total);
        document.getElementById('paymentAmount').value = '';
        document.getElementById('changeDisplay').textContent = 'Rp 0';
        document.getElementById('checkoutModal').classList.remove('hidden');
    }

    // Calculate change
    function calculateChange() {
        const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
        const tax = subtotal * 0.11;
        const total = Math.round(subtotal + tax);
        const payment = parseInt(document.getElementById('paymentAmount').value) || 0;
        const change = payment - total;
        
        document.getElementById('changeDisplay').textContent = formatRupiah(Math.max(0, change));
    }

    // Close checkout modal
    function closeCheckoutModal() {
        document.getElementById('checkoutModal').classList.add('hidden');
    }

    // Complete transaction
    function completeTransaction() {
        const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
        const tax = subtotal * 0.11;
        const total = Math.round(subtotal + tax);
        const payment = parseInt(document.getElementById('paymentAmount').value) || 0;
        
        if (payment < total) {
            alert('Jumlah bayar kurang dari total tagihan!');
            return;
        }
        
        alert('Transaksi berhasil!');
        cart = [];
        updateCartDisplay();
        closeCheckoutModal();
    }
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Pongo\Downloads\toko-amira-laravel\resources\views/pos.blade.php ENDPATH**/ ?>