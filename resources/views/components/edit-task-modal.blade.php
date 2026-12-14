@props(['courses'])

<div x-show="openEditTask"
     x-cloak
     @keydown.escape.window="openEditTask = false"
     role="dialog"
     aria-modal="true"
     aria-labelledby="modal-edit-task-title"
     class="fixed inset-0 z-50 flex items-end sm:items-center justify-center sm:p-4 bg-primary/30">

    <div @click.outside="openEditTask = false"
         class="w-full sm:max-w-lg rounded-t-lg sm:rounded-lg bg-surface border border-neutral-border flex flex-col max-h-[92vh] overflow-hidden">

        <!-- Header -->
        <header class="px-5 py-4 sm:px-6 border-b border-neutral-border flex items-center justify-between gap-3 shrink-0">
            <h2 id="modal-edit-task-title" class="font-title text-title-md text-on-surface">Edit tugas</h2>
            <button type="button"
                    @click="openEditTask = false"
                    aria-label="Tutup modal"
                    class="w-11 h-11 rounded-md text-text-muted hover:text-on-surface hover:bg-canvas inline-flex items-center justify-center transition-colors duration-state-change shrink-0">
                <i data-lucide="x" class="w-4 h-4 stroke-[1.5]"></i>
            </button>
        </header>

        <!-- Form Body -->
        <form id="edit-task-form"
              :action="'/tasks/' + editForm.id"
              method="POST"
              enctype="multipart/form-data"
              class="px-5 py-5 sm:px-6 flex flex-col gap-4 overflow-y-auto">
            @csrf
            @method('PATCH')

            <input type="hidden" name="task_type" :value="editForm.task_type">
            <input type="hidden" name="wa_reminder" :value="editForm.wa_reminder ? 1 : 0">
            <input type="hidden" name="remove_attachment" :value="editForm.remove_attachment ? 1 : 0">

            <!-- Judul Tugas -->
            <div class="flex flex-col gap-1.5">
                <label for="edit-task-title" class="font-label text-label-lg text-on-surface">Judul tugas</label>
                <input id="edit-task-title"
                       name="title"
                       type="text"
                       required
                       x-model="editForm.title"
                       class="min-h-[44px] w-full rounded-md border border-neutral-border bg-surface px-3.5 py-2.5 font-body text-body-md text-on-surface focus:border-primary focus:ring-0">
            </div>

            <!-- Mata Kuliah & Jenis Tugas -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div class="flex flex-col gap-1.5">
                    <label for="edit-task-course" class="font-label text-label-lg text-on-surface">Mata kuliah</label>
                    <select id="edit-task-course"
                            name="course_id"
                            x-model="editForm.course_id"
                            class="min-h-[44px] w-full rounded-md border border-neutral-border bg-surface px-3 font-body text-body-md text-on-surface focus:border-primary focus:ring-0">
                        <option value="">Umum / Tanpa Mata Kuliah</option>
                        @foreach ($courses as $course)
                            <option value="{{ $course->id }}">
                                {{ $course->code }} — {{ $course->title }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex flex-col gap-1.5">
                    <span class="font-label text-label-lg text-on-surface">Jenis tugas</span>
                    <div class="grid grid-cols-2 gap-2" role="radiogroup" aria-label="Jenis tugas">
                        <button type="button"
                                @click="editForm.task_type = 'individu'"
                                :class="editForm.task_type === 'individu'
                                    ? 'bg-primary text-on-primary border-primary'
                                    : 'bg-surface text-text-muted border-neutral-border hover:text-on-surface'"
                                class="min-h-[44px] rounded-md font-label text-label-sm border transition-colors duration-state-change">
                            Individu
                        </button>
                        <button type="button"
                                @click="editForm.task_type = 'kelompok'"
                                :class="editForm.task_type === 'kelompok'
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
                    <label for="edit-task-due-date" class="font-label text-label-lg text-on-surface">Tanggal tenggat</label>
                    <input id="edit-task-due-date"
                           name="due_date"
                           type="date"
                           required
                           x-model="editForm.due_date"
                           class="min-h-[44px] w-full rounded-md border border-neutral-border bg-surface px-3 font-body text-body-md text-on-surface tabular-nums focus:border-primary focus:ring-0">
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="edit-task-due-time" class="font-label text-label-lg text-on-surface">Jam tenggat</label>
                    <input id="edit-task-due-time"
                           name="due_time"
                           type="time"
                           x-model="editForm.due_time"
                           class="min-h-[44px] w-full rounded-md border border-neutral-border bg-surface px-3 font-body text-body-md text-on-surface tabular-nums focus:border-primary focus:ring-0">
                </div>
            </div>

            <!-- Kelola File Lampiran (Opsional) -->
            <div class="flex flex-col gap-2">
                <label for="edit-task-attachment" class="font-label text-label-lg text-on-surface">
                    File modul / materi <span class="text-text-muted font-normal">(opsional)</span>
                </label>

                <!-- Info Lampiran yang Sudah Ada -->
                <div x-show="editForm.existing_attachment_name && !editForm.remove_attachment && !editForm.new_file_name"
                     class="rounded-md border border-neutral-border bg-neutral-subtle/60 px-3.5 py-2.5 flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2 min-w-0">
                        <i data-lucide="file-check" class="w-4 h-4 stroke-[1.5] text-cobalt-blue shrink-0"></i>
                        <span class="font-body text-body-sm text-on-surface truncate" x-text="editForm.existing_attachment_name"></span>
                    </div>
                    <button type="button"
                            @click="editForm.remove_attachment = true"
                            class="px-2.5 py-1 rounded text-error hover:bg-error/10 font-label text-label-sm shrink-0 transition-colors">
                        Hapus file
                    </button>
                </div>

                <div x-show="editForm.remove_attachment && !editForm.new_file_name"
                     class="rounded-md border border-error/30 bg-error/5 px-3.5 py-2 flex items-center justify-between gap-2">
                    <span class="font-body text-body-sm text-error">File lampiran akan dihapus saat disimpan.</span>
                    <button type="button"
                            @click="editForm.remove_attachment = false"
                            class="font-label text-label-sm text-on-surface underline shrink-0">
                        Urungkan
                    </button>
                </div>

                <!-- Upload File Baru / Pengganti -->
                <label for="edit-task-attachment"
                       class="min-h-[48px] w-full rounded-md border border-dashed border-neutral-border bg-canvas/60 hover:border-primary/40 px-3.5 py-2.5 flex items-center justify-between gap-3 cursor-pointer transition-colors">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <i data-lucide="paperclip" class="w-4 h-4 stroke-[1.5] text-text-muted shrink-0"></i>
                        <span class="font-body text-body-sm truncate"
                              :class="editForm.new_file_name ? 'text-on-surface font-medium' : 'text-text-muted'"
                              x-text="editForm.new_file_name || (editForm.existing_attachment_name ? 'Ganti dengan file baru (maks. 10 MB)' : 'Unggah file modul / petunjuk (maks. 10 MB)')"></span>
                    </div>
                    <span class="px-2.5 py-1 rounded bg-surface border border-neutral-border font-label text-label-sm text-on-surface shrink-0">
                        Pilih File
                    </span>
                </label>
                <input id="edit-task-attachment"
                       name="attachment"
                       type="file"
                       accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.zip,.rar,.txt,.jpg,.jpeg,.png"
                       @change="editForm.new_file_name = $event.target.files.length ? $event.target.files[0].name : ''"
                       class="sr-only">
            </div>

            <!-- Catatan Tugas -->
            <div class="flex flex-col gap-1.5">
                <label for="edit-task-notes" class="font-label text-label-lg text-on-surface">
                    Catatan tugas <span class="text-text-muted font-normal">(opsional)</span>
                </label>
                <textarea id="edit-task-notes"
                          name="notes"
                          rows="3"
                          x-model="editForm.notes"
                          placeholder="Tulis instruksi pengerjaan, format penamaan file, atau link pengumpulan..."
                          class="w-full rounded-md border border-neutral-border bg-surface p-3 font-body text-body-md text-on-surface placeholder:text-text-muted focus:border-primary focus:ring-0"></textarea>
            </div>

            <!-- Pengingat WhatsApp -->
            <div class="flex items-center justify-between rounded-md border border-neutral-border bg-canvas/50 px-3.5 py-2.5">
                <div class="flex flex-col">
                    <span class="font-label text-label-lg text-on-surface">Pengingat WhatsApp</span>
                    <span class="font-body text-body-sm text-text-muted">Kirim notifikasi sebelum tenggat tugas</span>
                </div>
                <button type="button"
                        role="switch"
                        :aria-checked="editForm.wa_reminder.toString()"
                        @click="editForm.wa_reminder = !editForm.wa_reminder"
                        :class="editForm.wa_reminder ? 'bg-primary' : 'bg-neutral-border'"
                        class="relative inline-flex h-6 w-11 shrink-0 cursor-pointer rounded-full transition-colors duration-150">
                    <span :class="editForm.wa_reminder ? 'translate-x-5' : 'translate-x-0.5'"
                          class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-surface transition duration-150 mt-0.5"></span>
                </button>
            </div>
        </form>

        <!-- Sticky Footer -->
        <footer class="px-5 py-4 sm:px-6 border-t border-neutral-border bg-surface flex items-center justify-end gap-2.5 shrink-0">
            <button type="button"
                    @click="openEditTask = false"
                    class="min-h-[44px] px-4 rounded-md border border-neutral-border bg-surface font-label text-label-lg text-text-muted hover:text-on-surface inline-flex items-center justify-center transition-colors duration-state-change">
                Batal
            </button>
            <button type="submit"
                    form="edit-task-form"
                    class="min-h-[44px] px-5 rounded-md bg-primary text-on-primary font-label text-label-lg hover:opacity-90 transition-opacity duration-state-change">
                Simpan perubahan
            </button>
        </footer>
    </div>
</div>
