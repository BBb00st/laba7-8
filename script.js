// script.js
document.addEventListener('DOMContentLoaded', () => {
    
    // === ІНІЦІАЛІЗАЦІЯ СЛАЙДЕРА SWIPER ===
    if (document.querySelector('.mySwiper')) {
        const swiper = new Swiper('.mySwiper', {
            loop: true,
            autoplay: {
                delay: 3000,
                disableOnInteraction: false,
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            slidesPerView: 1,
            spaceBetween: 20,
            breakpoints: {
                640: { slidesPerView: 1, spaceBetween: 20 },
                778: { slidesPerView: 1, spaceBetween: 30 },
                1024: { slidesPerView: 1, spaceBetween: 40 }
            }
        });
    }

    // === ОБРОБКА ФОРМИ ПІДПИСКИ ===
    const form = document.querySelector('#subscription-form');
    
    if (form) {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const emailInput = form.querySelector('input[type="email"]');
            const email = emailInput ? emailInput.value.trim() : '';
            
            if (!email) {
                alert('Будь ласка, введіть email!');
                return;
            }
            
            const formData = { email: email };
            
            try {
                const response = await fetch('subscriptions.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(formData)
                });
                
                if (!response.ok) {
                    throw new Error('Помилка сервера');
                }
                
                const result = await response.json();
                
                if (result.success) {
                    alert(result.message || 'Підписка успішно оформлена!');
                    form.reset();
                } else {
                    alert(result.message || 'Сталася помилка при підписці.');
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Не вдалося відправити запит. Перевірте з’єднання з сервером.');
            }
        });
    }
});