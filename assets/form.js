document.addEventListener('click', event => {
    const link = event.target.closest('.gira-consultation [data-service]');
    if (!link) return;

    const form = link.closest('.gira-consultation').querySelector('.gira-form');
    form.elements.service.value = link.dataset.service;
    form.elements.fullname.focus();
});

// رویداد روی سند ثبت می‌شود تا فرم‌هایی که المنتور بعداً می‌سازد نیز کار کنند.
document.addEventListener('submit', async event => {
    const form = event.target;
    if (!form.matches('.gira-form[data-endpoint]')) return;

    event.preventDefault();
    if (form.getAttribute('aria-busy') === 'true') return;

    const button = form.querySelector('button[type="submit"]');
    const message = form.querySelector('.gira-message');
    const body = new FormData(form);
    body.set('action', 'gira_submit');

    const show = (text, success) => {
        const notice = document.createElement('div');
        notice.setAttribute('role', success ? 'status' : 'alert');
        notice.textContent = text;
        message.replaceChildren(notice);
    };

    form.setAttribute('aria-busy', 'true');
    button.disabled = true;
    message.textContent = 'در حال ارسال…';

    try {
        const response = await fetch(form.dataset.endpoint, { method: 'POST', body });
        const result = await response.json();
        if (typeof result?.data?.message !== 'string') {
            throw new Error('Unexpected response');
        }

        const saved = response.ok && result.success === true;
        if (saved) form.reset();
        show(result.data.message, saved);
    } catch {
        show('پاسخ سرور دریافت نشد. اتصال اینترنت را بررسی کنید.', false);
    } finally {
        button.disabled = false;
        form.removeAttribute('aria-busy');
    }
});