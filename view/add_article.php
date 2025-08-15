<?php
require_once __DIR__ . '/../controller/db_connection.php';
require_once __DIR__ . '/../controller/get_options.php';

$categories = getCategories();
$authors = getAuthors();
?>

<div class="container mx-auto p-4 sm:p-6 lg:p-8">
    <h1 class="text-2xl sm:text-3xl font-bold mb-6">Tambah Artikel Baru</h1>

    <div class="bg-white p-6 rounded-lg shadow-md">
        <form action="dashboard-cooking.php?page=create_article" method="POST">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <input type="text" name="title" placeholder="Judul Artikel" class="mt-1 block w-full rounded-md border-gray-300" required>
                 <select name="authorId" class="mt-1 block w-full rounded-md border-gray-300">
                    <option value="">Pilih Penulis (Admin/Chef)</option>
                    <?php foreach ($authors as $author): ?>
                        <option value="<?php echo $author['id']; ?>"><?php echo htmlspecialchars($author['name']); ?></option>
                    <?php endforeach; ?>
                </select>
                <textarea name="content" placeholder="Konten Artikel" class="md:col-span-2 mt-1 block w-full rounded-md border-gray-300"></textarea>
                <select name="categoryId" class="mt-1 block w-full rounded-md border-gray-300">
                    <option value="">Pilih Kategori</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?php echo $category['id']; ?>"><?php echo htmlspecialchars($category['name']); ?></option>
                    <?php endforeach; ?>
                </select>
                 <input type="text" name="imageUrl" placeholder="URL Gambar" class="mt-1 block w-full rounded-md border-gray-300">
            </div>
            <div class="mt-6">
                <button type="submit" name="add_article" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">Tambah Artikel</button>
            </div>
        </form>
    </div>
</div>