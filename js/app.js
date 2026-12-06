// Поиск конференций, запись через AJAX и проверка форм.
const filters = document.querySelector('#conference-filters');
const results = document.querySelector('#conference-results');
const statusText = document.querySelector('#results-status');
const pagination = document.querySelector('#pages');
let searchTimer;
let currentRequest;

// Создаём карточку. textContent защищает от вставки HTML.
function createConferenceCard(conference) {
    const card = document.createElement('article');
    card.className = 'card event-card';
    const artwork = document.createElement('div');
    artwork.className = 'event-art';
    const theme = conference.category.toLowerCase();
    if (['business', 'science'].includes(theme)) artwork.classList.add(theme);
    artwork.textContent = conference.category + ' / CONFHUB';
    const category = document.createElement('span');
    category.className = 'tag';
    category.textContent = conference.category;
    const title = document.createElement('h3');
    title.textContent = conference.title;
    const info = document.createElement('p');
    info.className = 'muted';
    info.textContent = `${conference.city} · ${new Date(conference.starts_at.replace(' ', 'T')).toLocaleDateString('en-GB')}`;
    const link = document.createElement('a');
    link.href = `details.php?id=${encodeURIComponent(conference.id)}`;
    link.className = 'btn';
    link.textContent = 'View details';
    card.append(artwork, category, title, info, link);
    return card;
}

async function loadConferences(page = 1) {
    if (!filters) return;
    if (currentRequest) currentRequest.abort();
    currentRequest = new AbortController();
    const query = new URLSearchParams(new FormData(filters));
    query.set('page', page);
    statusText.textContent = 'Loading conferences...';
    results.replaceChildren();
    pagination.replaceChildren();
    try {
        const response = await fetch(`api/conferences.php?${query}`, {signal: currentRequest.signal});
        if (!response.ok) throw new Error('Server error');
        const data = await response.json();
        statusText.textContent = `${data.total} conference(s) found`;
        if (data.items.length === 0) {
            statusText.textContent = 'No conferences match your filters.';
            return;
        }
        data.items.forEach(event => results.append(createConferenceCard(event)));
        for (let i = 1; i <= data.pages; i++) {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'btn small' + (i === data.page ? '' : ' secondary');
            button.textContent = i;
            button.setAttribute('aria-label', `Page ${i}`);
            button.disabled = i === data.page;
            button.addEventListener('click', () => loadConferences(i));
            pagination.append(button);
        }
    } catch (error) {
        if (error.name !== 'AbortError') statusText.textContent = 'Could not load conferences. Refresh or try again.';
    }
}
if (filters) {
    filters.addEventListener('input', () => {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => loadConferences(1), 250);
    });
    filters.addEventListener('change', () => loadConferences(1));
    loadConferences();
}

// Запись и отмена записи без перезагрузки страницы.
const actionBox = document.querySelector('#registration-action');
if (actionBox) {
    const button = document.querySelector('#registration-button');
    const message = document.querySelector('#registration-message');
    button.addEventListener('click', async () => {
        const registered = actionBox.dataset.registered === '1';
        if (registered && !confirm('Cancel your conference registration?')) return;
        const form = new FormData();
        form.set('csrf', actionBox.dataset.csrf);
        form.set('conference_id', actionBox.dataset.id);
        form.set('action', registered ? 'cancel' : 'join');
        button.disabled = true;
        message.textContent = 'Saving...';
        try {
            const response = await fetch('api/registration.php', {method: 'POST', body: form});
            const result = await response.json();
            if (!response.ok) throw new Error(result.message || 'Request failed');
            actionBox.dataset.registered = result.registered ? '1' : '0';
            actionBox.dataset.available = result.seats;
            document.querySelector('#seats').textContent = result.seats;
            button.textContent = result.registered ? 'Cancel registration' : 'Join conference';
            message.textContent = result.message;
            button.disabled = !result.registered && result.seats <= 0;
        } catch (error) {
            message.textContent = error.message;
            button.disabled = false;
        }
    });
}

// Проверяем совпадение паролей перед отправкой формы.
document.querySelectorAll('form[data-validate]').forEach(form => {
    form.addEventListener('submit', event => {
        const password = form.querySelector('[name="password"]');
        const confirmPassword = form.querySelector('[name="confirm"]');
        if (password && confirmPassword && password.value !== confirmPassword.value) {
            confirmPassword.setCustomValidity('Passwords do not match');
        } else if (confirmPassword) {
            confirmPassword.setCustomValidity('');
        }
        if (!form.reportValidity()) event.preventDefault();
    });
    form.addEventListener('input', event => {
        if (event.target.name === 'confirm') event.target.setCustomValidity('');
    });
});
// Подтверждение удаления.
document.querySelectorAll('[data-confirm]').forEach(form => {
    form.addEventListener('submit', event => {
        if (!confirm(form.dataset.confirm)) event.preventDefault();
    });
});
