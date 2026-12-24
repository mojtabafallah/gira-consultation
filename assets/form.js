document.addEventListener('click', event => {
    const link = event.target.closest('.gira-consultation [data-service]');
    if (!link) return;

    const form = link.closest('.gira-consultation').querySelector('.gira-form');
    form.elements.service.value = link.dataset.service;
    form.elements.fullname.focus();
});