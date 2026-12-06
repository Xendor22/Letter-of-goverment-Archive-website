<?php
include 'include/header.php';

$categories = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category_id    = $_POST['category_id'] ?? '';
    $letter_number  = trim($_POST['letter_number'] ?? '');
    $letter_date    = $_POST['letter_date'] ?? '';
    $classification = $_POST['classification'] ?? 'Surat Masuk';
    $subject        = trim($_POST['subject'] ?? '');
    $agency         = trim($_POST['agency'] ?? '');
    $file_path      = null;

    if (!empty($_FILES['document_file']['name'])) {
        if (!is_dir('uploads')) {
            mkdir('uploads', 0777, true);
        }
        $ext = strtolower(pathinfo($_FILES['document_file']['name'], PATHINFO_EXTENSION));
        $allowed = ['pdf', 'jpg', 'jpeg', 'png'];

        if (!in_array($ext, $allowed)) {
            $error = "Only PDF, JPG, and PNG files are allowed.";
        } else {
            $filename = 'surat_' . time() . '_' . rand(100, 999) . '.' . $ext;
            $target = 'uploads/' . $filename;
            if (move_uploaded_file($_FILES['document_file']['tmp_name'], $target)) {
                $file_path = $target;
            } else {
                $error = "Failed to upload file.";
            }
        }
    }

    if (!$error) {
        try {
            $stmt = $pdo->prepare("INSERT INTO letters (category_id, letter_number, letter_date, classification, subject, agency, file_path, uploaded_by)
                                   VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                $category_id,
                $letter_number,
                $letter_date,
                $classification,
                $subject,
                $agency,
                $file_path,
                $_SESSION['user_id']
            ]);
            header("Location: dashboard.php?saved=1");
            exit;
        } catch (PDOException $e) {
            $error = ($e->getCode() == 23000)
                ? "Letter number already exists."
                : "Database error: " . $e->getMessage();
        }
    }
}

include 'include/sidebar.php';
?>

<main class="flex-1 overflow-y-auto p-8">
    <div class="max-w-3xl mx-auto">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-slate-800">Input New Letter Archive</h1>
            <p class="text-sm text-slate-500">Fill in the document metadata and attach the scanned file.</p>
        </div>

        <?php if ($error): ?>
            <div class="bg-red-50 border border-red-200 text-red-700 text-sm px-4 py-3 rounded-lg mb-5">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-5">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Letter Type (Jenis Surat)</label>
                    <select name="category_id" required class="w-full px-3.5 py-2 border border-green-300 rounded-lg text-sm focus:ring-2 focus:ring-green-900 focus:outline-none">
                        <option value="">-- Select Type --</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Letter Number (Nomor Surat)</label>
                    <input type="text" name="letter_number" placeholder="e.g. 005/124/SEKRET/2026" required
                        class="w-full px-3.5 py-2 border border-green-300 rounded-lg text-sm focus:ring-2 focus:ring-green-900 focus:outline-none">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Letter Date (Tanggal Surat)</label>
                    <input type="date" name="letter_date" required
                        class="w-full px-3.5 py-2 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-green-900 focus:outline-none">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Classification</label>
                    <select name="classification" class="w-full px-3.5 py-2 border border-green-300 rounded-lg text-sm focus:ring-2 focus:ring-green-900 focus:outline-none">
                        <option value="Surat Masuk">Surat Masuk (Incoming)</option>
                        <option value="Surat Keluar">Surat Keluar (Outgoing)</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Subject (Perihal)</label>
                <input type="text" name="subject" placeholder="Brief summary of the letter's content..." required
                    class="w-full px-3.5 py-2 border border-green-300 rounded-lg text-sm focus:ring-2 focus:ring-green-900 focus:outline-none">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Sender / Recipient Agency</label>
                <input type="text" name="agency" placeholder="e.g. Dinas Komunikasi dan Informatika" required
                    class="w-full px-3.5 py-2 border border-green-300 rounded-lg text-sm focus:ring-2 focus:ring-green-900 focus:outline-none">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Digital Scan (PDF / JPG)</label>
                <div class="border-2 border-dashed border-slate-300 rounded-lg p-6 text-center hover:border-green-700 transition">
                    <input type="file" name="document_file" accept=".pdf,.jpg,.jpeg,.png" class="text-sm text-slate-600">
                    <p class="text-xs text-slate-400 mt-1">Max file size: 10MB (PDF recommended)</p>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-green-100">
                <a href="dashboard.php" class="px-4 py-2 text-sm text-slate-600 hover:bg-green-100 rounded-lg">Cancel</a>
                <button type="submit" class="bg-green-900 hover:bg-green-800 text-white text-sm font-medium px-6 py-2 rounded-lg transition">
                    Save to Archive
                </button>
            </div>
        </form>
    </div>
</main>

<?php include 'include/rightpanel.php'; ?>
</body>
</html>