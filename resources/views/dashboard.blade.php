<x-layout>
    <x-slot:title>{{ $title }}</x-slot>

    @php
        // Styling kartu kelas sesuai kontras desain (Cobalt & Plum teks putih; Mustard & Emerald teks hitam)
        $cardStyles = [
            'cobalt' => [
                'card' => 'bg-cobalt-blue text-on-primary',
                'badge' => 'bg-primary/25 text-on-primary',
                'divider' => 'border-on-primary/20',
                'text' => 'text-on-primary',
            ],
            'mustard' => [
                'card' => 'bg-mustard-gold text-on-surface',
                'badge' => 'bg-surface text-on-surface',
                'divider' => 'border-on-surface/15',
                'text' => 'text-on-surface',
            ],
            'emerald' => [
                'card' => 'bg-emerald-sage text-on-surface',
                'badge' => 'bg-surface text-on-surface',
                'divider' => 'border-on-surface/15',
                'text' => 'text-on-surface',
            ],
            'plum' => [
                'card' => 'bg-soft-plum text-on-primary',
                'badge' => 'bg-primary/25 text-on-primary',
                'divider' => 'border-on-primary/20',
                'text' => 'text-on-primary',
            ],
        ];

        // Styling mini-block pada Weekly Schedule
        $weeklyBlockStyles = [
            'cobalt' => [
                'box' => 'bg-cobalt-tint border border-cobalt-blue/20',
                'time' => 'text-cobalt-blue',
            ],
            'mustard' => [
                'box' => 'bg-mustard-tint border border-mustard-gold/25',
                'time' => 'text-on-surface',
            ],
            'emerald' => [
                'box' => 'bg-emerald-tint border border-emerald-sage/25',
                'time' => 'text-on-surface',
            ],
            'plum' => [
                'box' => 'bg-plum-tint border border-soft-plum/20',
                'time' => 'text-soft-plum',
            ],
        ];

        $defaultThemes = ['cobalt', 'mustard', 'emerald', 'plum'];
    @endphp

    <div x-data="{
            selectedDay: {{ $todayDayOfWeek }},
            activeTab: 'tasks',
            showQuickPanel: false,
            openNotif: false,
            openAddClass: {{ $errors->hasAny(['code', 'title', 'lecturer', 'day_of_week', 'start_time', 'end_time', 'room']) ? 'true' : 'false' }}
         }"
         class="flex flex-col gap-6">

        <!-- Top Header -->
        <header class="flex flex-wrap items-center justify-between gap-4">
            <div class="flex flex-col gap-0.5">
                <span class="font-body text-body-sm text-text-muted">{{ $greeting }}</span>
                <h1 class="font-headline text-headline-lg text-on-surface">
                    Hello {{ explode(' ', auth()->user()->name)[0] }}
                </h1>
                <p class="font-body text-body-sm text-text-muted tabular-nums">
                    {{ $todayCourses->count() }} classes today • {{ $activeTasks->count() }} Tasks
                </p>
            </div>

            <div class="flex items-center gap-3 shrink-0">
                <!-- Notification Bell Dropdown -->
                <div class="relative">
                    <button type="button"
                            @click="openNotif = !openNotif"
                            aria-label="Notifications"
                            class="relative inline-flex items-center justify-center w-11 h-11 bg-surface text-on-surface border border-neutral-border rounded-full hover:bg-neutral-subtle transition-colors duration-state-change shrink-0">
                        <i data-lucide="bell" class="w-4 h-4 stroke-[1.5]"></i>
                        @if ($urgentTasks->isNotEmpty())
                            <span class="absolute top-2.5 right-2.5 w-2 h-2 rounded-full bg-error"></span>
                        @endif
                    </button>

                    <div x-show="openNotif"
                         x-cloak
                         @click.outside="openNotif = false"
                         class="absolute right-0 mt-2 w-80 rounded-lg bg-surface border border-neutral-border p-4 z-40 flex flex-col gap-3">
                        <div class="flex items-center justify-between border-b border-neutral-border pb-2">
                            <span class="font-title text-title-md text-on-surface">Reminders</span>
                            <span class="font-label text-label-sm text-text-muted">{{ $urgentTasks->count() }} urgent</span>
                        </div>

                        <div class="flex flex-col gap-2 max-h-60 overflow-y-auto">
                            @forelse ($urgentTasks as $urgent)
                                <a href="{{ route('tasks.index') }}" class="rounded-md bg-canvas hover:bg-neutral-subtle p-2.5 flex flex-col gap-0.5 transition-colors">
                                    <span class="font-label text-label-lg text-on-surface truncate">{{ $urgent->title }}</span>
                                    <span class="font-label text-label-sm text-error tabular-nums">
                                        Due: {{ $urgent->due_date->format('d M') }}{{ $urgent->due_time ? ', ' . substr($urgent->due_time, 0, 5) : '' }}
                                    </span>
                                </a>
                            @empty
                                <p class="font-body text-body-sm text-text-muted py-2">Tidak ada pengingat mendesak.</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Add Class Button -->
                <button type="button"
                        @click="openAddClass = true"
                        class="inline-flex items-center justify-center gap-2 min-h-[44px] px-4 py-2.5 bg-primary text-on-primary rounded-md font-label text-label-lg whitespace-nowrap hover:opacity-85 transition-opacity duration-state-change shrink-0">
                    <i data-lucide="plus" aria-hidden="true" class="w-4 h-4 stroke-[1.5] shrink-0"></i>
                    <span>Add Class</span>
                </button>
            </div>
        </header>

        <!-- Tab Switcher & Weekday Date Strip -->
        <section aria-label="Schedule filter and date selector" class="flex flex-col gap-4">
            {{-- <div class="flex items-center justify-between gap-4 border-b border-neutral-border pb-3">
                <div class="flex items-center gap-2" role="tablist" aria-label="View filter">
                    <button type="button"
                            role="tab"
                            :aria-selected="activeTab === 'tasks'"
                            @click="showQuickPanel = (activeTab === 'tasks' ? !showQuickPanel : true); activeTab = 'tasks'"
                            :class="activeTab === 'tasks' ? 'bg-primary text-on-primary' : 'bg-surface text-text-muted border border-neutral-border hover:text-on-surface'"
                            class="inline-flex items-center gap-2 min-h-[40px] px-4 py-1.5 rounded-full font-label text-label-lg tabular-nums whitespace-nowrap transition-colors duration-state-change">
                        <span>Tasks ({{ $activeTasks->count() }})</span>
                    </button>

                    <button type="button"
                            role="tab"
                            :aria-selected="activeTab === 'reminders'"
                            @click="showQuickPanel = (activeTab === 'reminders' ? !showQuickPanel : true); activeTab = 'reminders'"
                            :class="activeTab === 'reminders' ? 'bg-primary text-on-primary' : 'bg-surface text-text-muted border border-neutral-border hover:text-on-surface'"
                            class="inline-flex items-center gap-2 min-h-[40px] px-4 py-1.5 rounded-full font-label text-label-lg tabular-nums whitespace-nowrap transition-colors duration-state-change">
                        <span>Reminders ({{ $urgentTasks->count() }})</span>
                    </button>
                </div>

                <span class="hidden sm:inline font-label text-label-sm text-text-muted tabular-nums whitespace-nowrap">
                    {{ $weekLabel }}
                </span>
            </div> --}}

            <!-- Panel Ringkas Saat Pill Tasks / Reminders Diklik -->
            <div x-show="showQuickPanel" x-cloak class="bg-surface rounded-lg border border-neutral-border p-4 flex flex-col gap-3">
                <div class="flex items-center justify-between">
                    <h3 class="font-title text-title-md text-on-surface" x-text="activeTab === 'tasks' ? 'Active Tasks' : 'Urgent Reminders'"></h3>
                    <div class="flex items-center gap-3">
                        <a href="{{ route('tasks.index') }}" class="font-label text-label-sm text-text-muted hover:text-on-surface">Open Tasks Page →</a>
                        <button type="button" @click="showQuickPanel = false" class="text-text-muted hover:text-on-surface">
                            <i data-lucide="x" class="w-4 h-4 stroke-[1.5]"></i>
                        </button>
                    </div>
                </div>

                <!-- Tab Tasks -->
                <div x-show="activeTab === 'tasks'" class="flex flex-col gap-2">
                    @forelse ($activeTasks->take(4) as $task)
                        <div class="flex items-center justify-between gap-3 rounded-md bg-canvas px-3 py-2">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <form action="{{ route('tasks.toggle', $task) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" aria-label="Selesai" class="w-5 h-5 rounded-sm border border-neutral-border bg-surface hover:border-primary flex items-center justify-center"></button>
                                </form>
                                <span class="font-body text-body-sm text-on-surface truncate">{{ $task->title }}</span>
                            </div>
                            <span class="font-label text-label-sm text-text-muted tabular-nums shrink-0">
                                {{ $task->due_date?->format('d M') }}
                            </span>
                        </div>
                    @empty
                        <p class="font-body text-body-sm text-text-muted">Tidak ada tugas aktif.</p>
                    @endforelse
                </div>

                <!-- Tab Reminders -->
                <div x-show="activeTab === 'reminders'" class="flex flex-col gap-2">
                    @forelse ($urgentTasks->take(4) as $task)
                        <div class="flex items-center justify-between gap-3 rounded-md bg-canvas px-3 py-2">
                            <span class="font-body text-body-sm text-on-surface truncate">{{ $task->title }}</span>
                            <span class="px-2 py-0.5 rounded-full bg-error/10 text-error font-label text-label-sm tabular-nums shrink-0">
                                {{ $task->due_date?->format('d M') }}{{ $task->due_time ? ', ' . substr($task->due_time, 0, 5) : '' }}
                            </span>
                        </div>
                    @empty
                        <p class="font-body text-body-sm text-text-muted">Tidak ada pengingat mendesak.</p>
                    @endforelse
                </div>
            </div>

            <!-- Horizontal Scrollable Weekday Bar -->
            <div class="flex items-center gap-2 overflow-x-auto no-scrollbar pb-1" role="listbox" aria-label="Select day">
                @foreach ($weekDays as $day)
                    <button type="button"
                            @click="selectedDay = {{ $day['day_of_week'] }}"
                            :class="selectedDay === {{ $day['day_of_week'] }}
                                ? 'bg-primary text-on-primary'
                                : 'bg-surface text-text-muted border border-neutral-border hover:text-on-surface'"
                            class="shrink-0 min-h-[44px] px-4 py-2 rounded-full font-label text-label-lg tabular-nums whitespace-nowrap transition-colors duration-state-change">
                        {{ $day['pill_label'] }}
                    </button>
                @endforeach
            </div>
        </section>

        <!-- Today's Class Cards -->
        <section aria-label="Today's classes" class="flex flex-col gap-3">
            <div class="flex items-center justify-between">
                <h2 class="font-headline text-headline-md text-on-surface"
                    x-text="selectedDay === {{ $todayDayOfWeek }} ? 'Today\'s Classes' : 'Scheduled Classes'">
                    Today's Classes
                </h2>
                <span class="font-label text-label-sm text-text-muted tabular-nums">{{ $nextClassLabel }}</span>
            </div>

            @foreach (range(1, 7) as $dayNum)
                @php
                    $dayCourses = $coursesByDay->get($dayNum, collect());
                @endphp

                <div x-show="selectedDay === {{ $dayNum }}"
                     @if ($dayNum !== $todayDayOfWeek) x-cloak @endif
                     class="grid grid-cols-1 md:grid-cols-3 gap-4 items-stretch">
                    @forelse ($dayCourses as $index => $course)
                        @php
                            $themeKey = $course->color_theme ?: $defaultThemes[$index % count($defaultThemes)];
                            $style = $cardStyles[$themeKey] ?? $cardStyles['cobalt'];
                            $isAttended = $dayNum === $todayDayOfWeek && in_array($course->id, $attendedCourseIds);
                        @endphp

                        <article class="{{ $style['card'] }} rounded-lg p-5 flex flex-col justify-between gap-4 h-full">
                            <header class="flex flex-col gap-2">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-label text-label-sm {{ $style['text'] }} whitespace-nowrap shrink-0">
                                        {{ $course->code }}
                                    </span>
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full {{ $style['badge'] }} font-label text-label-sm tabular-nums whitespace-nowrap">
                                        <i data-lucide="clock" class="w-3.5 h-3.5 stroke-[1.5]"></i>
                                        {{ substr($course->start_time, 0, 5) }} - {{ substr($course->end_time, 0, 5) }}
                                    </span>
                                </div>
                                <a href="{{ route('schedule.show', $course->slug) }}" class="hover:underline">
                                    <h3 class="font-title text-title-md {{ $style['text'] }}">{{ $course->title }}</h3>
                                </a>
                            </header>

                            <div class="flex flex-col gap-1.5 {{ $style['text'] }}">
                                <div class="flex items-center gap-2">
                                    <i data-lucide="map-pin" class="w-4 h-4 stroke-[1.5] shrink-0"></i>
                                    <p class="font-body text-body-sm">{{ $course->room ?? 'TBA' }}</p>
                                </div>
                                <div class="flex items-center gap-2">
                                    <i data-lucide="user" class="w-4 h-4 stroke-[1.5] shrink-0"></i>
                                    <p class="font-body text-body-sm">{{ $course->lecturer ?? 'Dosen belum diisi' }}</p>
                                </div>
                            </div>

                            <footer class="flex items-center justify-between gap-2 pt-3 border-t {{ $style['divider'] }}">
                                <span class="px-2.5 py-1 rounded-full {{ $style['badge'] }} font-label text-label-sm whitespace-nowrap">
                                    Lecture
                                </span>

                                <form action="{{ route('courses.toggle-attendance', $course) }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 min-h-[36px] rounded-full font-label text-label-sm whitespace-nowrap transition-opacity duration-state-change {{ $isAttended ? 'bg-on-primary text-on-surface hover:opacity-90' : 'bg-primary text-on-primary hover:opacity-85' }}">
                                        <i data-lucide="{{ $isAttended ? 'check' : 'circle' }}" class="w-3.5 h-3.5 stroke-[1.5]"></i>
                                        <span>{{ $isAttended ? 'Attended' : 'Check In' }}</span>
                                    </button>
                                </form>
                            </footer>
                        </article>
                    @empty
                        <div class="md:col-span-3 bg-surface rounded-lg border border-neutral-border p-8 text-center flex flex-col items-center gap-2">
                            <p class="font-title text-title-md text-on-surface">Tidak ada jadwal kuliah di hari ini</p>
                            <p class="font-body text-body-sm text-text-muted">Pilih hari lain di atas atau klik tombol "+ Add Class" untuk menambahkan jadwal.</p>
                        </div>
                    @endforelse
                </div>
            @endforeach
        </section>

        <x-add-class-modal />

    </div>
</x-layout>
