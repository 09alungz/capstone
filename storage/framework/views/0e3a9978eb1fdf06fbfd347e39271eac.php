

<?php $__env->startSection('title', 'Laporan - Toko Amira'); ?>

<?php $__env->startSection('content'); ?>
<div class="p-8">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h1 class="text-2xl font-semibold text-gray-900 mb-2">Laporan Penjualan</h1>
                <p class="text-gray-600">Analisis performa penjualan dan inventory</p>
            </div>
            <div class="flex gap-3">
                <select
                    id="dateRange"
                    class="px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white"
                >
                    <option value="7days">7 Hari Terakhir</option>
                    <option value="30days">30 Hari Terakhir</option>
                    <option value="90days">90 Hari Terakhir</option>
                    <option value="custom">Custom</option>
                </select>
                <button class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 flex items-center gap-2">
                    <i data-lucide="download" class="w-5 h-5"></i>
                    Export PDF
                </button>
            </div>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Penjualan -->
        <div class="bg-white rounded-xl p-6 border border-gray-200">
            <div class="flex items-start justify-between mb-4">
                <div class="w-12 h-12 rounded-lg bg-emerald-50 flex items-center justify-center">
                    <i data-lucide="dollar-sign" class="w-6 h-6 text-emerald-600"></i>
                </div>
                <span class="text-xs text-emerald-600 px-2 py-1 bg-emerald-50 rounded font-medium">+18.2%</span>
            </div>
            <p class="text-gray-600 text-sm mb-1">Total Penjualan</p>
            <p class="text-2xl font-semibold text-gray-900">Rp 15.450.000</p>
        </div>

        <!-- Total Transaksi -->
        <div class="bg-white rounded-xl p-6 border border-gray-200">
            <div class="flex items-start justify-between mb-4">
                <div class="w-12 h-12 rounded-lg bg-blue-50 flex items-center justify-center">
                    <i data-lucide="shopping-cart" class="w-6 h-6 text-blue-600"></i>
                </div>
                <span class="text-xs text-emerald-600 px-2 py-1 bg-emerald-50 rounded font-medium">+12.5%</span>
            </div>
            <p class="text-gray-600 text-sm mb-1">Total Transaksi</p>
            <p class="text-2xl font-semibold text-gray-900">308</p>
        </div>

        <!-- Rata-rata Transaksi -->
        <div class="bg-white rounded-xl p-6 border border-gray-200">
            <div class="flex items-start justify-between mb-4">
                <div class="w-12 h-12 rounded-lg bg-purple-50 flex items-center justify-center">
                    <i data-lucide="trending-up" class="w-6 h-6 text-purple-600"></i>
                </div>
                <span class="text-xs text-emerald-600 px-2 py-1 bg-emerald-50 rounded font-medium">+5.1%</span>
            </div>
            <p class="text-gray-600 text-sm mb-1">Rata-rata Transaksi</p>
            <p class="text-2xl font-semibold text-gray-900">Rp 50.162</p>
        </div>

        <!-- Produk Terjual -->
        <div class="bg-white rounded-xl p-6 border border-gray-200">
            <div class="flex items-start justify-between mb-4">
                <div class="w-12 h-12 rounded-lg bg-orange-50 flex items-center justify-center">
                    <i data-lucide="package" class="w-6 h-6 text-orange-600"></i>
                </div>
                <span class="text-xs text-emerald-600 px-2 py-1 bg-emerald-50 rounded font-medium">+22.3%</span>
            </div>
            <p class="text-gray-600 text-sm mb-1">Produk Terjual</p>
            <p class="text-2xl font-semibold text-gray-900">542</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <!-- Sales Chart -->
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-6">Grafik Penjualan</h2>
            <div style="height: 300px;">
                <canvas id="salesChart"></canvas>
            </div>
        </div>

        <!-- Transaction Chart -->
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-6">Grafik Transaksi</h2>
            <div style="height: 300px;">
                <canvas id="transactionChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Top Products -->
    <div class="bg-white rounded-xl border border-gray-200">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">Produk Terlaris</h2>
        </div>
        <div class="p-6">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="border-b border-gray-200">
                        <tr>
                            <th class="pb-3 text-left text-sm font-medium text-gray-600">Ranking</th>
                            <th class="pb-3 text-left text-sm font-medium text-gray-600">Nama Produk</th>
                            <th class="pb-3 text-left text-sm font-medium text-gray-600">Terjual</th>
                            <th class="pb-3 text-left text-sm font-medium text-gray-600">Revenue</th>
                            <th class="pb-3 text-left text-sm font-medium text-gray-600">Performa</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php
                        $topProducts = [
                            ['name' => 'Kompor Gas 2 Tungku', 'sold' => 15, 'revenue' => 6750000],
                            ['name' => 'Wajan Teflon 28cm', 'sold' => 24, 'revenue' => 4200000],
                            ['name' => 'Panci Aluminium 24cm', 'sold' => 32, 'revenue' => 4000000],
                            ['name' => 'Piring Keramik Set', 'sold' => 28, 'revenue' => 2380000],
                            ['name' => 'Pisau Dapur Set', 'sold' => 22, 'revenue' => 2090000],
                        ];
                        $maxRevenue = max(array_column($topProducts, 'revenue'));
                        ?>
                        <?php $__currentLoopData = $topProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="hover:bg-gray-50">
                            <td class="py-4">
                                <div class="w-8 h-8 rounded-full flex items-center justify-center font-medium
                                    <?php if($index === 0): ?> bg-yellow-100 text-yellow-600
                                    <?php elseif($index === 1): ?> bg-gray-100 text-gray-600
                                    <?php elseif($index === 2): ?> bg-orange-100 text-orange-600
                                    <?php else: ?> bg-gray-50 text-gray-500
                                    <?php endif; ?>
                                ">
                                    <?php echo e($index + 1); ?>

                                </div>
                            </td>
                            <td class="py-4 font-medium text-gray-900"><?php echo e($product['name']); ?></td>
                            <td class="py-4 text-gray-600"><?php echo e($product['sold']); ?> unit</td>
                            <td class="py-4 font-medium text-gray-900">Rp <?php echo e(number_format($product['revenue'], 0, ',', '.')); ?></td>
                            <td class="py-4">
                                <div class="w-32 bg-gray-200 rounded-full h-2">
                                    <div class="bg-emerald-600 h-2 rounded-full" style="width: <?php echo e(($product['revenue'] / $maxRevenue) * 100); ?>%"></div>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    lucide.createIcons();

    // Sales data
    const salesData = [
        { date: '14 Des', sales: 1800000, transactions: 35 },
        { date: '15 Des', sales: 2100000, transactions: 42 },
        { date: '16 Des', sales: 1950000, transactions: 38 },
        { date: '17 Des', sales: 2400000, transactions: 48 },
        { date: '18 Des', sales: 2200000, transactions: 45 },
        { date: '19 Des', sales: 2600000, transactions: 52 },
        { date: '20 Des', sales: 2450000, transactions: 48 },
    ];

    // Sales Chart
    const salesCtx = document.getElementById('salesChart').getContext('2d');
    new Chart(salesCtx, {
        type: 'line',
        data: {
            labels: salesData.map(d => d.date),
            datasets: [{
                label: 'Penjualan',
                data: salesData.map(d => d.sales),
                borderColor: '#10b981',
                backgroundColor: 'rgba(16, 185, 129, 0.1)',
                borderWidth: 2,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#10b981',
                pointBorderColor: '#10b981',
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + (value / 1000000).toFixed(1) + 'M';
                        }
                    },
                    grid: {
                        color: '#f0f0f0'
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });

    // Transaction Chart
    const transactionCtx = document.getElementById('transactionChart').getContext('2d');
    new Chart(transactionCtx, {
        type: 'bar',
        data: {
            labels: salesData.map(d => d.date),
            datasets: [{
                label: 'Transaksi',
                data: salesData.map(d => d.transactions),
                backgroundColor: '#3b82f6',
                borderRadius: 8,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: '#f0f0f0'
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Pongo\Downloads\toko-amira-laravel\resources\views/reports.blade.php ENDPATH**/ ?>