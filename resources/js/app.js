import './bootstrap';

function navigateSchedulePage(url, updateHistory = true) {
    const container = document.getElementById('schedule-content');

    if (!container) {
        window.location.assign(url);
        return;
    }

    container.setAttribute('aria-busy', 'true');

    fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
        .then((response) => {
            if (!response.ok) {
                throw new Error(`Calendar navigation failed with status ${response.status}`);
            }

            return response.text();
        })
        .then((html) => {
            const page = new DOMParser().parseFromString(html, 'text/html');
            const replacement = page.getElementById('schedule-content');

            if (!replacement) {
                throw new Error('The schedule page content was not found in the response');
            }

            const scrollX = window.scrollX;
            const scrollY = window.scrollY;

            container.innerHTML = replacement.innerHTML;
            container.setAttribute('aria-busy', 'false');
            document.title = page.title;

            if (updateHistory) {
                window.history.pushState({ schedulePage: true }, '', url);
            }

            window.requestAnimationFrame(() => window.scrollTo(scrollX, scrollY));
        })
        .catch((error) => {
            container.setAttribute('aria-busy', 'false');
            console.error('Unable to update the schedule without reloading.', error);
            window.location.assign(url);
        });
}

document.addEventListener('click', (event) => {
    const target = event.target;
    const link = target instanceof Element ? target.closest('a[data-calendar-navigation]') : null;

    if (
        !link
        || event.defaultPrevented
        || event.button !== 0
        || event.metaKey
        || event.ctrlKey
        || event.shiftKey
        || event.altKey
        || link.target
        || link.hasAttribute('download')
    ) {
        return;
    }

    const destination = new URL(link.href, window.location.href);

    if (destination.origin !== window.location.origin || destination.pathname !== window.location.pathname) {
        return;
    }

    event.preventDefault();
    navigateSchedulePage(destination.href);
});

document.addEventListener('submit', (event) => {
    const form = event.target;

    if (!(form instanceof HTMLFormElement) || !form.matches('form[data-calendar-navigation]')) {
        return;
    }

    event.preventDefault();

    const destination = new URL(form.action, window.location.href);
    destination.search = new URLSearchParams(new FormData(form)).toString();
    navigateSchedulePage(destination.href);
});

window.addEventListener('popstate', () => navigateSchedulePage(window.location.href, false));

window.noteEditor = function noteEditor() {
    return {
        sync() {
            this.$refs.content.value = this.$refs.editor.innerHTML;
        },
        format(command, value = null) {
            this.$refs.editor.focus();
            document.execCommand(command, false, value);
            this.sync();
        },
    };
};

window.scheduleModal = function scheduleModal(options = {}) {
    const endpoint = options.endpoint || '/schedules';
    const modal = {
        open: false,
        editing: false,
        editingId: null,
        title: '',
        type: 'todo',
        date: '',
        startTime: '09:00',
        endTime: '10:00',
        participantsText: '',
        notes: '',
        completed: false,
        get action() {
            return this.editingId ? `${endpoint}/${this.editingId}` : endpoint;
        },
        get deleteAction() {
            return `${endpoint}/${this.editingId}`;
        },
        get participantList() {
            return this.participantsText.split(',').map((name) => name.trim()).filter(Boolean);
        },
        showCreate(date) {
            this.editing = false;
            this.editingId = null;
            this.title = '';
            this.type = 'todo';
            this.date = date;
            this.startTime = '09:00';
            this.endTime = '10:00';
            this.participantsText = '';
            this.notes = '';
            this.completed = false;
            this.open = true;
        },
        showEdit(schedule) {
            this.editing = true;
            this.editingId = schedule.id;
            this.title = schedule.title || '';
            this.type = schedule.type || 'todo';
            this.date = String(schedule.date || '').slice(0, 10);
            this.startTime = String(schedule.start_time || '09:00').slice(0, 5);
            this.endTime = String(schedule.end_time || '10:00').slice(0, 5);
            this.participantsText = (schedule.participants || []).join(', ');
            this.notes = schedule.notes || '';
            this.completed = Boolean(schedule.is_completed);
            this.open = true;
        },
        close() {
            this.open = false;
        },
        restore() {
            if (!options.hasErrors) return;

            const old = options.old || {};
            this.editingId = options.oldId || null;
            this.editing = Boolean(this.editingId);
            this.title = old.title || '';
            this.type = old.type || 'todo';
            this.date = old.date || '';
            this.startTime = old.start_time || '09:00';
            this.endTime = old.end_time || '10:00';
            this.participantsText = Array.isArray(old.participants) ? old.participants.join(', ') : '';
            this.notes = old.notes || '';
            this.completed = old.is_completed === '1' || old.is_completed === 1;
            this.open = true;
        },
    };

    return modal;
};
