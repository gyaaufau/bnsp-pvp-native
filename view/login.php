<?php
session_start();

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard-cooking.php');
    exit();
}

include 'layout.php';

ob_start();
?>

<div class="min-h-screen gradient-bg flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
        <div class="glass-effect rounded-2xl p-8 shadow-2xl">
            <div class="text-center">
                <div class="mb-4">
                    <div class="w-16 h-16 mx-auto bg-white/20 rounded-full flex items-center justify-center">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                    </div>
                </div>
                <h2 class="text-3xl font-bold text-white mb-2">
                    Sekolah Memasak Prima
                </h2>
                <p class="text-white/80 mb-8">
                    Masuk ke dashboard admin
                </p>
            </div>

            <?php if (isset($_GET['error'])): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6" role="alert">
                    <span class="block sm:inline">
                        <?php 
                        switch($_GET['error']) {
                            case 'invalid':
                                echo 'Email atau password salah!';
                                break;
                            case 'required':
                                echo 'Email dan password harus diisi!';
                                break;
                            case 'system':
                                echo 'Terjadi kesalahan sistem!';
                                break;
                            default:
                                echo 'Terjadi kesalahan!';
                        }
                        ?>
                    </span>
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['success']) && $_GET['success'] == 'registered'): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6" role="alert">
                    <span class="block sm:inline">Registrasi berhasil! Silakan login.</span>
                </div>
            <?php endif; ?>

            <form class="space-y-6" action="../controller/login_process.php" method="POST">
                <div>
                    <label for="email" class="block text-sm font-medium text-white mb-2">
                        Email
                    </label>
                    <input 
                        id="email" 
                        name="email" 
                        type="email" 
                        required 
                        class="w-full px-4 py-3 rounded-lg border border-white/20 bg-white/10 text-white placeholder-white/60 focus:outline-none focus:ring-2 focus:ring-white/50 focus:border-transparent transition duration-200"
                        placeholder="Masukkan email Anda"
                    >
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-white mb-2">
                        Password
                    </label>
                    <input 
                        id="password" 
                        name="password" 
                        type="password" 
                        required 
                        class="w-full px-4 py-3 rounded-lg border border-white/20 bg-white/10 text-white placeholder-white/60 focus:outline-none focus:ring-2 focus:ring-white/50 focus:border-transparent transition duration-200"
                        placeholder="Masukkan password Anda"
                    >
                </div>

                <div>
                    <button 
                        type="submit" 
                        class="w-full bg-white text-gray-800 py-3 px-4 rounded-lg font-semibold hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-purple-600 transition duration-200 transform hover:scale-105"
                    >
                        Masuk
                    </button>
                </div>

                <div class="text-center">
                    <p class="text-white/80">
                        Belum punya akun? 
                        <a href="register.php" class="text-white font-semibold hover:text-white/80 transition duration-200">
                            Daftar di sini
                        </a>
                    </p>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
renderLayout('Login - Sekolah Memasak Prima', $content);
?>
