<!-- Modal Geser Jadwal (1 Minggu atau Permanen) -->
<div x-show="openReschedule"
     x-cloak
     @keydown.escape.window="openReschedule = false"
     role="dialog"
     aria-modal="true"
     aria-labelledby="modal-reschedule-title"
     class="fixed inset-0 z-50 flex items-end sm:items-center justify-center sm:p-4 bg-primary/30">

    <div @click.outside="openReschedule = false"
         class="w-full sm:max-w-lg rounded-t-lg sm:rounded-lg bg-surface border border-neutral-border flex flex-col max-h-[92vh] overflow-hidden">

        <!-- Header -->
        <header class="px-5 py-4 sm:px-6 border-b border-neutral-border flex items-center justify-between gap-3 shrink-0">
            <div class="min-w-0">
                <h2 id="modal-reschedule-title" class="font-title text-title-md text-on-surface">Geser jadwal kuliah</h2>
                <p class="font-body text-body-sm text-text-muted truncate" x-text="rescheduleCourse.code + ' • ' + rescheduleCourse.title"></p>
            </div>
            <button type="button"
                    @click="openReschedule = false"
                    aria-label="Tutup modal"
                    class="w-11 h-11 rounded-md text-text-muted hover:text-on-surface hover:bg-canvas inline-flex items-center justify-center transition-colors duration-state-change shrink-0">
                <i data-lucide="x" class="w-4 h-4 stroke-[1.5]"></i>
            </button>
        </header>

        <!-- Form Body -->
        <form id="reschedule-form"
              :action="'/schedule/' + rescheduleCourse.id + '/reschedule'"
              method="POST"
              class="px-5 py-5 sm:px-6 flex flex-col gap-4 overflow-y-auto">
            @csrf
            <input type="hidden" name="mode" :value="rescheduleMode">

            <!-- Pemilih Durasi Perubahan -->
            <div class="flex flex-col gap-1.5">
                <span class="font-label text-label-lg text-on-surface">Berlaku untuk</span>
                <div class="grid grid-cols-2 gap-2" role="radiogroup" aria-label="Durasi pergeseran jadwal">
                    <button type="button"
                            @click="rescheduleMode = 'temporary'"
                            :class="rescheduleMode === 'temporary'
                                ? 'bg-primary text-on-primary border-primary'
                                : 'bg-surface text-text-muted border-neutral-border hover:text-on-surface'"
                            class="min-h-[44px] px-3 rounded-md font-label text-label-sm border transition-colors duration-state-change">
                        Hanya 1 minggu ini
                    </button>
                    <button type="button"
                            @click="rescheduleMode = 'permanent'"
                            :class="rescheduleMode === 'permanent'
                                ? 'bg-primary text-on-primary border-primary'
                                : 'bg-surface text-text-muted border-neutral-border hover:text-on-surface'"
                            class="min-h-[44px] px-3 rounded-md font-label text-label-sm border transition-colors duration-state-change">
                        Permanen (seterusnya)
                    </button>
                </div>
                <p class="font-body text-body-sm text-text-muted" x-show="rescheduleMode === 'temporary'">
                    Minggu berikutnya otomatis kembali ke jadwal rutin semula.
                </p>
                <p class="font-body text-body-sm text-text-muted" x-show="rescheduleMode === 'permanent'" x-cloak>
                    Mengubah hari, jam, dan ruangan jadwal utama untuk semua minggu ke depan.
                </p>
            </div>

            <!-- Opsi A: Hanya 1 Minggu -->
            <div x-show="rescheduleMode === 'temporary'" class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div class="flex flex-col gap-1.5">
                    <label for="reschedule-original-date" class="font-label text-label-lg text-on-surface">Pertemuan yang digeser</label>
                    <select id="reschedule-original-date"
                            name="original_date"
                            x-model="rescheduleForm.original_date"
                            @change="rescheduleForm.new_date = rescheduleForm.original_date"
                            :required="rescheduleMode === 'temporary'"
                            class="min-h-[44px] w-full rounded-md border border-neutral-border bg-surface px-3 font-body text-body-sm text-on-surface focus:border-primary focus:ring-0">
                        <template x-for="opt in rescheduleCourse.upcoming_dates" :key="opt.value">
                            <option :value="opt.value" x-text="opt.label"></option>
                        </template>
                    </select>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="reschedule-new-date" class="font-label text-label-lg text-on-surface">Pindah ke tanggal</label>
                    <input id="reschedule-new-date"
                           name="new_date"
                           type="date"
                           x-model="rescheduleForm.new_date"
                           :required="rescheduleMode === 'temporary'"
                           class="min-h-[44px] w-full rounded-md border border-neutral-border bg-surface px-3 font-body text-body-md text-on-surface tabular-nums focus:border-primary focus:ring-0">
                </div>
            </div>

            <!-- Opsi B: Permanen -->
            <div x-show="rescheduleMode === 'permanent'" x-cloak class="flex flex-col gap-1.5">
                <label for="reschedule-day" class="font-label text-label-lg text-on-surface">Hari kuliah baru</label>
                <select id="reschedule-day"
                        name="day_of_week"
                        x-model="rescheduleForm.day_of_week"
                        :required="rescheduleMode === 'permanent'"
                        class="min-h-[44px] w-full rounded-md border border-neutral-border bg-surface px-3 font-body text-body-md text-on-surface focus:border-primary focus:ring-0">
                    <option value="1">Senin</option>
                    <option value="2">Selasa</option>
                    <option value="3">Rabu</option>
                    <option value="4">Kamis</option>
                    <option value="5">Jumat</option>
                    <option value="6">Sabtu</option>
                    <option value="7">Minggu</option>
                </select>
            </div>

            <!-- Waktu Baru -->
            <div class="grid grid-cols-2 gap-3">
                <div class="flex flex-col gap-1.5">
                    <label for="reschedule-start" class="font-label text-label-lg text-on-surface">Waktu mulai baru</label>
                    <input id="reschedule-start"
                           name="start_time"
                           type="time"
                           required
                           x-model="rescheduleForm.start_time"
                           class="min-h-[44px] w-full rounded-md border border-neutral-border bg-surface px-3 font-body text-body-md text-on-surface tabular-nums focus:border-primary focus:ring-0">
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="reschedule-end" class="font-label text-label-lg text-on-surface">Waktu selesai baru</label>
                    <input id="reschedule-end"
                           name="end_time"
                           type="time"
                           required
                           x-model="rescheduleForm.end_time"
                           class="min-h-[44px] w-full rounded-md border border-neutral-border bg-surface px-3 font-body text-body-md text-on-surface tabular-nums focus:border-primary focus:ring-0">
                </div>
            </div>

            <!-- Lokasi / Zoom Baru -->
            <div class="flex flex-col gap-1.5">
                <label for="reschedule-room" class="font-label text-label-lg text-on-surface">Lokasi / tautan kelas baru</label>
                <input id="reschedule-room"
                       name="room"
                       type="text"
                       x-model="rescheduleForm.room"
                       placeholder="Ruang H2.4 atau Zoom Meeting"
                       class="min-h-[44px] w-full rounded-md border border-neutral-border bg-surface px-3.5 py-2.5 font-body text-body-md text-on-surface placeholder:text-text-muted focus:border-primary focus:ring-0">
            </div>

            <!-- Alasan Singkat (Khusus 1 Minggu) -->
            <div x-show="rescheduleMode === 'temporary'" class="flex flex-col gap-1.5">
                <label for="reschedule-reason" class="font-label text-label-lg text-on-surface">
                    Catatan perubahan <span class="text-text-muted font-normal">(opsional)</span>
                </label>
                <input id="reschedule-reason"
                       name="reason"
                       type="text"
                       x-model="rescheduleForm.reason"
                       placeholder="Misal: Dosen ada rapat, kuliah pengganti via Zoom"
                       class="min-h-[44px] w-full rounded-md border border-neutral-border bg-surface px-3.5 py-2.5 font-body text-body-md text-on-surface placeholder:text-text-muted focus:border-primary focus:ring-0">
            </div>
        </form>

        <!-- Footer -->
        <footer class="px-5 py-4 sm:px-6 border-t border-neutral-border bg-surface flex items-center justify-end gap-2.5 shrink-0">
            <button type="button"
                    @click="openReschedule = false"
                    class="min-h-[44px] px-4 rounded-md border border-neutral-border bg-surface font-label text-label-lg text-text-muted hover:text-on-surface inline-flex items-center justify-center transition-colors duration-state-change">
                Batal
            </button>
            <button type="submit"
                    form="reschedule-form"
                    class="min-h-[44px] px-5 rounded-md bg-primary text-on-primary font-label text-label-lg hover:opacity-90 transition-opacity duration-state-change">
                Simpan perubahan
            </button>
        </footer>
    </div>
</div>
