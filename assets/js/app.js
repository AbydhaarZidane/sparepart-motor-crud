document.addEventListener('DOMContentLoaded', () => {
    const navbar = document.querySelector('[data-navbar]');
    const navToggle = document.querySelector('[data-nav-toggle]');
    const navLinks = document.querySelector('[data-nav-links]');

    if (navbar && navToggle && navLinks) {
        navToggle.addEventListener('click', () => {
            const isOpen = navbar.classList.toggle('is-open');
            navToggle.setAttribute('aria-expanded', String(isOpen));
        });
    }

    document.querySelectorAll('[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            const message = form.getAttribute('data-confirm') || 'Yakin ingin melanjutkan aksi ini?';
            if (!window.confirm(message)) {
                event.preventDefault();
            }
        });
    });

    document.querySelectorAll('[data-image-input]').forEach((input) => {
        const previewId = input.getAttribute('data-preview-target');
        const preview = previewId ? document.getElementById(previewId) : null;
        const allowed = (input.getAttribute('data-allowed') || 'jpg,jpeg,png,webp').split(',');
        const maxSize = Number(input.getAttribute('data-max-size') || 2097152);
        const message = document.querySelector(`[data-file-message="${input.id}"]`);

        input.addEventListener('change', () => {
            const file = input.files && input.files[0] ? input.files[0] : null;

            if (!file) {
                if (message) message.textContent = 'Belum ada gambar baru yang dipilih.';
                if (preview) preview.classList.remove('has-image');
                return;
            }

            const extension = file.name.split('.').pop().toLowerCase();
            if (!allowed.includes(extension)) {
                input.value = '';
                if (message) message.textContent = 'Format tidak didukung. Gunakan JPG, JPEG, PNG, atau WEBP.';
                if (preview) preview.classList.remove('has-image');
                return;
            }

            if (file.size > maxSize) {
                input.value = '';
                if (message) message.textContent = 'Ukuran gambar terlalu besar. Maksimal 2 MB.';
                if (preview) preview.classList.remove('has-image');
                return;
            }

            if (message) {
                message.textContent = `${file.name} siap diupload.`;
            }

            if (preview) {
                const reader = new FileReader();
                reader.addEventListener('load', () => {
                    preview.style.backgroundImage = `linear-gradient(rgba(0,0,0,0.12), rgba(0,0,0,0.38)), url("${reader.result}")`;
                    preview.classList.add('has-image');
                });
                reader.readAsDataURL(file);
            }
        });
    });

    document.querySelectorAll('[data-price-input]').forEach((input) => {
        const outputId = input.getAttribute('data-price-output');
        const output = outputId ? document.getElementById(outputId) : null;

        const renderPrice = () => {
            if (!output) return;
            const value = Number(input.value || 0);
            output.textContent = value > 0
                ? new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(value)
                : 'Preview harga akan muncul di sini.';
        };

        input.addEventListener('input', renderPrice);
        renderPrice();
    });

    document.querySelectorAll('.flash').forEach((flash) => {
        window.setTimeout(() => {
            flash.classList.add('flash-hide');
        }, 4200);
    });
});
