


document.addEventListener('DOMContentLoaded', function () {

    // Fitur tampil dan sembunyikan password.
    const toggleButtons = document.querySelectorAll('[data-toggle-password]');

    toggleButtons.forEach(function (button) {
        button.addEventListener('click', function () {
            const targetId = button.getAttribute('data-toggle-password');
            const passwordInput = document.getElementById(targetId);

            if (!passwordInput) return;

            const isPassword = passwordInput.type === 'password';

            passwordInput.type = isPassword ? 'text' : 'password';
            button.textContent = isPassword ? 'Sembunyikan' : 'Lihat';
        });
    });

    // Validasi formulir registrasi.
    const registerForm = document.querySelector('#registerForm');

    if (registerForm) {
        registerForm.addEventListener('submit', function (event) {
            const password = document.querySelector('#password');
            const confirmPassword = document.querySelector('#confirm_password');

            if (password && password.value.length < 8) {
                event.preventDefault();
                alert('Password minimal harus 8 karakter.');
                password.focus();
                return;
            }

            if (
                password &&
                confirmPassword &&
                password.value !== confirmPassword.value
            ) {
                event.preventDefault();
                alert('Konfirmasi password tidak sama.');
                confirmPassword.focus();
            }
        });
    }

});
