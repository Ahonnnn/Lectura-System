@props(['courses'])

<div x-show="openAddTask"
     x-cloak
     @keydown.escape.window="openAddTask = false"
     role="dialog"
     aria-modal="true"
     aria-labelledby="modal-add-task-title"
     class="fixed inset-0 z-50 flex items-end sm:items-center justify-center sm:p-4 bg-primary/30">

    <div @click.outside="openAddTask = false"
         x-data="{
            taskType: '{{ old('task_type', 'individu') }}',
            waReminder: {{ old('wa_reminder', true) ? 'true' : 'false' }},
            selectedFileName: ''
         }"
         class="w-full sm:max-w-lg rounded-t-lg sm:rounded-lg bg-surface border border-neutral-border flex flex-col max-h-[92vh] overflow-hidden">

        <!-- Header -->
        <header class="px-5 py-4 sm:px-6 border-b border-neutral-border flex items-center justify-between gap-3 shrink-0">
            <h2 id="modal-add-task-title" class="font-title text-title-md text-on-surface">Tambah tugas baru</h2>
            <button type="button"
                    @click="openAddTask = false"
                    aria-label="Tutup modal"
                    class="w-11 h-11 rounded-md text-text-muted hover:text-on-surface hover:bg-canvas inline-flex items-center justify-center transition-colors duration-state-change shrink-0">
                <i data-lucide="x" class="w-4 h-4 stroke-[1.5]"></i>
            </button>
        </header>

        <!-- Form Body -->
        <form id="add-task-form"
              action="{{ route('tasks.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="px-5 py-5 sm:px-6 flex flex-col gap-4 overflow-y-auto">
            @csrf

            <input type="hidden" name="task_type" :value="taskType">
            <input type="hidden" name="wa_reminder" :value="waReminder ? 1 : 0">

            <!-- Judul Tugas -->
            <div class="flex flex-col gap-1.5">
                <label for="task-title" class="font-label text-label-lg text-on-surface">Judul tugas</label>
                <input id="task-title"
                       name="title"
                       type="text"
                       required
                       value="{{ old('title') }}"
                       placeholder="Laporan Praktikum Laravel CRUD"
                       class="min-h-[44px] w-full rounded-md border border-neutral-border bg-surface px-3.5 py-2.5 font-body text-body-md text-on-surface placeholder:text-text-muted focus:border-primary focus:ring-0">
                @error('title')
                    <span class="font-label text-label-sm text-error">{{ $message }}</span>
                @enderror
            </div>

            <!-- Mata Kuliah & Jenis Tugas -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div class="flex flex-col gap-1.5">
                    <label for="task-course" class="font-label text-label-lg text-on-surface">Mata kuliah</label>
                    <select id="task-course"
                            name="course_id"
                            class="min-h-[44px] w-full rounded-md border border-neutral-border bg-surface px-3 font-body text-body-md text-on-surface focus:border-primary focus:ring-0">
                        <option value="">Umum / Tanpa Mata Kuliah</option>
                        @foreach ($courses as $course)
                            <option value="{{ $course->id }}" @selected(old('course_id') == $course->id)>
                                {{ $course->code }} — {{ $course->title }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex flex-col gap-1.5">
                    <span class="font-label text-label-lg text-on-surface">Jenis tugas</span>
                    <div class="grid grid-cols-2 gap-2" role="radiogroup" aria-label="Jenis tugas">
                        <button type="button"
                                @click="taskType = 'individu'"
                                :class="taskType === 'individu'
                                    ? 'bg-primary text-on-primary border-primary'
                                    : 'bg-surface text-text-muted border-neutral-border hover:text-on-surface'"
                                class="min-h-[44px] rounded-md font-label text-label-sm border transition-colors duration-state-change">
                            Individu
                        </button>
                        <button type="button"
                                @click="taskType = 'kelompok'"
                                :class="taskType === 'kelompok'
                                    ? 'bg-primary text-on-primary border-primary'
                                    : 'bg-surface text-text-muted border-neutral-border hover:text-on-surface'"
                                class="min-h-[44px] rounded-md font-label text-label-sm border transition-colors duration-state-change">
                            Kelompok
                        </button>
                    </div>
                </div>
            </div>

            <!-- Tenggat Tanggal & Waktu -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div class="flex flex-col gap-1.5">
                    <label for="task-due-date" class="font-label text-label-lg text-on-surface">Tanggal tenggat</label>
                    <input id="task-due-date"
                           name="due_date"
                           type="date"
                           required
                           value="{{ old('due_date', now('Asia/Makassar')->addDays(2)->toDateString()) }}"
                           class="min-h-[44px] w-full rounded-md border border-neutral-border bg-surface px-3 font-body text-body-md text-on-surface tabular-nums focus:border-primary focus:ring-0">
                    @error('due_date')
                        <span class="font-label text-label-sm text-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="task-due-time" class="font-label text-label-lg text-on-surface">Jam tenggat</label>
                    <input id="task-due-time"
                           name="due_time"
                           type="time"
                           value="{{ old('due_time', '23:59') }}"
                           class="min-h-[44px] w-full rounded-md border border-neutral-border bg-surface px-3 font-body text-body-md text-on-surface tabular-nums focus:border-primary focus:ring-0">
                </div>
            </div>

            <!-- File Lampiran (Opsional: Modul / Petunjuk / Materi) -->
            <div class="flex flex-col gap-1.5">
                <label for="task-attachment" class="font-label text-label-lg text-on-surface">
                    File modul / materi <span class="text-text-muted font-normal">(opsional)</span>
                </label>
                <label for="task-attachment"
                       class="min-h-[52px] w-full rounded-md border border-dashed border-neutral-border bg-canvas/60 hover:border-primary/40 px-3.5 py-2.5 flex items-center justify-between gap-3 cursor-pointer transition-colors">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <i data-lucide="paperclip" class="w-4 h-4 stroke-[1.5] text-text-muted shrink-0"></i>
                        <span class="font-body text-body-sm truncate"
                              :class="selectedFileName ? 'text-on-surface font-medium' : 'text-text-muted'"
                              x-text="selectedFileName || 'Pilih file PDF, Word, PPT, ZIP, atau gambar (maks. 10 MB)'"></span>
                    </div>
                    <span class="px-2.5 py-1 rounded bg-surface border border-neutral-border font-label text-label-sm text-on-surface shrink-0">
                        Pilih File
                    </span>
                </label>
                <input id="task-attachment"
                       name="attachment"
                       type="file"
                       accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.zip,.rar,.txt,.jpg,.jpeg,.png"
                       @change="selectedFileName = $event.target.files.length ? $event.target.files[0].name : ''"
                       class="sr-only">
                @error('attachment')
                    <span class="font-label text-label-sm text-error">{{ $message }}</span>
                @enderror
            </div>

            <!-- Catatan Tugas (Disimpan & ditampilkan di Detail Tugas) -->
            <div class="flex flex-col gap-1.5">
                <label for="task-notes" class="font-label text-label-lg text-on-surface">
                    Catatan tugas <span class="text-text-muted font-normal">(opsional)</span>
                </label>
                <textarea id="task-notes"
                          name="notes"
                          rows="3"
                          placeholder="Tulis instruksi pengerjaan, format penamaan file, atau link pengumpulan..."
                          class="w-full rounded-md border border-neutral-border bg-surface p-3 font-body text-body-md text-on-surface placeholder:text-text-muted focus:border-primary focus:ring-0">{{ old('notes') }}</textarea>
            </div>

            <!-- Pengingat WhatsApp -->
            <div class="flex items-center justify-between rounded-md border border-neutral-border bg-canvas/50 px-3.5 py-2.5">
                <div class="flex flex-col">
                    <span class="font-label text-label-lg text-on-surface">Pengingat WhatsApp</span>
                    <span class="font-body text-body-sm text-text-muted">Kirim notifikasi sebelum tenggat tugas</span>
                </div>
                <button type="button"
                        role="switch"
                        :aria-checked="waReminder.toString()"
                        @click="waReminder = !waReminder"
                        :class="waReminder ? 'bg-primary' : 'bg-neutral-border'"
                        class="relative inline-flex h-6 w-11 shrink-0 cursor-pointer rounded-full transition-colors duration-150">
                    <span :class="waReminder ? 'translate-x-5' : 'translate-x-0.5'"
                          class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-surface transition duration-150 mt-0.5"></span>
                </button>
            </div>
        </form>

        <!-- Sticky Footer -->
        <footer class="px-5 py-4 sm:px-6 border-t border-neutral-border bg-surface flex items-center justify-end gap-2.5 shrink-0">
            <button type="button"
                    @click="openAddTask = false"
                    class="min-h-[44px] px-4 rounded-md border border-neutral-border bg-surface font-label text-label-lg text-text-muted hover:text-on-surface inline-flex items-center justify-center transition-colors duration-state-change">
                Batal
            </button>
            <button type="submit"
                    form="add-task-form"
                    class="min-h-[44px] px-5 rounded-md bg-primary text-on-primary font-label text-label-lg hover:opacity-90 transition-opacity duration-state-change">
                Simpan tugas
            </button>
        </footer>
    </div>
</div>
