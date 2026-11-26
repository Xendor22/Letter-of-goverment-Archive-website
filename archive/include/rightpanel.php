<?php
$recently_opened = [
    ['no' => '005/112/SEKRET', 'title' => 'Undangan Rapat Koordinasi', 'time' => '10 mins ago'],
    ['no' => '800/045/BKD', 'title' => 'Surat Tugas Perjalanan Dinas', 'time' => '1 hour ago'],
    ['no' => '420/889/DISDIK', 'title' => 'Surat Edaran Libur Nasional', 'time' => 'Yesterday'],
];
?>
<aside class="w-80 bg-white border-l border-slate-200 p-5 overflow-y-auto shrink-0 hidden lg:block">
    <h3 class="font-bold text-slate-800 text-xs uppercase tracking-wider mb-4 flex items-center gap-2">
        <span>🕒</span> Recently Opened
    </h3>

    <div class="space-y-3">
        <?php foreach ($recently_opened as $item): ?>
            <div class="p-3 rounded-lg border border-green-200 hover:border-green-600 hover:bg-green-50/40 cursor-pointer transition">
                <span class="text-xs font-mono text-green-800 bg-green-100 px-2 py-0.5 rounded">
                    <?= $item['no'] ?>
                </span>
                <h4 class="font-semibold text-sm text-slate-800 mt-1.5 line-clamp-1">
                    <?= $item['title'] ?>
                </h4>
                <p class="text-xs text-slate-400 mt-1">Opened <?= $item['time'] ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</aside>