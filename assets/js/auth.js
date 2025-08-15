// Validasi konfirmasi password
const passwordInput = document.getElementById('password');
const confirmPasswordInput = document.getElementById('confirm_password');

if (passwordInput && confirmPasswordInput) {
    confirmPasswordInput.addEventListener('input', function () {
        if (passwordInput.value !== this.value) {
            this.setCustomValidity('Password tidak cocok');
        } else {
            this.setCustomValidity('');
        }
    });

    passwordInput.addEventListener('input', function () {
        if (confirmPasswordInput.value && this.value !== confirmPasswordInput.value) {
            confirmPasswordInput.setCustomValidity('Password tidak cocok');
        } else {
            confirmPasswordInput.setCustomValidity('');
        }
    });
}