<x-layout>
    <x-slot:title>{{ $title }}</x-slot>

    @php
        $cardStyles = [
            'cobalt' => [
                'card' => 'bg-cobalt-blue text-on-primary',
                'style' => '',
                'badge' => 'bg-primary/25 text-on-primary',
                'divider' => 'border-on-primary/20',
                'text' => 'text-on-primary',
            ],
            'mustard' => [
                'card' => 'text-on-primary',
                'style' => 'background-color: #8F6314;',
                'badge' => 'bg-primary/25 text-on-primary',
                'divider' => 'border-on-primary/20',
                'text' => 'text-on-primary',
            ],
            'emerald' => [
                'card' => 'text-on-primary',
                'style' => 'background-color: #23744E;',
                'badge' => 'bg-primary/25 text-on-primary',
                'divider' => 'border-on-primary/20',
                'text' => 'text-on-primary',
            ],
            'plum' => [
                'card' => 'bg-soft-plum text-on-primary',
                'style' => '',
                'badge' => 'bg-primary/25 text-on-primary',
                'divider' => 'border-on-primary/20',
                'text' => 'text-on-primary',
            ],
        ];

        $calendarBarThemes = [
            'cobalt' => 'bg-cobalt-tint border-l-2 border-cobalt-blue',
            'emerald' => 'bg-emerald-tint border-l-2 border-emerald-sage',
            'mustard' => 'bg-mustard-tint border-l-2 border-mustard-gold',
            'plum' => 'bg-plum-tint border-l-2 border-soft-plum',
        ];

        $courseBadgeThemes = [
            'cobalt' => 'bg-cobalt-tint text-cobalt-blue',
            'emerald' => 'bg-emerald-tint text-emerald-sage',
            'mustard' => 'bg-mustard-tint text-mustard-gold',
            'plum' => 'bg-plum-tint text-soft-plum',
        ];

        $defaultThemes = ['cobalt', 'emerald', 'mustard', 'plum'];

        $defaultMobileDate = $currentMonth->isSameMonth($now)
            ? $now->copy()
            : $currentMonth->copy()->startOfMonth();
    @endphp

    <div x-data="{
            selectedDay: {{ $todayDayOfWeek }},
            openAddClass: {{ $errors->hasAny(['code', 'day_of_week', 'start_time', 'end_time']) ? 'true' : 'false' }},
            openAddTask: {{ $errors->hasAny(['due_date', 'task_type', 'attachment']) ? 'true' : 'false' }},
            openEditTask: false,
            openTaskDetail: false,
            detailTask: {
                id: null,
                course_id: '',
                course_label: 'Umum',
                title: '',
                due_date: '',
                due_time: '',
                due_display: '',
                task_type: 'individu',
                notes: '',
                wa_reminder: true,
                is_completed: false,
                attachment_name: '',
                attachment_url: ''
            },
            editForm: {
                id: null,
                course_id: '',
                title: '',
                due_date: '',
                due_time: '',
                task_type: 'individu',
                notes: '',
                wa_reminder: true,
                existing_attachment_name: '',
                remove_attachment: false,
                new_file_name: ''
            },
            openDetailModal(payload) {
                this.detailTask = payload;
                this.openTaskDetail = true;
            },
            openEditTaskModal(payload) {
                this.editForm = {
                    id: payload.id,
                    course_id: payload.course_id ? String(payload.course_id) : '',
                    title: payload.title,
                    due_date: payload.due_date,
                    due_time: payload.due_time || '',
                    task_type: payload.task_type,
                    notes: payload.notes || '',
                    wa_reminder: Boolean(payload.wa_reminder),
                    existing_attachment_name: payload.attachment_name || '',
                    remove_attachment: false,
                    new_file_name: ''
                };
                this.openEditTask = true;
            },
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
         class="flex flex-col gap-6 pb-20 lg:pb-8">

        <!-- Modals -->
        <x-add-class-modal />
        <x-add-task-modal :courses="$courses" />
        <x-edit-task-modal :courses="$courses" />
        <x-task-detail-modal />

        <!-- 1. Top Header -->
        <header class="flex flex-wrap items-center justify-between gap-4">
            <div class="flex flex-col gap-0.5">
                <span class="font-body text-body-sm text-text-muted">{{ $greeting }}</span>
                <h1 class="font-headline text-headline-md md:text-headline-lg text-on-surface">
                    Halo, {{ explode(' ', auth()->user()->name)[0] }}
                </h1>
                <p class="font-body text-body-sm text-text-muted tabular-nums">
                    {{ $todaySessions->count() }} kelas hari ini • {{ $activeTasks->count() }} tugas aktif
                </p>
            </div>

            <div class="flex items-center gap-2.5 shrink-0">
                <button type="button"
                        @click="openAddTask = true"
                        class="inline-flex items-center justify-center gap-1.5 min-h-[44px] px-3.5 md:px-4 bg-surface border border-neutral-border text-on-surface rounded-md font-label text-label-sm hover:bg-neutral-subtle/60 transition-colors duration-state-change whitespace-nowrap">
                    <i data-lucide="file-plus-2" class="w-4 h-4 stroke-[1.5] shrink-0"></i>
                    <span>Tambah Tugas</span>
                </button>

                <button type="button"
                        @click="openAddClass = true"
                        class="inline-flex items-center justify-center gap-1.5 min-h-[44px] px-3.5 md:px-4 bg-primary text-on-primary rounded-md font-label text-label-sm hover:opacity-85 transition-opacity duration-state-change whitespace-nowrap">
                    <i data-lucide="plus" class="w-4 h-4 stroke-[1.5] shrink-0"></i>
                    <span>Tambah Jadwal</span>
                </button>
            </div>
        </header>

        <!-- Flash Message -->
        @if (session('status'))
            <div class="rounded-md bg-emerald-tint border border-emerald-sage/30 px-4 py-3 font-body text-body-sm text-on-surface">
                {{ session('status') }}
            </div>
        @endif

        <!-- 2. Jadwal Kuliah Hari Ini & Strip Hari -->
        <section aria-label="Jadwal kuliah minggu ini" class="flex flex-col gap-3.5">
            <!-- Horizontal Scrollable Weekday Bar -->
            <div class="flex items-center gap-2 overflow-x-auto no-scrollbar pb-1" role="listbox" aria-label="Pilih hari">
                @foreach ($weekDays as $day)
                    <button type="button"
                            @click="selectedDay = {{ $day['day_of_week'] }}"
                            :class="selectedDay === {{ $day['day_of_week'] }}
                                ? 'bg-primary text-on-primary'
                                : 'bg-surface text-text-muted border border-neutral-border hover:text-on-surface'"
                            class="shrink-0 min-h-[40px] px-4 py-2 rounded-full font-label text-label-sm tabular-nums whitespace-nowrap transition-colors duration-state-change">
                        {{ $day['pill_label'] }}
                    </button>
                @endforeach
            </div>

            <div class="flex items-center justify-between">
                <h2 class="font-title text-title-md text-on-surface"
                    x-text="selectedDay === {{ $todayDayOfWeek }} ? 'Kelas Hari Ini' : 'Jadwal Kelas'">
                    Kelas Hari Ini
                </h2>
                <span class="font-label text-label-sm text-text-muted tabular-nums">{{ $nextClassLabel }}</span>
            </div>

            @foreach (range(1, 7) as $dayNum)
                @php
                    $daySessions = $weekSessionsByDay->get($dayNum, collect());
                @endphp

                <div x-show="selectedDay === {{ $dayNum }}"
                     @if ($dayNum !== $todayDayOfWeek) x-cloak @endif
                     class="grid grid-cols-1 md:grid-cols-3 gap-4 items-stretch">
                    @forelse ($daySessions as $index => $session)
                        @php
                            $course = $session['course'];
                            $themeKey = $course->color_theme ?: $defaultThemes[$index % count($defaultThemes)];
                            $style = $cardStyles[$themeKey] ?? $cardStyles['cobalt'];
                            $isOnline = \Illuminate\Support\Str::contains(strtolower($session['room'] ?? ''), ['zoom', 'meet', 'http', 'online', 'teams']);
                            $isAttended = $dayNum === $todayDayOfWeek && in_array($course->id, $attendedCourseIds);
                        @endphp

                        <article style="{{ $style['style'] }}"
                                 class="{{ $style['card'] }} rounded-lg p-5 flex flex-col justify-between gap-4 h-full">
                            <header class="flex flex-col gap-2">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-label text-label-sm {{ $style['text'] }} whitespace-nowrap shrink-0">
                                        {{ $course->code }}
                                    </span>
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full {{ $style['badge'] }} font-label text-label-sm tabular-nums whitespace-nowrap">
                                        <i data-lucide="clock" class="w-3.5 h-3.5 stroke-[1.5]"></i>
                                        {{ substr($session['start_time'], 0, 5) }} - {{ substr($session['end_time'], 0, 5) }}
                                    </span>
                                </div>

                                @if ($session['is_rescheduled'])
                                    <span class="inline-flex items-center gap-1 rounded-full bg-primary/30 px-2.5 py-0.5 text-[11px] font-medium text-on-primary w-fit">
                                        <i data-lucide="arrow-left-right" class="w-3 h-3 stroke-[1.5]"></i>
                                        <span>Digeser dari {{ $session['original_date']->translatedFormat('D, j M') }}</span>
                                    </span>
                                @endif

                                <a href="{{ route('schedule.show', $course->slug ?: $course->id) }}" class="hover:underline">
                                    <h3 class="font-title text-title-md {{ $style['text'] }}">{{ $course->title }}</h3>
                                </a>
                            </header>

                            <div class="flex flex-col gap-1.5 {{ $style['text'] }}">
                                <div class="flex items-center gap-2">
                                    <i data-lucide="{{ $isOnline ? 'video' : 'map-pin' }}" class="w-4 h-4 stroke-[1.5] shrink-0"></i>
                                    <p class="font-body text-body-sm truncate">{{ $session['room'] ?? 'TBA' }}</p>
                                </div>
                                <div class="flex items-center gap-2">
                                    <i data-lucide="user" class="w-4 h-4 stroke-[1.5] shrink-0"></i>
                                    <p class="font-body text-body-sm truncate">{{ $course->lecturer ?? 'Dosen belum diisi' }}</p>
                                </div>
                            </div>

                            <footer class="flex items-center justify-between gap-2 pt-3 border-t {{ $style['divider'] }}">
                                <span class="px-2.5 py-1 rounded-full {{ $style['badge'] }} font-label text-label-sm whitespace-nowrap">
                                    {{ $isOnline ? 'Online' : 'Tatap Muka' }}
                                </span>

                                <div class="flex items-center gap-1.5">
                                    <form action="{{ route('courses.toggle-attendance', $course) }}" method="POST">
                                        @csrf
                                        <button type="submit"
                                                class="inline-flex items-center gap-1.5 px-3 py-1.5 min-h-[36px] rounded-full font-label text-label-sm whitespace-nowrap transition-opacity duration-state-change {{ $isAttended ? 'bg-on-primary text-on-surface hover:opacity-90' : 'bg-primary text-on-primary hover:opacity-85' }}">
                                            <i data-lucide="{{ $isAttended ? 'check' : 'circle' }}" class="w-3.5 h-3.5 stroke-[1.5]"></i>
                                            <span>{{ $isAttended ? 'Hadir' : 'Check In' }}</span>
                                        </button>
                                    </form>

                                    <a href="{{ route('schedule.show', $course->slug ?: $course->id) }}"
                                       class="inline-flex items-center gap-1.5 px-3 py-1.5 min-h-[36px] rounded-full bg-primary text-on-primary font-label text-label-sm whitespace-nowrap hover:opacity-85 transition-opacity">
                                        <span>Detail</span>
                                        <i data-lucide="arrow-right" class="w-3.5 h-3.5 stroke-[1.5]"></i>
                                    </a>
                                </div>
                            </footer>
                        </article>
                    @empty
                        <div class="md:col-span-3 bg-surface rounded-lg border border-neutral-border p-6 text-center flex flex-col items-center gap-1.5">
                            <p class="font-title text-title-md text-on-surface">Tidak ada jadwal kuliah di hari ini</p>
                            <p class="font-body text-body-sm text-text-muted">Pilih hari lain di atas atau klik "+ Tambah Jadwal" untuk menambahkan mata kuliah.</p>
                        </div>
                    @endforelse
                </div>
            @endforeach
        </section>

        <!-- 3. Bagian Daftar Tugas Aktif (Terhubung langsung ke Tasks) -->
        <section aria-label="Daftar tugas aktif" class="pt-4 border-t border-neutral-border flex flex-col gap-3.5">
            <div class="flex items-center justify-between gap-2">
                <div class="flex items-center gap-2">
                    <h2 class="font-title text-title-md text-on-surface">Daftar Tugas Aktif</h2>
                    <span class="font-label text-label-sm text-text-muted bg-surface border border-neutral-border rounded-full px-2.5 py-0.5 tabular-nums">
                        {{ $activeTasks->count() }} tugas
                    </span>
                </div>

                <a href="{{ route('tasks.index') }}"
                   class="font-label text-label-sm text-text-muted hover:text-on-surface inline-flex items-center gap-1 transition-colors">
                    <span>Semua tugas</span>
                    <i data-lucide="arrow-right" class="w-3.5 h-3.5 stroke-[1.5]"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
                @forelse ($activeTasks->take(4) as $task)
                    @php
                        $course = $task->course;
                        $badgeTheme = $course ? ($courseBadgeThemes[$course->color_theme] ?? 'bg-cobalt-tint text-cobalt-blue') : 'bg-neutral-subtle text-text-muted';
                        $courseLabel = $course ? ($course->code . ' • ' . $course->title) : 'Tugas Umum';
                        $dueDisplay = $task->due_date->translatedFormat('D, j M Y') . ($task->due_time ? ' • ' . substr($task->due_time, 0, 5) : '');
                        $hasNotes = filled($task->notes);
                        $hasAttachment = filled($task->attachment_path);

                        $taskPayload = [
                            'id' => $task->id,
                            'course_id' => $task->course_id,
                            'course_label' => $courseLabel,
                            'title' => $task->title,
                            'due_date' => $task->due_date->toDateString(),
                            'due_time' => $task->due_time ? substr($task->due_time, 0, 5) : '',
                            'due_display' => $dueDisplay,
                            'task_type' => $task->task_type,
                            'notes' => $task->notes ?? '',
                            'wa_reminder' => (bool) $task->wa_reminder,
                            'is_completed' => (bool) $task->is_completed,
                            'attachment_name' => $task->attachment_name ?? '',
                            'attachment_url' => $hasAttachment ? route('tasks.attachment', $task) : '',
                        ];
                    @endphp

                    <article class="bg-surface rounded-lg border border-neutral-border p-4 sm:p-5 flex flex-col justify-between gap-4 transition-colors hover:border-primary/25">
                        <div class="flex items-start gap-3">
                            <form action="{{ route('tasks.toggle', $task) }}" method="POST" class="pt-0.5 shrink-0">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                        aria-label="Tandai selesai"
                                        class="w-6 h-6 rounded-md border border-neutral-border bg-surface hover:border-primary flex items-center justify-center transition-colors"></button>
                            </form>

                            <div class="flex flex-col gap-2 min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <span class="px-2.5 py-0.5 rounded-full font-label text-label-sm {{ $badgeTheme }} truncate max-w-[220px]">
                                        {{ $courseLabel }}
                                    </span>
                                    <span class="px-2.5 py-0.5 rounded-full bg-neutral-subtle font-label text-label-sm text-text-muted capitalize">
                                        {{ $task->task_type }}
                                    </span>
                                </div>

                                <h3 class="font-title text-title-md leading-snug text-on-surface">
                                    {{ $task->title }}
                                </h3>

                                @if ($hasNotes || $hasAttachment)
                                    <div class="flex flex-wrap items-center gap-1.5 pt-0.5">
                                        @if ($hasNotes)
                                            <button type="button"
                                                    @click="openDetailModal({{ \Illuminate\Support\Js::from($taskPayload) }})"
                                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-mustard-tint text-mustard-gold font-label text-label-sm hover:opacity-85 transition-opacity">
                                                <i data-lucide="file-text" class="w-3.5 h-3.5 stroke-[1.5]"></i>
                                                <span>Ada catatan</span>
                                            </button>
                                        @endif

                                        @if ($hasAttachment)
                                            <button type="button"
                                                    @click="openDetailModal({{ \Illuminate\Support\Js::from($taskPayload) }})"
                                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-cobalt-tint text-cobalt-blue font-label text-label-sm hover:opacity-85 transition-opacity max-w-[200px]">
                                                <i data-lucide="paperclip" class="w-3.5 h-3.5 stroke-[1.5] shrink-0"></i>
                                                <span class="truncate">{{ $task->attachment_name }}</span>
                                            </button>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="pt-3 border-t border-neutral-border flex items-center justify-between gap-2">
                            <div class="flex items-center gap-1.5 font-label text-label-sm text-text-muted tabular-nums">
                                <i data-lucide="clock" class="w-3.5 h-3.5 stroke-[1.5] shrink-0"></i>
                                <span>{{ $dueDisplay }}</span>
                            </div>

                            <div class="flex items-center gap-1.5 shrink-0">
                                <button type="button"
                                        @click="openEditTaskModal({{ \Illuminate\Support\Js::from($taskPayload) }})"
                                        class="min-h-[36px] px-3 rounded-md border border-neutral-border bg-surface font-label text-label-sm text-on-surface hover:bg-canvas inline-flex items-center gap-1.5 transition-colors">
                                    <i data-lucide="pencil" class="w-3.5 h-3.5 stroke-[1.5]"></i>
                                    <span>Edit</span>
                                </button>

                                <button type="button"
                                        @click="openDetailModal({{ \Illuminate\Support\Js::from($taskPayload) }})"
                                        class="min-h-[36px] px-3 rounded-md bg-primary text-on-primary font-label text-label-sm hover:opacity-90 inline-flex items-center gap-1.5 transition-opacity">
                                    <span>Detail</span>
                                    <i data-lucide="arrow-right" class="w-3.5 h-3.5 stroke-[1.5]"></i>
                                </button>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="md:col-span-2 bg-surface rounded-lg border border-neutral-border p-6 text-center flex flex-col items-center gap-2">
                        <p class="font-title text-title-md text-on-surface">Tidak ada tugas aktif saat ini</p>
                        <p class="font-body text-body-sm text-text-muted">Klik tombol "+ Tambah Tugas" di atas untuk mencatat tugas baru beserta file modulnya.</p>
                    </div>
                @endforelse
            </div>
        </section>

        <!-- 4A. KALENDER MOBILE (< md): Compact Mini Month Calendar + Daily Agenda -->
        <div class="flex flex-col gap-5 md:hidden pt-4 border-t border-neutral-border">
            <section aria-label="Kalender mini {{ $currentMonth->translatedFormat('F Y') }}"
                     class="bg-surface rounded-lg border border-neutral-border p-4 flex flex-col gap-3">
                <div class="flex items-center justify-between">
                    <span class="font-title text-title-md text-on-surface">
                        {{ $currentMonth->translatedFormat('F Y') }}
                    </span>
                    <div class="inline-flex items-center gap-1">
                        <a href="{{ route('dashboard', ['month' => $prevMonth]) }}"
                           aria-label="Bulan sebelumnya"
                           class="w-9 h-9 rounded-md border border-neutral-border inline-flex items-center justify-center text-text-muted hover:text-on-surface transition-colors">
                            <i data-lucide="chevron-left" class="w-4 h-4 stroke-[1.5]"></i>
                        </a>
                        <a href="{{ route('dashboard', ['month' => $nextMonth]) }}"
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
                                $themeKey = $course->color_theme ?: $defaultThemes[$idx % count($defaultThemes)];
                                $style = $cardStyles[$themeKey] ?? $cardStyles['cobalt'];
                                $isOnline = \Illuminate\Support\Str::contains(strtolower($session['room'] ?? ''), ['zoom', 'meet', 'http', 'online', 'teams']);
                                $shortRoom = $session['room'] ?: ($isOnline ? 'Online' : 'TBA');
                            @endphp

                            <article style="{{ $style['style'] }}"
                                     class="{{ $style['card'] }} w-full rounded-lg p-4 flex flex-col">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-label text-label-sm text-on-primary/90 truncate">
                                        {{ $cell['date']->translatedFormat('l') }} • {{ $shortRoom }}
                                    </span>
                                    <span class="bg-primary/25 rounded-full px-2.5 py-1 inline-flex items-center gap-1.5 font-label text-label-sm text-on-primary tabular-nums shrink-0 whitespace-nowrap">
                                        <i data-lucide="clock" class="w-3.5 h-3.5 stroke-[1.5]"></i>
                                        {{ substr($session['start_time'], 0, 5) }} - {{ substr($session['end_time'], 0, 5) }}
                                    </span>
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
                                </div>

                                <div class="my-3.5 border-t border-on-primary/15"></div>

                                <div class="flex items-center justify-between gap-2">
                                    <span class="bg-primary/25 rounded-full px-3 py-1.5 font-label text-label-sm text-on-primary whitespace-nowrap">
                                        {{ $isOnline ? 'Online' : 'Tatap Muka' }}
                                    </span>

                                    <a href="{{ route('schedule.show', $course->slug ?: $course->id) }}"
                                       class="min-h-[36px] px-3 py-1.5 rounded-full bg-primary text-on-primary font-label text-label-sm inline-flex items-center gap-1.5 hover:opacity-85 transition-opacity whitespace-nowrap">
                                        <span>Detail</span>
                                        <i data-lucide="arrow-right" class="w-3.5 h-3.5 stroke-[1.5]"></i>
                                    </a>
                                </div>
                            </article>
                        @empty
                            <div class="bg-surface rounded-lg border border-neutral-border p-6 text-center">
                                <p class="font-title text-title-md text-on-surface">Tidak ada kelas terjadwal</p>
                                <p class="font-body text-body-sm text-text-muted mt-1">Pilih tanggal lain pada kalender di atas untuk melihat agenda kuliah.</p>
                            </div>
                        @endforelse
                    </div>
                @endforeach
            </section>
        </div>

        <!-- 4B. KALENDER DESKTOP (md+): Monthly Calendar Section -->
        <section aria-label="Kalender bulanan {{ $currentMonth->translatedFormat('F Y') }}" class="hidden md:block">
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
                        <a href="{{ route('dashboard', ['month' => $prevMonth]) }}"
                           aria-label="Bulan sebelumnya"
                           class="min-w-[40px] min-h-[44px] px-2.5 inline-flex items-center justify-center text-text-muted hover:text-on-surface transition-colors duration-state-change">
                            <i data-lucide="chevron-left" class="w-4 h-4 stroke-[1.5]"></i>
                        </a>
                        <a href="{{ route('dashboard') }}"
                           class="min-h-[44px] px-3.5 inline-flex items-center font-label text-label-sm text-on-surface hover:bg-neutral-subtle/50 transition-colors duration-state-change">
                            Hari ini
                        </a>
                        <a href="{{ route('dashboard', ['month' => $nextMonth]) }}"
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
                                        $themeKey = $course->color_theme ?: $defaultThemes[$idx % count($defaultThemes)];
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
