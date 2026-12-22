document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.querySelector('.nav-toggle');
    const nav = document.querySelector('.main-nav');

    toggle?.addEventListener('click', () => {
        const isOpen = toggle.getAttribute('aria-expanded') === 'true';
        toggle.setAttribute('aria-expanded', String(!isOpen));
        nav?.classList.toggle('is-open', !isOpen);
    });

    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!window.confirm(form.dataset.confirm)) event.preventDefault();
        });
    });

    document.querySelectorAll('[data-auto-submit]').forEach((select) => {
        select.addEventListener('change', () => select.form?.requestSubmit());
    });

    const dialog = document.querySelector('#edit-dialog');
    document.querySelectorAll('.edit-donor').forEach((button) => {
        button.addEventListener('click', () => {
            if (!dialog) return;
            document.querySelector('#edit-id').value = button.dataset.id;
            document.querySelector('#edit-name').value = button.dataset.name;
            document.querySelector('#edit-age').value = button.dataset.age;
            document.querySelector('#edit-group').value = button.dataset.group;
            document.querySelector('#edit-phone').value = button.dataset.phone;
            document.querySelector('#edit-city').value = button.dataset.city;
            dialog.showModal();
        });
    });
    document.querySelector('.close-dialog')?.addEventListener('click', () => dialog?.close());
    dialog?.addEventListener('click', (event) => {
        if (event.target === dialog) dialog.close();
    });
});