document.addEventListener('DOMContentLoaded', () => {
            const list = document.getElementById('store-list');
            const cards = Array.from(list.querySelectorAll('.store-card'));
            const search = document.getElementById('store-search');
            const city = document.getElementById('city-filter');
            const count = document.getElementById('store-count');
            const empty = document.getElementById('no-stores');
            const button = document.getElementById('detect-location');
            const status = document.getElementById('location-status');
            const filter = () => {
                const term = search.value.trim().toLocaleLowerCase();
                let visible = 0;
                cards.forEach(card => {
                    const match = (!term || card.dataset.search.toLocaleLowerCase().includes(term)) && (!city.value || card.dataset.city === city.value);
                    card.style.display = match ? '' : 'none';
                    if (match) visible++;
                });
                count.textContent = `${visible} ${visible === 1 ? 'showroom' : 'showrooms'}`;
                empty.hidden = visible !== 0;
            };
            search.addEventListener('input', filter);
            city.addEventListener('change', filter);
            const parameters = new URLSearchParams(window.location.search);
            const citySlug = parameters.get('city');
            const selectedCity = Array.from(city.options).find(option => option.value.toLowerCase() === citySlug);
            if (selectedCity) city.value = selectedCity.value;
            filter();

            button.addEventListener('click', () => {
                status.classList.remove('hidden');
                if (!navigator.geolocation) { status.textContent = 'Your browser does not support location services.'; return; }
                button.disabled = true;
                button.querySelector('span').textContent = 'Locating...';
                status.textContent = 'Finding your location...';
                navigator.geolocation.getCurrentPosition(position => {
                    const radians = degrees => degrees * Math.PI / 180;
                    cards.forEach(card => {
                        const lat = card.dataset.lat.trim(), lng = card.dataset.lng.trim();
                        const latitude = Number(lat), longitude = Number(lng);
                        if (!lat || !lng || !Number.isFinite(latitude) || !Number.isFinite(longitude) || Math.abs(latitude) > 90 || Math.abs(longitude) > 180) { card.distance = Infinity; return; }
                        const dLat = radians(latitude - position.coords.latitude), dLng = radians(longitude - position.coords.longitude);
                        const a = Math.sin(dLat / 2) ** 2 + Math.cos(radians(position.coords.latitude)) * Math.cos(radians(latitude)) * Math.sin(dLng / 2) ** 2;
                        card.distance = 6371 * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(Math.max(0, 1 - a)));
                        const badge = card.querySelector('.distance-badge');
                        badge.textContent = `${card.distance.toFixed(2)} km away`;
                        badge.classList.remove('hidden');
                    });
                    cards.slice().sort((a, b) => a.distance - b.distance).forEach(card => list.appendChild(card));
                    status.textContent = 'Showrooms sorted by distance. Distances are approximate.';
                    button.disabled = false;
                    button.querySelector('span').textContent = 'Sort by nearby';
                }, () => {
                    status.textContent = 'Unable to find your location. Please check your location permissions and try again.';
                    button.disabled = false;
                    button.querySelector('span').textContent = 'Sort by nearby';
                });
            });

            if (parameters.get('nearby') === '1') {
                button.click();
            }
        });
