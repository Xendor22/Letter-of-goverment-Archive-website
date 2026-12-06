<?php
include 'include/header.php';

// Open letter modal & update Recently Opened
$opened_letter = null;
if (isset($_GET['open'])) {
    $stmt = $pdo->prepare("SELECT l.*, c.name AS category_name, u.full_name AS uploader
                           FROM letters l
                           JOIN categories c ON l.category_id = c.id
                           JOIN users u ON l.uploaded_by = u.id
                           WHERE l.id = ?");
    $stmt->execute([$_GET['open']]);
    $opened_letter = $stmt->fetch();
    if ($opened_letter) {
        recordOpenedLetter($opened_letter);
    }
}

// Fetch summary statistics
$stats = $pdo->query("SELECT 
    COUNT(*) AS total,
    SUM(CASE WHEN classification = 'Surat Masuk' THEN 1 ELSE 0 END) AS incoming,
    SUM(CASE WHEN classification = 'Surat Keluar' THEN 1 ELSE 0 END) AS outgoing
    FROM letters")->fetch();

// Search letters
$search = trim($_GET['q'] ?? '');
if ($search !== '') {
    $stmt = $pdo->prepare("SELECT l.*, c.name AS category_name
                           FROM letters l
                           JOIN categories c ON l.category_id = c.id
                           WHERE l.letter_number LIKE ? OR l.subject LIKE ? OR c.name LIKE ? OR l.agency LIKE ?
                           ORDER BY l.created_at DESC");
    $like = "%$search%";
    $stmt->execute([$like, $like, $like, $like]);
} else {
    $stmt = $pdo->query("SELECT l.*, c.name AS category_name
                         FROM letters l
                         JOIN categories c ON l.category_id = c.id
                         ORDER BY l.created_at DESC LIMIT 10");
}
$recent_letters = $stmt->fetchAll();

include 'include/sidebar.php';
?>

<main class="flex-1 flex flex-col overflow-hidden">
    <!-- Top Search Bar -->
    <header class="bg-white border-b border-slate-200 px-8 py-4 flex items-center justify-between gap-4">
        <form method="GET" action="dashboard.php" class="relative flex-1 max-w-xl flex gap-2">
            <div class="relative flex-1">
                <input type="text" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Search by letter number, subject, or type..."
                    class="w-full pl-10 pr-4 py-2 bg-slate-100 border border-slate-200 rounded-lg text-sm focus:bg-white focus:ring-2 focus:ring-green-900 focus:outline-none">
                <span class="absolute left-3.5 top-2.5 text-slate-400 text-sm">🔍</span>
            </div>
            <?php if ($search !== ''): ?>
                <a href="dashboard.php" class="px-3 py-2 text-xs bg-slate-200 hover:bg-slate-300 rounded-lg flex items-center">Clear</a>
            <?php endif; ?>
        </form>

        <a href="input.php" class="bg-green-900 hover:bg-green-800 text-white text-sm font-medium px-4 py-2 rounded-lg transition shrink-0">
            + Archive Letter
        </a>
    </header>

    <!-- Scrollable Workspace Content -->
    <div class="flex-1 overflow-y-auto p-8">
        <?php if (isset($_GET['saved'])): ?>
            <div class="bg-green-50 border border-green-300 text-green-900 text-sm px-4 py-3 rounded-lg mb-6">
                ✅ Letter saved to archive database!
            </div>
        <?php endif; ?>

        <!-- Summary Statistic Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8">
            <!-- Total Archived Letters -->
            <a href="archives.php" class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm hover:border-green-600 transition flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Archived</p>
                    <h2 class="text-3xl font-bold text-slate-800 mt-1"><?= (int)($stats['total'] ?? 0) ?></h2>
                    <span class="text-xs text-green-800 mt-1 inline-block">All registered letters</span>
                </div>
                <div class="w-12 h-12 rounded-xl bg-green-100 text-green-900 flex items-center justify-center text-2xl shrink-0">
                    📚
                </div>
            </a>

            <!-- Incoming Letters (Surat Masuk) -->
            <a href="archives.php?classification=Surat+Masuk" class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm hover:border-amber-500 transition flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Incoming (Surat Masuk)</p>
                    <h2 class="text-3xl font-bold text-slate-800 mt-1"><?= (int)($stats['incoming'] ?? 0) ?></h2>
                    <span class="text-xs text-amber-700 mt-1 inline-block">Received correspondence</span>
                </div>
                <div class="w-12 h-12 rounded-xl bg-amber-100 text-amber-800 flex items-center justify-center text-2xl shrink-0">
                    📥
                </div>
            </a>

            <!-- Outgoing Letters (Surat Keluar) -->
            <a href="archives.php?classification=Surat+Keluar" class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm hover:border-blue-500 transition flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Outgoing (Surat Keluar)</p>
                    <h2 class="text-3xl font-bold text-slate-800 mt-1"><?= (int)($stats['outgoing'] ?? 0) ?></h2>
                    <span class="text-xs text-blue-700 mt-1 inline-block">Issued correspondence</span>
                </div>
                <div class="w-12 h-12 rounded-xl bg-blue-100 text-blue-800 flex items-center justify-center text-2xl shrink-0">
                    📤
                </div>
            </a>
        </div>

        <!-- Recently Added Letters Header -->
        <div class="mb-6">
            <h1 class="text-xl font-bold text-slate-800">
                <?= $search !== '' ? 'Search Results for "' . htmlspecialchars($search) . '"' : 'Recently Added Letters' ?>
            </h1>
            <p class="text-sm text-slate-500">Latest official documents recorded in the archive</p>
        </div>

        <?php if (empty($recent_letters)): ?>
            <div class="bg-white p-8 rounded-xl border border-slate-200 text-center text-slate-500 text-sm">
                No letters found.
            </div>
        <?php else: ?>
            <div class="space-y-4">
                <?php foreach ($recent_letters as $letter): ?>
                    <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm hover:shadow-md transition flex items-start justify-between gap-4">
                        <div>
                            <div class="flex flex-wrap items-center gap-2.5 mb-1.5">
                                <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full bg-green-50 text-green-900 border border-green-200">
                                    <?= htmlspecialchars($letter['category_name']) ?>
                                </span>
                                <span class="px-2 py-0.5 text-xs rounded-full <?= $letter['classification'] === 'Surat Masuk' ? 'bg-amber-50 text-amber-800 border border-amber-200' : 'bg-blue-50 text-blue-800 border border-blue-200' ?>">
                                    <?= htmlspecialchars($letter['classification']) ?>
                                </span>
                                <span class="text-xs font-mono text-slate-500"><?= htmlspecialchars($letter['letter_number']) ?></span>
                            </div>
                            <h3 class="font-bold text-slate-800 text-base"><?= htmlspecialchars($letter['subject']) ?></h3>
                            <p class="text-xs text-slate-500 mt-1">
                                Origin: <?= htmlspecialchars($letter['agency']) ?> • Date: <?= date('d M Y', strtotime($letter['letter_date'])) ?>
                            </p>
                        </div>

                        <a href="dashboard.php?open=<?= $letter['id'] ?><?= $search !== '' ? '&q=' . urlencode($search) : '' ?>"
                           class="text-sm text-green-900 hover:underline font-medium shrink-0">
                            Open File →
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</main>

<!-- Document Preview Modal -->
<?php if ($opened_letter): ?>
<div class="fixed inset-0 bg-slate-900/60 flex items-center justify-center p-4 z-50">
    <div class="bg-white rounded-xl max-w-2xl w-full p-6 shadow-2xl border border-slate-200 max-h-[90vh] overflow-y-auto">
        <div class="flex justify-between items-start border-b border-slate-200 pb-4 mb-4">
            <div>
                <span class="text-xs font-mono bg-green-100 text-green-900 px-2.5 py-1 rounded">
                    <?= htmlspecialchars($opened_letter['letter_number']) ?>
                </span>
                <h2 class="text-lg font-bold text-slate-800 mt-2"><?= htmlspecialchars($opened_letter['subject']) ?></h2>
            </div>
            <a href="dashboard.php" class="text-slate-400 hover:text-slate-700 text-xl font-bold px-2">×</a>
        </div>

        <div class="grid grid-cols-2 gap-4 text-sm mb-6 bg-slate-50 p-4 rounded-lg border border-slate-200">
            <div><span class="text-slate-400 block text-xs">Letter Type</span><strong><?= htmlspecialchars($opened_letter['category_name']) ?></strong></div>
            <div><span class="text-slate-400 block text-xs">Classification</span><strong><?= htmlspecialchars($opened_letter['classification']) ?></strong></div>
            <div><span class="text-slate-400 block text-xs">Letter Date</span><strong><?= date('d F Y', strtotime($opened_letter['letter_date'])) ?></strong></div>
            <div><span class="text-slate-400 block text-xs">Agency</span><strong><?= htmlspecialchars($opened_letter['agency']) ?></strong></div>
        </div>

        <?php if (!empty($opened_letter['file_path']) && file_exists($opened_letter['file_path'])): ?>
            <div class="mb-4">
                <p class="text-xs font-semibold text-slate-600 mb-2">Attached Document:</p>
                <?php if (str_ends_with(strtolower($opened_letter['file_path']), '.pdf')): ?>
                    <iframe src="<?= htmlspecialchars($opened_letter['file_path']) ?>" class="w-full h-72 border rounded-lg"></iframe>
                <?php else: ?>
                    <img src="<?= htmlspecialchars($opened_letter['file_path']) ?>" alt="Scan" class="max-h-72 mx-auto rounded-lg border">
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="p-5 text-center bg-slate-100 rounded-lg text-xs text-slate-500 mb-4">
                No file attached to this letter.
            </div>
        <?php endif; ?>

        <div class="flex justify-end gap-3">
            <?php if (!empty($opened_letter['file_path'])): ?>
                <a href="<?= htmlspecialchars($opened_letter['file_path']) ?>" download class="bg-green-900 text-white text-sm px-4 py-2 rounded-lg hover:bg-green-800">
                    Download
                </a>
            <?php endif; ?>
            <a href="dashboard.php" class="bg-slate-200 text-slate-800 text-sm px-4 py-2 rounded-lg hover:bg-slate-300">Close</a>
        </div>
    </div>
</div>
<?php endif; ?>

<?php include 'include/rightpanel.php'; ?>
</body>
</html>