document.addEventListener('DOMContentLoaded', () => {
    const cityLabel = document.querySelector('.js-current-city');
    const cityButtons = document.querySelectorAll('[data-city]');

    cityButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            const chosenCity = btn.dataset.city;

            // Обновляем текст в шапке и активный пункт
            if (cityLabel) {
                cityLabel.textContent = chosenCity;
            }
            cityButtons.forEach(item => item.classList.remove('active'));
            btn.classList.add('active');

            // Сохраняем выбор в cookie на 30 дней, чтобы PHP видел его на всех страницах
            document.cookie = `selected_city=${encodeURIComponent(chosenCity)}; path=/; max-age=${60 * 60 * 24 * 30}`;
        });
    });
});