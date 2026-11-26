<?php include 'include/header.php'; ?>
<?php include 'include/sidebar.php'; ?>

<?php
$recent_letters = [
    [
        'number' => '094/231/UMUM/2026',
        'type' => 'Surat Pemberitahuan',
        'subject' => 'Pemberitahuan Pemeliharaan Sistem Jaringan Kantor',
        'date' => '25 Nov 2026',
        'sender' => 'Bagian Umum & Perlengkapan'
    ],
    [
        'number' => '800/198/KEPEG/2026',
        'type' => 'Surat Pernyataan',
        'subject' => 'Surat Pernyataan Melaksanakan Tugas (SPMT)',
        'date' => '24 Nov 2026',
        'sender' => 'Subbag Kepegawaian'
    ],
    [
        'number' => '005/089/PERENC/2026',
        'type' => 'Surat Undangan',
        'subject' => 'Rapat Evaluasi Anggaran Triwulan IV',
        'date' => '22 Nov 2026',
        'sender' => 'Bidang Perencanaan'
    ],
];
?>

<main class="flex-1 flex flex-col overflow-hidden">
    <!-- Top Search Bar -->
    <header class="bg-white border-b border-slate-200 px-8 py-4 flex items-center justify-between gap-4">
        <div class="relative flex-1 max-w-xl">
            <input type="text" placeholder="Search by letter number, subject, or type..."
                class="w-full pl-10 pr-4 py-2 bg-slate-100 border border-slate-200 rounded-lg text-sm focus:bg-white focus:ring-2 focus:ring-blue-900 focus:outline-none">
            <span class="absolute left-3.5 top-2.5 text-slate-400 text-sm">🔍</span>
        </div>

        <a href="input.php" class="bg-green-900 hover:bg-green-800 text-white text-sm font-medium px-4 py-2 rounded-lg transition">
            + Archive Letter
        </a>
    </header>

    <!-- Recently Added Letters Feed -->
    <div class="flex-1 overflow-y-auto p-8">
        <div class="mb-6">
            <h1 class="text-xl font-bold text-slate-800">Recently Added Letters</h1>
            <p class="text-sm text-slate-500">Latest official documents recorded in the archive</p>
        </div>

        <div class="space-y-4">
            <?php foreach ($recent_letters as $letter): ?>
                <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm hover:shadow-md transition flex items-start justify-between gap-4">
                    <div>
                        <div class="flex items-center gap-2.5 mb-1.5">
                            <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full bg-slate-100 text-slate-700 border border-slate-300">
                                <?= $letter['type'] ?>
                            </span>
                            <span class="text-xs font-mono text-slate-500"><?= $letter['number'] ?></span>
                        </div>
                        <h3 class="font-bold text-slate-800 text-base"><?= $letter['subject'] ?></h3>
                        <p class="text-xs text-slate-500 mt-1">Origin: <?= $letter['sender'] ?> • Date: <?= $letter['date'] ?></p>
                    </div>

                    <button class="text-sm text-blue-900 hover:underline font-medium shrink-0">
                        Open File →
                    </button>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</main>

<?php include 'include/rightpanel.php'; ?>
</body>
</html>