<x-layout>
    <x-slot:title>{{ $title }}</x-slot>

    @php
        $courseBadgeThemes = [
            'cobalt' => 'bg-cobalt-tint text-cobalt-blue',
            'emerald' => 'bg-emerald-tint text-emerald-sage',
            'mustard' => 'bg-mustard-tint text-mustard-gold',
            'plum' => 'bg-plum-tint text-soft-plum',
        ];

        $activeCount = $tasks->where('is_completed', false)->count();
        $completedCount = $tasks->where('is_completed', true)->count();
    @endphp

    <div x-data="{
            openAddTask: {{ $errors->any() ? 'true' : 'false' }},
            openEditTask: false,
            openTaskDetail: false,
            activeTab: 'active',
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
            }
         }"
         class="w-full mb-auto flex flex-col gap-5 pb-20 lg:pb-8">

        <!-- Modals -->
        <x-add-task-modal :courses="$courses" />
        <x-edit-task-modal :courses="$courses" />
        <x-task-detail-modal />

        <!-- Page Header -->
        <header class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-col">
                <h1 class="font-headline text-headline-md md:text-headline-lg text-on-surface">Daftar Tugas</h1>
                <p class="font-body text-body-sm text-text-muted mt-0.5 tabular-nums">
                    {{ $activeCount }} tugas aktif • {{ $tasks->count() }} total tugas
                </p>
            </div>

            <button type="button"
                    @click="openAddTask = true"
                    class="min-h-[44px] px-4 rounded-md bg-primary text-on-primary font-label text-label-sm hover:opacity-90 inline-flex items-center gap-2 whitespace-nowrap transition-opacity duration-state-change shrink-0">
                <i data-lucide="plus" class="w-4 h-4 stroke-[1.5] shrink-0"></i>
                <span>Tambah Tugas</span>
            </button>
        </header>

        <!-- Flash Message -->
        @if (session('status'))
            <div class="rounded-md bg-emerald-tint border border-emerald-sage/30 px-4 py-3 font-body text-body-sm text-on-surface">
                {{ session('status') }}
            </div>
        @endif

        <!-- Filter Tabs -->
        <div class="flex items-center gap-2 overflow-x-auto no-scrollbar">
            <button type="button"
                    @click="activeTab = 'active'"
                    :class="activeTab === 'active'
                        ? 'bg-primary text-on-primary border-primary'
                        : 'bg-surface text-text-muted border-neutral-border hover:text-on-surface'"
                    class="min-h-[38px] px-3.5 rounded-full border font-label text-label-sm whitespace-nowrap transition-colors">
                Aktif ({{ $activeCount }})
            </button>
            <button type="button"
                    @click="activeTab = 'completed'"
                    :class="activeTab === 'completed'
                        ? 'bg-primary text-on-primary border-primary'
                        : 'bg-surface text-text-muted border-neutral-border hover:text-on-surface'"
                    class="min-h-[38px] px-3.5 rounded-full border font-label text-label-sm whitespace-nowrap transition-colors">
                Selesai ({{ $completedCount }})
            </button>
            <button type="button"
                    @click="activeTab = 'all'"
                    :class="activeTab === 'all'
                        ? 'bg-primary text-on-primary border-primary'
                        : 'bg-surface text-text-muted border-neutral-border hover:text-on-surface'"
                    class="min-h-[38px] px-3.5 rounded-full border font-label text-label-sm whitespace-nowrap transition-colors">
                Semua ({{ $tasks->count() }})
            </button>
        </div>

        <!-- Task Cards List -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
            @forelse ($tasks as $task)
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

                <article x-show="activeTab === 'all' || (activeTab === 'active' && !{{ $task->is_completed ? 'true' : 'false' }}) || (activeTab === 'completed' && {{ $task->is_completed ? 'true' : 'false' }})"
                         class="bg-surface rounded-lg border border-neutral-border p-4 sm:p-5 flex flex-col justify-between gap-4 transition-colors hover:border-primary/25">
                    <div class="flex items-start gap-3">
                        <form action="{{ route('tasks.toggle', $task) }}" method="POST" class="pt-0.5 shrink-0">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                    aria-label="{{ $task->is_completed ? 'Tandai belum selesai' : 'Tandai selesai' }}"
                                    class="w-6 h-6 rounded-md border flex items-center justify-center transition-colors {{ $task->is_completed ? 'bg-primary border-primary text-on-primary' : 'border-neutral-border bg-surface hover:border-primary' }}">
                                @if ($task->is_completed)
                                    <i data-lucide="check" class="w-3.5 h-3.5 stroke-[2]"></i>
                                @endif
                            </button>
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

                            <h2 class="font-title text-title-md leading-snug {{ $task->is_completed ? 'line-through text-text-muted' : 'text-on-surface' }}">
                                {{ $task->title }}
                            </h2>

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
                                    aria-label="Edit tugas {{ $task->title }}"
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
                <div class="md:col-span-2 bg-surface rounded-lg border border-neutral-border p-8 text-center flex flex-col items-center gap-2">
                    <div class="w-10 h-10 rounded-full bg-neutral-subtle text-text-muted flex items-center justify-center mb-1">
                        <i data-lucide="clipboard-list" class="w-5 h-5 stroke-[1.5]"></i>
                    </div>
                    <p class="font-title text-title-md text-on-surface">Belum ada tugas tercatat</p>
                    <p class="font-body text-body-sm text-text-muted max-w-md">
                        Klik tombol "+ Tambah Tugas" di kanan atas untuk mencatat tugas kuliah beserta modul atau catatan pengerjaannya.
                    </p>
                </div>
            @endforelse

            <!-- Empty State Khusus Tab Aktif (0) -->
            @if ($tasks->isNotEmpty() && $activeCount === 0)
                <div x-show="activeTab === 'active'"
                     x-cloak
                     class="md:col-span-2 bg-surface rounded-lg border border-neutral-border p-8 text-center flex flex-col items-center gap-2">
                    <div class="w-10 h-10 rounded-full bg-emerald-tint text-emerald-sage flex items-center justify-center mb-1">
                        <i data-lucide="check-circle-2" class="w-5 h-5 stroke-[1.5]"></i>
                    </div>
                    <p class="font-title text-title-md text-on-surface">Semua tugas sudah selesai</p>
                    <p class="font-body text-body-sm text-text-muted max-w-md">
                        Tidak ada tugas aktif saat ini. Buka tab "Selesai" untuk melihat riwayat tugas atau tambah tugas baru.
                    </p>
                </div>
            @endif

            <!-- Empty State Khusus Tab Selesai (0) -->
            @if ($tasks->isNotEmpty() && $completedCount === 0)
                <div x-show="activeTab === 'completed'"
                     x-cloak
                     class="md:col-span-2 bg-surface rounded-lg border border-neutral-border p-8 text-center flex flex-col items-center gap-2">
                    <div class="w-10 h-10 rounded-full bg-neutral-subtle text-text-muted flex items-center justify-center mb-1">
                        <i data-lucide="check-square" class="w-5 h-5 stroke-[1.5]"></i>
                    </div>
                    <p class="font-title text-title-md text-on-surface">Belum ada tugas selesai</p>
                    <p class="font-body text-body-sm text-text-muted max-w-md">
                        Centang kotak di sebelah kiri kartu pada tab "Aktif" untuk memindahkan tugas yang sudah selesai ke sini.
                    </p>
                </div>
            @endif
        </div>
    </div>
</x-layout>
