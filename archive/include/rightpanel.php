<?php $recently_opened = $_SESSION['recent_opened'] ?? []; ?>
<aside class="w-80 bg-white border-l border-slate-200 p-5 overflow-y-auto shrink-0 hidden lg:block">
    <h3 class="font-bold text-slate-800 text-xs uppercase tracking-wider mb-4 flex items-center gap-2">
        <span>🕒</span> Recently Opened
    </h3>

    <?php if (empty($recently_opened)): ?>
        <p class="text-xs text-slate-400 bg-slate-50 p-4 rounded-lg border border-dashed border-slate-200 text-center">
            No letters opened yet. Click "Open File →" to view a document.
        </p>
    <?php else: ?>
        <div class="space-y-3">
            <?php foreach ($recently_opened as $item): ?>
                <a href="dashboard.php?open=<?= $item['id'] ?>" class="block p-3 rounded-lg border border-green-200 hover:border-green-600 hover:bg-green-50/40 transition">
                    <span class="text-xs font-mono text-green-800 bg-green-100 px-2 py-0.5 rounded">
                        <?= htmlspecialchars($item['no']) ?>
                    </span>
                    <h4 class="font-semibold text-sm text-slate-800 mt-1.5 line-clamp-1">
                        <?= htmlspecialchars($item['title']) ?>
                    </h4>
                    <p class="text-xs text-slate-400 mt-1">Opened at <?= htmlspecialchars($item['time']) ?></p>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</aside>