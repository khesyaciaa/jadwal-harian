<div x-data="scheduleModal({ endpoint: @js(url('/schedules')), hasErrors: @js($errors->any()), oldId: @js(old('schedule_id')), old: @js(old()) })" x-init="restore()" @open-schedule.window="showCreate($event.detail.date)" @edit-schedule.window="showEdit($event.detail)" @keydown.escape.window="close()" x-cloak>
    <div x-show="open" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/40 p-4 backdrop-blur-sm" @click.self="close()">
        <section x-show="open" x-transition class="max-h-[92vh] w-full max-w-lg overflow-y-auto rounded-3xl bg-white p-6 shadow-2xl sm:p-8" role="dialog" aria-modal="true" aria-labelledby="schedule-modal-title">
            <div class="mb-6 flex items-start justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[.16em] text-violet-600">Rencanakan harimu</p>
                    <h2 id="schedule-modal-title" class="mt-1 font-display text-2xl font-extrabold text-slate-900" x-text="editing ? 'Edit jadwal' : 'Jadwal baru'"></h2>
                </div>
                <button type="button" @click="close()" class="grid size-10 place-items-center rounded-xl bg-slate-50 text-xl text-slate-400 hover:bg-slate-100" aria-label="Tutup">×</button>
            </div>

            @if ($errors->any())
                <div class="mb-4 rounded-xl border border-rose-100 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                    <p class="font-semibold">Periksa kembali data jadwal:</p>
                    <ul class="mt-1 list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif

            <form method="POST" :action="action" class="space-y-4">
                @csrf
                <input type="hidden" name="_method" value="PUT" :disabled="!editing">
                <input type="hidden" name="schedule_id" :value="editingId || ''">
                <div>
                    <label for="schedule-title" class="mb-1.5 block text-sm font-semibold text-slate-700">Nama jadwal</label>
                    <input id="schedule-title" name="title" type="text" x-model="title" maxlength="120" required placeholder="Contoh: Meeting dengan tim" class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none transition placeholder:text-slate-300 focus:border-violet-400 focus:ring-4 focus:ring-violet-50">
                    @error('title')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="schedule-type" class="mb-1.5 block text-sm font-semibold text-slate-700">Tipe</label>
                    <select id="schedule-type" name="type" x-model="type" required class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-violet-400 focus:ring-4 focus:ring-violet-50">
                        <option value="todo">To Do</option><option value="event">Event</option><option value="reminder">Reminder</option>
                    </select>
                </div>
                <div>
                    <label for="schedule-date" class="mb-1.5 block text-sm font-semibold text-slate-700">Tanggal</label>
                    <input id="schedule-date" name="date" type="date" x-model="date" required class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-violet-400 focus:ring-4 focus:ring-violet-50">
                    @error('date')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="schedule-start" class="mb-1.5 block text-sm font-semibold text-slate-700">Mulai</label>
                        <input id="schedule-start" name="start_time" type="time" x-model="startTime" required class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-violet-400 focus:ring-4 focus:ring-violet-50">
                    </div>
                    <div>
                        <label for="schedule-end" class="mb-1.5 block text-sm font-semibold text-slate-700">Selesai</label>
                        <input id="schedule-end" name="end_time" type="time" x-model="endTime" required class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-violet-400 focus:ring-4 focus:ring-violet-50">
                        @error('end_time')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div>
                    <label for="schedule-participants" class="mb-1.5 block text-sm font-semibold text-slate-700">Peserta <span class="font-normal text-slate-400">(pisahkan dengan koma)</span></label>
                    <input id="schedule-participants" type="text" x-model="participantsText" placeholder="Nama peserta, Nama lainnya" class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none placeholder:text-slate-300 focus:border-violet-400 focus:ring-4 focus:ring-violet-50">
                    <template x-for="(person, index) in participantList" :key="index"><input type="hidden" name="participants[]" :value="person"></template>
                </div>
                <div>
                    <label for="schedule-notes" class="mb-1.5 block text-sm font-semibold text-slate-700">Catatan <span class="font-normal text-slate-400">(opsional)</span></label>
                    <textarea id="schedule-notes" name="notes" x-model="notes" rows="3" maxlength="2000" placeholder="Tambahkan detail kecil..." class="w-full resize-none rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none placeholder:text-slate-300 focus:border-violet-400 focus:ring-4 focus:ring-violet-50"></textarea>
                </div>
                <input type="hidden" name="is_completed" :value="completed ? 1 : 0">
                <label class="flex items-center gap-2 text-sm font-medium text-slate-600"><input type="checkbox" x-model="completed" class="size-4 rounded border-slate-300 text-violet-600 focus:ring-violet-500"> Tandai selesai</label>
                <div class="flex gap-3 pt-2">
                    <button type="button" @click="close()" class="flex-1 rounded-xl border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">Batal</button>
                    <button type="submit" class="flex-1 rounded-xl bg-slate-900 px-4 py-3 text-sm font-semibold text-white shadow-lg shadow-slate-200 transition hover:bg-violet-700" x-text="editing ? 'Simpan perubahan' : 'Buat jadwal'"></button>
                </div>
            </form>
            <form x-show="editing" :action="deleteAction" method="POST" class="mt-3 text-center" @submit.prevent="if (confirm('Hapus jadwal ini?')) $el.submit()">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-xs font-semibold text-rose-500 hover:text-rose-700">Hapus jadwal</button>
            </form>
        </section>
    </div>
</div>
