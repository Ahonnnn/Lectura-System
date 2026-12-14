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

        // Palet warna kartu utama (rich jewel tones dengan teks putih sesuai desain Stitch)
        $cardThemes = [
            'cobalt' => ['class' => 'bg-cobalt-blue', 'style' => ''],
            'emerald' => ['class' => '', 'style' => 'background-color: #23744E;'],
            'mustard' => ['class' => '', 'style' => 'background-color: #8F6314;'],
            'plum' => ['class' => 'bg-soft-plum', 'style' => ''],
        ];

        // Palet event bar di dalam sel kalender bulanan
        $calendarBarThemes = [
            'cobalt' => 'bg-cobalt-tint border-l-2 border-cobalt-blue',
            'emerald' => 'bg-emerald-tint border-l-2 border-emerald-sage',
            'mustard' => 'bg-mustard-tint border-l-2 border-mustard-gold',
            'plum' => 'bg-plum-tint border-l-2 border-soft-plum',
        ];

        $defaultThemeOrder = ['cobalt', 'emerald', 'mustard', 'plum'];
    @endphp

    <div x-data="{
            openAddClass: {{ $errors->any() ? 'true' : 'false' }},
            showCards: true,
            showSearch: false,
            searchQuery: '',
            filterMode: 'all',
            openModeMenu: false,
            matchesFilter(title, mode) {
                const q = this.searchQuery.trim().toLowerCase();
                const matchText = !q || title.toLowerCase().includes(q);
                const matchMode = this.filterMode === 'all' || this.filterMode === mode;
                return matchText && matchMode;
            }
         }"
         class="flex flex-col">

        <!-- Modal Input Jadwal Kelas -->
        <x-add-class-modal />

        <!-- 1. Top Page Header -->
        <header class="pb-5 flex flex-wrap items-center justify-between gap-4">
            <div class="flex flex-col">
                <h1 class="font-headline text-headline-lg text-on-surface">Jadwal Kuliah</h1>
                <p class="font-body text-body-sm text-text-muted mt-0.5 tabular-nums">
                    Semester {{ auth()->user()->semester ?? 5 }} • {{ $courses->count() }} mata kuliah aktif
                </p>
            </div>

            <button type="button"
                    @click="openAddClass = true"
                    class="min-h-[44px] px-4 rounded-md bg-primary text-on-primary font-label text-label-sm hover:opacity-90 inline-flex items-center gap-2 whitespace-nowrap transition-opacity duration-state-change">
                <i data-lucide="plus" class="w-4 h-4 stroke-[1.5] shrink-0"></i>
                <span>Tambah Jadwal</span>
            </button>
        </header>

        <!-- Flash Message -->
        @if (session('status'))
            <div class="mb-5 rounded-md bg-emerald-tint border border-emerald-sage/30 px-4 py-3 font-body text-body-sm text-on-surface">
                {{ session('status') }}
            </div>
        @endif

        <!-- 2. Section 1 — Created Class Schedule Cards -->
        <section aria-label="Jadwal terdaftar" class="pb-6">
            <div class="flex items-center justify-between mb-3">
                <div class="flex items-center gap-2">
                    <h2 class="font-label text-label-lg text-on-surface">Jadwal terdaftar</h2>
                    <span class="font-label text-label-sm text-text-muted bg-surface border border-neutral-border rounded-full px-2.5 py-0.5 tabular-nums">
                        {{ $courses->count() }} kelas
                    </span>
                </div>

                <button type="button"
                        @click="showCards = !showCards"
                        class="min-h-[36px] font-label text-label-sm text-text-muted hover:text-on-surface inline-flex items-center gap-1 transition-colors duration-state-change">
                    <span x-text="showCards ? 'Sembunyikan kartu' : 'Tampilkan kartu'">Sembunyikan kartu</span>
                    <i data-lucide="chevron-up" class="w-4 h-4 stroke-[1.5] transition-transform duration-150" :class="!showCards && 'rotate-180'"></i>
                </button>
            </div>

            <div x-show="showCards" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4 items-stretch">
                @forelse ($courses as $index => $course)
                    @php
                        $themeKey = $course->color_theme ?: $defaultThemeOrder[$index % count($defaultThemeOrder)];
                        $cardTheme = $cardThemes[$themeKey] ?? $cardThemes['cobalt'];
                        $isOnline = \Illuminate\Support\Str::contains(strtolower($course->room ?? ''), ['zoom', 'meet', 'http', 'online', 'teams']);
                        $modeKey = $isOnline ? 'online' : 'offline';
                        $isAttended = in_array($course->id, $attendedCourseIds);
                        $shortRoom = $course->room ?: ($isOnline ? 'Online' : 'TBA');
                    @endphp

                    <article x-show="matchesFilter({{ \Illuminate\Support\Js::from($course->title . ' ' . $course->code) }}, '{{ $modeKey }}')"
                             style="{{ $cardTheme['style'] }}"
                             class="{{ $cardTheme['class'] }} rounded-lg p-5 text-on-primary flex flex-col justify-between h-full">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-label text-label-sm text-on-primary/90 truncate">
                                    {{ $dayNames[$course->day_of_week] ?? 'Senin' }} • {{ $shortRoom }}
                                </span>
                                <span class="bg-primary/20 rounded-full px-3 py-1 inline-flex items-center gap-1.5 font-label text-label-sm text-on-primary tabular-nums whitespace-nowrap shrink-0">
                                    <i data-lucide="clock" class="w-3.5 h-3.5 stroke-[1.5]"></i>
                                    {{ substr($course->start_time, 0, 5) }} - {{ substr($course->end_time, 0, 5) }}
                                </span>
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
                            </div>
                        </div>

                        <div>
                            <div class="my-4 border-t border-on-primary/15"></div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="bg-primary/20 rounded-full px-3.5 py-1.5 font-label text-label-sm text-on-primary whitespace-nowrap">
                                    {{ $isOnline ? 'Online' : 'Tatap Muka' }}
                                </span>

                                <div class="flex items-center gap-2">
                                    <form action="{{ route('courses.toggle-attendance', $course) }}" method="POST">
                                        @csrf
                                        <button type="submit"
                                                class="min-h-[36px] px-3.5 rounded-full font-label text-label-sm inline-flex items-center gap-1.5 transition-opacity duration-state-change whitespace-nowrap {{ $isAttended ? 'bg-on-primary text-on-surface hover:opacity-90' : 'bg-primary text-on-primary hover:opacity-85' }}">
                                            <i data-lucide="{{ $isAttended ? 'check' : 'circle' }}" class="w-3.5 h-3.5 stroke-[1.5]"></i>
                                            <span>{{ $isAttended ? 'Hadir' : 'Check In' }}</span>
                                        </button>
                                    </form>

                                    <a href="{{ route('schedule.show', $course->slug ?: $course->id) }}"
                                       class="min-h-[36px] px-3.5 rounded-full bg-primary text-on-primary font-label text-label-sm inline-flex items-center gap-1.5 hover:opacity-85 transition-opacity duration-state-change whitespace-nowrap">
                                        <span>Detail</span>
                                        <i data-lucide="arrow-right" class="w-3.5 h-3.5 stroke-[1.5]"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="md:col-span-2 xl:col-span-3 bg-surface rounded-lg border border-neutral-border p-8 text-center flex flex-col items-center gap-2">
                        <p class="font-title text-title-md text-on-surface">Belum ada jadwal kuliah terdaftar</p>
                        <p class="font-body text-body-sm text-text-muted max-w-md">
                            Klik tombol "+ Tambah Jadwal" di kanan atas untuk memasukkan jadwal mata kuliah semester ini.
                        </p>
                    </div>
                @endforelse
            </div>
        </section>

        <!-- 3. Section 2 — Monthly Calendar Section -->
        <section aria-label="Kalender bulanan {{ $currentMonth->translatedFormat('F Y') }}" class="pb-8">
            <!-- Calendar Toolbar -->
            <div class="py-3 flex flex-wrap items-center justify-between gap-4 border-t border-neutral-border pt-5">
                <!-- Left Group: Date Badge + Period Title -->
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

                <!-- Right Group: Controls -->
                <div class="flex flex-wrap items-center gap-2.5">
                    <!-- Inline Search Box -->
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

                    <!-- Navigasi Bulan -->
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

                    <!-- Filter Mode Kelas -->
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

            <!-- Monthly Calendar Grid (Scrollable di layar kecil, full 7 kolom di desktop) -->
            <div class="mt-3 bg-surface rounded-lg border border-neutral-border overflow-x-auto">
                <div class="min-w-[760px]">
                    <!-- Weekday Header Row -->
                    <div class="grid grid-cols-7 border-b border-neutral-border bg-neutral-subtle/40">
                        <div class="py-2.5 text-center font-label text-label-sm text-text-muted">Sen</div>
                        <div class="py-2.5 text-center font-label text-label-sm text-text-muted">Sel</div>
                        <div class="py-2.5 text-center font-label text-label-sm text-text-muted">Rab</div>
                        <div class="py-2.5 text-center font-label text-label-sm text-text-muted">Kam</div>
                        <div class="py-2.5 text-center font-label text-label-sm text-text-muted">Jum</div>
                        <div class="py-2.5 text-center font-label text-label-sm text-text-muted">Sab</div>
                        <div class="py-2.5 text-center font-label text-label-sm text-text-muted">Min</div>
                    </div>

                    <!-- Date Matrix -->
                    <div class="grid grid-cols-7 divide-x divide-y divide-neutral-border">
                        @foreach ($calendarDays as $cell)
                            @php
                                $cellCourses = $cell['courses'];
                                $visibleCourses = $cellCourses->take(3);
                                $extraCount = max(0, $cellCourses->count() - 3);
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

                                @foreach ($visibleCourses as $idx => $course)
                                    @php
                                        $themeKey = $course->color_theme ?: $defaultThemeOrder[$idx % count($defaultThemeOrder)];
                                        $barClass = $calendarBarThemes[$themeKey] ?? $calendarBarThemes['cobalt'];
                                        $isOnline = \Illuminate\Support\Str::contains(strtolower($course->room ?? ''), ['zoom', 'meet', 'http', 'online', 'teams']);
                                        $modeKey = $isOnline ? 'online' : 'offline';
                                    @endphp

                                    <a href="{{ route('schedule.show', $course->slug ?: $course->id) }}"
                                       x-show="matchesFilter({{ \Illuminate\Support\Js::from($course->title . ' ' . $course->code) }}, '{{ $modeKey }}')"
                                       class="h-6 px-1.5 rounded-sm {{ $barClass }} text-on-surface flex items-center justify-between gap-1.5 text-[11px] font-medium hover:opacity-85 transition-opacity">
                                        <span class="truncate">{{ $course->title }}</span>
                                        <span class="tabular-nums opacity-80 shrink-0">{{ substr($course->start_time, 0, 5) }}</span>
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
