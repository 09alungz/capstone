

<?php $__env->startSection('title', 'Inventory - Toko Amira'); ?>

<?php $__env->startSection('content'); ?>
<div class="p-8">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h1 class="text-2xl font-semibold text-gray-900 mb-2">Manajemen Inventory</h1>
                <p class="text-gray-600">Kelola dan pantau stok barang di toko</p>
            </div>
            <button class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 flex items-center gap-2">
                <i data-lucide="plus" class="w-5 h-5"></i>
                Tambah Stok
            </button>
        </div>

        <?php
        $inventory = [
            ['id' => '1', 'name' => 'Panci Aluminium 24cm', 'sku' => 'PA-24-001', 'category' => 'Masak', 'stock' => 15, 'minStock' => 10, 'unit' => 'pcs', 'lastRestock' => '2024-12-15', 'status' => 'good'],
            ['id' => '2', 'name' => 'Gelas Kaca Set 6pcs', 'sku' => 'GK-06-002', 'category' => 'Minum', 'stock' => 5, 'minStock' => 15, 'unit' => 'set', 'lastRestock' => '2024-12-10', 'status' => 'critical'],
            ['id' => '3', 'name' => 'Piring Keramik Set 4pcs', 'sku' => 'PK-04-003', 'category' => 'Makan', 'stock' => 20, 'minStock' => 15, 'unit' => 'set', 'lastRestock' => '2024-12-18', 'status' => 'good'],
            ['id' => '4', 'name' => 'Wajan Teflon 28cm', 'sku' => 'WT-28-004', 'category' => 'Masak', 'stock' => 4, 'minStock' => 10, 'unit' => 'pcs', 'lastRestock' => '2024-12-05', 'status' => 'critical'],
            ['id' => '5', 'name' => 'Talenan Kayu Besar', 'sku' => 'TK-L-005', 'category' => 'Masak', 'stock' => 30, 'minStock' => 20, 'unit' => 'pcs', 'lastRestock' => '2024-12-17', 'status' => 'good'],
            ['id' => '6', 'name' => 'Kompor Gas 2 Tungku', 'sku' => 'KG-02-006', 'category' => 'Masak', 'stock' => 1, 'minStock' => 5, 'unit' => 'pcs', 'lastRestock' => '2024-11-28', 'status' => 'critical'],
            ['id' => '7', 'name' => 'Termos Air 2L', 'sku' => 'TA-2L-007', 'category' => 'Minum', 'stock' => 18, 'minStock' => 12, 'unit' => 'pcs', 'lastRestock' => '2024-12-16', 'status' => 'good'],
            ['id' => '8', 'name' => 'Pisau Dapur Set 3pcs', 'sku' => 'PD-03-008', 'category' => 'Masak', 'stock' => 8, 'minStock' => 10, 'unit' => 'set', 'lastRestock' => '2024-12-12', 'status' => 'low'],
        ];
        $categories = array_unique(array_column($inventory, 'category'));
        ?>

        <!-- Stats -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="bg-white rounded-lg p-4 border border-gray-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600 mb-1">Total Produk</p>
                        <p class="text-2xl font-semibold text-gray-900"><?php echo e(count($inventory)); ?></p>
                    </div>
                    <div class="w-12 h-12 rounded-lg bg-blue-50 flex items-center justify-center">
                        <i data-lucide="trending-up" class="w-6 h-6 text-blue-600"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-lg p-4 border border-gray-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600 mb-1">Stok Rendah</p>
                        <p class="text-2xl font-semibold text-gray-900"><?php echo e(count(array_filter($inventory, fn($i) => $i['status'] === 'low'))); ?></p>
                    </div>
                    <div class="w-12 h-12 rounded-lg bg-yellow-50 flex items-center justify-center">
                        <i data-lucide="trending-down" class="w-6 h-6 text-yellow-600"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-lg p-4 border border-gray-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600 mb-1">Stok Kritis</p>
                        <p class="text-2xl font-semibold text-gray-900"><?php echo e(count(array_filter($inventory, fn($i) => $i['status'] === 'critical'))); ?></p>
                    </div>
                    <div class="w-12 h-12 rounded-lg bg-red-50 flex items-center justify-center">
                        <i data-lucide="trending-down" class="w-6 h-6 text-red-600"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Search & Filter -->
        <div class="flex gap-4">
            <div class="flex-1 relative">
                <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400"></i>
                <input
                    type="text"
                    id="searchInput"
                    placeholder="Cari produk atau SKU..."
                    class="w-full pl-10 pr-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500"
                    oninput="filterInventory()"
                >
            </div>
            <div class="relative">
                <select
                    id="categoryFilter"
                    class="appearance-none pl-4 pr-10 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white"
                    onchange="filterInventory()"
                >
                    <option value="all">Semua Kategori</option>
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($category); ?>"><?php echo e($category); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <i data-lucide="filter" class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none"></i>
            </div>
            <button class="px-4 py-2 border border-gray-200 text-gray-700 rounded-lg hover:bg-gray-50 flex items-center gap-2">
                <i data-lucide="download" class="w-5 h-5"></i>
                Export
            </button>
        </div>
    </div>

    <!-- Inventory Table -->
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produk</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">SKU</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stok</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Min. Stok</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Restock Terakhir</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody id="inventoryTable" class="divide-y divide-gray-200">
                    <?php $__currentLoopData = $inventory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="inventory-row hover:bg-gray-50" 
                        data-name="<?php echo e(strtolower($item['name'])); ?>" 
                        data-sku="<?php echo e(strtolower($item['sku'])); ?>"
                        data-category="<?php echo e($item['category']); ?>">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <p class="text-sm font-medium text-gray-900"><?php echo e($item['name']); ?></p>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo e($item['sku']); ?></td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo e($item['category']); ?></td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo e($item['stock']); ?> <?php echo e($item['unit']); ?></td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo e($item['minStock']); ?></td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo e(\Carbon\Carbon::parse($item['lastRestock'])->format('d M Y')); ?></td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <?php
                            $statusClasses = [
                                'good' => 'bg-emerald-50 text-emerald-600',
                                'low' => 'bg-yellow-50 text-yellow-600',
                                'critical' => 'bg-red-50 text-red-600',
                            ];
                            $statusLabels = [
                                'good' => 'Baik',
                                'low' => 'Rendah',
                                'critical' => 'Kritis',
                            ];
                            ?>
                            <span class="px-3 py-1 rounded-full text-xs font-medium <?php echo e($statusClasses[$item['status']]); ?>">
                                <?php echo e($statusLabels[$item['status']]); ?>

                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <button class="text-gray-400 hover:text-emerald-600">
                                <i data-lucide="edit-2" class="w-4 h-4"></i>
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    lucide.createIcons();

    function filterInventory() {
        const query = document.getElementById('searchInput').value.toLowerCase();
        const category = document.getElementById('categoryFilter').value;
        const rows = document.querySelectorAll('.inventory-row');
        
        rows.forEach(row => {
            const name = row.dataset.name;
            const sku = row.dataset.sku;
            const rowCategory = row.dataset.category;
            
            const matchesSearch = name.includes(query) || sku.includes(query);
            const matchesCategory = category === 'all' || rowCategory === category;
            
            if (matchesSearch && matchesCategory) {
                row.classList.remove('hidden');
            } else {
                row.classList.add('hidden');
            }
        });
    }
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Pongo\Downloads\toko-amira-laravel\resources\views/inventory.blade.php ENDPATH**/ ?>