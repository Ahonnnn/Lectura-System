@php
    $reminderOptions = [
        ['value' => 0, 'label' => 'Mati'],
        ['value' => 10, 'label' => '10 mnt'],
        ['value' => 30, 'label' => '30 mnt'],
        ['value' => 60, 'label' => '1 jam'],
    ];
@endphp

<!-- Calm Neutral Backdrop Overlay & Centered Modal Shell -->
<div x-show="openAddClass"
     x-cloak
     @keydown.escape.window="openAddClass = false"
     role="dialog"
     aria-modal="true"
     aria-labelledby="modal-add-class-title"
     class="fixed inset-0 z-50 flex items-end sm:items-center justify-center sm:p-4 bg-primary/30">

    <div @click.outside="openAddClass = false"
         x-data="{
            reminderMinutes: {{ (int) old('wa_reminder_minutes', 30) }}
         }"
         class="w-full sm:max-w-lg rounded-t-lg sm:rounded-lg bg-surface border border-neutral-border flex flex-col max-h-[92vh] overflow-hidden">

        <!-- 1. Modal Header -->
        <header class="px-5 py-4 sm:px-6 border-b border-neutral-border flex items-center justify-between gap-3 shrink-0">
            <h2 id="modal-add-class-title" class="font-title text-title-md text-on-surface">Tambah jadwal kelas</h2>
            <button type="button"
                    @click="openAddClass = false"
                    aria-label="Tutup modal"
                    class="w-11 h-11 rounded-md text-text-muted hover:text-on-surface hover:bg-canvas inline-flex items-center justify-center transition-colors duration-state-change shrink-0">
                <i data-lucide="x" class="w-4 h-4 stroke-[1.5]"></i>
            </button>
        </header>

        <!-- 2. Form Body -->
        <form id="add-class-form"
              action="{{ route('schedule.store') }}"
              method="POST"
              class="px-5 py-5 sm:px-6 flex flex-col gap-4 overflow-y-auto">
            @csrf

            <input type="hidden" name="wa_reminder_minutes" :value="reminderMinutes">

            <!-- Field 1: Kode MK & Nama Mata Kuliah -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div class="flex flex-col gap-1.5">
                    <label for="course-code" class="font-label text-label-lg text-on-surface">Kode MK</label>
                    <input id="course-code"
                           name="code"
                           type="text"
                           required
                           value="{{ old('code') }}"
                           placeholder="IF-301"
                           class="min-h-[44px] w-full rounded-md border border-neutral-border bg-surface px-3.5 py-2.5 font-body text-body-md text-on-surface placeholder:text-text-muted focus:border-primary focus:ring-0">
                    @error('code')
                        <span class="font-label text-label-sm text-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="sm:col-span-2 flex flex-col gap-1.5">
                    <label for="course-name" class="font-label text-label-lg text-on-surface">Nama mata kuliah</label>
                    <input id="course-name"
                           name="title"
                           type="text"
                           required
                           value="{{ old('title') }}"
                           placeholder="Pemrograman Web"
                           class="min-h-[44px] w-full rounded-md border border-neutral-border bg-surface px-3.5 py-2.5 font-body text-body-md text-on-surface placeholder:text-text-muted focus:border-primary focus:ring-0">
                    @error('title')
                        <span class="font-label text-label-sm text-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <!-- Field 2: Dosen Pengampu -->
            <div class="flex flex-col gap-1.5">
                <label for="lecturer-name" class="font-label text-label-lg text-on-surface">Dosen pengampu</label>
                <input id="lecturer-name"
                       name="lecturer"
                       type="text"
                       value="{{ old('lecturer') }}"
                       placeholder="Budi Santoso, M.Kom."
                       class="min-h-[44px] w-full rounded-md border border-neutral-border bg-surface px-3.5 py-2.5 font-body text-body-md text-on-surface placeholder:text-text-muted focus:border-primary focus:ring-0">
                @error('lecturer')
                    <span class="font-label text-label-sm text-error">{{ $message }}</span>
                @enderror
            </div>

            <!-- Field 3: Hari & Jam Kuliah -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div class="flex flex-col gap-1.5">
                    <label for="class-day" class="font-label text-label-lg text-on-surface">Hari</label>
                    <select id="class-day"
                            name="day_of_week"
                            class="min-h-[44px] w-full rounded-md border border-neutral-border bg-surface px-3 font-body text-body-md text-on-surface focus:border-primary focus:ring-0">
                        <option value="1" @selected(old('day_of_week', 1) == 1)>Senin</option>
                        <option value="2" @selected(old('day_of_week') == 2)>Selasa</option>
                        <option value="3" @selected(old('day_of_week') == 3)>Rabu</option>
                        <option value="4" @selected(old('day_of_week') == 4)>Kamis</option>
                        <option value="5" @selected(old('day_of_week') == 5)>Jumat</option>
                        <option value="6" @selected(old('day_of_week') == 6)>Sabtu</option>
                        <option value="7" @selected(old('day_of_week') == 7)>Minggu</option>
                    </select>
                </div>

                <div class="sm:col-span-2 grid grid-cols-2 gap-2">
                    <div class="flex flex-col gap-1.5">
                        <label for="start-time" class="font-label text-label-lg text-on-surface">Waktu mulai</label>
                        <input id="start-time"
                               name="start_time"
                               type="time"
                               required
                               value="{{ old('start_time', '08:00') }}"
                               class="min-h-[44px] w-full rounded-md border border-neutral-border bg-surface px-3 font-body text-body-md text-on-surface tabular-nums focus:border-primary focus:ring-0">
                        @error('start_time')
                            <span class="font-label text-label-sm text-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="end-time" class="font-label text-label-lg text-on-surface">Waktu selesai</label>
                        <input id="end-time"
                               name="end_time"
                               type="time"
                               required
                               value="{{ old('end_time', '09:40') }}"
                               class="min-h-[44px] w-full rounded-md border border-neutral-border bg-surface px-3 font-body text-body-md text-on-surface tabular-nums focus:border-primary focus:ring-0">
                        @error('end_time')
                            <span class="font-label text-label-sm text-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Field 4: Lokasi Kelas (Full Width) -->
            <div class="flex flex-col gap-1.5">
                <label for="class-location" class="font-label text-label-lg text-on-surface">Lokasi kelas</label>
                <input id="class-location"
                       name="room"
                       type="text"
                       value="{{ old('room') }}"
                       placeholder="Ruang H2.4 atau tautan kelas online"
                       class="min-h-[44px] w-full rounded-md border border-neutral-border bg-surface px-3.5 py-2.5 font-body text-body-md text-on-surface placeholder:text-text-muted focus:border-primary focus:ring-0">
                @error('room')
                    <span class="font-label text-label-sm text-error">{{ $message }}</span>
                @enderror
            </div>

            <!-- Field 5: Pengingat WhatsApp -->
            <div class="flex flex-col gap-1.5">
                <span class="font-label text-label-lg text-on-surface">Pengingat WhatsApp</span>
                <div class="grid grid-cols-4 gap-2" role="radiogroup" aria-label="Pengingat WhatsApp">
                    @foreach ($reminderOptions as $option)
                        <button type="button"
                                role="radio"
                                :aria-checked="(reminderMinutes === {{ $option['value'] }}).toString()"
                                @click="reminderMinutes = {{ $option['value'] }}"
                                :class="reminderMinutes === {{ $option['value'] }}
                                    ? 'bg-primary text-on-primary border-primary'
                                    : 'bg-surface text-text-muted border-neutral-border hover:text-on-surface'"
                                class="min-h-[44px] rounded-md font-label text-label-sm border tabular-nums transition-colors duration-state-change">
                            {{ $option['label'] }}
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- Field 6: Catatan Singkat (Opsional) -->
            <div class="flex flex-col gap-1.5">
                <label for="class-notes" class="font-label text-label-lg text-on-surface">
                    Catatan singkat <span class="text-text-muted font-normal">(opsional)</span>
                </label>
                <textarea id="class-notes"
                          name="notes"
                          rows="2"
                          placeholder="Bawa laptop untuk praktikum Laravel"
                          class="w-full rounded-md border border-neutral-border bg-surface p-3 font-body text-body-md text-on-surface placeholder:text-text-muted focus:border-primary focus:ring-0">{{ old('notes') }}</textarea>
            </div>
        </form>

        <!-- 3. Sticky Modal Footer -->
        <footer class="px-5 py-4 sm:px-6 border-t border-neutral-border bg-surface flex items-center justify-end gap-2.5 shrink-0">
            <button type="button"
                    @click="openAddClass = false"
                    class="min-h-[44px] px-4 rounded-md border border-neutral-border bg-surface font-label text-label-lg text-text-muted hover:text-on-surface inline-flex items-center justify-center transition-colors duration-state-change">
                Batal
            </button>
            <button type="submit"
                    form="add-class-form"
                    class="min-h-[44px] px-5 rounded-md bg-primary text-on-primary font-label text-label-lg hover:opacity-90 transition-opacity duration-state-change">
                Simpan jadwal
            </button>
        </footer>
    </div>
</div>
