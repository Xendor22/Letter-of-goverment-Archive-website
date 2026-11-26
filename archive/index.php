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
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-14 h-14 rounded-full bg-green-100 text-blue-900 text-2xl mb-3">
                🏛️
            </div>
            <h1 class="text-2xl font-bold text-slate-800">E-Arsip Surat</h1>
            <p class="text-sm text-slate-500 mt-1">Official Government Document Portal</p>
        </div>

        <form action="dashboard.php" method="POST" class="space-y-5">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">NIP / Employee ID</label>
                <input type="text" placeholder="e.g. 198504122010011005" required
                    class="w-full px-4 py-2.5 border border-green-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-900 focus:outline-none">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                <input type="password" placeholder="••••••••" required
                    class="w-full px-4 py-2.5 border border-green-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-900 focus:outline-none">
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