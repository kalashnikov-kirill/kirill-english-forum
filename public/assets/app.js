const menu = document.getElementById('menu');
menu.addEventListener('click', () => {
    const open = document.querySelector('.bar').classList.toggle('open');
    menu.setAttribute('aria-expanded', String(open));
});
const toast = document.querySelector('.toast');
let timeout;
function notify(text) {
    clearTimeout(timeout);
    toast.textContent = text;
    toast.hidden = false;
    timeout = setTimeout(() => {toast.hidden = true}, 2600);
}
for (const form of document.querySelectorAll('form[data-toggle]')) {
    form.addEventListener('submit', async event => {
        if (location.pathname === '/bookmarks') return;
        event.preventDefault();
        const button = form.querySelector('button');
        if (button.disabled) return;
        button.disabled = true;
        try {
            const response = await fetch(form.action, {method: 'POST', body: new FormData(form), headers: {Accept:'application/json'}});
            if (!response.ok) throw new Error();
            const result = await response.json();
            button.setAttribute('aria-pressed', String(result.active));
            if (form.dataset.toggle === 'bookmark') {
                button.title = result.active ? 'Убрать из закладок' : 'Добавить в закладки';
                notify(result.active ? 'Тема добавлена в закладки' : 'Тема удалена из закладок');
            } else {
                button.querySelector('span').textContent = result.count;
            }
        } catch {
            notify('Не удалось сохранить. Обновите страницу и попробуйте снова.');
        } finally {
            button.disabled = false;
        }
    });
}
