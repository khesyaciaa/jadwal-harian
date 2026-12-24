import './bootstrap';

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
