document.querySelectorAll('.gira [data-service]').forEach(link => link.addEventListener('click', () => {
    document.querySelector('#consult select').value = link.dataset.service;
    document.querySelector('#consult input[name=fullname]').focus();
}));