<?php
include 'include/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['name'])) {
    $stmt = $pdo->prepare("INSERT IGNORE INTO categories (name, code, description) VALUES (?, ?, ?)");
    $stmt->execute([trim($_POST['name']), trim($_POST['code']), trim($_POST['description'] ?? '')]);
    header("Location: categories.php");
    exit;
}

$categories = $pdo->query("SELECT c.*, COUNT(l.id) AS total_letters
                           FROM categories c
                           LEFT JOIN letters l ON c.id = l.category_id
                           GROUP BY c.id
                           ORDER BY c.name ASC")->fetchAll();

include 'include/sidebar.php';
?>

<main class="flex-1 overflow-y-auto p-8">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Letter Categories</h1>
        <p class="text-sm text-slate-500">Documents grouped by letter type</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5 mb-8">
        <?php foreach ($categories as $cat): ?>
            <a href="archives.php?category=<?= $cat['id'] ?>" class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm hover:border-green-700 hover:shadow-md transition block">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-2xl">📂</span>
                    <span class="text-xs font-mono bg-green-100 text-green-900 px-2.5 py-1 rounded-full font-semibold">
                        <?= $cat['total_letters'] ?> Files
                    </span>
                </div>
                <h3 class="font-bold text-slate-800 text-base"><?= htmlspecialchars($cat['name']) ?></h3>
                <p class="text-xs text-slate-500 mt-1"><?= htmlspecialchars($cat['description'] ?: 'Official letter category') ?></p>
            </a>
        <?php endforeach; ?>
    </div>

    <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm max-w-2xl">
        <h2 class="font-bold text-slate-800 text-base mb-4">Add New Letter Category</h2>
        <form method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <input type="text" name="name" placeholder="e.g. Surat Kuasa" required class="px-3 py-2 border border-green-300 rounded-lg text-sm">
            <input type="text" name="code" placeholder="Code (e.g. SKu)" required class="px-3 py-2 border border-green-300 rounded-lg text-sm">
            <button type="submit" class="bg-green-900 hover:bg-green-800 text-white text-sm font-medium rounded-lg px-4 py-2">
                + Add Category
            </button>
        </form>
    </div>
</main>

<?php include 'include/rightpanel.php'; ?>
</body>
</html>