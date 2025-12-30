<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Toko Amira - POS & Inventory'); ?></title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
</head>
<body class="bg-gray-50">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <aside id="sidebar" class="w-64 bg-white border-r border-gray-200 transition-all duration-300 flex flex-col">
            <!-- Logo & Header -->
            <div class="h-16 flex items-center justify-between px-6 border-b border-gray-200">
                <div id="sidebar-header" class="flex items-center justify-between w-full">
                    <div>
                        <h1 class="text-emerald-600 font-semibold">Toko Amira</h1>
                        <p class="text-xs text-gray-500">POS & Inventory</p>
                    </div>
                    <button onclick="toggleSidebar()" class="text-gray-400 hover:text-gray-600">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>
                <button id="sidebar-toggle-collapsed" onclick="toggleSidebar()" class="text-gray-400 hover:text-gray-600 mx-auto hidden">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 px-3 py-4 space-y-1">
                <a href="<?php echo e(route('dashboard')); ?>" 
                   class="w-full flex items-center gap-3 px-3 py-3 rounded-lg transition-colors <?php echo e(request()->routeIs('dashboard') ? 'bg-emerald-50 text-emerald-600' : 'text-gray-700 hover:bg-gray-50'); ?>">
                    <i data-lucide="layout-dashboard" class="w-5 h-5 flex-shrink-0"></i>
                    <span class="nav-text">Dashboard</span>
                </a>
                <a href="<?php echo e(route('pos')); ?>" 
                   class="w-full flex items-center gap-3 px-3 py-3 rounded-lg transition-colors <?php echo e(request()->routeIs('pos') ? 'bg-emerald-50 text-emerald-600' : 'text-gray-700 hover:bg-gray-50'); ?>">
                    <i data-lucide="shopping-cart" class="w-5 h-5 flex-shrink-0"></i>
                    <span class="nav-text">Kasir / POS</span>
                </a>
                <a href="<?php echo e(route('inventory')); ?>" 
                   class="w-full flex items-center gap-3 px-3 py-3 rounded-lg transition-colors <?php echo e(request()->routeIs('inventory') ? 'bg-emerald-50 text-emerald-600' : 'text-gray-700 hover:bg-gray-50'); ?>">
                    <i data-lucide="package" class="w-5 h-5 flex-shrink-0"></i>
                    <span class="nav-text">Inventory</span>
                </a>
                <a href="<?php echo e(route('products')); ?>" 
                   class="w-full flex items-center gap-3 px-3 py-3 rounded-lg transition-colors <?php echo e(request()->routeIs('products') ? 'bg-emerald-50 text-emerald-600' : 'text-gray-700 hover:bg-gray-50'); ?>">
                    <i data-lucide="box" class="w-5 h-5 flex-shrink-0"></i>
                    <span class="nav-text">Produk</span>
                </a>
                <a href="<?php echo e(route('reports')); ?>" 
                   class="w-full flex items-center gap-3 px-3 py-3 rounded-lg transition-colors <?php echo e(request()->routeIs('reports') ? 'bg-emerald-50 text-emerald-600' : 'text-gray-700 hover:bg-gray-50'); ?>">
                    <i data-lucide="file-text" class="w-5 h-5 flex-shrink-0"></i>
                    <span class="nav-text">Laporan</span>
                </a>
            </nav>

            <!-- User Info -->
            <div id="user-info" class="p-4 border-t border-gray-200">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-600 font-medium">
                        A
                    </div>
                    <div class="user-details">
                        <p class="text-sm font-medium text-gray-900">Admin</p>
                        <p class="text-xs text-gray-500">Kasir</p>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 overflow-auto">
            <?php echo $__env->yieldContent('content'); ?>
        </main>
    </div>

    <script>
        // Initialize Lucide icons
        lucide.createIcons();

        let sidebarOpen = true;

        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const sidebarHeader = document.getElementById('sidebar-header');
            const sidebarToggleCollapsed = document.getElementById('sidebar-toggle-collapsed');
            const navTexts = document.querySelectorAll('.nav-text');
            const userDetails = document.querySelectorAll('.user-details');
            const userInfo = document.getElementById('user-info');

            sidebarOpen = !sidebarOpen;

            if (sidebarOpen) {
                sidebar.classList.remove('w-20');
                sidebar.classList.add('w-64');
                sidebarHeader.classList.remove('hidden');
                sidebarToggleCollapsed.classList.add('hidden');
                navTexts.forEach(el => el.classList.remove('hidden'));
                userDetails.forEach(el => el.classList.remove('hidden'));
            } else {
                sidebar.classList.remove('w-64');
                sidebar.classList.add('w-20');
                sidebarHeader.classList.add('hidden');
                sidebarToggleCollapsed.classList.remove('hidden');
                navTexts.forEach(el => el.classList.add('hidden'));
                userDetails.forEach(el => el.classList.add('hidden'));
            }
        }
    </script>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\Pongo\Downloads\toko-amira-laravel\resources\views/layouts/app.blade.php ENDPATH**/ ?>