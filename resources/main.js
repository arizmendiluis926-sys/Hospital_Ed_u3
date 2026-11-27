// ==========================================================================
// Scripts interactivos - Hospital Vida Plena (main.js)
// ==========================================================================
document.addEventListener('DOMContentLoaded', () => {

    // 1. Filtrado dinámico de tarjetas / filas (servicios, especialidades, doctores, usuarios)
    const filterInput = document.getElementById('filter-items');
    const cards = document.querySelectorAll('.filter-card');
    if (filterInput) {
        filterInput.addEventListener('input', (e) => {
            const term = e.target.value.toLowerCase().trim();
            cards.forEach((card) => {
                const name = (card.getAttribute('data-nombre') || '').toLowerCase();
                card.classList.toggle('display-none', !name.includes(term));
            });
        });
    }

    // 2. Modal de detalle de una especialidad
    const modalEl = document.getElementById('infoModal');
    if (modalEl) {
        const modal = new bootstrap.Modal(modalEl);
        document.querySelectorAll('.btn-info-item').forEach((btn) => {
            btn.addEventListener('click', () => {
                document.getElementById('infoModalLabel').textContent = btn.dataset.title;
                document.getElementById('infoModalBody').textContent = btn.dataset.text;
                modal.show();
            });
        });
    }

    // 3. Confirmación antes de eliminar (formularios con data-confirm)
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (e) => {
            if (!window.confirm(form.dataset.confirm)) e.preventDefault();
        });
    });

    // 4. Mostrar / ocultar contraseña
    document.querySelectorAll('.btn-toggle-password').forEach((btn) => {
        btn.addEventListener('click', () => {
            const input = document.getElementById(btn.dataset.target);
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.innerHTML = show ? '<i class="fa-solid fa-eye-slash"></i>' : '<i class="fa-solid fa-eye"></i>';
        });
    });

    // 5. Formulario de contacto (validación y mensaje en el DOM; no envía datos)
    const contactForm = document.getElementById('contact-form');
    const feedback = document.getElementById('contact-feedback');
    if (contactForm && feedback) {
        contactForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const email = document.getElementById('contactEmail');
            if (!contactForm.checkValidity()) {
                feedback.innerHTML = '<div class="alert alert-warning mb-0">Completa todos los campos con datos válidos.</div>';
                return;
            }
            const box = document.createElement('div');
            box.className = 'alert alert-success mb-0';
            box.append('Gracias por escribirnos. Responderemos a ');
            const strong = document.createElement('strong');
            strong.textContent = email.value;
            box.append(strong);
            feedback.replaceChildren(box);
            contactForm.reset();
            setTimeout(() => { feedback.replaceChildren(); }, 6000);
        });
    }
});
