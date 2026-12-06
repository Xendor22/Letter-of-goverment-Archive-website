<?php $current_page = basename($_SERVER['PHP_SELF']); ?>
<aside class="group sidebar-hover bg-green-900 text-slate-200 flex flex-col justify-between shrink-0 z-30 select-none">
    <div>
        <!-- Brand Header -->
        <div class="h-16 px-4 border-b border-green-800 flex items-center gap-3 overflow-hidden">
            <span class="text-2xl shrink-0 w-8 text-center">🏛️</span>
            <div class="sidebar-label leading-tight">
                <h2 class="font-bold text-white tracking-wide">E-ARSIP</h2>
                <span class="text-xs text-green-200">Gov Document Hub</span>
            </div>
        </div>

        <!-- Navigation Links -->
        <nav class="p-2 space-y-2 text-sm">
            <a href="dashboard.php" title="Dashboard"
               class="flex items-center gap-3 px-3 py-3 rounded-lg transition overflow-hidden <?= $current_page == 'dashboard.php' ? 'bg-green-950 text-white font-medium' : 'hover:bg-green-800' ?>">
                <span class="text-base shrink-0 w-6 text-center">📊</span>
                <span class="sidebar-label">Dashboard</span>
            </a>

            <a href="input.php" title="Input New Letter"
               class="flex items-center gap-3 px-3 py-3 rounded-lg transition overflow-hidden <?= $current_page == 'input.php' ? 'bg-green-950 text-white font-medium' : 'hover:bg-green-800' ?>">
                <span class="text-base shrink-0 w-6 text-center">➕</span>
                <span class="sidebar-label">Input New Letter</span>
            </a>

            <a href="archives.php" title="All Archives"
               class="flex items-center gap-3 px-3 py-3 rounded-lg transition overflow-hidden <?= $current_page == 'archives.php' ? 'bg-green-950 text-white font-medium' : 'hover:bg-green-800' ?>">
                <span class="text-base shrink-0 w-6 text-center">📁</span>
                <span class="sidebar-label">All Archives</span>
            </a>

            <a href="categories.php" title="Letter Categories"
               class="flex items-center gap-3 px-3 py-3 rounded-lg transition overflow-hidden <?= $current_page == 'categories.php' ? 'bg-green-950 text-white font-medium' : 'hover:bg-green-800' ?>">
                <span class="text-base shrink-0 w-6 text-center">🏷️</span>
                <span class="sidebar-label">Letter Categories</span>
            </a>

            <?php if (($_SESSION['user_role'] ?? '') === 'admin'): ?>
                <div class="border-t border-green-800 my-2 pt-2">
                    <a href="users.php" title="Manage Users (Admin)"
                       class="flex items-center gap-3 px-3 py-3 rounded-lg transition overflow-hidden <?= $current_page == 'users.php' ? 'bg-green-950 text-white font-medium' : 'hover:bg-green-800' ?>">
                        <span class="text-base shrink-0 w-6 text-center">👥</span>
                        <span class="sidebar-label">Manage Users</span>
                    </a>
                </div>
            <?php endif; ?>
        </nav>
    </div>

    <!-- User Profile & Logout -->
    <div class="p-2 border-t border-green-800 overflow-hidden">
        <div class="sidebar-user-details text-xs text-green-200 mb-2 px-3">
            Logged in as:
            <strong class="text-white block truncate"><?= htmlspecialchars($_SESSION['user_name'] ?? 'Admin Sekretariat') ?></strong>
            <span class="inline-block mt-1 px-2 py-0.5 text-[10px] uppercase tracking-wider rounded bg-green-950 text-green-300 border border-green-700">
                <?= htmlspecialchars($_SESSION['user_role'] ?? 'staff') ?>
            </span>
        </div>

        <a href="logout.php" title="Logout"
           class="flex items-center gap-3 px-3 py-2.5 text-sm text-red-300 hover:bg-green-800 rounded-lg transition overflow-hidden">
            <span class="text-base shrink-0 w-6 text-center">🚪</span>
            <span class="sidebar-label">Logout</span>
        </a>
    </div>
</aside>