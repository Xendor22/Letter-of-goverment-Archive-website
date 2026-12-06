<?php
require_once 'include/config.php';

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nip  = trim($_POST['nip'] ?? '');
    $pass = $_POST['password'] ?? '';

    if ($nip === '' || $pass === '') {
        $error = "Invalid NIP or Password.";
    } else {
        $stmt = $pdo->prepare("SELECT id, nip, full_name, password, role FROM users WHERE nip = ? LIMIT 1");
        $stmt->execute([$nip]);
        $user = $stmt->fetch();

        if ($user && password_verify($pass, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['user_role'] = $user['role'];
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Invalid NIP or Password.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Government Letter Archive</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="include/asset/css/style.css">
</head>
<body class="bg-green-900 flex items-center justify-center min-h-screen p-4">

    <div class="bg-white p-8 rounded-xl shadow-2xl w-full max-w-md border-t-4 border-green-900">
        <div class="text-center mb-6">
            <div class="inline-flex items-center justify-center w-14 h-14 rounded-full bg-green-100 text-green-900 text-2xl mb-3">
                🏛️
            </div>
            <h1 class="text-2xl font-bold text-slate-800">E-Arsip Surat</h1>
            <p class="text-sm text-slate-500 mt-1">Official Government Document Portal</p>
        </div>

        <?php if ($error): ?>
            <div class="bg-red-50 border border-red-200 text-red-700 text-sm px-4 py-3 rounded-lg mb-4">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" autocomplete="off" class="space-y-5">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">NIP / Employee ID</label>
                <input type="text" name="nip" placeholder="198504122010011005" required
                    class="w-full px-4 py-2.5 border border-green-300 rounded-lg text-sm focus:ring-2 focus:ring-green-900 focus:outline-none">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                <input type="password" name="password" placeholder="••••••••" required
                    class="w-full px-4 py-2.5 border border-green-300 rounded-lg text-sm focus:ring-2 focus:ring-green-900 focus:outline-none">
            </div>

            <button type="submit"
                class="w-full bg-green-900 hover:bg-green-800 text-white font-semibold py-2.5 rounded-lg transition duration-200">
                Sign In to Portal
            </button>
        </form>

        <p class="text-xs text-center text-slate-400 mt-6">
            Authorized Government Personnel Only
        </p>
    </div>

</body>
</html>