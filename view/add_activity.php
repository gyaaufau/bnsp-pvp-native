<?php
require_once __DIR__ . '/../controller/db_connection.php';
require_once __DIR__ . '/../controller/get_options.php';

$categories = getCategories();
$chefs = getChefs();
?>

<div class="container mx-auto p-4 sm:p-6 lg:p-8">
    <h1 class="text-2xl sm:text-3xl font-bold mb-6">Tambah Aktivitas Baru</h1>

    <div class="bg-white p-6 rounded-lg shadow-md">
        <form action="dashboard-cooking.php?page=create_activity" method="POST">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <input type="text" name="title" placeholder="Judul Aktivitas" class="mt-1 block w-full rounded-md border-gray-300" required>
                <input type="datetime-local" name="schedule" class="mt-1 block w-full rounded-md border-gray-300" required>
                <textarea name="description" placeholder="Deskripsi" class="md:col-span-2 mt-1 block w-full rounded-md border-gray-300"></textarea>
                <input type="number" name="price" placeholder="Harga" class="mt-1 block w-full rounded-md border-gray-300" required>
                <input type="number" name="quota" placeholder="Kuota" class="mt-1 block w-full rounded-md border-gray-300" required>
                <select name="categoryId" class="mt-1 block w-full rounded-md border-gray-300">
                    <option value="">Pilih Kategori</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?php echo $category['id']; ?>"><?php echo htmlspecialchars($category['name']); ?></option>
                    <?php endforeach; ?>
                </select>
                <select name="chefId" class="mt-1 block w-full rounded-md border-gray-300">
                     <option value="">Pilih Chef</option>
                    <?php foreach ($chefs as $chef): ?>
                        <option value="<?php echo $chef['id']; ?>"><?php echo htmlspecialchars($chef['name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mt-6">
                <button type="submit" name="add_activity" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">Tambah Aktivitas</button>
            </div>
        </form>
    </div>
</div>