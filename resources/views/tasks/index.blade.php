<x-layout>
    <x-slot:title>{{ $title }}</x-slot>

    @php
        $dotColors = [
            'cobalt' => 'bg-cobalt-blue',
            'mustard' => 'bg-mustard-gold',
            'emerald' => 'bg-emerald-sage',
            'plum' => 'bg-soft-plum',
        ];
    @endphp

    <div x-data="{
            openAddModal: {{ $errors->any() ? 'true' : 'false' }},
            openSubjectMenu: false,
            selectedCourseId: '{{ old('course_id', '') }}',
            selectedCourseName: 'Tugas Umum (Tanpa Mata Kuliah)',
            selectedCourseDot: 'bg-text-muted',
            taskType: '{{ old('task_type', 'individu') }}',
            waReminder: {{ old('wa_reminder', '1') == '1' ? 'true' : 'false' }},
            selectCourse(id, name, dotClass) {
                this.selectedCourseId = id;
                this.selectedCourseName = name;
                this.selectedCourseDot = dotClass;
                this.openSubjectMenu = false;
            }
         }"
         class="flex flex-col gap-6">

        <!-- Header & Tombol Buat Tugas Baru -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="font-headline text-headline-lg text-on-surface">Daftar Tugas &amp; PR</h1>
                <p class="font-body text-body-sm text-text-muted mt-0.5 tabular-nums">
                    {{ $tasks->where('is_completed', false)->count() }} tugas aktif • {{ $tasks->where('is_completed', true)->count() }} selesai
                </p>
            </div>

            <button type="button"
                    @click="openAddModal = true"
                    class="min-h-[44px] px-4 py-2.5 rounded-md bg-primary text-on-primary font-label text-label-lg inline-flex items-center justify-center gap-2 hover:opacity-90 transition-opacity duration-state-change">
                <i data-lucide="plus" class="w-4 h-4 stroke-[1.5]"></i>
                <span>Buat Tugas Baru</span>
            </button>
        </div>

        <!-- Flash Message -->
        @if (session('status'))
            <div class="rounded-md bg-emerald-tint border border-emerald-sage/30 px-4 py-3 font-body text-body-sm text-on-surface">
                {{ session('status') }}
            </div>
        @endif

        <!-- Daftar Kartu Tugas -->
        <div class="flex flex-col gap-3">
            @forelse ($tasks as $task)
                @php
                    $isUrgent = ! $task->is_completed && $task->due_date && $task->due_date->lte(now()->addDay());
                    $isOverdue = ! $task->is_completed && $task->due_date && $task->due_date->isPast() && ! $task->due_date->isToday();
                    $courseDot = $dotColors[$task->course?->color_theme] ?? 'bg-emerald-sage';
                @endphp

                <article class="bg-surface rounded-lg border p-4 flex items-start gap-3.5 transition-colors duration-state-change {{ $task->is_completed ? 'border-neutral-border opacity-65' : 'border-neutral-border hover:border-primary' }}">
                    <!-- Tombol Toggle Selesai -->
                    <form action="{{ route('tasks.toggle', $task) }}" method="POST" class="shrink-0">
                        @csrf
                        @method('PATCH')
                        <button type="submit"
                                aria-label="{{ $task->is_completed ? 'Tandai belum selesai' : 'Tandai selesai' }}"
                                class="mt-0.5 w-6 h-6 rounded-sm border flex items-center justify-center transition-colors duration-state-change {{ $task->is_completed ? 'bg-primary border-primary text-on-primary' : 'border-neutral-border bg-canvas hover:border-primary text-transparent' }}">
                            <i data-lucide="check" class="w-3.5 h-3.5 stroke-[2]"></i>
                        </button>
                    </form>

                    <!-- Konten Tugas -->
                    <div class="flex-1 min-w-0 flex flex-col gap-2">
                        <div class="flex items-start justify-between gap-2">
                            <h2 class="font-title text-title-md {{ $task->is_completed ? 'line-through text-text-muted' : 'text-neutral-strong' }}">
                                {{ $task->title }}
                            </h2>

                            <div class="flex items-center gap-2 shrink-0">
                                @if ($task->is_completed)
                                    <span class="px-2.5 py-0.5 rounded-full bg-emerald-tint text-emerald-sage font-label text-label-sm whitespace-nowrap">
                                        Selesai
                                    </span>
                                @elseif ($isOverdue)
                                    <span class="px-2.5 py-0.5 rounded-full bg-error/10 text-error border border-error/25 font-label text-label-sm whitespace-nowrap">
                                        Terlewat
                                    </span>
                                @elseif ($isUrgent)
                                    <span class="px-2.5 py-0.5 rounded-full bg-error/10 text-error border border-error/25 font-label text-label-sm whitespace-nowrap">
                                        Mendesak
                                    </span>
                                @endif

                                <form action="{{ route('tasks.destroy', $task) }}" method="POST" onsubmit="return confirm('Hapus tugas ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            aria-label="Hapus tugas"
                                            class="p-1.5 rounded-md text-text-muted hover:text-error hover:bg-error/10 transition-colors duration-state-change">
                                        <i data-lucide="trash-2" class="w-4 h-4 stroke-[1.5]"></i>
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- Meta Mata Kuliah, Tipe & Tenggat -->
                        <div class="flex flex-wrap items-center gap-3">
                            <span class="inline-flex items-center gap-1.5 font-label text-label-sm text-text-muted">
                                <span class="w-2 h-2 rounded-full {{ $task->course ? $courseDot : 'bg-text-muted' }} shrink-0"></span>
                                {{ $task->course?->title ?? 'Tugas Umum' }}
                            </span>

                            @if (! empty($task->task_type))
                                <span class="px-2 py-0.5 rounded-sm bg-neutral-subtle font-label text-label-sm text-text-muted capitalize">
                                    {{ $task->task_type }}
                                </span>
                            @endif

                            @if ($task->due_date)
                                <span class="font-label text-label-sm text-text-muted tabular-nums">
                                    Tenggat: {{ $task->due_date->translatedFormat('d M Y') }}{{ $task->due_time ? ', ' . \Illuminate\Support\Str::substr($task->due_time, 0, 5) : '' }}
                                </span>
                            @endif
                        </div>

                        <!-- Catatan -->
                        @if ($task->notes)
                            <div class="flex items-start gap-1.5 text-text-muted pt-0.5">
                                <i data-lucide="file-text" class="w-3.5 h-3.5 stroke-[1.5] mt-0.5 shrink-0"></i>
                                <p class="font-body text-body-sm">{{ $task->notes }}</p>
                            </div>
                        @endif
                    </div>
                </article>
            @empty
                <div class="bg-surface rounded-lg border border-neutral-border p-8 text-center flex flex-col items-center gap-2">
                    <div class="w-10 h-10 rounded-full bg-neutral-subtle flex items-center justify-center text-text-muted">
                        <i data-lucide="check-circle-2" class="w-5 h-5 stroke-[1.5]"></i>
                    </div>
                    <h2 class="font-title text-title-md text-on-surface">Belum ada tugas</h2>
                    <p class="font-body text-body-sm text-text-muted max-w-xs">
                        Klik tombol "Buat Tugas Baru" untuk mencatat deadline kuliah pertamamu.
                    </p>
                </div>
            @endforelse
        </div>

        <!-- Calm Neutral Backdrop Overlay & Centered Modal Shell (Stitch Design) -->
        <div x-show="openAddModal"
             x-cloak
             @keydown.escape.window="openAddModal = false"
             role="dialog"
             aria-modal="true"
             aria-labelledby="modal-title"
             class="fixed inset-0 z-50 flex items-end sm:items-center justify-center sm:p-4 bg-primary/30">

            <div @click.outside="openAddModal = false"
                 class="w-full sm:max-w-lg rounded-t-lg sm:rounded-lg bg-surface border border-neutral-border flex flex-col max-h-[92vh] overflow-hidden">

                <!-- 1. Modal Header -->
                <header class="px-5 py-4 sm:px-6 border-b border-neutral-border flex items-center justify-between gap-3 shrink-0">
                    <h2 id="modal-title" class="font-title text-title-md text-on-surface">Buat tugas baru</h2>
                    <button type="button"
                            @click="openAddModal = false"
                            aria-label="Tutup modal"
                            class="w-11 h-11 rounded-md text-text-muted hover:text-on-surface hover:bg-canvas inline-flex items-center justify-center transition-colors duration-state-change shrink-0">
                        <i data-lucide="x" class="w-4 h-4 stroke-[1.5]"></i>
                    </button>
                </header>

                <!-- 2. Form Body -->
                <form id="add-task-form"
                      action="{{ route('tasks.store') }}"
                      method="POST"
                      class="px-5 py-5 sm:px-6 flex flex-col gap-4 overflow-y-auto">
                    @csrf

                    <!-- Hidden inputs untuk custom dropdown, tipe tugas & toggle WA -->
                    <input type="hidden" name="course_id" :value="selectedCourseId">
                    <input type="hidden" name="task_type" :value="taskType">
                    <input type="hidden" name="wa_reminder" :value="waReminder ? 1 : 0">

                    <!-- Field 1: Judul Tugas -->
                    <div class="flex flex-col gap-1.5">
                        <label for="task-title" class="font-label text-label-lg text-on-surface">Judul tugas</label>
                        <input id="task-title"
                               name="title"
                               type="text"
                               required
                               value="{{ old('title') }}"
                               placeholder="Laporan Praktikum Keamanan Jaringan"
                               class="min-h-[44px] w-full rounded-md border border-neutral-border bg-surface px-3.5 py-2.5 font-body text-body-md text-on-surface placeholder:text-text-muted focus:border-primary focus:ring-0">
                        @error('title')
                            <span class="font-label text-label-sm text-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Field 2: Mata Kuliah Terkait (Custom Dropdown dengan Dot Warna) -->
                    <div class="relative flex flex-col gap-1.5" @click.outside="openSubjectMenu = false">
                        <span id="subject-label" class="font-label text-label-lg text-on-surface">Mata kuliah terkait</span>
                        <button type="button"
                                aria-haspopup="listbox"
                                :aria-expanded="openSubjectMenu.toString()"
                                aria-labelledby="subject-label"
                                @click="openSubjectMenu = !openSubjectMenu"
                                class="min-h-[44px] w-full rounded-md border border-neutral-border bg-surface px-3.5 font-body text-body-md text-on-surface flex items-center justify-between gap-2 hover:border-primary/25 transition-colors duration-state-change">
                            <span class="flex items-center gap-2.5 min-w-0">
                                <span :class="selectedCourseDot" class="w-2 h-2 rounded-full shrink-0"></span>
                                <span x-text="selectedCourseName" class="truncate"></span>
                            </span>
                            <i data-lucide="chevron-down" class="w-4 h-4 stroke-[1.5] text-text-muted shrink-0"></i>
                        </button>

                        <ul x-show="openSubjectMenu"
                            x-cloak
                            role="listbox"
                            class="absolute left-0 right-0 top-full mt-1 z-20 max-h-52 overflow-y-auto rounded-md border border-neutral-border bg-surface py-1">
                            <li>
                                <button type="button"
                                        @click="selectCourse('', 'Tugas Umum (Tanpa Mata Kuliah)', 'bg-text-muted')"
                                        class="w-full min-h-[44px] px-3.5 flex items-center gap-2.5 font-body text-body-md text-on-surface hover:bg-canvas text-left">
                                    <span class="w-2 h-2 rounded-full bg-text-muted shrink-0"></span>
                                    <span>Tugas Umum (Tanpa Mata Kuliah)</span>
                                </button>
                            </li>
                            @foreach ($courses as $course)
                                @php
                                    $itemDot = $dotColors[$course->color_theme] ?? 'bg-cobalt-blue';
                                @endphp
                                <li>
                                    <button type="button"
                                            @click="selectCourse('{{ $course->id }}', {{ \Illuminate\Support\Js::from($course->title) }}, '{{ $itemDot }}')"
                                            class="w-full min-h-[44px] px-3.5 flex items-center gap-2.5 font-body text-body-md text-on-surface hover:bg-canvas text-left">
                                        <span class="w-2 h-2 rounded-full {{ $itemDot }} shrink-0"></span>
                                        <span class="truncate">{{ $course->title }}</span>
                                    </button>
                                </li>
                            @endforeach
                        </ul>
                        @error('course_id')
                            <span class="font-label text-label-sm text-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Field 3: Tanggal & Jam Tenggat -->
                    <div class="grid grid-cols-2 gap-3">
                        <div class="flex flex-col gap-1.5">
                            <label for="deadline-date" class="font-label text-label-lg text-on-surface">Tanggal tenggat</label>
                            <input id="deadline-date"
                                   name="due_date"
                                   type="date"
                                   required
                                   value="{{ old('due_date', now(auth()->user()->timezone ?? 'Asia/Makassar')->toDateString()) }}"
                                   class="min-h-[44px] w-full rounded-md border border-neutral-border bg-surface px-3 font-body text-body-md text-on-surface tabular-nums focus:border-primary focus:ring-0">
                            @error('due_date')
                                <span class="font-label text-label-sm text-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <label for="deadline-time" class="font-label text-label-lg text-on-surface">Jam tenggat</label>
                            <input id="deadline-time"
                                   name="due_time"
                                   type="time"
                                   value="{{ old('due_time', '23:59') }}"
                                   class="min-h-[44px] w-full rounded-md border border-neutral-border bg-surface px-3 font-body text-body-md text-on-surface tabular-nums focus:border-primary focus:ring-0">
                            @error('due_time')
                                <span class="font-label text-label-sm text-error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <!-- Field 4: Tipe Tugas (Individu / Kelompok) -->
                    <div class="flex flex-col gap-1.5">
                        <span class="font-label text-label-lg text-on-surface">Tipe tugas</span>
                        <div class="grid grid-cols-2 gap-2" role="radiogroup" aria-label="Tipe tugas">
                            <button type="button"
                                    role="radio"
                                    :aria-checked="(taskType === 'individu').toString()"
                                    @click="taskType = 'individu'"
                                    :class="taskType === 'individu'
                                        ? 'bg-primary text-on-primary'
                                        : 'bg-surface border border-neutral-border text-text-muted hover:text-on-surface'"
                                    class="min-h-[44px] rounded-md font-label text-label-sm flex items-center justify-center transition-colors duration-state-change">
                                Individu
                            </button>
                            <button type="button"
                                    role="radio"
                                    :aria-checked="(taskType === 'kelompok').toString()"
                                    @click="taskType = 'kelompok'"
                                    :class="taskType === 'kelompok'
                                        ? 'bg-primary text-on-primary'
                                        : 'bg-surface border border-neutral-border text-text-muted hover:text-on-surface'"
                                    class="min-h-[44px] rounded-md font-label text-label-sm flex items-center justify-center transition-colors duration-state-change">
                                Kelompok
                            </button>
                        </div>
                    </div>

                    <!-- Field 5: Catatan Tugas -->
                    <div class="flex flex-col gap-1.5">
                        <label for="task-notes" class="font-label text-label-lg text-on-surface">
                            Catatan tugas <span class="text-text-muted font-normal">(opsional)</span>
                        </label>
                        <textarea id="task-notes"
                                  name="notes"
                                  rows="3"
                                  placeholder="Kumpulkan format PDF melalui portal akademik sebelum jam 12 malam"
                                  class="w-full rounded-md border border-neutral-border bg-surface p-3 font-body text-body-md text-on-surface placeholder:text-text-muted focus:border-primary focus:ring-0">{{ old('notes') }}</textarea>
                    </div>

                    <!-- Field 6: Ingatkan via WhatsApp Toggle Row -->
                    <div class="flex items-center justify-between gap-3 border-t border-neutral-border pt-3">
                        <div class="flex flex-col gap-0.5 min-w-0">
                            <span class="font-label text-label-lg text-on-surface">Ingatkan via WhatsApp</span>
                            <span class="font-label text-label-sm text-text-muted">Kirim pengingat 1 jam sebelum tenggat</span>
                        </div>
                        <button type="button"
                                role="switch"
                                :aria-checked="waReminder.toString()"
                                aria-label="Ingatkan via WhatsApp"
                                @click="waReminder = !waReminder"
                                :class="waReminder ? 'bg-primary justify-end' : 'bg-neutral-border justify-start'"
                                class="w-11 h-6 rounded-full p-0.5 flex items-center transition-colors duration-state-change shrink-0">
                            <span class="w-5 h-5 rounded-full bg-surface"></span>
                        </button>
                    </div>
                </form>

                <!-- 3. Sticky Modal Footer -->
                <footer class="px-5 py-4 sm:px-6 border-t border-neutral-border bg-surface flex items-center justify-end gap-2.5 shrink-0">
                    <button type="button"
                            @click="openAddModal = false"
                            class="min-h-[44px] px-4 rounded-md border border-neutral-border bg-surface font-label text-label-lg text-text-muted hover:text-on-surface inline-flex items-center justify-center transition-colors duration-state-change">
                        Batal
                    </button>
                    <button type="submit"
                            form="add-task-form"
                            class="min-h-[44px] px-5 rounded-md bg-primary text-on-primary font-label text-label-lg hover:opacity-90 transition-opacity duration-state-change">
                        Simpan tugas
                    </button>
                </footer>
            </div>
        </div>

    </div>
</x-layout>
