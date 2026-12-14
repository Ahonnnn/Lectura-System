<!-- Modal Konfirmasi Hapus Jadwal -->
<div x-show="openDeleteClass"
     x-cloak
     @keydown.escape.window="openDeleteClass = false"
     role="dialog"
     aria-modal="true"
     aria-labelledby="modal-delete-class-title"
     class="fixed inset-0 z-50 flex items-end sm:items-center justify-center sm:p-4 bg-primary/30">

    <div @click.outside="openDeleteClass = false"
         class="w-full sm:max-w-md rounded-t-lg sm:rounded-lg bg-surface border border-neutral-border flex flex-col overflow-hidden">

        <div class="p-5 sm:p-6 flex flex-col gap-3">
            <div class="w-10 h-10 rounded-full bg-error/10 text-error flex items-center justify-center">
                <i data-lucide="trash-2" class="w-5 h-5 stroke-[1.5]"></i>
            </div>

            <div class="flex flex-col gap-1">
                <h2 id="modal-delete-class-title" class="font-title text-title-md text-on-surface">
                    Hapus jadwal kuliah?
                </h2>
                <p class="font-body text-body-sm text-text-muted">
                    Mata kuliah <span class="font-semibold text-on-surface" x-text="deleteCourse.code + ' — ' + deleteCourse.title"></span> akan dihapus permanen dari jadwal mingguan dan kalender. Tugas yang terkait tetap tersimpan.
                </p>
            </div>
        </div>

        <footer class="px-5 py-4 sm:px-6 border-t border-neutral-border bg-canvas/50 flex items-center justify-end gap-2.5">
            <button type="button"
                    @click="openDeleteClass = false"
                    class="min-h-[44px] px-4 rounded-md border border-neutral-border bg-surface font-label text-label-lg text-text-muted hover:text-on-surface inline-flex items-center justify-center transition-colors">
                Batal
            </button>

            <form :action="'/schedule/' + deleteCourse.id" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="min-h-[44px] px-4 rounded-md bg-error text-on-error font-label text-label-lg hover:opacity-90 inline-flex items-center gap-1.5 transition-opacity">
                    <i data-lucide="trash-2" class="w-4 h-4 stroke-[1.5]"></i>
                    <span>Hapus Jadwal</span>
                </button>
            </form>
        </footer>
    </div>
</div>
