<x-layout>
    <x-slot:title>{{ $title }}</x-slot>

    @php
        $dayNames = [
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
            7 => 'Minggu',
        ];

        $cardThemes = [
            'cobalt' => ['class' => 'bg-cobalt-blue', 'style' => ''],
            'emerald' => ['class' => '', 'style' => 'background-color: #23744E;'],
            'mustard' => ['class' => '', 'style' => 'background-color: #8F6314;'],
            'plum' => ['class' => 'bg-soft-plum', 'style' => ''],
        ];

        $calendarBarThemes = [
            'cobalt' => 'bg-cobalt-tint border-l-2 border-cobalt-blue',
            'emerald' => 'bg-emerald-tint border-l-2 border-emerald-sage',
            'mustard' => 'bg-mustard-tint border-l-2 border-mustard-gold',
            'plum' => 'bg-plum-tint border-l-2 border-soft-plum',
        ];

        $defaultThemeOrder = ['cobalt', 'emerald', 'mustard', 'plum'];

        $defaultMobileDate = $currentMonth->isSameMonth($now)
            ? $now->copy()
            : $currentMonth->copy()->startOfMonth();
    @endphp

    <div x-data="{
            openAddClass: {{ $errors->has('code') || $errors->has('title') ? 'true' : 'false' }},
            openReschedule: false,
            rescheduleMode: 'temporary',
            rescheduleCourse: { id: null, code: '', title: '', upcoming_dates: [] },
            rescheduleForm: {
                original_date: '',
                new_date: '',
                day_of_week: 1,
                start_time: '08:00',
                end_time: '10:00',
                room: '',
                reason: ''
            },
            openRescheduleModal(coursePayload, defaultOriginalDate = null) {
                this.rescheduleCourse = coursePayload;
                this.rescheduleMode = 'temporary';
                const firstUpcoming = defaultOriginalDate
                    || (coursePayload.upcoming_dates.length ? coursePayload.upcoming_dates[0].value : '');
                this.rescheduleForm = {
                    original_date: firstUpcoming,
                    new_date: firstUpcoming,
                    day_of_week: coursePayload.day_of_week,
                    start_time: coursePayload.start_time,
                    end_time: coursePayload.end_time,
                    room: coursePayload.room || '',
                    reason: ''
                };
                this.openReschedule = true;
            },
            openDeleteClass: false,
            deleteCourse: { id: null, code: '', title: '' },
            openDeleteModal(coursePayload) {
                this.deleteCourse = {
                    id: coursePayload.id,
                    code: coursePayload.code,
                    title: coursePayload.title
                };
                this.openDeleteClass = true;
            },
            showCards: true,
            showSearch: false,
            searchQuery: '',
            filterMode: 'all',
            openModeMenu: false,
            selectedMobileDate: '{{ $defaultMobileDate->toDateString() }}',
            selectedMobileLabel: {{ \Illuminate\Support\Js::from($defaultMobileDate->translatedFormat('D, j M')) }},
            selectMobileDay(dateStr, label) {
                this.selectedMobileDate = dateStr;
                this.selectedMobileLabel = label;
            },
            matchesFilter(title, mode) {
                const q = this.searchQuery.trim().toLowerCase();
                const matchText = !q || title.toLowerCase().includes(q);
                const matchMode = this.filterMode === 'all' || this.filterMode === mode;
                return matchText && matchMode;
            }
         }"
         class="flex flex-col gap-5 md:gap-0 pb-20 lg:pb-8">


        <!-- Modals -->
        <x-add-class-modal />
        <x-reschedule-modal />
        <x-delete-class-modal />
        

        <!-- 1. Top Page Header -->
        <header class="md:pb-5 flex items-center justify-between gap-3">
            <div class="flex flex-col">
                <h1 class="font-headline text-headline-md md:text-headline-lg text-on-surface">Jadwal Kuliah</h1>
                <p class="font-body text-body-sm text-text-muted md:mt-0.5 tabular-nums">
                    Semester {{ auth()->user()->semester ?? 5 }} • {{ $courses->count() }} mata kuliah aktif
                </p>
            </div>

            <button type="button"
                    @click="openAddClass = true"
                    class="min-h-[44px] px-3.5 md:px-4 rounded-md bg-primary text-on-primary font-label text-label-sm hover:opacity-90 inline-flex items-center justify-center gap-1.5 md:gap-2 whitespace-nowrap transition-opacity duration-state-change shrink-0">
                <i data-lucide="plus" class="w-4 h-4 stroke-[1.5] shrink-0"></i>
                <span class="md:hidden">Tambah</span>
                <span class="hidden md:inline">Tambah Jadwal</span>
            </button>
        </header>

        <!-- Flash Message -->
        @if (session('status'))
            <div class="md:mb-5 rounded-md bg-emerald-tint border border-emerald-sage/30 px-4 py-3 font-body text-body-sm text-on-surface">
                {{ session('status') }}
            </div>
        @endif

        <!-- 2. Section 1 — Created Class Schedule Cards -->
        <section aria-label="Jadwal terdaftar" class="flex flex-col gap-2.5 md:gap-0 md:pb-6 min-w-0">
            <div class="flex items-center justify-between md:mb-3">
                <div class="flex items-center gap-2">
                    <h2 class="font-label text-label-lg text-on-surface">Jadwal terdaftar</h2>
                    <span class="font-label text-label-sm text-text-muted bg-surface border border-neutral-border rounded-full px-2.5 py-0.5 tabular-nums">
                        {{ $courses->count() }} kelas
                    </span>
                </div>

                <button type="button"
                        @click="showCards = !showCards"
                        class="hidden md:inline-flex min-h-[36px] font-label text-label-sm text-text-muted hover:text-on-surface items-center gap-1 transition-colors duration-state-change">
                    <span x-text="showCards ? 'Sembunyikan kartu' : 'Tampilkan kartu'">Sembunyikan kartu</span>
                    <i data-lucide="chevron-up" class="w-4 h-4 stroke-[1.5] transition-transform duration-150" :class="!showCards && 'rotate-180'"></i>
                </button>
            </div>

            <div x-show="showCards"
                 class="flex overflow-x-auto snap-x gap-3 pb-1 [&::-webkit-scrollbar]:hidden [-ms-overflow-style:none] [scrollbar-width:none] md:grid md:grid-cols-2 xl:grid-cols-3 md:gap-4 md:overflow-visible md:pb-0 items-stretch">
                @forelse ($courses as $index => $course)
                    @php
                        $themeKey = $course->color_theme ?: $defaultThemeOrder[$index % count($defaultThemeOrder)];
                        $cardTheme = $cardThemes[$themeKey] ?? $cardThemes['cobalt'];
                        $isOnline = \Illuminate\Support\Str::contains(strtolower($course->room ?? ''), ['zoom', 'meet', 'http', 'online', 'teams']);
                        $modeKey = $isOnline ? 'online' : 'offline';
                        $isAttended = in_array($course->id, $attendedCourseIds);
                        $shortRoom = $course->room ?: ($isOnline ? 'Online' : 'TBA');
                        $coursePayload = [
                            'id' => $course->id,
                            'code' => $course->code,
                            'title' => $course->title,
                            'day_of_week' => $course->day_of_week,
                            'start_time' => substr($course->start_time, 0, 5),
                            'end_time' => substr($course->end_time, 0, 5),
                            'room' => $course->room,
                            'upcoming_dates' => $course->upcoming_dates ?? [],
                        ];
                    @endphp

                    <article x-show="matchesFilter({{ \Illuminate\Support\Js::from($course->title . ' ' . $course->code) }}, '{{ $modeKey }}')"
                             style="{{ $cardTheme['style'] }}"
                             class="{{ $cardTheme['class'] }} min-w-[300px] sm:min-w-[320px] md:min-w-0 snap-start shrink-0 md:shrink rounded-lg p-5 text-on-primary flex flex-col justify-between h-full">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-label text-label-sm text-on-primary/90 truncate">
                                    {{ $dayNames[$course->day_of_week] ?? 'Senin' }} • {{ $shortRoom }}
                                </span>

                                <div class="flex items-center gap-1.5 shrink-0">
                                    <span class="bg-primary/20 rounded-full px-3 py-1 inline-flex items-center gap-1.5 font-label text-label-sm text-on-primary tabular-nums whitespace-nowrap">
                                        <i data-lucide="clock" class="w-3.5 h-3.5 stroke-[1.5]"></i>
                                        {{ substr($course->start_time, 0, 5) }} - {{ substr($course->end_time, 0, 5) }}
                                    </span>

                                    <button type="button"
                                            @click="openRescheduleModal({{ \Illuminate\Support\Js::from($coursePayload) }})"
                                            title="Geser jadwal (1 minggu / permanen)"
                                            aria-label="Geser jadwal {{ $course->title }}"
                                            class="w-8 h-8 rounded-full bg-primary/25 hover:bg-primary/40 text-on-primary inline-flex items-center justify-center transition-colors duration-state-change">
                                        <i data-lucide="calendar-clock" class="w-3.5 h-3.5 stroke-[1.5]"></i>
                                    </button>

                                    <button type="button"
                                            @click="openDeleteModal({{ \Illuminate\Support\Js::from($coursePayload) }})"
                                            title="Hapus jadwal"
                                            aria-label="Hapus jadwal {{ $course->title }}"
                                            class="w-8 h-8 rounded-full bg-primary/25 hover:bg-error text-on-primary inline-flex items-center justify-center transition-colors duration-state-change">
                                        <i data-lucide="trash-2" class="w-3.5 h-3.5 stroke-[1.5]"></i>
                                    </button>
                                </div>
                            </div>

                            <h3 class="mt-3 font-title text-title-md text-on-primary leading-snug">
                                {{ $course->title }}
                            </h3>

                            <div class="mt-3 flex flex-col gap-1.5 font-body text-body-md text-on-primary/90">
                                <div class="flex items-center gap-2">
                                    <i data-lucide="{{ $isOnline ? 'video' : 'map-pin' }}" class="w-4 h-4 stroke-[1.5] text-on-primary/80 shrink-0"></i>
                                    <span class="truncate">{{ $course->room ?? 'Ruangan belum ditentukan' }}</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <i data-lucide="user" class="w-4 h-4 stroke-[1.5] text-on-primary/80 shrink-0"></i>
                                    <span class="truncate">{{ $course->lecturer ?? 'Dosen belum diisi' }}</span>
                                </div>
                                @if ($course->overrides->isNotEmpty())
                                    <div class="mt-1 inline-flex items-center gap-1.5 text-[11px] font-medium bg-primary/25 rounded-full px-2.5 py-0.5 w-fit">
                                        <i data-lucide="calendar-clock" class="w-3 h-3 stroke-[1.5]"></i>
                                        <span>{{ $course->overrides->count() }} pertemuan digeser</span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div>
                            <div class="my-4 border-t border-on-primary/15"></div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="bg-primary/20 rounded-full px-3 md:px-3.5 py-1.5 font-label text-label-sm text-on-primary whitespace-nowrap">
                                    {{ $isOnline ? 'Online' : 'Tatap Muka' }}
                                </span>

                                <div class="flex items-center gap-1.5 md:gap-2">
                                    <form action="{{ route('courses.toggle-attendance', $course) }}" method="POST">
                                        @csrf
                                        <button type="submit"
                                                class="min-h-[36px] px-3 md:px-3.5 rounded-full font-label text-label-sm inline-flex items-center gap-1.5 transition-opacity duration-state-change whitespace-nowrap {{ $isAttended ? 'bg-on-primary text-on-surface hover:opacity-90' : 'bg-primary text-on-primary hover:opacity-85' }}">
                                            <i data-lucide="{{ $isAttended ? 'check' : 'circle' }}" class="w-3.5 h-3.5 stroke-[1.5]"></i>
                                            <span>{{ $isAttended ? 'Hadir' : 'Check In' }}</span>
                                        </button>
                                    </form>

                                    <a href="{{ route('schedule.show', $course->slug ?: $course->id) }}"
                                       class="min-h-[36px] px-3 md:px-3.5 rounded-full bg-primary text-on-primary font-label text-label-sm inline-flex items-center gap-1.5 hover:opacity-85 transition-opacity duration-state-change whitespace-nowrap">
                                        <span>Detail</span>
                                        <i data-lucide="arrow-right" class="w-3.5 h-3.5 stroke-[1.5]"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="w-full md:col-span-2 xl:col-span-3 bg-surface rounded-lg border border-neutral-border p-8 text-center flex flex-col items-center gap-2">
                        <p class="font-title text-title-md text-on-surface">Belum ada jadwal kuliah terdaftar</p>
                        <p class="font-body text-body-sm text-text-muted max-w-md">
                            Klik tombol "+ Tambah" di kanan atas untuk memasukkan jadwal mata kuliah semester ini.
                        </p>
                    </div>
                @endforelse
            </div>
        </section>

        <!-- 3A. MOBILE VIEW (< md): Compact Mini Month Calendar + Daily Agenda List -->
        <div class="flex flex-col gap-5 md:hidden">
            <section aria-label="Kalender mini {{ $currentMonth->translatedFormat('F Y') }}"
                     class="bg-surface rounded-lg border border-neutral-border p-4 flex flex-col gap-3">
                <div class="flex items-center justify-between">
                    <span class="font-title text-title-md text-on-surface">
                        {{ $currentMonth->translatedFormat('F Y') }}
                    </span>
                    <div class="inline-flex items-center gap-1">
                        <a href="{{ route('schedule.index', ['month' => $prevMonth]) }}"
                           aria-label="Bulan sebelumnya"
                           class="w-9 h-9 rounded-md border border-neutral-border inline-flex items-center justify-center text-text-muted hover:text-on-surface transition-colors">
                            <i data-lucide="chevron-left" class="w-4 h-4 stroke-[1.5]"></i>
                        </a>
                        <a href="{{ route('schedule.index', ['month' => $nextMonth]) }}"
                           aria-label="Bulan berikutnya"
                           class="w-9 h-9 rounded-md border border-neutral-border inline-flex items-center justify-center text-text-muted hover:text-on-surface transition-colors">
                            <i data-lucide="chevron-right" class="w-4 h-4 stroke-[1.5]"></i>
                        </a>
                    </div>
                </div>

                <div class="grid grid-cols-7 text-center font-label text-label-sm text-text-muted">
                    <span>Sen</span>
                    <span>Sel</span>
                    <span>Rab</span>
                    <span>Kam</span>
                    <span>Jum</span>
                    <span>Sab</span>
                    <span>Min</span>
                </div>

                <div class="grid grid-cols-7 gap-y-1 text-center font-label text-label-sm tabular-nums">
                    @foreach ($calendarDays as $cell)
                        @php
                            $dateStr = $cell['date']->toDateString();
                            $dateLabel = $cell['date']->translatedFormat('D, j M');
                            $hasClasses = $cell['sessions']->isNotEmpty();
                            $hasShifted = $cell['sessions']->contains(fn ($s) => $s['is_rescheduled']);
                        @endphp

                        @if (! $cell['is_current_month'])
                            <span class="min-h-[40px] flex items-center justify-center text-text-muted/60">
                                {{ $cell['day_number'] }}
                            </span>
                        @else
                            <button type="button"
                                    @click="selectMobileDay('{{ $dateStr }}', {{ \Illuminate\Support\Js::from($dateLabel) }})"
                                    :aria-current="selectedMobileDate === '{{ $dateStr }}' ? 'date' : 'false'"
                                    class="min-h-[40px] flex flex-col items-center justify-center rounded-full text-on-surface hover:bg-neutral-subtle transition-colors">
                                <span :class="selectedMobileDate === '{{ $dateStr }}'
                                        ? 'w-9 h-9 rounded-full bg-primary text-on-primary flex flex-col items-center justify-center leading-none'
                                        : '{{ $cell['is_today'] ? 'w-9 h-9 rounded-full border border-primary flex flex-col items-center justify-center leading-none' : 'flex flex-col items-center justify-center leading-none' }}'">
                                    <span>{{ $cell['day_number'] }}</span>
                                    @if ($hasClasses)
                                        <span x-show="selectedMobileDate !== '{{ $dateStr }}'"
                                              class="w-1 h-1 rounded-full {{ $hasShifted ? 'bg-mustard-gold' : 'bg-cobalt-blue' }} mt-0.5"></span>
                                    @endif
                                </span>
                            </button>
                        @endif
                    @endforeach
                </div>
            </section>

            <!-- Daily Agenda List for Selected Date -->
            <section aria-label="Agenda harian" class="flex flex-col gap-3">
                @foreach ($calendarDays as $cell)
                    @php
                        $dateStr = $cell['date']->toDateString();
                        $daySessions = $cell['sessions'];
                    @endphp

                    <div x-show="selectedMobileDate === '{{ $dateStr }}'"
                         @if ($dateStr !== $defaultMobileDate->toDateString()) x-cloak @endif
                         class="flex flex-col gap-3">
                        <div class="flex items-center justify-between">
                            <h2 class="font-title text-title-md text-on-surface" x-text="'Agenda • ' + selectedMobileLabel">
                                Agenda • {{ $defaultMobileDate->translatedFormat('D, j M') }}
                            </h2>
                            <span class="font-label text-label-sm text-text-muted tabular-nums">
                                {{ $daySessions->count() }} kelas
                            </span>
                        </div>

                        @forelse ($daySessions as $idx => $session)
                            @php
                                $course = $session['course'];
                                $override = $session['override'];
                                $themeKey = $course->color_theme ?: $defaultThemeOrder[$idx % count($defaultThemeOrder)];
                                $cardTheme = $cardThemes[$themeKey] ?? $cardThemes['cobalt'];
                                $isOnline = \Illuminate\Support\Str::contains(strtolower($session['room'] ?? ''), ['zoom', 'meet', 'http', 'online', 'teams']);
                                $isAttended = $cell['is_today'] && in_array($course->id, $attendedCourseIds);
                                $shortRoom = $session['room'] ?: ($isOnline ? 'Online' : 'TBA');
                                $coursePayload = [
                                    'id' => $course->id,
                                    'code' => $course->code,
                                    'title' => $course->title,
                                    'day_of_week' => $course->day_of_week,
                                    'start_time' => substr($session['start_time'], 0, 5),
                                    'end_time' => substr($session['end_time'], 0, 5),
                                    'room' => $session['room'],
                                    'upcoming_dates' => $course->upcoming_dates ?? [],
                                ];
                            @endphp

                            <article style="{{ $cardTheme['style'] }}"
                                     class="{{ $cardTheme['class'] }} w-full rounded-lg p-4 text-on-primary flex flex-col">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-label text-label-sm text-on-primary/90 truncate">
                                        {{ $cell['date']->translatedFormat('l') }} • {{ $shortRoom }}
                                    </span>

                                    <div class="flex items-center gap-1.5 shrink-0">
                                        <span class="bg-primary/20 rounded-full px-2.5 py-1 inline-flex items-center gap-1.5 font-label text-label-sm text-on-primary tabular-nums whitespace-nowrap">
                                            <i data-lucide="clock" class="w-3.5 h-3.5 stroke-[1.5]"></i>
                                            {{ substr($session['start_time'], 0, 5) }} - {{ substr($session['end_time'], 0, 5) }}
                                        </span>

                                        <button type="button"
                                                @click="openRescheduleModal({{ \Illuminate\Support\Js::from($coursePayload) }}, '{{ $session['is_rescheduled'] ? $session['original_date']->toDateString() : $dateStr }}')"
                                                title="Geser jadwal"
                                                aria-label="Geser jadwal {{ $course->title }}"
                                                class="w-8 h-8 rounded-full bg-primary/25 hover:bg-primary/40 text-on-primary inline-flex items-center justify-center transition-colors duration-state-change">
                                            <i data-lucide="calendar-clock" class="w-3.5 h-3.5 stroke-[1.5]"></i>
                                        </button>
                                    </div>
                                </div>

                                @if ($session['is_rescheduled'])
                                    <div class="mt-2 inline-flex items-center gap-1.5 rounded-full bg-primary/30 px-2.5 py-0.5 text-[11px] font-medium text-on-primary w-fit">
                                        <i data-lucide="arrow-left-right" class="w-3 h-3 stroke-[1.5]"></i>
                                        <span>Digeser dari {{ $session['original_date']->translatedFormat('D, j M') }}</span>
                                    </div>
                                @endif

                                <h3 class="mt-2.5 font-title text-title-md text-on-primary leading-snug">
                                    {{ $course->title }}
                                </h3>

                                <div class="mt-2.5 flex flex-col gap-1.5 font-body text-body-md text-on-primary/90">
                                    <div class="flex items-center gap-2">
                                        <i data-lucide="{{ $isOnline ? 'video' : 'map-pin' }}" class="w-4 h-4 stroke-[1.5] text-on-primary/80 shrink-0"></i>
                                        <span>{{ $session['room'] ?? 'Ruangan belum ditentukan' }}</span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <i data-lucide="user" class="w-4 h-4 stroke-[1.5] text-on-primary/80 shrink-0"></i>
                                        <span>{{ $course->lecturer ?? 'Dosen belum diisi' }}</span>
                                    </div>
                                    @if ($session['reason'])
                                        <div class="flex items-center gap-2 text-body-sm text-on-primary/85">
                                            <i data-lucide="info" class="w-4 h-4 stroke-[1.5] text-on-primary/80 shrink-0"></i>
                                            <span>{{ $session['reason'] }}</span>
                                        </div>
                                    @endif
                                </div>

                                <div class="my-3.5 border-t border-on-primary/15"></div>

                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <div class="flex items-center gap-1.5">
                                        <span class="bg-primary/20 rounded-full px-3 py-1.5 font-label text-label-sm text-on-primary whitespace-nowrap">
                                            {{ $isOnline ? 'Online' : 'Tatap Muka' }}
                                        </span>

                                        @if ($override)
                                            <form action="{{ route('schedule.overrides.destroy', $override) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        title="Batalkan pergeseran dan kembalikan ke jadwal normal"
                                                        class="min-h-[36px] px-2.5 py-1.5 rounded-full bg-primary/30 hover:bg-primary/45 text-on-primary font-label text-label-sm inline-flex items-center gap-1 whitespace-nowrap">
                                                    <i data-lucide="rotate-ccw" class="w-3 h-3 stroke-[1.5]"></i>
                                                    <span>Reset</span>
                                                </button>
                                            </form>
                                        @endif
                                    </div>

                                    <div class="flex items-center gap-1.5">
                                        <form action="{{ route('courses.toggle-attendance', $course) }}" method="POST">
                                            @csrf
                                            <button type="submit"
                                                    class="min-h-[36px] px-3 py-1.5 rounded-full font-label text-label-sm inline-flex items-center gap-1.5 transition-opacity duration-state-change whitespace-nowrap {{ $isAttended ? 'bg-on-primary text-on-surface hover:opacity-90' : 'bg-primary text-on-primary hover:opacity-85' }}">
                                                <i data-lucide="{{ $isAttended ? 'check' : 'circle' }}" class="w-3.5 h-3.5 stroke-[1.5]"></i>
                                                <span>{{ $isAttended ? 'Hadir' : 'Check In' }}</span>
                                            </button>
                                        </form>

                                        <a href="{{ route('schedule.show', $course->slug ?: $course->id) }}"
                                           class="min-h-[36px] px-3 py-1.5 rounded-full bg-primary text-on-primary font-label text-label-sm inline-flex items-center gap-1.5 hover:opacity-85 transition-opacity duration-state-change whitespace-nowrap">
                                            <span>Detail</span>
                                            <i data-lucide="arrow-right" class="w-3.5 h-3.5 stroke-[1.5]"></i>
                                        </a>
                                    </div>
                                </div>
                            </article>
                        @empty
                            <div class="bg-surface rounded-lg border border-neutral-border p-6 text-center">
                                <p class="font-title text-title-md text-on-surface">Tidak ada kelas terjadwal</p>
                                <p class="font-body text-body-sm text-text-muted mt-1">
                                    Pilih tanggal lain pada kalender di atas untuk melihat agenda kuliah.
                                </p>
                            </div>
                        @endforelse
                    </div>
                @endforeach
            </section>
        </div>

        <!-- 3B. DESKTOP VIEW (md+): Monthly Calendar Section -->
        <section aria-label="Kalender bulanan {{ $currentMonth->translatedFormat('F Y') }}" class="hidden md:block pb-8">
            <div class="py-3 flex flex-wrap items-center justify-between gap-4 border-t border-neutral-border pt-5">
                <div class="flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-md bg-surface border border-neutral-border flex flex-col items-center justify-center overflow-hidden shrink-0">
                        <span class="bg-canvas w-full text-[10px] font-medium text-text-muted text-center py-0.5 leading-none border-b border-neutral-border">
                            {{ $now->translatedFormat('M') }}
                        </span>
                        <span class="font-label text-label-lg text-on-surface tabular-nums leading-none py-1">
                            {{ $now->format('d') }}
                        </span>
                    </div>

                    <div class="flex flex-col">
                        <h2 class="font-title text-title-md text-on-surface">
                            {{ $currentMonth->translatedFormat('F Y') }}
                        </h2>
                        <p class="font-label text-label-sm text-text-muted tabular-nums">
                            {{ $currentMonth->copy()->startOfMonth()->translatedFormat('j M Y') }} – {{ $currentMonth->copy()->endOfMonth()->translatedFormat('j M Y') }}
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <div x-show="showSearch" x-cloak class="relative">
                        <input type="text"
                               x-model="searchQuery"
                               placeholder="Cari mata kuliah..."
                               class="min-h-[44px] w-48 sm:w-56 rounded-md bg-surface border border-neutral-border px-3 font-body text-body-sm text-on-surface placeholder:text-text-muted focus:border-primary focus:ring-0">
                    </div>

                    <button type="button"
                            @click="showSearch = !showSearch; if (!showSearch) searchQuery = ''"
                            aria-label="Cari jadwal"
                            :class="showSearch ? 'border-primary text-on-surface' : 'border-neutral-border text-text-muted hover:text-on-surface'"
                            class="w-11 h-11 rounded-md bg-surface border inline-flex items-center justify-center transition-colors duration-state-change">
                        <i data-lucide="search" class="w-4 h-4 stroke-[1.5]"></i>
                    </button>

                    <div class="inline-flex items-center rounded-md bg-surface border border-neutral-border divide-x divide-neutral-border min-h-[44px]">
                        <a href="{{ route('schedule.index', ['month' => $prevMonth]) }}"
                           aria-label="Bulan sebelumnya"
                           class="min-w-[40px] min-h-[44px] px-2.5 inline-flex items-center justify-center text-text-muted hover:text-on-surface transition-colors duration-state-change">
                            <i data-lucide="chevron-left" class="w-4 h-4 stroke-[1.5]"></i>
                        </a>
                        <a href="{{ route('schedule.index') }}"
                           class="min-h-[44px] px-3.5 inline-flex items-center font-label text-label-sm text-on-surface hover:bg-neutral-subtle/50 transition-colors duration-state-change">
                            Hari ini
                        </a>
                        <a href="{{ route('schedule.index', ['month' => $nextMonth]) }}"
                           aria-label="Bulan berikutnya"
                           class="min-w-[40px] min-h-[44px] px-2.5 inline-flex items-center justify-center text-text-muted hover:text-on-surface transition-colors duration-state-change">
                            <i data-lucide="chevron-right" class="w-4 h-4 stroke-[1.5]"></i>
                        </a>
                    </div>

                    <div class="relative" @click.outside="openModeMenu = false">
                        <button type="button"
                                @click="openModeMenu = !openModeMenu"
                                class="min-h-[44px] px-3.5 rounded-md bg-surface border border-neutral-border font-label text-label-sm text-on-surface inline-flex items-center gap-1.5 hover:border-primary/25 transition-colors duration-state-change">
                            <span x-text="filterMode === 'all' ? 'Tampilan Bulan' : (filterMode === 'offline' ? 'Tatap Muka' : 'Online')">Tampilan Bulan</span>
                            <i data-lucide="chevron-down" class="w-4 h-4 stroke-[1.5] text-text-muted"></i>
                        </button>

                        <div x-show="openModeMenu"
                             x-cloak
                             class="absolute right-0 mt-1 w-44 rounded-md bg-surface border border-neutral-border py-1 z-20">
                            <button type="button" @click="filterMode = 'all'; openModeMenu = false" class="w-full px-3.5 py-2 text-left font-body text-body-sm text-on-surface hover:bg-canvas">
                                Semua Kelas
                            </button>
                            <button type="button" @click="filterMode = 'offline'; openModeMenu = false" class="w-full px-3.5 py-2 text-left font-body text-body-sm text-on-surface hover:bg-canvas">
                                Tatap Muka Saja
                            </button>
                            <button type="button" @click="filterMode = 'online'; openModeMenu = false" class="w-full px-3.5 py-2 text-left font-body text-body-sm text-on-surface hover:bg-canvas">
                                Online Saja
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Monthly Calendar Grid -->
            <div class="mt-3 bg-surface rounded-lg border border-neutral-border overflow-x-auto">
                <div class="min-w-[760px]">
                    <div class="grid grid-cols-7 border-b border-neutral-border bg-neutral-subtle/40">
                        <div class="py-2.5 text-center font-label text-label-sm text-text-muted">Sen</div>
                        <div class="py-2.5 text-center font-label text-label-sm text-text-muted">Sel</div>
                        <div class="py-2.5 text-center font-label text-label-sm text-text-muted">Rab</div>
                        <div class="py-2.5 text-center font-label text-label-sm text-text-muted">Kam</div>
                        <div class="py-2.5 text-center font-label text-label-sm text-text-muted">Jum</div>
                        <div class="py-2.5 text-center font-label text-label-sm text-text-muted">Sab</div>
                        <div class="py-2.5 text-center font-label text-label-sm text-text-muted">Min</div>
                    </div>

                    <div class="grid grid-cols-7 divide-x divide-y divide-neutral-border">
                        @foreach ($calendarDays as $cell)
                            @php
                                $daySessions = $cell['sessions'];
                                $visibleSessions = $daySessions->take(3);
                                $extraCount = max(0, $daySessions->count() - 3);
                            @endphp

                            <div class="min-h-[116px] p-2 flex flex-col gap-1 min-w-0 transition-colors {{ $cell['is_current_month'] ? 'bg-surface hover:bg-neutral-subtle/40' : 'bg-neutral-subtle/50' }}">
                                @if ($cell['is_today'])
                                    <span class="w-6 h-6 rounded-full bg-primary text-on-primary flex items-center justify-center font-label text-label-sm tabular-nums mb-0.5">
                                        {{ $cell['day_number'] }}
                                    </span>
                                @else
                                    <span class="font-label text-label-sm text-text-muted tabular-nums mb-0.5">
                                        {{ $cell['day_number'] }}
                                    </span>
                                @endif

                                @foreach ($visibleSessions as $idx => $session)
                                    @php
                                        $course = $session['course'];
                                        $themeKey = $course->color_theme ?: $defaultThemeOrder[$idx % count($defaultThemeOrder)];
                                        $barClass = $calendarBarThemes[$themeKey] ?? $calendarBarThemes['cobalt'];
                                        $isOnline = \Illuminate\Support\Str::contains(strtolower($session['room'] ?? ''), ['zoom', 'meet', 'http', 'online', 'teams']);
                                        $modeKey = $isOnline ? 'online' : 'offline';
                                    @endphp

                                    <a href="{{ route('schedule.show', $course->slug ?: $course->id) }}"
                                       title="{{ $session['is_rescheduled'] ? 'Digeser dari ' . $session['original_date']->translatedFormat('j M') . ($session['reason'] ? ' — ' . $session['reason'] : '') : $course->title }}"
                                       x-show="matchesFilter({{ \Illuminate\Support\Js::from($course->title . ' ' . $course->code) }}, '{{ $modeKey }}')"
                                       class="h-6 px-1.5 rounded-sm {{ $barClass }} text-on-surface flex items-center justify-between gap-1 text-[11px] font-medium hover:opacity-85 transition-opacity">
                                        <span class="truncate flex items-center gap-1">
                                            @if ($session['is_rescheduled'])
                                                <span class="px-1 rounded bg-primary text-on-primary text-[9px] leading-tight shrink-0">Geser</span>
                                            @endif
                                            <span class="truncate">{{ $course->title }}</span>
                                        </span>
                                        <span class="tabular-nums opacity-80 shrink-0">{{ substr($session['start_time'], 0, 5) }}</span>
                                    </a>
                                @endforeach

                                @if ($extraCount > 0)
                                    <span class="text-[11px] font-medium text-text-muted px-1">
                                        {{ $extraCount }} lainnya...
                                    </span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

    </div>
</x-layout>
