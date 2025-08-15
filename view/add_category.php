<?php
if (basename(__FILE__) == basename($_SERVER["SCRIPT_FILENAME"])) {
    exit('File ini tidak untuk diakses langsung.');
}
?>

<div class="container mx-auto p-4 sm:p-6 lg:p-8">
    <h1 class="text-2xl sm:text-3xl font-bold mb-6">Tambah Kategori Baru</h1>

    <div class="bg-white p-6 rounded-lg shadow-md">
        <form action="dashboard-cooking.php?page=create_category" method="POST">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <input type="text" name="name" placeholder="Nama Kategori" class="mt-1 block w-full rounded-md border-gray-300" required>
            </div>
            <div class="mt-6">
                <button type="submit" name="add_category" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">Tambah Kategori</button>
            </div>
        </form>
    </div>
</div>