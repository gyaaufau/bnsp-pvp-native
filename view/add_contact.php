<?php
if (basename(__FILE__) == basename($_SERVER["SCRIPT_FILENAME"])) {
    exit('File ini tidak untuk diakses langsung.');
}
?>

<div class="container mx-auto p-4 sm:p-6 lg:p-8">
    <h1 class="text-2xl sm:text-3xl font-bold mb-6">Tambah Kontak Manual</h1>

    <div class="bg-white p-6 rounded-lg shadow-md">
        <form action="dashboard-cooking.php?page=create_contact" method="POST">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">Nama</label>
                    <input type="text" name="name" id="name" class="mt-1 block w-full rounded-md border-gray-300" required>
                </div>
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                    <input type="email" name="email" id="email" class="mt-1 block w-full rounded-md border-gray-300" required>
                </div>
                <div class="md:col-span-2">
                    <label for="message" class="block text-sm font-medium text-gray-700">Pesan</label>
                    <textarea name="message" id="message" rows="4" class="mt-1 block w-full rounded-md border-gray-300" required></textarea>
                </div>
            </div>
            <div class="mt-6">
                <button type="submit" name="add_contact" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">Simpan Kontak</button>
            </div>
        </form>
    </div>
</div>