<?php
include 'include/header.php';

// Strict Admin Access Guard
if (($_SESSION['user_role'] ?? '') !== 'admin') {
    header("Location: dashboard.php");
    exit;
}

$error = '';
$success = '';

// 1. Add New Member / User
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_user'])) {
    $nip       = trim($_POST['nip'] ?? '');
    $full_name = trim($_POST['full_name'] ?? '');
    $password  = $_POST['password'] ?? '';
    $role      = ($_POST['role'] === 'admin') ? 'admin' : 'staff';

    if ($nip === '' || $full_name === '' || strlen($password) < 6) {
        $error = "Please fill all fields. Password must be at least 6 characters.";
    } else {
        try {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (nip, full_name, password, role) VALUES (?, ?, ?, ?)");
            $stmt->execute([$nip, $full_name, $hashed, $role]);
            $success = "Account for '$full_name' ($nip) created successfully.";
        } catch (PDOException $e) {
            $error = ($e->getCode() == 23000)
                ? "NIP '$nip' is already registered."
                : "Database error: " . $e->getMessage();
        }
    }
}

// 2. Toggle User Role (Admin <-> Staff)
if (isset($_GET['toggle_role'])) {
    $target_id = (int) $_GET['toggle_role'];
    if ($target_id !== (int) $_SESSION['user_id']) {
        $stmt = $pdo->prepare("UPDATE users SET role = IF(role = 'admin', 'staff', 'admin') WHERE id = ?");
        $stmt->execute([$target_id]);
        header("Location: users.php?updated=1");
        exit;
    }
}

// 3. Delete User Account
if (isset($_GET['delete'])) {
    $target_id = (int) $_GET['delete'];
    if ($target_id === (int) $_SESSION['user_id']) {
        $error = "You cannot delete your own active admin account.";
    } else {
        try {
            $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
            $stmt->execute([$target_id]);
            header("Location: users.php?deleted=1");
            exit;
        } catch (PDOException $e) {
            $error = "Cannot delete user because they have archived letters linked to their account.";
        }
    }
}

// Fetch all registered users with their archived letter count
$users = $pdo->query("SELECT u.*, COUNT(l.id) AS letter_count
                      FROM users u
                      LEFT JOIN letters l ON u.id = l.uploaded_by
                      GROUP BY u.id
                      ORDER BY u.role ASC, u.full_name ASC")->fetchAll();

include 'include/sidebar.php';
?>

<main class="flex-1 overflow-y-auto p-8">
    <div class="max-w-5xl mx-auto">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-slate-800">Member & User Management</h1>
            <p class="text-sm text-slate-500">Register government staff accounts and manage admin access permissions</p>
        </div>

        <?php if ($error): ?>
            <div class="bg-red-50 border border-red-200 text-red-700 text-sm px-4 py-3 rounded-lg mb-5">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <?php if ($success || isset($_GET['updated']) || isset($_GET['deleted'])): ?>
            <div class="bg-green-50 border border-green-300 text-green-900 text-sm px-4 py-3 rounded-lg mb-5">
                ✅ <?= $success ?: (isset($_GET['updated']) ? 'User role updated.' : 'User account removed.') ?>
            </div>
        <?php endif; ?>

        <!-- Register New Member Form -->
        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm mb-8">
            <h2 class="font-bold text-slate-800 text-base mb-4">Add New Staff / Admin Member</h2>
            <form method="POST" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 items-end">
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">NIP / Employee ID *</label>
                    <input type="text" name="nip" placeholder="e.g. 199208152019031004" required
                        class="w-full px-3 py-2 border border-green-300 rounded-lg text-sm focus:ring-2 focus:ring-green-900 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Full Name & Title *</label>
                    <input type="text" name="full_name" placeholder="e.g. Budi Santoso, S.Kom" required
                        class="w-full px-3 py-2 border border-green-300 rounded-lg text-sm focus:ring-2 focus:ring-green-900 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Initial Password *</label>
                    <input type="password" name="password" placeholder="Min. 6 characters" required
                        class="w-full px-3 py-2 border border-green-300 rounded-lg text-sm focus:ring-2 focus:ring-green-900 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Access Role *</label>
                    <select name="role" class="w-full px-3 py-2 border border-green-300 rounded-lg text-sm focus:ring-2 focus:ring-green-900 focus:outline-none">
                        <option value="staff">Staff (Operator)</option>
                        <option value="admin">Admin (Full Access)</option>
                    </select>
                </div>

                <div>
                    <button type="submit" name="add_user"
                        class="w-full bg-green-900 hover:bg-green-800 text-white text-sm font-medium py-2 px-4 rounded-lg transition">
                        + Register User
                    </button>
                </div>
            </form>
        </div>

        <!-- Registered Users Table -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                        <th class="p-4">NIP / ID</th>
                        <th class="p-4">Full Name</th>
                        <th class="p-4">Role</th>
                        <th class="p-4">Archived Letters</th>
                        <th class="p-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php foreach ($users as $u): ?>
                        <tr class="hover:bg-slate-50">
                            <td class="p-4 font-mono text-xs text-slate-700 font-semibold whitespace-nowrap">
                                <?= htmlspecialchars($u['nip']) ?>
                            </td>
                            <td class="p-4 font-medium text-slate-800">
                                <?= htmlspecialchars($u['full_name']) ?>
                                <?php if ((int)$u['id'] === (int)$_SESSION['user_id']): ?>
                                    <span class="ml-1.5 text-[11px] bg-slate-200 text-slate-700 px-2 py-0.5 rounded-full">You</span>
                                <?php endif; ?>
                            </td>
                            <td class="p-4 whitespace-nowrap">
                                <span class="px-2.5 py-1 text-xs font-semibold rounded-full <?= $u['role'] === 'admin' ? 'bg-green-100 text-green-900 border border-green-300' : 'bg-slate-100 text-slate-700 border border-slate-300' ?>">
                                    <?= strtoupper(htmlspecialchars($u['role'])) ?>
                                </span>
                            </td>
                            <td class="p-4 text-xs text-slate-600">
                                <?= $u['letter_count'] ?> document(s)
                            </td>
                            <td class="p-4 text-right whitespace-nowrap space-x-3 text-xs">
                                <?php if ((int)$u['id'] !== (int)$_SESSION['user_id']): ?>
                                    <a href="users.php?toggle_role=<?= $u['id'] ?>" class="text-green-900 hover:underline font-medium">
                                        Make <?= $u['role'] === 'admin' ? 'Staff' : 'Admin' ?>
                                    </a>
                                    <a href="users.php?delete=<?= $u['id'] ?>" onclick="return confirm('Remove this user account?')" class="text-red-600 hover:underline">
                                        Remove
                                    </a>
                                <?php else: ?>
                                    <span class="text-slate-400">Active Session</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<?php include 'include/rightpanel.php'; ?>
</body>
</html>