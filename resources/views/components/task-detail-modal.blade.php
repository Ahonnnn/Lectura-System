<!-- Modal Detail Tugas -->
<div x-show="openTaskDetail"
     x-cloak
     @keydown.escape.window="openTaskDetail = false"
     role="dialog"
     aria-modal="true"
     aria-labelledby="modal-task-detail-title"
     class="fixed inset-0 z-50 flex items-end sm:items-center justify-center sm:p-4 bg-primary/30">

    <div @click.outside="openTaskDetail = false"
         class="w-full sm:max-w-lg rounded-t-lg sm:rounded-lg bg-surface border border-neutral-border flex flex-col max-h-[92vh] overflow-hidden">

        <!-- Header -->
        <header class="px-5 py-4 sm:px-6 border-b border-neutral-border flex items-start justify-between gap-3 shrink-0">
            <div class="flex flex-col gap-1.5 min-w-0">
                <div class="flex flex-wrap items-center gap-1.5">
                    <span class="px-2.5 py-0.5 rounded-full bg-neutral-subtle font-label text-label-sm text-on-surface"
                          x-text="detailTask.course_label"></span>
                    <span class="px-2.5 py-0.5 rounded-full border border-neutral-border font-label text-label-sm text-text-muted capitalize"
                          x-text="detailTask.task_type"></span>
                    <span x-show="detailTask.is_completed"
                          class="px-2.5 py-0.5 rounded-full bg-emerald-tint font-label text-label-sm text-on-surface">
                        Selesai
                    </span>
                </div>
                <h2 id="modal-task-detail-title"
                    class="font-title text-title-md text-on-surface leading-snug"
                    x-text="detailTask.title"></h2>
            </div>

            <button type="button"
                    @click="openTaskDetail = false"
                    aria-label="Tutup detail"
                    class="w-11 h-11 rounded-md text-text-muted hover:text-on-surface hover:bg-canvas inline-flex items-center justify-center transition-colors duration-state-change shrink-0">
                <i data-lucide="x" class="w-4 h-4 stroke-[1.5]"></i>
            </button>
        </header>

        <!-- Detail Body -->
        <div class="px-5 py-5 sm:px-6 flex flex-col gap-4 overflow-y-auto">
            <!-- Info Tenggat & Pengingat -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div class="rounded-md border border-neutral-border bg-canvas/50 p-3 flex items-center gap-2.5">
                    <i data-lucide="calendar" class="w-4 h-4 stroke-[1.5] text-text-muted shrink-0"></i>
                    <div class="flex flex-col">
                        <span class="font-label text-label-sm text-text-muted">Tenggat pengumpulan</span>
                        <span class="font-label text-label-lg text-on-surface tabular-nums" x-text="detailTask.due_display"></span>
                    </div>
                </div>

                <div class="rounded-md border border-neutral-border bg-canvas/50 p-3 flex items-center gap-2.5">
                    <i data-lucide="bell" class="w-4 h-4 stroke-[1.5] text-text-muted shrink-0"></i>
                    <div class="flex flex-col">
                        <span class="font-label text-label-sm text-text-muted">Pengingat WhatsApp</span>
                        <span class="font-label text-label-lg text-on-surface"
                              x-text="detailTask.wa_reminder ? 'Aktif' : 'Nonaktif'"></span>
                    </div>
                </div>
            </div>

            <!-- Bagian Catatan Tugas -->
            <div class="flex flex-col gap-1.5">
                <span class="font-label text-label-lg text-on-surface">Catatan tugas</span>
                <div class="rounded-md border border-neutral-border bg-canvas/40 p-3.5">
                    <p x-show="detailTask.notes && detailTask.notes.trim().length > 0"
                       class="font-body text-body-md text-on-surface whitespace-pre-line break-words"
                       x-text="detailTask.notes"></p>
                    <p x-show="!detailTask.notes || detailTask.notes.trim().length === 0"
                       class="font-body text-body-sm text-text-muted">
                        Tidak ada catatan tambahan pada tugas ini.
                    </p>
                </div>
            </div>

            
            <!-- Bagian File Modul / Lampiran -->
            <div class="flex flex-col gap-1.5">
                <span class="font-label text-label-lg text-on-surface">File modul / lampiran</span>

                <div x-show="detailTask.attachment_url"
                     class="rounded-md border border-neutral-border bg-surface p-3.5 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="w-9 h-9 rounded-md bg-cobalt-tint text-cobalt-blue flex items-center justify-center shrink-0">
                            <i data-lucide="file-text" class="w-4 h-4 stroke-[1.5]"></i>
                        </div>
                        <div class="flex flex-col min-w-0">
                            <span class="font-label text-label-lg text-on-surface truncate" x-text="detailTask.attachment_name"></span>
                            <span class="font-label text-label-sm text-text-muted">Lampiran materi / petunjuk tugas</span>
                        </div>
                    </div>

                    <a :href="detailTask.attachment_url"
                       class="min-h-[38px] px-3.5 rounded-md bg-primary text-on-primary font-label text-label-sm inline-flex items-center gap-1.5 hover:opacity-90 transition-opacity shrink-0 whitespace-nowrap">
                        <i data-lucide="download" class="w-3.5 h-3.5 stroke-[1.5]"></i>
                        <span>Unduh</span>
                    </a>
                </div>

                <div x-show="!detailTask.attachment_url"
                     class="rounded-md border border-neutral-border bg-canvas/40 p-3.5">
                    <p class="font-body text-body-sm text-text-muted">
                        Tidak ada file yang dilampirkan pada tugas ini.
                    </p>
                </div>
            </div>
        </div>

        <!-- Sticky Footer -->
        <footer class="px-5 py-4 sm:px-6 border-t border-neutral-border bg-surface flex items-center justify-between gap-2.5 shrink-0">
            <form :action="'/tasks/' + detailTask.id"
                  method="POST"
                  onsubmit="return confirm('Hapus tugas ini secara permanen?')">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="min-h-[44px] px-3.5 rounded-md border border-neutral-border bg-surface font-label text-label-sm text-error hover:bg-error/5 inline-flex items-center gap-1.5 transition-colors">
                    <i data-lucide="trash-2" class="w-4 h-4 stroke-[1.5]"></i>
                    <span>Hapus</span>
                </button>
            </form>

            <div class="flex items-center gap-2">
                <button type="button"
                        @click="openTaskDetail = false"
                        class="min-h-[44px] px-4 rounded-md border border-neutral-border bg-surface font-label text-label-lg text-text-muted hover:text-on-surface inline-flex items-center justify-center transition-colors">
                    Tutup
                </button>
                <button type="button"
                        @click="openTaskDetail = false; openEditTaskModal(detailTask)"
                        class="min-h-[44px] px-4 rounded-md bg-primary text-on-primary font-label text-label-lg hover:opacity-90 inline-flex items-center gap-1.5 transition-opacity">
                    <i data-lucide="pencil" class="w-4 h-4 stroke-[1.5]"></i>
                    <span>Edit tugas</span>
                </button>
            </div>
        </footer>
    </div>
</div>
