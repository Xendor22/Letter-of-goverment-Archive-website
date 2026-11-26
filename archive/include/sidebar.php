<?php $current_page = basename($_SERVER['PHP_SELF']); ?>
<aside class="w-64 bg-green-900 text-slate-200 flex flex-col justify-between shrink-0">
    <div>
        <!-- Brand Header -->
        <div class="p-6 border-b border-slate-800 flex items-center gap-3">
            <span class="text-2xl">🏛️</span>
            <div>
                <h2 class="font-bold text-white tracking-wide">E-ARSIP</h2>
                <span class="text-xs text-slate-400">Gov Document Hub</span>
            </div>
        </div>

        <!-- Navigation Links -->
        <nav class="p-4 space-y-2 text-sm">
            <a href="dashboard.php" class="flex items-center gap-3 px-4 py-3 rounded-lg transition <?= $current_page == 'dashboard.php' ? 'bg-green-900 text-white font-medium' : 'hover:bg-green-800' ?>">
                <span>📊</span> Dashboard
            </a>
            <a href="input.php" class="flex items-center gap-3 px-4 py-3 rounded-lg transition <?= $current_page == 'input.php' ? 'bg-green-900 text-white font-medium' : 'hover:bg-green-800' ?>">
                <span>➕</span> Input New Letter
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-green-800 transition">
                <span>📁</span> All Archives
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-green-800 transition">
                <span>🏷️</span> Letter Categories
            </a>
        </nav>
    </div>

    <!-- User Profile & Logout -->
    <div class="p-4 border-t border-slate-800">
        <div class="text-xs text-slate-400 mb-3 px-2">
            Logged in as: <strong class="text-white block">Admin Sekretariat</strong>
        </div>
        <a href="index.php" class="flex items-center gap-2 px-4 py-2 text-sm text-red-400 hover:bg-slate-800 rounded-lg transition">
            <span>🚪</span> Logout
        </a>
    </div>
</aside>