

<?php $__env->startSection('title', 'Produk - Toko Amira'); ?>

<?php $__env->startSection('content'); ?>
<div class="p-8">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h1 class="text-2xl font-semibold text-gray-900 mb-2">Katalog Produk</h1>
                <p class="text-gray-600">Kelola informasi produk dan harga</p>
            </div>
            <button
                onclick="openAddModal()"
                class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 flex items-center gap-2"
            >
                <i data-lucide="plus" class="w-5 h-5"></i>
                Tambah Produk
            </button>
        </div>

        <!-- Search & View Toggle -->
        <div class="flex gap-4">
            <div class="flex-1 relative">
                <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400"></i>
                <input
                    type="text"
                    id="searchInput"
                    placeholder="Cari produk atau SKU..."
                    class="w-full pl-10 pr-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500"
                    oninput="filterProducts()"
                >
            </div>
            <div class="flex gap-2 bg-gray-100 p-1 rounded-lg">
                <button
                    id="gridViewBtn"
                    onclick="setViewMode('grid')"
                    class="p-2 rounded bg-white shadow"
                >
                    <i data-lucide="grid-3x3" class="w-5 h-5"></i>
                </button>
                <button
                    id="listViewBtn"
                    onclick="setViewMode('list')"
                    class="p-2 rounded text-gray-500"
                >
                    <i data-lucide="list" class="w-5 h-5"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Grid View -->
    <div id="gridView" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="product-card bg-white border border-gray-200 rounded-xl overflow-hidden hover:shadow-lg transition-shadow"
             data-name="<?php echo e(strtolower($product->name)); ?>"
             data-sku="<?php echo e(strtolower($product->sku)); ?>">
            <div class="w-full h-48 bg-gray-100 flex items-center justify-center overflow-hidden">
                <?php if($product->image): ?>
                <img src="<?php echo e($product->image); ?>" alt="<?php echo e($product->name); ?>" class="w-full h-full object-cover">
                <?php else: ?>
                <div class="text-gray-300 text-center">
                    <p class="text-sm">Foto Produk</p>
                </div>
                <?php endif; ?>
            </div>
            <div class="p-4">
                <p class="text-sm text-gray-500 mb-1"><?php echo e($product->sku); ?></p>
                <p class="font-medium text-gray-900 mb-2"><?php echo e($product->name); ?></p>
                <div class="flex items-center justify-between mb-3">
                    <p class="text-emerald-600 font-semibold">Rp <?php echo e(number_format($product->price, 0, ',', '.')); ?></p>
                    <span class="px-2 py-1 bg-emerald-50 text-emerald-600 rounded text-xs font-medium">
                        Margin <?php echo e($product->margin); ?>%
                    </span>
                </div>
                <div class="flex items-center justify-between text-sm text-gray-600 mb-4">
                    <span>Stok: <?php echo e($product->stock); ?></span>
                    <span><?php echo e($product->category); ?></span>
                </div>
                <div class="flex gap-2">
                    <button class="flex-1 px-3 py-2 border border-gray-200 text-gray-700 rounded-lg hover:bg-gray-50 flex items-center justify-center gap-1">
                        <i data-lucide="edit-2" class="w-4 h-4"></i>
                        Edit
                    </button>
                    <button class="px-3 py-2 border border-red-200 text-red-600 rounded-lg hover:bg-red-50">
                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                    </button>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <!-- List View -->
    <div id="listView" class="hidden bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produk</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">SKU</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Harga Jual</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Harga Modal</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Margin</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stok</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="product-row hover:bg-gray-50" 
                        data-name="<?php echo e(strtolower($product->name)); ?>"
                        data-sku="<?php echo e(strtolower($product->sku)); ?>">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center gap-3">
                                <?php if($product->image): ?>
                                <img src="<?php echo e($product->image); ?>" alt="<?php echo e($product->name); ?>" class="w-10 h-10 rounded object-cover">
                                <?php else: ?>
                                <div class="w-10 h-10 bg-gray-100 rounded flex items-center justify-center">
                                    <i data-lucide="image" class="w-5 h-5 text-gray-300"></i>
                                </div>
                                <?php endif; ?>
                                <p class="text-sm font-medium text-gray-900"><?php echo e($product->name); ?></p>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo e($product->sku); ?></td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo e($product->category); ?></td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-emerald-600 font-medium">Rp <?php echo e(number_format($product->price, 0, ',', '.')); ?></td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Rp <?php echo e(number_format($product->cost, 0, ',', '.')); ?></td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 bg-emerald-50 text-emerald-600 rounded text-xs font-medium"><?php echo e($product->margin); ?>%</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo e($product->stock); ?></td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex gap-2">
                                <button class="text-gray-400 hover:text-emerald-600">
                                    <i data-lucide="edit-2" class="w-4 h-4"></i>
                                </button>
                                <button class="text-gray-400 hover:text-red-600">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Product Modal -->
<div id="addModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
    <div class="bg-white rounded-xl p-6 w-[500px] max-w-full mx-4 max-h-[90vh] overflow-y-auto">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Tambah Produk Baru</h3>
        <form class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Produk</label>
                <input type="text" class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500" placeholder="Masukkan nama produk">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">SKU</label>
                    <input type="text" class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500" placeholder="SKU produk">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                    <select class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        <option value="">Pilih Kategori</option>
                        <option value="Masak">Masak</option>
                        <option value="Makan">Makan</option>
                        <option value="Minum">Minum</option>
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Harga Modal</label>
                    <input type="number" class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500" placeholder="Rp 0">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Harga Jual</label>
                    <input type="number" class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500" placeholder="Rp 0">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Stok Awal</label>
                <input type="number" class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500" placeholder="0">
            </div>
        </form>
        <div class="flex gap-3 mt-6">
            <button
                onclick="closeAddModal()"
                class="flex-1 py-2 border border-gray-200 text-gray-700 rounded-lg hover:bg-gray-50"
            >
                Batal
            </button>
            <button
                class="flex-1 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700"
            >
                Simpan
            </button>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    lucide.createIcons();

    let viewMode = 'grid';

    function setViewMode(mode) {
        viewMode = mode;
        const gridView = document.getElementById('gridView');
        const listView = document.getElementById('listView');
        const gridBtn = document.getElementById('gridViewBtn');
        const listBtn = document.getElementById('listViewBtn');

        if (mode === 'grid') {
            gridView.classList.remove('hidden');
            listView.classList.add('hidden');
            gridBtn.classList.add('bg-white', 'shadow');
            gridBtn.classList.remove('text-gray-500');
            listBtn.classList.remove('bg-white', 'shadow');
            listBtn.classList.add('text-gray-500');
        } else {
            gridView.classList.add('hidden');
            listView.classList.remove('hidden');
            listBtn.classList.add('bg-white', 'shadow');
            listBtn.classList.remove('text-gray-500');
            gridBtn.classList.remove('bg-white', 'shadow');
            gridBtn.classList.add('text-gray-500');
        }
    }

    function filterProducts() {
        const query = document.getElementById('searchInput').value.toLowerCase();
        
        // Filter grid view
        const cards = document.querySelectorAll('.product-card');
        cards.forEach(card => {
            const name = card.dataset.name;
            const sku = card.dataset.sku;
            if (name.includes(query) || sku.includes(query)) {
                card.classList.remove('hidden');
            } else {
                card.classList.add('hidden');
            }
        });

        // Filter list view
        const rows = document.querySelectorAll('.product-row');
        rows.forEach(row => {
            const name = row.dataset.name;
            const sku = row.dataset.sku;
            if (name.includes(query) || sku.includes(query)) {
                row.classList.remove('hidden');
            } else {
                row.classList.add('hidden');
            }
        });
    }

    function openAddModal() {
        document.getElementById('addModal').classList.remove('hidden');
    }

    function closeAddModal() {
        document.getElementById('addModal').classList.add('hidden');
    }
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Pongo\Downloads\toko-amira-laravel\resources\views/products.blade.php ENDPATH**/ ?>