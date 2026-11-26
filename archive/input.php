<?php include 'include/header.php'; ?>
<?php include 'include/sidebar.php'; ?>

<main class="flex-1 overflow-y-auto p-8">
    <div class="max-w-3xl mx-auto">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-slate-800">Input New Letter Archive</h1>
            <p class="text-sm text-slate-500">Fill in the document metadata and attach the scanned file.</p>
        </div>

        <form action="dashboard.php" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-5">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <!-- Letter Type -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Letter Type (Jenis Surat)</label>
                    <select name="letter_type" class="w-full px-3.5 py-2 border border-green-300 rounded-lg text-sm focus:ring-2 focus:ring-green-900 focus:outline-none">
                        <option value="">-- Select Type --</option>
                        <option value="Surat Pernyataan">Surat Pernyataan</option>
                        <option value="Surat Pemberitahuan">Surat Pemberitahuan</option>
                        <option value="Surat Keputusan (SK)">Surat Keputusan (SK)</option>
                        <option value="Surat Tugas">Surat Tugas</option>
                        <option value="Surat Undangan">Surat Undangan</option>
                        <option value="Surat Edaran">Surat Edaran</option>
                    </select>
                </div>

                <!-- Letter Number -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Letter Number (Nomor Surat)</label>
                    <input type="text" name="letter_number" placeholder="e.g. 005/124/SEKRET/2026"
                        class="w-full px-3.5 py-2 border border-green-300 rounded-lg text-sm focus:ring-2 focus:ring-green-900 focus:outline-none">
                </div>

                <!-- Letter Date -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Letter Date (Tanggal Surat)</label>
                    <input type="date" name="letter_date"
                        class="w-full px-3.5 py-2 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-green-900 focus:outline-none">
                </div>

                <!-- Classification -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Classification</label>
                    <select name="classification" class="w-full px-3.5 py-2 border border-green-300 rounded-lg text-sm focus:ring-2 focus:ring-green-900 focus:outline-none">
                        <option value="Surat Masuk">Surat Masuk (Incoming)</option>
                        <option value="Surat Keluar">Surat Keluar (Outgoing)</option>
                    </select>
                </div>
            </div>

            <!-- Subject -->
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Subject (Perihal)</label>
                <input type="text" name="subject" placeholder="Brief summary of the letter's content..."
                    class="w-full px-3.5 py-2 border border-green-300 rounded-lg text-sm focus:ring-2 focus:ring-green-900 focus:outline-none">
            </div>

            <!-- Agency -->
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Sender / Recipient Agency</label>
                <input type="text" name="agency" placeholder="e.g. Dinas Komunikasi dan Informatika"
                    class="w-full px-3.5 py-2 border border-green-300 rounded-lg text-sm focus:ring-2 focus:ring-green-900 focus:outline-none">
            </div>

            <!-- File Upload -->
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Digital Scan (PDF / JPG)</label>
                <div class="border-2 border-dashed border-slate-300 rounded-lg p-6 text-center hover:border-green-700 transition">
                    <input type="file" name="document_file" class="text-sm text-slate-600">
                    <p class="text-xs text-slate-400 mt-1">Max file size: 10MB (PDF recommended)</p>
                </div>
            </div>

            <!-- Buttons -->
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