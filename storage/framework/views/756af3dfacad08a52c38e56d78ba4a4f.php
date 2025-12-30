

<?php $__env->startSection('title', 'Dashboard - Toko Amira'); ?>

<?php $__env->startSection('content'); ?>
<div class="p-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-2xl font-semibold text-gray-900 mb-2">Dashboard</h1>
        <p class="text-gray-600">Selamat datang di sistem POS Toko Amira</p>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Penjualan Hari Ini -->
        <div class="bg-white rounded-xl p-6 border border-gray-200 hover:shadow-lg transition-shadow">
            <div class="flex items-start justify-between mb-4">
                <div class="w-12 h-12 rounded-lg bg-emerald-50 flex items-center justify-center">
                    <i data-lucide="dollar-sign" class="w-6 h-6 text-emerald-600"></i>
                </div>
                <div class="flex items-center gap-1">
                    <i data-lucide="trending-up" class="w-4 h-4 text-emerald-600"></i>
                    <span class="text-xs text-emerald-600">+12.5%</span>
                </div>
            </div>
            <p class="text-gray-600 text-sm mb-1">Penjualan Hari Ini</p>
            <p class="text-2xl font-semibold text-gray-900">Rp 2.450.000</p>
        </div>

        <!-- Transaksi Hari Ini -->
        <div class="bg-white rounded-xl p-6 border border-gray-200 hover:shadow-lg transition-shadow">
            <div class="flex items-start justify-between mb-4">
                <div class="w-12 h-12 rounded-lg bg-blue-50 flex items-center justify-center">
                    <i data-lucide="shopping-cart" class="w-6 h-6 text-blue-600"></i>
                </div>
                <div class="flex items-center gap-1">
                    <i data-lucide="trending-up" class="w-4 h-4 text-emerald-600"></i>
                    <span class="text-xs text-emerald-600">+8.2%</span>
                </div>
            </div>
            <p class="text-gray-600 text-sm mb-1">Transaksi Hari Ini</p>
            <p class="text-2xl font-semibold text-gray-900">48</p>
        </div>

        <!-- Produk Tersedia -->
        <div class="bg-white rounded-xl p-6 border border-gray-200 hover:shadow-lg transition-shadow">
            <div class="flex items-start justify-between mb-4">
                <div class="w-12 h-12 rounded-lg bg-purple-50 flex items-center justify-center">
                    <i data-lucide="package" class="w-6 h-6 text-purple-600"></i>
                </div>
                <div class="flex items-center gap-1">
                    <i data-lucide="trending-down" class="w-4 h-4 text-red-600"></i>
                    <span class="text-xs text-red-600">-3</span>
                </div>
            </div>
            <p class="text-gray-600 text-sm mb-1">Produk Tersedia</p>
            <p class="text-2xl font-semibold text-gray-900">234</p>
        </div>

        <!-- Stok Menipis -->
        <div class="bg-white rounded-xl p-6 border border-gray-200 hover:shadow-lg transition-shadow">
            <div class="flex items-start justify-between mb-4">
                <div class="w-12 h-12 rounded-lg bg-orange-50 flex items-center justify-center">
                    <i data-lucide="alert-triangle" class="w-6 h-6 text-orange-600"></i>
                </div>
                <div class="flex items-center gap-1">
                    <i data-lucide="trending-down" class="w-4 h-4 text-red-600"></i>
                    <span class="text-xs text-red-600">+2</span>
                </div>
            </div>
            <p class="text-gray-600 text-sm mb-1">Stok Menipis</p>
            <p class="text-2xl font-semibold text-gray-900">12</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Sales -->
        <div class="bg-white rounded-xl border border-gray-200">
            <div class="p-6 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">Transaksi Terbaru</h2>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    <?php
                    $recentSales = [
                        ['id' => 'TRX-001', 'customer' => 'Ibu Siti', 'items' => 3, 'total' => 125000, 'time' => '10:30'],
                        ['id' => 'TRX-002', 'customer' => 'Bapak Ahmad', 'items' => 5, 'total' => 275000, 'time' => '11:15'],
                        ['id' => 'TRX-003', 'customer' => 'Ibu Dewi', 'items' => 2, 'total' => 85000, 'time' => '12:00'],
                        ['id' => 'TRX-004', 'customer' => 'Bapak Rizki', 'items' => 7, 'total' => 420000, 'time' => '13:45'],
                        ['id' => 'TRX-005', 'customer' => 'Ibu Maya', 'items' => 4, 'total' => 195000, 'time' => '14:20'],
                    ];
                    ?>
                    <?php $__currentLoopData = $recentSales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sale): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="flex items-center justify-between py-3 border-b border-gray-100 last:border-0">
                        <div>
                            <p class="font-medium text-gray-900"><?php echo e($sale['id']); ?></p>
                            <p class="text-sm text-gray-500"><?php echo e($sale['customer']); ?></p>
                        </div>
                        <div class="text-right">
                            <p class="font-medium text-gray-900">Rp <?php echo e(number_format($sale['total'], 0, ',', '.')); ?></p>
                            <p class="text-sm text-gray-500"><?php echo e($sale['items']); ?> item · <?php echo e($sale['time']); ?></p>
                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>

        <!-- Low Stock Alert -->
        <div class="bg-white rounded-xl border border-gray-200">
            <div class="p-6 border-b border-gray-200">
                <div class="flex items-center gap-2">
                    <i data-lucide="alert-triangle" class="w-5 h-5 text-orange-600"></i>
                    <h2 class="text-lg font-semibold text-gray-900">Stok Menipis</h2>
                </div>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    <?php
                    $lowStockProducts = [
                        ['name' => 'Panci Aluminium 24cm', 'stock' => 3, 'minStock' => 10],
                        ['name' => 'Gelas Kaca Set 6pcs', 'stock' => 5, 'minStock' => 15],
                        ['name' => 'Talenan Kayu Besar', 'stock' => 2, 'minStock' => 8],
                        ['name' => 'Wajan Teflon 28cm', 'stock' => 4, 'minStock' => 10],
                        ['name' => 'Kompor Gas 2 Tungku', 'stock' => 1, 'minStock' => 5],
                    ];
                    ?>
                    <?php $__currentLoopData = $lowStockProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="flex items-center justify-between py-3 border-b border-gray-100 last:border-0">
                        <div class="flex-1">
                            <p class="font-medium text-gray-900"><?php echo e($product['name']); ?></p>
                            <p class="text-sm text-gray-500">Min. stok: <?php echo e($product['minStock']); ?></p>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="px-3 py-1 bg-orange-50 text-orange-600 rounded-lg text-sm font-medium">
                                <?php echo e($product['stock']); ?> unit
                            </span>
                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    lucide.createIcons();
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Pongo\Downloads\toko-amira-laravel\resources\views/dashboard.blade.php ENDPATH**/ ?>