<?php
if (basename(__FILE__) == basename($_SERVER["SCRIPT_FILENAME"])) {
    exit('File ini tidak untuk diakses langsung.');
}
require_once __DIR__ . '/../controller/db_connection.php';
require_once __DIR__ . '/../controller/articles_crud.php';
require_once __DIR__ . '/../controller/get_options.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action_url = 'dashboard-cooking.php?page=articles';
    if (isset($_POST['add_article'])) {
        createArticle($_POST);
        header("Location: $action_url&status=added");
        exit;
    } elseif (isset($_POST['edit_article'])) {
        updateArticle($_POST);
        header("Location: $action_url&status=updated");
        exit;
    }
}

if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    deleteArticle($_GET['id']);
    header("Location: dashboard-cooking.php?page=articles&status=deleted");
    exit;
}

$searchTerm = $_GET['search'] ?? '';
$articles = getAllArticles($searchTerm);
$categories = getCategories();
$authors = getAuthors();
$edit_article_data = null;
if (isset($_GET['action']) && $_GET['action'] === 'edit' && isset($_GET['id'])) {
    $edit_article_data = getArticleById($_GET['id']);
}
?>

<div class="container mx-auto p-4 sm:p-6 lg:p-8">
    <h1 class="text-2xl sm:text-3xl font-bold mb-6">Manajemen Artikel</h1>

    <?php if (isset($_GET['status'])): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
            <strong class="font-bold">Sukses!</strong>
            <span>
                <?php
                if ($_GET['status'] === 'added') echo 'Artikel berhasil ditambahkan.';
                if ($_GET['status'] === 'updated') echo 'Artikel berhasil diperbarui.';
                if ($_GET['status'] === 'deleted') echo 'Artikel berhasil dihapus.';
                ?>
            </span>
        </div>
    <?php endif; ?>

    <div class="mb-4">
        <a href="dashboard-cooking.php?page=add_article" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
            Tambah Artikel Baru
        </a>
    </div>

    <?php if ($edit_article_data): ?>
    <div class="bg-white p-6 rounded-lg shadow-md mb-8">
        <h2 class="text-xl font-semibold mb-4">Edit Artikel</h2>
        <form action="dashboard-cooking.php?page=edit_article" method="POST">
            <input type="hidden" name="id" value="<?php echo $edit_article_data['id']; ?>">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <input type="text" name="title" placeholder="Judul Artikel" class="mt-1 block w-full rounded-md border-gray-300" value="<?php echo htmlspecialchars($edit_article_data['title'] ?? ''); ?>" required>
                 <select name="authorId" class="mt-1 block w-full rounded-md border-gray-300">
                    <option value="">Pilih Penulis (Admin/Chef)</option>
                    <?php foreach ($authors as $author): ?>
                        <option value="<?php echo $author['id']; ?>" <?php echo ($edit_article_data['authorId'] == $author['id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($author['name']); ?></option>
                    <?php endforeach; ?>
                </select>
                <textarea name="content" placeholder="Konten Artikel" class="md:col-span-2 mt-1 block w-full rounded-md border-gray-300"><?php echo htmlspecialchars($edit_article_data['content'] ?? ''); ?></textarea>
                <select name="categoryId" class="mt-1 block w-full rounded-md border-gray-300">
                    <option value="">Pilih Kategori</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?php echo $category['id']; ?>" <?php echo ($edit_article_data['categoryId'] == $category['id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($category['name']); ?></option>
                    <?php endforeach; ?>
                </select>
                 <input type="text" name="imageUrl" placeholder="URL Gambar" class="mt-1 block w-full rounded-md border-gray-300" value="<?php echo htmlspecialchars($edit_article_data['imageUrl'] ?? ''); ?>">
            </div>
            <div class="mt-6">
                <button type="submit" name="edit_article" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">Update Artikel</button>
                <a href="dashboard-cooking.php?page=articles" class="ml-4 text-gray-600">Batal</a>
            </div>
        </form>
    </div>
    <?php endif; ?>

    <div class="mb-6">
        <form action="dashboard-cooking.php" method="GET">
            <input type="hidden" name="page" value="articles">
            <div class="flex">
                <input type="text" name="search" class="w-full px-4 py-2 border rounded-l-md" placeholder="Cari artikel berdasarkan judul..." value="<?php echo htmlspecialchars($searchTerm); ?>">
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-r-md hover:bg-blue-700">Cari</button>
            </div>
        </form>
    </div>

    <div class="space-y-4">
        <?php if (empty($articles)): ?>
            <div class="text-center py-8 text-gray-500 bg-white rounded-lg shadow-md">
                <p>
                    <?php if (!empty($searchTerm)): ?>
                        Artikel dengan judul "<?php echo htmlspecialchars($searchTerm); ?>" tidak ditemukan.
                    <?php else: ?>
                        Belum ada artikel.
                    <?php endif; ?>
                </p>
            </div>
        <?php else: ?>
            <?php foreach ($articles as $article): ?>
                <div class="bg-white p-4 rounded-lg shadow-md">
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center">
                        <div class="flex items-center mb-4 sm:mb-0">
                             <div class="w-12 h-12 rounded-md bg-blue-100 flex items-center justify-center mr-4 flex-shrink-0">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            </div>
                            <div class="flex-grow">
                                <h3 class="font-semibold text-gray-800"><?php echo htmlspecialchars($article['title']); ?></h3>
                                <p class="text-sm text-gray-500">Diterbitkan pada: <?php echo date('d M Y', strtotime($article['publishedAt'])); ?></p>
                                <p class="text-xs text-gray-500 mt-1">oleh <?php echo htmlspecialchars($article['author_name'] ?? 'N/A'); ?></p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-4 ml-auto sm:ml-0">
                             <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                <?php echo htmlspecialchars($article['category_name'] ?? 'Uncategorized'); ?>
                            </span>
                            <div class="flex space-x-3">
                                <a href="dashboard-cooking.php?page=articles&action=edit&id=<?php echo $article['id']; ?>" class="text-sm font-medium text-indigo-600 hover:text-indigo-800">Edit</a>
                                <a href="dashboard-cooking.php?page=articles&action=delete&id=<?php echo $article['id']; ?>" class="text-sm font-medium text-red-600 hover:text-red-800" onclick="return confirm('Yakin hapus?')">Hapus</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>