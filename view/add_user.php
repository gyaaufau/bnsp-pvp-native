<?php
require_once __DIR__ . '/../controller/db_connection.php';
require_once __DIR__ . '/../controller/activities_crud.php';

$all_activities = getAllActivities();
?>

<div class="container mx-auto p-4 sm:p-6 lg:p-8">
    <h1 class="text-2xl sm:text-3xl font-bold mb-6">Tambah Pengguna Baru</h1>

    <div class="bg-white p-6 rounded-lg shadow-md">
        <form action="dashboard-cooking.php?page=create_user" method="POST">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">Nama</label>
                    <input type="text" name="name" id="name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                </div>
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                    <input type="email" name="email" id="email" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                </div>
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                    <input type="password" name="password" id="password" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                </div>
                <div>
                    <label for="role" class="block text-sm font-medium text-gray-700">Role</label>
                    <select name="role" id="role" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="STUDENT">Student</option>
                        <option value="CHEF">Chef</option>
                        <option value="ADMIN">Admin</option>
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label for="bio" class="block text-sm font-medium text-gray-700">Bio</label>
                    <textarea name="bio" id="bio" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                </div>
                <div class="md:col-span-2" id="activities-field" style="display: none;">
                    <label for="activities" class="block text-sm font-medium text-gray-700">Daftarkan ke Aktivitas</label>
                    <select name="activities[]" id="activities" multiple class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <?php foreach ($all_activities as $activity): ?>
                            <option value="<?php echo $activity['id']; ?>"><?php echo htmlspecialchars($activity['title']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="mt-6">
                <button type="submit" name="add_user" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">Tambah Pengguna</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const roleSelect = document.getElementById('role');
    const activitiesField = document.getElementById('activities-field');

    function toggleActivitiesField() {
        if (roleSelect.value === 'STUDENT') {
            activitiesField.style.display = 'block';
        } else {
            activitiesField.style.display = 'none';
        }
    }

    // Initial check
    toggleActivitiesField();

    // Listen for changes
    roleSelect.addEventListener('change', toggleActivitiesField);
});
</script>