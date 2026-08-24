document.addEventListener('DOMContentLoaded', () => {
    if (window.lucide) {
        window.lucide.createIcons();
    }

    const token = document.querySelector('meta[name="csrf-token"]')?.content;

    document.addEventListener('submit', (event) => {
        const form = event.target;
        if (!(form instanceof HTMLFormElement)) return;

        const message = form.dataset.confirm;
        if (message && !form.dataset.confirmed) {
            event.preventDefault();
            Swal.fire({
                icon: 'question',
                title: message,
                showCancelButton: true,
                confirmButtonText: 'Ya',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#f97316'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.dataset.confirmed = 'true';
                    form.requestSubmit();
                }
            });
            return;
        }

        const button = form.querySelector('[data-loading]');
        if (button) {
            button.dataset.originalText = button.innerHTML;
            button.innerHTML = button.dataset.loading;
            button.disabled = true;
        }
    });

    let cartTimer = null;
    document.querySelectorAll('.cart-quantity, .cart-note').forEach((input) => {
        const eventName = input.classList.contains('cart-note') ? 'blur' : 'change';
        input.addEventListener(eventName, () => {
            clearTimeout(cartTimer);
            cartTimer = setTimeout(() => updateCart(input), 200);
        });
    });

    async function updateCart(input) {
        const row = input.closest('[data-cart-row]');
        const quantity = row.querySelector('.cart-quantity').value;
        const note = row.querySelector('.cart-note').value;
        const url = input.dataset.url;

        try {
            const response = await fetch(url, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': token
                },
                body: JSON.stringify({ quantity, note })
            });

            const payload = await response.json();
            if (!response.ok) throw new Error(payload.message || 'Keranjang gagal diperbarui.');

            row.querySelector('[data-subtotal]').textContent = payload.subtotal;
            document.querySelector('[data-cart-total]').textContent = payload.total;
        } catch (error) {
            Swal.fire({ icon: 'error', title: error.message });
        }
    }

    const countdown = document.querySelector('[data-countdown]');
    if (countdown) {
        let seconds = Number.parseInt(countdown.dataset.countdown || '0', 10);
        const renderCountdown = () => {
            const minute = Math.floor(Math.max(seconds, 0) / 60).toString().padStart(2, '0');
            const second = Math.floor(Math.max(seconds, 0) % 60).toString().padStart(2, '0');
            countdown.textContent = `${minute}:${second}`;
            seconds -= 1;
        };
        renderCountdown();
        setInterval(renderCountdown, 1000);
    }

    if (window.pempekOrderStatusUrl) {
        setInterval(async () => {
            try {
                const response = await fetch(window.pempekOrderStatusUrl, { headers: { 'Accept': 'application/json' } });
                const payload = await response.json();
                const badge = document.querySelector('[data-order-badge]');
                if (badge) {
                    badge.className = `badge text-bg-${payload.status_badge}`;
                    badge.textContent = payload.status_label;
                }
                if (countdown && payload.seconds_remaining >= 0) {
                    countdown.dataset.countdown = payload.seconds_remaining;
                }
            } catch (error) {
                console.warn(error);
            }
        }, 5000);
    }

    if (window.pempekCashierPollUrl) {
        let latestCode = null;
        setInterval(async () => {
            try {
                const response = await fetch(window.pempekCashierPollUrl, { headers: { 'Accept': 'application/json' } });
                const payload = await response.json();
                document.querySelectorAll('[data-waiting-count]').forEach((node) => node.textContent = payload.waiting_count);

                if (payload.latest_code && latestCode && payload.latest_code !== latestCode) {
                    Swal.fire({
                        icon: 'info',
                        title: 'Pesanan baru',
                        text: payload.latest_code,
                        confirmButtonText: 'Buka',
                        confirmButtonColor: '#f97316'
                    }).then((result) => {
                        if (result.isConfirmed && payload.latest_url) window.location.href = payload.latest_url;
                    });
                }
                latestCode = payload.latest_code || latestCode;
            } catch (error) {
                console.warn(error);
            }
        }, 8000);
    }
});
