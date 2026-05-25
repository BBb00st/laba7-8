// login.js
document.addEventListener('DOMContentLoaded', () => {
    const form = document.querySelector('#login-form');
    const submitBtn = document.querySelector('#submit-btn');
    const messageDiv = document.querySelector('#message');

    if (form) {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();

            const username = document.querySelector('#username').value.trim();
            const password = document.querySelector('#password').value;

            submitBtn.disabled = true;
            submitBtn.textContent = 'Зачекайте...';
            messageDiv.textContent = '';

            try {
                const response = await fetch('login_process.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ username, password })
                });

                if (!response.ok) {
                    throw new Error('Помилка сервера');
                }

                const result = await response.json();

                if (result.success) {
                    window.location.href = 'admin.php';
                } else {
                    messageDiv.textContent = result.message || 'Помилка авторизації.';
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Увійти';
                }
            } catch (error) {
                console.error('Error:', error);
                messageDiv.textContent = 'Не вдалося відправити запит. Спробуйте пізніше.';
                submitBtn.disabled = false;
                submitBtn.textContent = 'Увійти';
            }
        });
    }
});