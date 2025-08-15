<?php
// Pastikan file ini hanya di-include, bukan dijalankan langsung
if (basename(__FILE__) == basename($_SERVER["SCRIPT_FILENAME"])) {
    exit('File ini tidak untuk diakses langsung.');
}
?>

<h2 class="text-2xl font-semibold mb-4">Selamat Datang, <?php echo htmlspecialchars($_SESSION['name'] ?? 'Admin'); ?>!</h2>
<p class="mb-6">Ini adalah halaman utama dasbor Anda. Pilih menu di sebelah kiri untuk mengelola konten website.</p>

<!-- Stats will be loaded via JS, but can have a placeholder -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h3 class="font-semibold">Total Aktivitas</h3>
        <p class="text-2xl" id="totalActivities">...</p>
    </div>
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h3 class="font-semibold">Total Artikel</h3>
        <p class="text-2xl" id="totalArticles">...</p>
    </div>
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h3 class="font-semibold">Total Pengguna</h3>
        <p class="text-2xl" id="totalUsers">...</p>
    </div>
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h3 class="font-semibold">Total Kontak</h3>
        <p class="text-2xl" id="totalContacts">...</p>
    </div>
</div>

<script>
// Simple script to fetch stats
document.addEventListener('DOMContentLoaded', function() {
    // Only fetch if these elements exist on the page
    if (document.getElementById('totalActivities')) {
        fetch('/controller/get_stats.php')
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    document.getElementById('totalActivities').textContent = result.data.totalActivities;
                    document.getElementById('totalArticles').textContent = result.data.totalArticles;
                    document.getElementById('totalUsers').textContent = result.data.totalUsers;
                    document.getElementById('totalContacts').textContent = result.data.totalContacts;
                }
            }).catch(error => {
                console.error("Error fetching stats:", error);
                // Set to 0 on error
                document.getElementById('totalActivities').textContent = '0';
                document.getElementById('totalArticles').textContent = '0';
                document.getElementById('totalUsers').textContent = '0';
                document.getElementById('totalContacts').textContent = '0';
            });
    }
});
</script>